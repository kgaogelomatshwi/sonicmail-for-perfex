<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('sonicmail/campaign_model');
        $this->load->model('sonicmail/mailbox_model');
        $this->load->library('sonicmail/mailer');
    }

    public function index()
    {
        $data['title'] = 'SonicMail Dashboard';
        $data['campaigns'] = $this->campaign_model->get_all(10);
        $this->load->view('sonicmail/dashboard', $data);
    }

    public function campaigns()
    {
        $data['campaigns'] = $this->campaign_model->get_all();
        $this->load->view('sonicmail/campaigns/list', $data);
    }

    public function create_campaign()
    {
        if ($this->input->post()) {
            $payload = $this->input->post();
            $id = $this->campaign_model->create($payload);
            set_alert('success', 'Campaign created');
            redirect(admin_url('sonicmail/admin/campaigns'));
        }

        $this->load->view('sonicmail/campaigns/create');
    }
}
