<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_Ajax {

    public static function init() {
        $actions = array(
            'rssdd_submit_lead_magnet',
            'rssdd_get_download_link'
        );

        foreach ($actions as $action) {
            add_action('wp_ajax_' . $action, array(__CLASS__, str_replace('rssdd_', 'handle_', $action)));
            add_action('wp_ajax_nopriv_' . $action, array(__CLASS__, str_replace('rssdd_', 'handle_', $action)));
        }
    }

    public static function handle_submit_lead_magnet() {
        check_ajax_referer('rssdd_frontend_nonce', 'nonce');

        $ip = RSSDD_Protection::get_client_ip();
        $rate_limit_key = 'rssdd_lead_limit_' . md5($ip);
        $attempts = absint(get_transient($rate_limit_key));
        if ($attempts >= 10) {
            wp_send_json_error(array('message' => __('Too many requests. Please try again in 10 minutes.', 'rs-secure-digital-downloads-for-woocommerce')));
            return;
        }
        set_transient($rate_limit_key, $attempts + 1, 10 * MINUTE_IN_SECONDS);

        $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
        $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';

        if (!$product_id || !is_email($email)) {
            wp_send_json_error(array('message' => __('Please provide a valid name and email address.', 'rs-secure-digital-downloads-for-woocommerce')));
            return;
        }

        $product = wc_get_product($product_id);
        if (!$product || !$product->is_downloadable()) {
            wp_send_json_error(array('message' => __('Invalid digital download product.', 'rs-secure-digital-downloads-for-woocommerce')));
            return;
        }

        // Verify product is permitted as a lead magnet
        $is_lead_magnet = $product->get_meta('_rssdd_is_lead_magnet') === 'yes' || floatval($product->get_price()) === 0.0;
        if (!$is_lead_magnet) {
            wp_send_json_error(array('message' => __('This product is not available as a free lead magnet.', 'rs-secure-digital-downloads-for-woocommerce')));
            return;
        }

        // Split name
        $name_parts = explode(' ', $name, 2);
        $first_name = $name_parts[0];
        $last_name = isset($name_parts[1]) ? $name_parts[1] : '';

        // Create $0 order for lead capture
        try {
            $order = wc_create_order(array('status' => 'completed'));
            if (is_user_logged_in()) {
                $order->set_customer_id(get_current_user_id());
            }
            $order->add_product($product, 1, array('subtotal' => 0, 'total' => 0));
            $order->set_address(array(
                'first_name' => $first_name,
                'last_name'  => $last_name,
                'email'      => $email
            ), 'billing');
            $order->set_payment_method('lead_magnet');
            $order->set_payment_method_title(__('Free Lead Magnet', 'rs-secure-digital-downloads-for-woocommerce'));
            $order->calculate_totals();
            $order->payment_complete();

            // Grant download permissions
            wc_downloadable_product_permissions($order->get_id(), true);

            // Increment lead counter
            update_option('rssdd_leads_count', absint(get_option('rssdd_leads_count', 0)) + 1);

            // Fetch generated download URLs
            $downloads = $order->get_downloadable_items();
            $download_urls = array();

            foreach ($downloads as $download) {
                $token = RSSDD_Protection::generate_secure_token(
                    $download['download_id'],
                    $download['product_id'],
                    $order->get_id()
                );
                $download_urls[] = array(
                    'name' => $download['download_name'],
                    'url'  => add_query_arg('rssdd_token', $token, home_url('/'))
                );
            }

            wp_send_json_success(array(
                'message'   => __('Your download is ready! Click below to download.', 'rs-secure-digital-downloads-for-woocommerce'),
                'downloads' => $download_urls
            ));

        } catch (Exception $e) {
            wp_send_json_error(array('message' => __('Could not process free download.', 'rs-secure-digital-downloads-for-woocommerce')));
        }
    }

    public static function handle_get_download_link() {
        check_ajax_referer('rssdd_frontend_nonce', 'nonce');

        $download_id = isset($_POST['download_id']) ? sanitize_text_field(wp_unslash($_POST['download_id'])) : '';
        $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
        $order_id = isset($_POST['order_id']) ? absint($_POST['order_id']) : 0;

        if (!$download_id || !$product_id || !$order_id) {
            wp_send_json_error(array('message' => __('Invalid parameters.', 'rs-secure-digital-downloads-for-woocommerce')));
            return;
        }

        $token = RSSDD_Protection::generate_secure_token($download_id, $product_id, $order_id);
        $url = add_query_arg('rssdd_token', $token, home_url('/'));

        wp_send_json_success(array('download_url' => $url));
    }
}
