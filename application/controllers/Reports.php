<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->require_role('admin');
    }

    private function _get_filtered_data($period_type, $date_val, $month_val, $date_from, $date_to)
    {
        $this->db->select('pt.*, vt.name AS vehicle_type_name, u_in.name AS entry_officer, u_out.name AS exit_officer, p.payment_method, p.amount_paid, p.change_amount');
        $this->db->from('parking_transactions pt');
        $this->db->join('vehicle_types vt', 'vt.id = pt.vehicle_type_id');
        $this->db->join('users u_in', 'u_in.id = pt.entry_by');
        $this->db->join('users u_out', 'u_out.id = pt.exit_by', 'left');
        $this->db->join('payments p', 'p.transaction_id = pt.id', 'left');
        $this->db->where('pt.status', 'completed');

        if ($period_type === 'daily' && !empty($date_val)) {
            $this->db->where('DATE(pt.exit_time)', $date_val);
        } elseif ($period_type === 'monthly' && !empty($month_val)) {
            $this->db->where("DATE_FORMAT(pt.exit_time, '%Y-%m') =", $month_val);
        } elseif ($period_type === 'range') {
            if (!empty($date_from)) {
                $this->db->where('DATE(pt.exit_time) >=', $date_from);
            }
            if (!empty($date_to)) {
                $this->db->where('DATE(pt.exit_time) <=', $date_to);
            }
        }

        return $this->db->order_by('pt.exit_time', 'DESC')->get()->result();
    }

    public function index()
    {
        $period_type = $this->input->get('period_type') ?: 'daily';
        $date_val    = $this->input->get('date_val') ?: date('Y-m-d');
        $month_val   = $this->input->get('month_val') ?: date('Y-m');
        $date_from   = $this->input->get('date_from') ?: date('Y-m-01');
        $date_to     = $this->input->get('date_to') ?: date('Y-m-d');

        $transactions = $this->_get_filtered_data($period_type, $date_val, $month_val, $date_from, $date_to);

        // Hitung total pendapatan & rekap per jenis kendaraan
        $total_revenue = 0;
        $recap_types   = [];

        foreach ($transactions as $t) {
            $fee = (float) $t->total_fee;
            $total_revenue += $fee;

            if (!isset($recap_types[$t->vehicle_type_name])) {
                $recap_types[$t->vehicle_type_name] = [
                    'count'   => 0,
                    'revenue' => 0
                ];
            }
            $recap_types[$t->vehicle_type_name]['count']++;
            $recap_types[$t->vehicle_type_name]['revenue'] += $fee;
        }

        $data = [
            'title'         => 'Laporan Pendapatan & Transaksi',
            'period_type'   => $period_type,
            'date_val'      => $date_val,
            'month_val'     => $month_val,
            'date_from'     => $date_from,
            'date_to'       => $date_to,
            'transactions'  => $transactions,
            'total_revenue' => $total_revenue,
            'recap_types'   => $recap_types
        ];

        $this->render('reports/index', $data);
    }

    public function export_csv()
    {
        $period_type = $this->input->get('period_type') ?: 'daily';
        $date_val    = $this->input->get('date_val') ?: date('Y-m-d');
        $month_val   = $this->input->get('month_val') ?: date('Y-m');
        $date_from   = $this->input->get('date_from') ?: date('Y-m-01');
        $date_to     = $this->input->get('date_to') ?: date('Y-m-d');

        $transactions = $this->_get_filtered_data($period_type, $date_val, $month_val, $date_from, $date_to);

        $filename = 'laporan_parkir_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        // BOM UTF-8 agar otomatis terbaca kolomnya di Microsoft Excel Indonesia
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, [
            'No', 'Kode Tiket', 'Nomor Polisi', 'Jenis Kendaraan',
            'Waktu Masuk', 'Waktu Keluar', 'Durasi (Jam)',
            'Total Biaya (Rp)', 'Metode Bayar', 'Petugas Keluar'
        ], ';');

        $no = 1;
        $grand_total = 0;
        foreach ($transactions as $t) {
            $grand_total += (float) $t->total_fee;
            fputcsv($output, [
                $no++,
                $t->ticket_code,
                $t->plate_number,
                $t->vehicle_type_name,
                $t->entry_time,
                $t->exit_time,
                $t->duration_hours,
                (int) $t->total_fee,
                strtoupper((string) $t->payment_method),
                $t->exit_officer
            ], ';');
        }

        fputcsv($output, ['', '', '', '', '', '', 'TOTAL PENDAPATAN', (int) $grand_total, '', ''], ';');
        fclose($output);
        exit;
    }
}