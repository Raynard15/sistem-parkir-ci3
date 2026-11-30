<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vehicle_types extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->require_role('admin');
        $this->load->model(['Vehicle_type_model', 'Log_model']);
    }

    public function index()
    {
        $data['title'] = 'Jenis Kendaraan & Tarif';
        $data['types'] = $this->Vehicle_type_model->get_all();
        $this->render('vehicle_types/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Jenis Kendaraan';
        $data['item']  = NULL;

        $this->form_validation->set_rules('name', 'Nama Jenis Kendaraan', 'trim|required|is_unique[vehicle_types.name]');
        $this->form_validation->set_rules('first_hour_rate', 'Tarif Jam Pertama', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('next_hour_rate', 'Tarif Jam Berikutnya', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() === FALSE) {
            $this->render('vehicle_types/form', $data);
            return;
        }

        $insert_data = [
            'name'            => $this->input->post('name', TRUE),
            'first_hour_rate' => $this->input->post('first_hour_rate', TRUE),
            'next_hour_rate'  => $this->input->post('next_hour_rate', TRUE),
            'is_active'       => $this->input->post('is_active') ? 1 : 0,
            'created_at'      => date('Y-m-d H:i:s')
        ];

        $this->Vehicle_type_model->insert($insert_data);
        $this->Log_model->record_activity(
            'CREATE',
            'vehicle_types',
            "Menambahkan jenis kendaraan '{$insert_data['name']}' (Jam 1: Rp{$insert_data['first_hour_rate']}, Berikutnya: Rp{$insert_data['next_hour_rate']})"
        );

        $this->session->set_flashdata('success', 'Jenis kendaraan berhasil ditambahkan.');
        redirect('vehicle_types');
    }

    public function edit($id)
    {
        $item = $this->Vehicle_type_model->get_by_id($id);
        if (!$item) {
            show_404();
        }

        $data['title'] = 'Edit Jenis Kendaraan & Tarif';
        $data['item']  = $item;

        $unique_rule = ($this->input->post('name', TRUE) !== $item->name) ? '|is_unique[vehicle_types.name]' : '';
        $this->form_validation->set_rules('name', 'Nama Jenis Kendaraan', 'trim|required' . $unique_rule);
        $this->form_validation->set_rules('first_hour_rate', 'Tarif Jam Pertama', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('next_hour_rate', 'Tarif Jam Berikutnya', 'required|numeric|greater_than_equal_to[0]');

        if ($this->form_validation->run() === FALSE) {
            $this->render('vehicle_types/form', $data);
            return;
        }

        $update_data = [
            'name'            => $this->input->post('name', TRUE),
            'first_hour_rate' => $this->input->post('first_hour_rate', TRUE),
            'next_hour_rate'  => $this->input->post('next_hour_rate', TRUE),
            'is_active'       => $this->input->post('is_active') ? 1 : 0
        ];

        $this->Vehicle_type_model->update($id, $update_data);
        $this->Log_model->record_activity(
            'UPDATE',
            'vehicle_types',
            "Mengubah tarif/data '{$update_data['name']}' menjadi Jam 1: Rp{$update_data['first_hour_rate']}, Berikutnya: Rp{$update_data['next_hour_rate']}, Status: " . ($update_data['is_active'] ? 'Aktif' : 'Nonaktif')
        );

        $this->session->set_flashdata('success', 'Data jenis kendaraan & tarif berhasil diperbarui.');
        redirect('vehicle_types');
    }
}