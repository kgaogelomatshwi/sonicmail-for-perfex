<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api extends App_Controller
{
    public function open($queue_id)
    {
        // 1x1 pixel open tracker
        header('Content-Type: image/png');
        // Mark opened
        $this->db->where('id', $queue_id)->update('sm_email_queue', ['status' => 'opened', 'opened_at' => date('Y-m-d H:i:s')]);
        $transparent = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGMAAQAABQABDQottAAAAABJRU5ErkJggg==');
        echo $transparent;
    }

    public function click($queue_id)
    {
        $url = $this->input->get('url');
        // record click
        $this->db->insert('sm_email_activity', ['queue_id' => $queue_id, 'type' => 'click', 'url' => $url, 'created_at' => date('Y-m-d H:i:s')]);
        redirect(urldecode($url));
    }
}
