<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_PWYW {

    public static function init() {
        // Render PWYW price input on single product page
        add_action('woocommerce_before_add_to_cart_button', array(__CLASS__, 'render_pwyw_input'));

        // Validate custom price before add to cart
        add_filter('woocommerce_add_to_cart_validation', array(__CLASS__, 'validate_pwyw_price'), 10, 3);

        // Add custom price data to cart item
        add_filter('woocommerce_add_cart_item_data', array(__CLASS__, 'add_pwyw_cart_item_data'), 10, 3);

        // Apply custom price to cart calculation
        add_action('woocommerce_before_calculate_totals', array(__CLASS__, 'apply_pwyw_cart_price'), 10, 1);

        // Record PWYW revenue
        add_action('woocommerce_order_status_completed', array(__CLASS__, 'record_pwyw_order_revenue'));
        add_action('woocommerce_order_status_processing', array(__CLASS__, 'record_pwyw_order_revenue'));
    }

    public static function record_pwyw_order_revenue($order_id) {
        $order = wc_get_order($order_id);
        if (!$order || $order->get_meta('_rssdd_pwyw_recorded') === 'yes') {
            return;
        }

        $total_pwyw = 0;
        foreach ($order->get_items() as $item) {
            $product = $item->get_product();
            if ($product && self::is_pwyw_enabled_for_product($product->get_id())) {
                $total_pwyw += floatval($item->get_total());
            }
        }

        if ($total_pwyw > 0) {
            $current = floatval(get_option('rssdd_pwyw_total_revenue', 0));
            update_option('rssdd_pwyw_total_revenue', $current + $total_pwyw);
            $order->update_meta_data('_rssdd_pwyw_recorded', 'yes');
            $order->save();
        }
    }

    public static function is_pwyw_enabled_for_product($product_id) {
        $product = wc_get_product($product_id);
        if (!$product) {
            return false;
        }

        $options = RSSDD_Settings::get_options();
        if ($options['enable_pwyw'] !== 'yes') {
            return false;
        }

        $meta = $product->get_meta('_rssdd_enable_pwyw');
        return $meta === 'yes';
    }

    public static function render_pwyw_input() {
        global $product;
        if (!$product || !self::is_pwyw_enabled_for_product($product->get_id())) {
            return;
        }

        $options = RSSDD_Settings::get_options();
        $suggested = floatval($product->get_meta('_rssdd_pwyw_suggested') ?: $options['pwyw_suggested_price']);
        $minimum = floatval($product->get_meta('_rssdd_pwyw_minimum') ?: $options['pwyw_minimum_price']);
        
        $presets = !empty($options['pwyw_preset_buttons']) ? array_map('trim', explode(',', $options['pwyw_preset_buttons'])) : array();

        rssdd_get_template('pwyw-product-input.php', array(
            'suggested' => $suggested,
            'minimum'   => $minimum,
            'presets'   => $presets,
            'currency'  => get_woocommerce_currency_symbol()
        ));
    }

    public static function validate_pwyw_price($passed, $product_id, $quantity) {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing
        if (self::is_pwyw_enabled_for_product($product_id) && isset($_POST['rssdd_pwyw_price'])) {
            // phpcs:ignore WordPress.Security.NonceVerification.Missing
            $price = floatval(wp_unslash($_POST['rssdd_pwyw_price']));
            $options = RSSDD_Settings::get_options();
            $min_price = floatval($options['pwyw_minimum_price']);

            if ($price < $min_price) {
                /* translators: %s: minimum price formatted */
                wc_add_notice(sprintf(esc_html__('Minimum price for this product is %s', 'rs-secure-digital-downloads-for-woocommerce'), wc_price($min_price)), 'error');
                return false;
            }
        }
        return $passed;
    }

    public static function add_pwyw_cart_item_data($cart_item_data, $product_id, $variation_id) {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing
        if (self::is_pwyw_enabled_for_product($product_id) && isset($_POST['rssdd_pwyw_price'])) {
            // phpcs:ignore WordPress.Security.NonceVerification.Missing
            $price = max(0, floatval(wp_unslash($_POST['rssdd_pwyw_price'])));
            $cart_item_data['rssdd_pwyw_price'] = $price;
            $cart_item_data['unique_key'] = md5(microtime() . wp_rand());
        }
        return $cart_item_data;
    }

    public static function apply_pwyw_cart_price($cart) {
        if (is_admin() && !defined('DOING_AJAX')) {
            return;
        }

        foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
            if (isset($cart_item['rssdd_pwyw_price'])) {
                $custom_price = floatval($cart_item['rssdd_pwyw_price']);
                $cart_item['data']->set_price($custom_price);
            }
        }
    }
}
