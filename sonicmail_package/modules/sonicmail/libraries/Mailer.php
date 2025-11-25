<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mailer
{
    protected $CI;

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->load->library('email');
    }

    /**
     * Basic send wrapper. In production replace with SMTP rotation and provider APIs
     */
    public function send($to, $subject, $html, $from = null)
    {
        $this->CI->email->clear(true);
        $from = $from ?: get_option('company_email');
        $this->CI->email->from($from, get_option('companyname'));
        $this->CI->email->to($to);
        $this->CI->email->subject($subject);
        $this->CI->email->message($html);
        if ($this->CI->email->send()) {
            return true;
        }
        // Log failure
        log_activity('SonicMail send fail: ' . $this->CI->email->print_debugger());
        return false;
    }
}
