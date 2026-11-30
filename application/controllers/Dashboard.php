<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->require_login();
        $this->load->model('Parking_model');
    }

    public function index()
    {
        $today        = date('Y-m-d');
        $max_capacity = $this->Parking_model->get_max_capacity();
        $active_count = $this->Parking_model->count_active();
        $remaining    = max(0, $max_capacity - $active_count);

        // Kendaraan masuk hari ini
        $entry_today = $this->db->where('DATE(entry_time)', $today)
                                ->count_all_results('parking_transactions');

        // Kendaraan keluar hari ini
        $exit_today = $this->db->where('DATE(exit_time)', $today)
                               ->where('status', 'completed')
                               ->count_all_results('parking_transactions');

        // Pendapatan hari ini
        $rev_row = $this->db->select_sum('total_fee')
                            ->where('DATE(exit_time)', $today)
                            ->where('status', 'completed')
                            ->get('parking_transactions')
                            ->row();
        $revenue_today = $rev_row && $rev_row->total_fee ? (float) $rev_row->total_fee : 0;

        // Data grafik pendapatan (default 7 hari terakhir atau filter tanggal)
        $start_date = $this->input->get('start_date') ?: date('Y-m-d', strtotime('-6 days'));
        $end_date   = $this->input->get('end_date') ?: $today;

        $chart_rows = $this->db->select('DATE(exit_time) AS tanggal, SUM(total_fee) AS total')
                               ->from('parking_transactions')
                               ->where('status', 'completed')
                               ->where('DATE(exit_time) >=', $start_date)
                               ->where('DATE(exit_time) <=', $end_date)
                               ->group_by('DATE(exit_time)')
                               ->order_by('tanggal', 'ASC')
                               ->get()
                               ->result();

        $map_rev = [];
        foreach ($chart_rows as $r) {
            $map_rev[$r->tanggal] = (float) $r->total;
        }

        $chart_labels = [];
        $chart_values = [];
        $curr = strtotime($start_date);
        $last = strtotime($end_date);
        while ($curr <= $last) {
            $d_str          = date('Y-m-d', $curr);
            $chart_labels[] = date('d/m', $curr);
            $chart_values[] = isset($map_rev[$d_str]) ? $map_rev[$d_str] : 0;
            $curr           = strtotime('+1 day', $curr);
        }

        $data = [
            'title'         => 'Dashboard',
            'max_capacity'  => $max_capacity,
            'active_count'  => $active_count,
            'remaining'     => $remaining,
            'entry_today'   => $entry_today,
            'exit_today'    => $exit_today,
            'revenue_today' => $revenue_today,
            'start_date'    => $start_date,
            'end_date'      => $end_date,
            'chart_labels'  => json_encode($chart_labels),
            'chart_values'  => json_encode($chart_values)
        ];

        $this->render('dashboard/index', $data);
    }
}