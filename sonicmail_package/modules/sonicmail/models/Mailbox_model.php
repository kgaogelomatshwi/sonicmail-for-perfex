<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mailbox_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'sm_mailboxes';
    }

    public function get_all()
    {
        return $this->db->get($this->table)->result_array();
    }
}
