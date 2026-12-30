<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_Checkout {

    public static function init() {
        // Strip address fields if cart contains only virtual / downloadable products
        add_filter('woocommerce_checkout_fields', array(__CLASS__, 'optimize_checkout_fields'));
    }

    public static function optimize_checkout_fields($fields) {
        $options = RSSDD_Settings::get_options();
        if ($options['enable_checkout_optimizer'] !== 'yes') {
            return $fields;
        }

        if (!WC()->cart || WC()->cart->is_empty()) {
            return $fields;
        }

        if (WC()->cart->needs_shipping()) {
            return $fields;
        }

        // Cart is 100% digital/virtual: unrequire or remove physical address lines
        $unset_fields = array(
            'billing_company',
            'billing_address_1',
            'billing_address_2',
            'billing_city',
            'billing_state',
            'billing_postcode'
        );

        foreach ($unset_fields as $field) {
            if (isset($fields['billing'][$field])) {
                $fields['billing'][$field]['required'] = false;
            }
        }

        return $fields;
    }
}
