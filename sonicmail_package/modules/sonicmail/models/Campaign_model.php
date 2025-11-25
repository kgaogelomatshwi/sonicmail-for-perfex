<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Campaign_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'sm_campaigns';
    }

    public function get_all($limit = null)
    {
        if ($limit) {
            return $this->db->order_by('created_at', 'DESC')->get($this->table, $limit)->result_array();
        }
        return $this->db->order_by('created_at', 'DESC')->get($this->table)->result_array();
    }

    public function create($data)
    {
        $ins = [
            'name' => $data['name'],
            'subject' => $data['subject'],
            'template_id' => isset($data['template_id']) ? $data['template_id'] : null,
            'segment_id' => isset($data['segment_id']) ? $data['segment_id'] : null,
            'status' => 'draft',
            'created_by' => get_staff_user_id(),
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert($this->table, $ins);
        return $this->db->insert_id();
    }
}
