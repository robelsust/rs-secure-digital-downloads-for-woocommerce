<?php
/**
 * RS Secure Digital Downloads for WooCommerce — Uninstall Handler
 *
 * Cleans up database tables, options, transients, and user meta
 * when the plugin is uninstalled/deleted via the WordPress admin.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;

// 1. Delete Options
delete_option('rssdd_options');
delete_option('rssdd_leads_count');
delete_option('rssdd_pwyw_total_revenue');
delete_option('rssdd_deactivation_log');
delete_option('rssdd_stats');
delete_option('rssdd_download_logs');

// 2. Delete Transients
delete_transient('rssdd_active_tokens');

// 3. Delete User Meta
delete_metadata('user', 0, 'rssdd_checklist_dismissed', '', true);

// 4. Drop Custom Licenses Table
$rssdd_table_name = $wpdb->prefix . 'rssdd_licenses';
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange, PluginCheck.Security.DirectDB.UnescapedDBParameter
$wpdb->query($wpdb->prepare('DROP TABLE IF EXISTS %i', $rssdd_table_name));
