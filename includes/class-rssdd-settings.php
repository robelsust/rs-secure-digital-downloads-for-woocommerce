<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_Settings {

    private static $option_key = 'rssdd_options';

    public static function get_defaults() {
        return array(
            // General & Vault
            'enable_modern_vault'       => 'yes',
            'vault_layout'              => 'grid', // 'grid' or 'list'
            'vault_items_per_page'      => 12,
            'show_file_sizes'           => 'yes',
            'show_download_counter'     => 'yes',
            'show_expiry_date'          => 'yes',
            'enable_thankyou_downloads' => 'yes',
            'enable_checkout_optimizer' => 'yes', // Strips address for 100% digital carts

            // Link Protection
            'enable_secure_masking'     => 'yes',
            'link_expiry_hours'         => 24,
            'ip_restriction'            => 'no',
            'max_downloads_per_ip'      => 10,

            // PDF Watermark
            'enable_pdf_watermark'      => 'no',
            'watermark_text'            => 'Licensed to: {customer_name} ({customer_email}) | Order #{order_id}',
            'watermark_position'        => 'bottom_center', // 'bottom_center', 'diagonal_center', 'top_center'
            'watermark_font_size'       => 10,
            'watermark_opacity'         => 45,
            'watermark_color'           => '#64748b',

            // Pay-What-You-Want
            'enable_pwyw'               => 'yes',
            'pwyw_suggested_price'      => 10.00,
            'pwyw_minimum_price'        => 0.00,
            'pwyw_preset_buttons'       => '5, 10, 25, 50',

            // Lead Magnet
            'enable_lead_magnets'       => 'yes',
            'lead_magnet_button_text'   => 'Download Free Guide',
            'lead_magnet_heading'       => 'Get Your Free Download',
            'lead_magnet_subheading'    => 'Enter your name and email to get instant access.',
        );
    }

    public static function init_defaults() {
        if (false === get_option(self::$option_key)) {
            update_option(self::$option_key, self::get_defaults());
        }
    }

    public static function get_options() {
        $defaults = self::get_defaults();
        $stored = get_option(self::$option_key, array());
        $options = wp_parse_args($stored, $defaults);

        $options['link_expiry_hours'] = max(1, min(720, absint($options['link_expiry_hours'])));
        $options['watermark_font_size'] = max(6, min(36, absint($options['watermark_font_size'])));
        $options['watermark_opacity'] = max(5, min(100, absint($options['watermark_opacity'])));
        $options['pwyw_minimum_price'] = max(0, floatval($options['pwyw_minimum_price']));
        $options['pwyw_suggested_price'] = max($options['pwyw_minimum_price'], floatval($options['pwyw_suggested_price']));

        return apply_filters('rssdd_settings_options', $options);
    }

    public static function get_option($key, $default = '') {
        $options = self::get_options();
        return isset($options[$key]) ? $options[$key] : $default;
    }

    public static function register_menu() {
        add_submenu_page(
            'woocommerce',
            __('RS Secure Downloads', 'rs-secure-digital-downloads-for-woocommerce'),
            __('Secure Downloads', 'rs-secure-digital-downloads-for-woocommerce'),
            'manage_woocommerce',
            'rssdd-settings',
            array(__CLASS__, 'render_settings_page')
        );
    }

    public static function init_settings() {
        register_setting('rssdd_settings_group', self::$option_key, array(
            'type'              => 'array',
            'sanitize_callback' => array(__CLASS__, 'sanitize_options'),
        ));
    }

    public static function sanitize_options($input) {
        if (!is_array($input)) {
            return self::get_defaults();
        }

        $defaults = self::get_defaults();
        $current  = get_option(self::$option_key, $defaults);
        if (!is_array($current)) {
            $current = $defaults;
        }

        $active_tab = isset($input['rssdd_tab']) ? sanitize_key($input['rssdd_tab']) : '';
        $sanitized  = wp_parse_args($current, $defaults);

        // General & Security settings
        if ($active_tab === 'general' || empty($active_tab)) {
            if ($active_tab === 'general' || isset($input['enable_secure_masking'])) {
                $sanitized['enable_secure_masking'] = (!empty($input['enable_secure_masking']) && in_array($input['enable_secure_masking'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['link_expiry_hours'])) {
                $sanitized['link_expiry_hours'] = max(1, min(720, absint($input['link_expiry_hours'])));
            }
            if ($active_tab === 'general' || isset($input['ip_restriction'])) {
                $sanitized['ip_restriction'] = (!empty($input['ip_restriction']) && in_array($input['ip_restriction'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['max_downloads_per_ip'])) {
                $sanitized['max_downloads_per_ip'] = max(1, min(100, absint($input['max_downloads_per_ip'])));
            }
            if ($active_tab === 'general' || isset($input['enable_checkout_optimizer'])) {
                $sanitized['enable_checkout_optimizer'] = (!empty($input['enable_checkout_optimizer']) && in_array($input['enable_checkout_optimizer'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
        }

        // Vault & My Account settings
        if ($active_tab === 'vault' || empty($active_tab)) {
            if ($active_tab === 'vault' || isset($input['enable_modern_vault'])) {
                $sanitized['enable_modern_vault'] = (!empty($input['enable_modern_vault']) && in_array($input['enable_modern_vault'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['vault_layout'])) {
                $raw_layout = sanitize_key($input['vault_layout']);
                $sanitized['vault_layout'] = in_array($raw_layout, array('grid', 'list'), true) ? $raw_layout : 'grid';
            }
            if (isset($input['vault_items_per_page'])) {
                $sanitized['vault_items_per_page'] = max(1, min(100, absint($input['vault_items_per_page'])));
            }
            if ($active_tab === 'vault' || isset($input['show_file_sizes'])) {
                $sanitized['show_file_sizes'] = (!empty($input['show_file_sizes']) && in_array($input['show_file_sizes'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($active_tab === 'vault' || isset($input['show_download_counter'])) {
                $sanitized['show_download_counter'] = (!empty($input['show_download_counter']) && in_array($input['show_download_counter'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($active_tab === 'vault' || isset($input['show_expiry_date'])) {
                $sanitized['show_expiry_date'] = (!empty($input['show_expiry_date']) && in_array($input['show_expiry_date'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if ($active_tab === 'vault' || isset($input['enable_thankyou_downloads'])) {
                $sanitized['enable_thankyou_downloads'] = (!empty($input['enable_thankyou_downloads']) && in_array($input['enable_thankyou_downloads'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
        }

        // PDF Watermark settings
        if ($active_tab === 'watermark' || empty($active_tab)) {
            if ($active_tab === 'watermark' || isset($input['enable_pdf_watermark'])) {
                $sanitized['enable_pdf_watermark'] = (!empty($input['enable_pdf_watermark']) && in_array($input['enable_pdf_watermark'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['watermark_text'])) {
                $sanitized['watermark_text'] = sanitize_text_field($input['watermark_text']);
            }
            if (isset($input['watermark_position'])) {
                $raw_pos = sanitize_key($input['watermark_position']);
                $sanitized['watermark_position'] = in_array($raw_pos, array('bottom_center', 'diagonal_center', 'top_center'), true) ? $raw_pos : 'bottom_center';
            }
            if (isset($input['watermark_font_size'])) {
                $sanitized['watermark_font_size'] = max(6, min(36, absint($input['watermark_font_size'])));
            }
            if (isset($input['watermark_opacity'])) {
                $sanitized['watermark_opacity'] = max(5, min(100, absint($input['watermark_opacity'])));
            }
            if (isset($input['watermark_color'])) {
                $color = sanitize_hex_color($input['watermark_color']);
                $sanitized['watermark_color'] = $color ? $color : '#64748b';
            }
        }

        // Pay-What-You-Want settings
        if ($active_tab === 'pwyw' || empty($active_tab)) {
            if ($active_tab === 'pwyw' || isset($input['enable_pwyw'])) {
                $sanitized['enable_pwyw'] = (!empty($input['enable_pwyw']) && in_array($input['enable_pwyw'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['pwyw_minimum_price'])) {
                $sanitized['pwyw_minimum_price'] = max(0, round(floatval($input['pwyw_minimum_price']), 2));
            }
            if (isset($input['pwyw_suggested_price'])) {
                $suggested = max(0, round(floatval($input['pwyw_suggested_price']), 2));
                $sanitized['pwyw_suggested_price'] = max($sanitized['pwyw_minimum_price'], $suggested);
            }
            if (isset($input['pwyw_preset_buttons'])) {
                $sanitized['pwyw_preset_buttons'] = sanitize_text_field($input['pwyw_preset_buttons']);
            }
        }

        // Lead Magnet settings
        if ($active_tab === 'leadmagnet' || empty($active_tab)) {
            if ($active_tab === 'leadmagnet' || isset($input['enable_lead_magnets'])) {
                $sanitized['enable_lead_magnets'] = (!empty($input['enable_lead_magnets']) && in_array($input['enable_lead_magnets'], array('yes', '1', 1, true), true)) ? 'yes' : 'no';
            }
            if (isset($input['lead_magnet_button_text'])) {
                $sanitized['lead_magnet_button_text'] = sanitize_text_field($input['lead_magnet_button_text']);
            }
            if (isset($input['lead_magnet_heading'])) {
                $sanitized['lead_magnet_heading'] = sanitize_text_field($input['lead_magnet_heading']);
            }
            if (isset($input['lead_magnet_subheading'])) {
                $sanitized['lead_magnet_subheading'] = sanitize_text_field($input['lead_magnet_subheading']);
            }
        }

        return $sanitized;
    }

    public static function render_settings_page() {
        if (isset($_POST['rssdd_save_settings']) && check_admin_referer('rssdd_save_options_nonce')) {
            $sanitized = self::sanitize_options(wp_unslash($_POST));
            update_option(self::$option_key, $sanitized);

            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Settings saved successfully!', 'rs-secure-digital-downloads-for-woocommerce') . '</p></div>';
        }

        $opts = self::get_options();
        $allowed_tabs = array('general', 'vault', 'watermark', 'pwyw', 'leadmagnet', 'logs');
        $raw_tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'general';
        $active_tab = in_array($raw_tab, $allowed_tabs, true) ? $raw_tab : 'general';

        if ($active_tab === 'logs' && isset($_POST['rssdd_clear_logs']) && check_admin_referer('rssdd_clear_logs_nonce')) {
            RSSDD_Protection::clear_download_logs();
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Download audit logs cleared successfully!', 'rs-secure-digital-downloads-for-woocommerce') . '</p></div>';
        }
        ?>
        <div class="wrap rssdd-settings-wrap">
            <?php include RSSDD_PATH . 'includes/admin/views/header.php'; ?>

            <?php if ($active_tab === 'logs') : ?>
                <?php include RSSDD_PATH . 'includes/admin/views/tab-logs.php'; ?>
            <?php else : ?>
                <form method="post" action="">
                    <?php wp_nonce_field('rssdd_save_options_nonce'); ?>
                    <input type="hidden" name="rssdd_tab" value="<?php echo esc_attr($active_tab); ?>" />

                    <?php
                    $tab_file = RSSDD_PATH . 'includes/admin/views/tab-' . $active_tab . '.php';
                    if (file_exists($tab_file)) {
                        include $tab_file;
                    } else {
                        include RSSDD_PATH . 'includes/admin/views/tab-general.php';
                    }
                    ?>

                    <p class="submit">
                        <button type="submit" name="rssdd_save_settings" class="button button-primary button-large">
                            💾 <?php esc_html_e('Save Changes', 'rs-secure-digital-downloads-for-woocommerce'); ?>
                        </button>
                    </p>
                </form>
            <?php endif; ?>
        </div>
        <?php
    }
}
