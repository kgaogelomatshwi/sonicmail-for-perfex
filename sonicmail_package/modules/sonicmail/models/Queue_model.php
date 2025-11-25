<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Queue_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'sm_email_queue';
    }

    public function get_pending($limit = 50)
    {
        return $this->db->where('status', 'pending')->limit($limit)->get($this->table)->result_array();
    }

    public function mark_sent($id)
    {
        return $this->db->where('id', $id)->update($this->table, ['status' => 'sent', 'sent_at' => date('Y-m-d H:i:s')]);
    }

    public function increment_attempts($id)
    {
        $this->db->set('attempts', 'attempts+1', false)->where('id', $id)->update($this->table);
    }
}
