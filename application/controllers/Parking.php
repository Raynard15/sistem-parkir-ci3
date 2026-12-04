<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Parking extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model(['Parking_model', 'Vehicle_type_model', 'Payment_model', 'Log_model']);
    }

    public function index()
    {
        redirect('parking/active');
    }

    // D. Kendaraan Masuk
    public function entry()
    {
        $this->require_role('petugas');
        $max_capacity = $this->Parking_model->get_max_capacity();
        $active_count = $this->Parking_model->count_active();

        $data['title']         = 'Kendaraan Masuk';
        $data['vehicle_types'] = $this->Vehicle_type_model->get_active();
        $data['max_capacity']  = $max_capacity;
        $data['active_count']  = $active_count;
        $data['remaining']     = max(0, $max_capacity - $active_count);

        $this->form_validation->set_rules('plate_number', 'Nomor Polisi', 'trim|required|callback_valid_plate');
        $this->form_validation->set_rules('vehicle_type_id', 'Jenis Kendaraan', 'required|integer');

        if ($this->form_validation->run() === FALSE) {
            $this->render('parking/entry', $data);
            return;
        }

        // Aturan Bisnis 1 & 2: Validasi kapasitas maksimal
        if ($active_count >= $max_capacity) {
            $this->session->set_flashdata('error', "Parkir penuh! Kapasitas maksimal ({$max_capacity} kendaraan) telah tercapai.");
            redirect('parking/entry');
        }

        // Normalisasi format plat nomor (misal "b1ri" jadi "B 1 RI")
        $plate = $this->_normalize_plate($this->input->post('plate_number', TRUE));

        // Aturan Bisnis 3: Nomor polisi tidak boleh memiliki transaksi aktif lebih dari satu
        if ($this->Parking_model->has_active_plate($plate)) {
            $this->session->set_flashdata('error', "Kendaraan dengan nomor polisi {$plate} masih tercatat parkir (transaksi aktif).");
            redirect('parking/entry');
        }

        $vehicle_type = $this->Vehicle_type_model->get_by_id($this->input->post('vehicle_type_id'));
        if (!$vehicle_type || (int) $vehicle_type->is_active !== 1) {
            $this->session->set_flashdata('error', 'Jenis kendaraan tidak valid atau sedang nonaktif.');
            redirect('parking/entry');
        }

        $ticket_code = 'PKR-' . date('YmdHis') . '-' . rand(100, 999);
        $entry_time  = date('Y-m-d H:i:s');

        // Aturan Bisnis 6 & 7: Simpan snapshot tarif dari master jenis kendaraan
        $insert_data = [
            'ticket_code'              => $ticket_code,
            'plate_number'             => $plate,
            'vehicle_type_id'          => $vehicle_type->id,
            'entry_time'               => $entry_time,
            'snapshot_first_hour_rate' => $vehicle_type->first_hour_rate,
            'snapshot_next_hour_rate'  => $vehicle_type->next_hour_rate,
            'status'                   => 'active',
            'entry_by'                 => $this->session->userdata('user_id'),
            'created_at'               => $entry_time
        ];

        $this->Parking_model->insert_entry($insert_data);
        $this->Log_model->record_activity(
            'ENTRY',
            'parking_transactions',
            "Kendaraan masuk: {$plate} ({$vehicle_type->name}) - Tiket {$ticket_code}"
        );

        $this->session->set_flashdata('success', "Kendaraan {$plate} berhasil dicatat masuk (Kode Tiket: {$ticket_code}).");
        redirect('parking/active');
    }

    // Daftar Kendaraan Sedang Parkir
    public function active()
    {
        $keyword = $this->input->get('q', TRUE);

        $data['title']        = 'Kendaraan Sedang Parkir';
        $data['keyword']      = $keyword;
        $data['transactions'] = $this->Parking_model->get_active_transactions($keyword);
        $data['max_capacity'] = $this->Parking_model->get_max_capacity();
        $data['active_count'] = $this->Parking_model->count_active();

        $this->render('parking/active_list', $data);
    }

    // E. Kendaraan Keluar & Pembayaran
    public function checkout($id)
    {
        $trx = $this->Parking_model->get_by_id($id);
        if (!$trx) {
            show_404();
        }

        // Aturan Bisnis 8 & 11: Hanya transaksi aktif yang bisa diproses keluar
        if ($trx->status !== 'active') {
            $this->session->set_flashdata('error', 'Transaksi ini sudah selesai dan tidak dapat diproses ulang.');
            redirect('parking/receipt/' . $id);
        }

        $calc = $this->Parking_model->calculate_fee($trx);

        $data['title'] = 'Proses Kendaraan Keluar & Pembayaran';
        $data['trx']   = $trx;
        $data['calc']  = $calc;

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('amount_paid', 'Nominal Pembayaran', 'required|numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('payment_method', 'Metode Pembayaran', 'required|in_list[cash,qris,debit]');

            if ($this->form_validation->run() === TRUE) {
                $amount_paid = (float) $this->input->post('amount_paid');
                $total_fee   = (float) $calc['total_fee'];

                // Aturan Bisnis 9 & 10: Pembayaran harus >= total biaya
                if ($amount_paid < $total_fee) {
                    $this->session->set_flashdata('error', 'Nominal pembayaran kurang dari total biaya parkir (Rp ' . number_format($total_fee, 0, ',', '.') . ').');
                    redirect('parking/checkout/' . $id);
                }

                $change_amount  = $amount_paid - $total_fee;
                $user_id        = $this->session->userdata('user_id');
                $payment_method = $this->input->post('payment_method', TRUE);

                $trx_update = [
                    'exit_time'      => $calc['exit_time'],
                    'duration_hours' => $calc['duration_hours'],
                    'total_fee'      => $total_fee,
                    'status'         => 'completed',
                    'exit_by'        => $user_id
                ];

                $payment_data = [
                    'transaction_id' => $trx->id,
                    'amount_due'     => $total_fee,
                    'amount_paid'    => $amount_paid,
                    'change_amount'  => $change_amount,
                    'payment_method' => $payment_method,
                    'paid_at'        => $calc['exit_time'],
                    'processed_by'   => $user_id
                ];

                $ok = $this->Payment_model->complete_checkout($trx->id, $trx_update, $payment_data);
                if (!$ok) {
                    $this->session->set_flashdata('error', 'Gagal memproses transaksi atau transaksi sudah diselesaikan sebelumnya.');
                    redirect('parking/active');
                }

                $this->Log_model->record_activity(
                    'EXIT',
                    'parking_transactions',
                    "Kendaraan keluar: {$trx->plate_number} ({$calc['duration_hours']} jam) - Biaya Rp{$total_fee}, Bayar Rp{$amount_paid}"
                );

                $this->session->set_flashdata('success', 'Pembayaran berhasil! Transaksi parkir telah selesai.');
                redirect('parking/receipt/' . $trx->id);
            }
        }

        $this->render('parking/exit', $data);
    }

    // Cetak Bukti Pembayaran
    public function receipt($id)
    {
        $trx = $this->Parking_model->get_by_id($id);
        if (!$trx || $trx->status !== 'completed') {
            show_404();
        }

        $data['title'] = 'Bukti Pembayaran Parkir';
        $data['trx']   = $trx;
        $this->render('parking/receipt', $data);
    }

    // F. Riwayat Transaksi
    public function history()
    {
        $filters = [
            'plate'           => $this->input->get('plate', TRUE),
            'date_from'       => $this->input->get('date_from', TRUE),
            'date_to'         => $this->input->get('date_to', TRUE),
            'vehicle_type_id' => $this->input->get('vehicle_type_id', TRUE)
        ];

        $data['title']         = 'Riwayat Transaksi Parkir';
        $data['filters']       = $filters;
        $data['vehicle_types'] = $this->Vehicle_type_model->get_all();
        $data['transactions']  = $this->Parking_model->get_history($filters);

        $this->render('parking/history', $data);
    }

    /**
     * Validasi format Nomor Polisi Indonesia (termasuk plat pejabat seperti B 1 RI atau RI 1)
     */
    public function valid_plate($plate)
    {
        $normalized = $this->_normalize_plate($plate);

        if (!preg_match('/^[A-Z]{1,2}\s[1-9][0-9]{0,3}(\s[A-Z]{1,3})?$/', $normalized)) {
            $this->form_validation->set_message(
                'valid_plate',
                'Format {field} tidak valid. Gunakan format standar seperti B 1234 ASD, B 1 RI, atau RI 1.'
            );
            return FALSE;
        }

        return TRUE;
    }

    /**
     * Merapikan spasi antara huruf depan, angka tengah, dan huruf belakang
     */
    private function _normalize_plate($raw)
    {
        $clean = strtoupper(preg_replace('/\s+/', '', trim((string) $raw)));
        if (preg_match('/^([A-Z]{1,2})([0-9]{1,4})([A-Z]{0,3})$/', $clean, $m)) {
            return trim($m[1] . ' ' . $m[2] . ($m[3] !== '' ? ' ' . $m[3] : ''));
        }
        return strtoupper(preg_replace('/\s+/', ' ', trim((string) $raw)));
    }
}