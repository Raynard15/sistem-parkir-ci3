<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_model extends CI_Model {

    public function record_login($username_attempt, $event_type,$user_id = NULL)
    {
        $data = [
            'user_id'          => $user_id,
            'username_attempt' => $username_attempt,
            'event_type'       => $event_type,
            'ip_address'       => $this->input->ip_address(),
            'user_agent'       => substr((string) $this->input->user_agent(), 0, 255),
            'created_at'       => date('Y-m-d H:i:s')
        ];
        return $this->db->insert('login_logs',$data);
    }

    public function record_activity($action_type,$module, $description,$user_id = NULL)
    {
        if ($user_id === NULL &&$this->session->userdata('user_id')) {
            $user_id =$this->session->userdata('user_id');
        }

        $data = [
            'user_id'     => $user_id,
            'action_type' => $action_type,
            'module'      => $module,
            'description' => $description,
            'ip_address'  => $this->input->ip_address(),
            'created_at'  => date('Y-m-d H:i:s')
        ];
        return $this->db->insert('activity_logs',$data);
    }
}