<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cron extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('sonicmail/queue_model');
        $this->load->library('sonicmail/mailer');
    }

    // Run via server cron: wget -q -O - "https://example.com/admin/sonicmail/cron/send" >/dev/null 2>&1
    public function send()
    {
        $this->load->model('sonicmail/queue_model');
        $pending = $this->queue_model->get_pending(100);
        foreach ($pending as $row) {
            $sent = $this->mailer->send($row['email'], $row['subject'], $row['html']);
            if ($sent) {
                $this->queue_model->mark_sent($row['id']);
            } else {
                $this->queue_model->increment_attempts($row['id']);
            }
        }
        echo 'OK';
    }
}
