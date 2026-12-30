<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_Core {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Init Core Modules
        RSSDD_Protection::init();
        RSSDD_Vault::init();
        RSSDD_PWYW::init();
        RSSDD_LeadMagnet::init();
        RSSDD_Checkout::init();
        RSSDD_Ajax::init();
        RSSDD_Feedback::init();
        RSSDD_Admin_Product::init();

        // Admin hooks
        if (is_admin()) {
            add_action('admin_menu', array('RSSDD_Settings', 'register_menu'));
            add_action('admin_init', array('RSSDD_Settings', 'init_settings'));
            add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
            add_filter('plugin_action_links_' . plugin_basename(RSSDD_FILE), array($this, 'add_plugin_action_links'));
        }

        // Frontend assets
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
    }

    public function add_plugin_action_links($links) {
        $upgrade_url = add_query_arg(array(
            'utm_source'   => 'free_plugin',
            'utm_medium'   => 'plugin_row',
            'utm_campaign' => 'upgrade',
        ), 'https://wp.therssoftware.com/plugins/downloadvault/');

        $custom_links = array(
            '<a href="' . esc_url(admin_url('admin.php?page=rssdd-settings')) . '">' . esc_html__('Settings', 'rs-secure-digital-downloads-for-woocommerce') . '</a>',
            '<a href="' . esc_url($upgrade_url) . '" target="_blank" rel="noopener noreferrer" style="color:#2563eb;font-weight:600;">⭐ ' . esc_html__('Upgrade to Pro', 'rs-secure-digital-downloads-for-woocommerce') . '</a>',
        );
        return array_merge($custom_links, $links);
    }

    public function enqueue_frontend_assets() {
        if (is_admin() || is_attachment() || is_feed()) {
            return;
        }

        wp_enqueue_style('rssdd-frontend-style', RSSDD_URL . 'assets/css/rssdd-frontend.css', array(), RSSDD_VERSION);
        wp_enqueue_script('rssdd-frontend-js', RSSDD_URL . 'assets/js/rssdd-frontend.js', array(), RSSDD_VERSION, array('strategy' => 'defer', 'in_footer' => true));

        wp_localize_script('rssdd-frontend-js', 'rssdd_params', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('rssdd_frontend_nonce'),
            'i18n'     => array(
                'submitting'     => __('Processing...', 'rs-secure-digital-downloads-for-woocommerce'),
                'copied'         => __('Copied! ✓', 'rs-secure-digital-downloads-for-woocommerce'),
                'download_ready' => __('Download Ready', 'rs-secure-digital-downloads-for-woocommerce'),
                'error_generic'  => __('Something went wrong. Please try again.', 'rs-secure-digital-downloads-for-woocommerce')
            )
        ));
    }

    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'rssdd-settings') !== false || $hook === 'plugins.php') {
            wp_enqueue_style('rssdd-admin-style', RSSDD_URL . 'assets/css/rssdd-admin.css', array(), RSSDD_VERSION);
            wp_enqueue_script('rssdd-admin-js', RSSDD_URL . 'assets/js/rssdd-admin.js', array('jquery'), RSSDD_VERSION, true);

            wp_localize_script('rssdd-admin-js', 'rssdd_admin', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('rssdd_admin_nonce')
            ));
        }
    }
}
