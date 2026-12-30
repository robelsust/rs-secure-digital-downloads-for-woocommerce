<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_Vault {

    public static function init() {
        // Override WooCommerce my-account/downloads.php template
        add_filter('wc_get_template', array(__CLASS__, 'override_account_downloads_template'), 20, 2);

        // Add Instant Download Card to Order Received / Thank You page
        add_action('woocommerce_thankyou', array(__CLASS__, 'render_thankyou_downloads'), 5);

        // Add Shortcode [rssdd_library] for custom pages
        add_shortcode('rssdd_library', array(__CLASS__, 'render_vault_shortcode'));
    }

    public static function override_account_downloads_template($located, $template_name) {
        if ($template_name === 'myaccount/downloads.php') {
            $options = RSSDD_Settings::get_options();
            if ($options['enable_modern_vault'] === 'yes') {
                $custom = RSSDD_Template_Loader::locate_template('account-downloads-vault.php');
                if ($custom) {
                    return $custom;
                }
            }
        }
        return $located;
    }

    public static function render_thankyou_downloads($order_id) {
        $options = RSSDD_Settings::get_options();
        if ($options['enable_thankyou_downloads'] !== 'yes') {
            return;
        }

        $order = wc_get_order($order_id);
        if (!$order) {
            return;
        }

        $downloads = $order->get_downloadable_items();
        if (empty($downloads)) {
            return;
        }

        rssdd_get_template('thank-you-downloads.php', array(
            'order'     => $order,
            'downloads' => $downloads
        ));
    }

    public static function render_vault_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<div class="rssdd-login-notice"><p>' . esc_html__('Please log in to access your digital downloads.', 'rs-secure-digital-downloads-for-woocommerce') . ' <a href="' . esc_url(wc_get_page_permalink('myaccount')) . '" class="button">' . esc_html__('Login', 'rs-secure-digital-downloads-for-woocommerce') . '</a></p></div>';
        }

        $customer_id = get_current_user_id();
        $downloads = wc_get_customer_available_downloads($customer_id);

        ob_start();
        rssdd_get_template('account-downloads-vault.php', array(
            'downloads' => $downloads,
            'has_downloads' => !empty($downloads)
        ));
        return ob_get_clean();
    }
}
