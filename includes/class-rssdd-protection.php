<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_Protection {

    public static function init() {
        // Intercept download requests with anti-hotlink tokens
        add_action('init', array(__CLASS__, 'handle_secure_download_request'));

        // Filter download URL in WooCommerce
        add_filter('woocommerce_customer_get_downloadable_products', array(__CLASS__, 'mask_customer_download_urls'));
    }

    public static function generate_secure_token($download_id, $product_id, $order_id, $user_id = 0) {
        $options = RSSDD_Settings::get_options();
        $expiry_hours = $options['link_expiry_hours'];
        $expires = time() + ($expiry_hours * 3600);

        $payload = array(
            'd'   => $download_id,
            'p'   => $product_id,
            'o'   => $order_id,
            'u'   => $user_id ?: get_current_user_id(),
            'exp' => $expires,
            'ip'  => self::get_client_ip()
        );

        $token_str = base64_encode(wp_json_encode($payload));
        $signature = hash_hmac('sha256', $token_str, wp_salt('auth'));

        return urlencode($token_str . '.' . $signature);
    }

    public static function validate_secure_token($raw_token) {
        $raw_token = urldecode($raw_token);
        $parts = explode('.', $raw_token);
        if (count($parts) !== 2) {
            return false;
        }

        list($token_str, $signature) = $parts;
        $expected_sig = hash_hmac('sha256', $token_str, wp_salt('auth'));

        if (!hash_equals($expected_sig, $signature)) {
            return false;
        }

        $payload = json_decode(base64_decode($token_str), true);
        if (!is_array($payload) || empty($payload['exp']) || time() > $payload['exp']) {
            return false;
        }

        $options = RSSDD_Settings::get_options();
        if ($options['ip_restriction'] === 'yes') {
            $client_ip = self::get_client_ip();
            if (!empty($payload['ip']) && $payload['ip'] !== $client_ip) {
                return false;
            }
        }

        return $payload;
    }

    public static function handle_secure_download_request() {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if (!isset($_GET['rssdd_token'])) {
            return;
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $payload = self::validate_secure_token(sanitize_text_field(wp_unslash($_GET['rssdd_token'])));
        if (!$payload) {
            wp_die(
                esc_html__('This download link has expired or is invalid. Please access your downloads from your Account Vault.', 'rs-secure-digital-downloads-for-woocommerce'),
                esc_html__('Download Link Expired', 'rs-secure-digital-downloads-for-woocommerce'),
                array('response' => 403)
            );
        }

        $order_id = absint($payload['o']);
        $product_id = absint($payload['p']);
        $download_id = sanitize_text_field($payload['d']);

        $product = wc_get_product($product_id);
        if (!$product || !$product->is_downloadable()) {
            wp_die(esc_html__('Invalid product download.', 'rs-secure-digital-downloads-for-woocommerce'), '', array('response' => 404));
        }

        $files = $product->get_downloads();
        if (!isset($files[$download_id])) {
            wp_die(esc_html__('File not found.', 'rs-secure-digital-downloads-for-woocommerce'), '', array('response' => 404));
        }

        $file_data = $files[$download_id];
        $file_url = $file_data->get_file();

        // Track download event
        self::log_download_event($product_id, $download_id, $order_id, $payload['u'] ?? 0);

        // Check if PDF Watermarking is enabled
        $options = RSSDD_Settings::get_options();
        if ($options['enable_pdf_watermark'] === 'yes' && strtolower(pathinfo(wp_parse_url($file_url, PHP_URL_PATH), PATHINFO_EXTENSION)) === 'pdf') {
            RSSDD_Watermark::serve_watermarked_pdf($file_url, $order_id, $product_id);
            exit;
        }

        // Standard secure file delivery
        WC_Download_Handler::download($file_url, $product_id);
        exit;
    }

    public static function log_download_event($product_id, $download_id, $order_id, $user_id) {
        $stats = get_option('rssdd_stats', array());
        $today = gmdate('Y-m-d');
        if (!isset($stats[$today])) {
            $stats[$today] = array(
                'total_downloads' => 0,
                'products'        => array()
            );
        }
        $stats[$today]['total_downloads']++;
        if (!isset($stats[$today]['products'][$product_id])) {
            $stats[$today]['products'][$product_id] = 0;
        }
        $stats[$today]['products'][$product_id]++;

        // Keep 90 days max
        $cutoff = gmdate('Y-m-d', strtotime('-90 days'));
        foreach ($stats as $day => $v) {
            if ($day < $cutoff) {
                unset($stats[$day]);
            }
        }

        update_option('rssdd_stats', $stats, false);

        // Detailed download history logging (customer, timestamp, file name, IP)
        $product   = wc_get_product($product_id);
        $file_name = '';
        if ($product && $product->is_downloadable()) {
            $downloads = $product->get_downloads();
            if (isset($downloads[$download_id])) {
                $file_name = $downloads[$download_id]->get_name();
            }
        }

        $customer_name  = '';
        $customer_email = '';
        if ($order_id) {
            $order = wc_get_order($order_id);
            if ($order) {
                $customer_name  = trim($order->get_formatted_billing_full_name());
                $customer_email = sanitize_email($order->get_billing_email());
            }
        }

        if (empty($customer_email) && $user_id) {
            $user = get_userdata($user_id);
            if ($user) {
                $customer_name  = !empty($customer_name) ? $customer_name : $user->display_name;
                $customer_email = $user->user_email;
            }
        }

        if (empty($customer_name)) {
            $customer_name = __('Guest / Direct', 'rs-secure-digital-downloads-for-woocommerce');
        }

        $logs = get_option('rssdd_download_logs', array());
        if (!is_array($logs)) {
            $logs = array();
        }

        $logs[] = array(
            'id'             => wp_generate_uuid4(),
            'timestamp'      => current_time('mysql'),
            'customer_name'  => sanitize_text_field($customer_name),
            'customer_email' => sanitize_email($customer_email),
            'order_id'       => absint($order_id),
            'product_id'     => absint($product_id),
            'product_name'   => $product ? sanitize_text_field($product->get_name()) : __('Unknown Product', 'rs-secure-digital-downloads-for-woocommerce'),
            'file_name'      => !empty($file_name) ? sanitize_text_field($file_name) : __('Digital File', 'rs-secure-digital-downloads-for-woocommerce'),
            'ip_address'     => self::get_client_ip(),
        );

        // Keep latest 250 log entries to maintain fast performance.
        if (count($logs) > 250) {
            $logs = array_slice($logs, -250);
        }

        update_option('rssdd_download_logs', $logs, false);
    }

    /**
     * Get stored customer download audit logs.
     *
     * @return array Array of download log entries in reverse chronological order.
     */
    public static function get_download_logs() {
        $logs = get_option('rssdd_download_logs', array());
        return is_array($logs) ? array_reverse($logs) : array();
    }

    /**
     * Clear all stored download audit logs.
     *
     * @return void
     */
    public static function clear_download_logs() {
        delete_option('rssdd_download_logs');
    }

    public static function get_download_summary($days = 30) {
        $stats = get_option('rssdd_stats', array());
        $cutoff = gmdate('Y-m-d', strtotime('-' . absint($days) . ' days'));
        $total = 0;
        $by_product = array();

        foreach ($stats as $day => $data) {
            if ($day < $cutoff) {
                continue;
            }
            $total += absint($data['total_downloads'] ?? 0);
            if (!empty($data['products']) && is_array($data['products'])) {
                foreach ($data['products'] as $pid => $count) {
                    $by_product[$pid] = ($by_product[$pid] ?? 0) + $count;
                }
            }
        }

        return array(
            'total_downloads' => $total,
            'top_products'    => $by_product
        );
    }

    public static function mask_customer_download_urls($downloads) {
        $options = RSSDD_Settings::get_options();
        if ($options['enable_secure_masking'] !== 'yes') {
            return $downloads;
        }

        foreach ($downloads as $key => $download) {
            $token = self::generate_secure_token(
                $download['download_id'],
                $download['product_id'],
                $download['order_id']
            );
            $downloads[$key]['download_url'] = add_query_arg('rssdd_token', $token, home_url('/'));
        }

        return $downloads;
    }

    public static function get_client_ip() {
        if (empty($_SERVER['REMOTE_ADDR'])) {
            return '127.0.0.1';
        }
        $ip = sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR']));
        return rest_is_ip_address($ip) ? $ip : '127.0.0.1';
    }
}
