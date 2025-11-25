<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();
$CI->load->dbforge();

// Campaigns
if (!$CI->db->table_exists('sm_campaigns')) {
    $fields = [
        'id' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
        'name' => ['type' => 'VARCHAR', 'constraint' => 255],
        'subject' => ['type' => 'VARCHAR', 'constraint' => 255],
        'template_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
        'segment_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
        'status' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'draft'],
        'scheduled_at' => ['type' => 'DATETIME', 'null' => true],
        'created_by' => ['type' => 'INT', 'constraint' => 11],
        'created_at' => ['type' => 'DATETIME']
    ];
    $CI->dbforge->add_field($fields);
    $CI->dbforge->add_key('id', true);
    $CI->dbforge->create_table('sm_campaigns', true);
}

// Email queue
if (!$CI->db->table_exists('sm_email_queue')) {
    $fields = [
        'id' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
        'campaign_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
        'email' => ['type' => 'VARCHAR', 'constraint' => 255],
        'name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        'status' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'pending'],
        'sent_at' => ['type' => 'DATETIME', 'null' => true],
        'open_tracking_code' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        'click_tracking_code' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        'attempts' => ['type' => 'INT', 'constraint' => 3, 'default' => 0]
    ];
    $CI->dbforge->add_field($fields);
    $CI->dbforge->add_key('id', true);
    $CI->dbforge->create_table('sm_email_queue', true);
}

// Templates
if (!$CI->db->table_exists('sm_email_templates')) {
    $fields = [
        'id' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
        'name' => ['type' => 'VARCHAR', 'constraint' => 255],
        'html' => ['type' => 'LONGTEXT'],
        'variables' => ['type' => 'TEXT', 'null' => true],
        'created_at' => ['type' => 'DATETIME']
    ];
    $CI->dbforge->add_field($fields);
    $CI->dbforge->add_key('id', true);
    $CI->dbforge->create_table('sm_email_templates', true);
}

// Mailboxes
if (!$CI->db->table_exists('sm_mailboxes')) {
    $fields = [
        'id' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
        'name' => ['type' => 'VARCHAR', 'constraint' => 255],
        'host' => ['type' => 'VARCHAR', 'constraint' => 255],
        'port' => ['type' => 'INT', 'constraint' => 11],
        'username' => ['type' => 'VARCHAR', 'constraint' => 255],
        'password' => ['type' => 'VARCHAR', 'constraint' => 255],
        'protocol' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'imap'],
        'mailbox' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        'last_checked' => ['type' => 'DATETIME', 'null' => true]
    ];
    $CI->dbforge->add_field($fields);
    $CI->dbforge->add_key('id', true);
    $CI->dbforge->create_table('sm_mailboxes', true);
}

// Minimal other tables (placeholders)
$extra_tables = [
    'sm_segments', 'sm_emails', 'sm_email_attachments', 'sm_email_activity', 'sm_email_assignments', 'sm_email_rules',
    'sm_automations', 'sm_automation_steps', 'sm_automation_logs', 'sm_smtp_accounts', 'sm_unsubscribers'
];
foreach ($extra_tables as $t) {
    if (!$CI->db->table_exists($t)) {
        $CI->dbforge->add_field(['id' => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true]]);
        $CI->dbforge->add_key('id', true);
        $CI->dbforge->create_table($t, true);
    }
}
