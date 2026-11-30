<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends CI_Model {

    public function complete_checkout($trx_id, $trx_update, $payment_data)
    {
        $this->db->trans_start();

        $this->db->where('id', $trx_id)
                 ->where('status', 'active')
                 ->update('parking_transactions', $trx_update);

        if ($this->db->affected_rows() === 0) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->db->insert('payments', $payment_data);
        $this->db->trans_complete();

        return $this->db->trans_status();
    }
}