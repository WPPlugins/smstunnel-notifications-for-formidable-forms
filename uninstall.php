<?php
/**
 * Uninstall SMSTunnel Notifications for Formidable Forms
 *
 * Removes all plugin data when uninstalled.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Formidable stores each form action as a post of type frm_form_actions,
// with the action type in post_excerpt. Delete this plugin's SMS actions.
$smstunnel_frm_actions = get_posts(array(
    'post_type'      => 'frm_form_actions',
    'post_status'    => 'any',
    'posts_per_page' => -1,
));

foreach ($smstunnel_frm_actions as $smstunnel_frm_action) {
    if (in_array($smstunnel_frm_action->post_excerpt, array('smstunnel_sms', 'smstunnel_sms_2'), true)) {
        wp_delete_post($smstunnel_frm_action->ID, true);
    }
}
