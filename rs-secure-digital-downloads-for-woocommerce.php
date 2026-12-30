<?php
/**
 * Plugin Name: RS Secure Digital Downloads for WooCommerce
 * Plugin URI:  https://wordpress.org/plugins/rs-secure-digital-downloads-for-woocommerce/
 * Description: Secure customer download vault, dynamic forensic PDF watermarking, encrypted expirable link tokens, Pay-What-You-Want pricing, 1-click lead magnets, and digital checkout optimization.
 * Version:     1.0.1
 * Author:      The RS Software
 * Author URI:  https://therssoftware.com/
 * Text Domain: rs-secure-digital-downloads-for-woocommerce
 * Domain Path: /languages
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 5.0
 * WC tested up to: 9.7
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define Plugin Constants
define('RSSDD_VERSION', '1.0.1');
define('RSSDD_FILE', __FILE__);
define('RSSDD_PATH', plugin_dir_path(__FILE__));
define('RSSDD_URL', plugin_dir_url(__FILE__));

// Declare WooCommerce HPOS & Blocks Compatibility
add_action('before_woocommerce_init', function() {
    if (class_exists('\Automattic\WooCommerce\Utilities\FeaturesUtil')) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', RSSDD_FILE, true);
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('cart_checkout_blocks', RSSDD_FILE, true);
    }
});

// PSR-4 Style WordPress Class Autoloader
spl_autoload_register(function($class) {
    if (strpos($class, 'RSSDD_') !== 0) {
        return;
    }

    $file = 'class-' . strtolower(str_replace('_', '-', $class)) . '.php';
    $path = RSSDD_PATH . 'includes/' . $file;

    if (file_exists($path)) {
        require_once $path;
    }
});

// Require global template helper functions
require_once RSSDD_PATH . 'includes/class-rssdd-template-loader.php';

/**
 * Plugin Activation Hook
 */
register_activation_hook(__FILE__, function() {
    RSSDD_Settings::init_defaults();
});

/**
 * Plugin Deactivation Hook
 */
register_deactivation_hook(__FILE__, function() {
    delete_transient('rssdd_active_tokens');
});

/**
 * Initialize Plugin when WooCommerce is loaded
 */
add_action('plugins_loaded', function() {
    if (!class_exists('WooCommerce')) {
        if (is_admin()) {
            add_action('admin_notices', function() {
                if (current_user_can('activate_plugins')) {
                    echo '<div class="notice notice-error"><p>' . esc_html__('RS Secure Digital Downloads requires WooCommerce to be active.', 'rs-secure-digital-downloads-for-woocommerce') . '</p></div>';
                }
            });
        }
        return;
    }

    // Boot Core Instance
    RSSDD_Core::get_instance();
}, 20);
