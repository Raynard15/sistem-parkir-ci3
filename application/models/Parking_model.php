<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Parking_model extends CI_Model
{

    public function get_max_capacity()
    {
        $row = $this->db->get_where('parking_settings', ['setting_key' => 'max_capacity'])->row();
        return $row ? (int) $row->setting_value : 10;
    }

    public function count_active()
    {
        return (int) $this->db->where('status', 'active')->count_all_results('parking_transactions');
    }

    public function has_active_plate($plate_number)
    {
        return $this->db->where([
            'plate_number' => $plate_number,
            'status'       => 'active'
        ])->count_all_results('parking_transactions') > 0;
    }

    public function get_active_transactions($keyword = NULL)
    {
        $this->db->select('pt.*, vt.name AS vehicle_type_name, u.name AS entry_officer');
        $this->db->from('parking_transactions pt');
        $this->db->join('vehicle_types vt', 'vt.id = pt.vehicle_type_id');
        $this->db->join('users u', 'u.id = pt.entry_by');
        $this->db->where('pt.status', 'active');

        if (!empty($keyword)) {
            $clean_kw = str_replace(' ', '', $keyword);
            $this->db->group_start();
            $this->db->like("REPLACE(pt.plate_number, ' ', '')", $clean_kw);
            $this->db->or_like('pt.ticket_code', $keyword);
            $this->db->group_end();
        }

        return $this->db->order_by('pt.entry_time', 'ASC')->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->select('pt.*, vt.name AS vehicle_type_name, u_in.name AS entry_officer, u_out.name AS exit_officer, p.amount_due, p.amount_paid, p.change_amount, p.payment_method, p.paid_at');
        $this->db->from('parking_transactions pt');
        $this->db->join('vehicle_types vt', 'vt.id = pt.vehicle_type_id');
        $this->db->join('users u_in', 'u_in.id = pt.entry_by');
        $this->db->join('users u_out', 'u_out.id = pt.exit_by', 'left');
        $this->db->join('payments p', 'p.transaction_id = pt.id', 'left');
        $this->db->where('pt.id', $id);
        return $this->db->get()->row();
    }

    public function insert_entry($data)
    {
        $this->db->insert('parking_transactions', $data);
        return $this->db->insert_id();
    }

    public function get_history($filters = [])
    {
        $this->db->select('pt.*, vt.name AS vehicle_type_name, u_in.name AS entry_officer, u_out.name AS exit_officer, p.amount_paid, p.change_amount, p.payment_method');
        $this->db->from('parking_transactions pt');
        $this->db->join('vehicle_types vt', 'vt.id = pt.vehicle_type_id');
        $this->db->join('users u_in', 'u_in.id = pt.entry_by');
        $this->db->join('users u_out', 'u_out.id = pt.exit_by', 'left');
        $this->db->join('payments p', 'p.transaction_id = pt.id', 'left');

        if (!empty($filters['plate'])) {
            $this->db->like('pt.plate_number', $filters['plate']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(pt.entry_time) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(pt.entry_time) <=', $filters['date_to']);
        }
        if (!empty($filters['vehicle_type_id'])) {
            $this->db->where('pt.vehicle_type_id', $filters['vehicle_type_id']);
        }

        return $this->db->order_by('pt.id', 'DESC')->get()->result();
    }

    /**
     * Menghitung durasi (minimal 1 jam, dibulatkan ke atas, mendukung pergantian hari)
     * serta total biaya berdasarkan snapshot tarif saat kendaraan masuk.
     */
    public function calculate_fee($trx, $exit_time_str = NULL)
    {
        $exit_time_str = $exit_time_str ?: date('Y-m-d H:i:s');
        $entry_ts      = strtotime($trx->entry_time);
        $exit_ts       = strtotime($exit_time_str);

        $diff_seconds = max(0, $exit_ts - $entry_ts);
        $hours        = (int) ceil($diff_seconds / 3600);
        if ($hours < 1) {
            $hours = 1;
        }

        $first_rate = (float) $trx->snapshot_first_hour_rate;
        $next_rate  = (float) $trx->snapshot_next_hour_rate;
        $total_fee  = $first_rate + (($hours - 1) * $next_rate);

        return [
            'exit_time'      => $exit_time_str,
            'duration_hours' => $hours,
            'total_fee'      => $total_fee
        ];
    }
}
