<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: SonicMail
Description: Email Marketing Application + Email Management System for Perfex CRM
Version: 0.1.0
Author: SonicOpe (Pty) Ltd
Author URI: https://sonicope.com
*/

hooks()->add_filter('module_sonicmail_action_links', function ($actions) {
    $actions[] = '<a href="admin/sonicmail">SonicMail</a>';
    return $actions;
});

function sonicmail_activate()
{
    $CI = &get_instance();
    $CI->load->dbforge();

    // Run migrations
    include __DIR__ . '/migrations/001_create_tables.php';
}

function sonicmail_deactivate()
{
    // No destructive actions on deactivate by default
}

function sonicmail_uninstall()
{
    $CI = &get_instance();
    $CI->load->dbforge();

    // Drop tables - optional: comment out if you want safer uninstall
    $tables = [
        'sm_campaigns', 'sm_campaign_emails', 'sm_email_queue', 'sm_email_templates', 'sm_segments',
        'sm_mailboxes', 'sm_emails', 'sm_email_attachments', 'sm_email_activity', 'sm_email_assignments', 'sm_email_rules',
        'sm_automations', 'sm_automation_steps', 'sm_automation_logs', 'sm_smtp_accounts', 'sm_unsubscribers'
    ];
    foreach ($tables as $t) {
        $CI->dbforge->drop_table($t, true);
    }
}
