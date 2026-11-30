<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vehicle_type_model extends CI_Model {

    public function get_all()
    {
        return $this->db->order_by('id', 'ASC')->get('vehicle_types')->result();
    }

    public function get_active()
    {
        return $this->db->where('is_active', 1)->order_by('id', 'ASC')->get('vehicle_types')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('vehicle_types', ['id' =>$id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert('vehicle_types',$data);
    }

    public function update($id,$data)
    {
        return $this->db->where('id', $id)->update('vehicle_types',$data);
    }
}