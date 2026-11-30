<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Logs extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->require_role('admin');
    }

    public function index()
    {
        redirect('logs/activity');
    }

    public function activity()
    {
        $this->db->select('al.*, u.name AS user_name, u.username');
        $this->db->from('activity_logs al');
        $this->db->join('users u', 'u.id = al.user_id', 'left');
        $this->db->order_by('al.id', 'DESC');
        $this->db->limit(200);

        $data['title'] = 'Audit Log Aktivitas';
        $data['logs']  = $this->db->get()->result();
        $this->render('logs/activity', $data);
    }

    public function login()
    {
        $this->db->select('ll.*, u.name AS user_name');
        $this->db->from('login_logs ll');
        $this->db->join('users u', 'u.id = ll.user_id', 'left');
        $this->db->order_by('ll.id', 'DESC');
        $this->db->limit(200);

        $data['title'] = 'Audit Log Login & Logout';
        $data['logs']  = $this->db->get()->result();
        $this->render('logs/login', $data);
    }
}