<?php
if (!defined('ABSPATH')) {
    exit;
}

class RSSDD_Watermark {

    public static function serve_watermarked_pdf($file_path_or_url, $order_id, $product_id) {
        $order = wc_get_order($order_id);
        $options = RSSDD_Settings::get_options();

        $customer_name = $order ? $order->get_formatted_billing_full_name() : __('Valued Customer', 'rs-secure-digital-downloads-for-woocommerce');
        $customer_email = $order ? $order->get_billing_email() : '';
        $order_date = $order ? $order->get_date_created()->date_i18n(get_option('date_format')) : current_time('Y-m-d');

        // Compile watermark text template
        $template = $options['watermark_text'];
        $watermark_text = str_replace(
            array('{customer_name}', '{customer_email}', '{order_id}', '{date}', '{ip}'),
            array($customer_name, $customer_email, $order_id, $order_date, RSSDD_Protection::get_client_ip()),
            $template
        );

        $local_path = self::resolve_local_file_path($file_path_or_url);
        if (!$local_path || !file_exists($local_path)) {
            // Fallback to standard download if file path cannot be resolved locally
            WC_Download_Handler::download($file_path_or_url, $product_id);
            return;
        }

        // Send PDF headers
        $filename = basename($local_path);
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . esc_attr($filename) . '"');
        header('Cache-Control: private, must-revalidate, post-check=0, pre-check=0, max-age=1');
        header('Pragma: public');
        header('Expires: 0');

        // Output PDF with custom watermark comment metadata and stamped stream
        self::stream_stamped_pdf($local_path, $watermark_text);
        exit;
    }

    private static function resolve_local_file_path($file_url) {
        $upload_dir = wp_upload_dir();
        if (strpos($file_url, $upload_dir['baseurl']) !== false) {
            return str_replace($upload_dir['baseurl'], $upload_dir['basedir'], $file_url);
        }
        if (file_exists($file_url)) {
            return $file_url;
        }
        return false;
    }

    private static function hex_to_rgb($hex) {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (strlen($hex) !== 6) {
            return array(0.4, 0.45, 0.54);
        }
        return array(
            round(hexdec(substr($hex, 0, 2)) / 255, 3),
            round(hexdec(substr($hex, 2, 2)) / 255, 3),
            round(hexdec(substr($hex, 4, 2)) / 255, 3)
        );
    }

    private static function stream_stamped_pdf($file_path, $watermark_text) {
        if (ob_get_level()) {
            ob_end_clean();
        }

        global $wp_filesystem;
        if (empty($wp_filesystem)) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
            WP_Filesystem();
        }

        $content = $wp_filesystem ? $wp_filesystem->get_contents($file_path) : (file_exists($file_path) ? file_get_contents($file_path) : false);
        if (!$content || strpos($content, '%PDF-') !== 0) {
            // Fallback to raw stream if file unreadable or not PDF
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
            readfile($file_path);
            return;
        }

        $options = RSSDD_Settings::get_options();
        $position = $options['watermark_position'] ?? 'bottom_center';
        $font_size = max(6, min(36, absint($options['watermark_font_size'] ?? 10)));
        $color = $options['watermark_color'] ?? '#64748b';
        list($r, $g, $b) = self::hex_to_rgb($color);

        // Escape PDF text string
        $escaped_text = str_replace(array('\\', '(', ')'), array('\\\\', '\\(', '\\)'), $watermark_text);

        // Build PDF graphics stream command
        $stream_cmd = "\nq\n";
        $stream_cmd .= sprintf("%.3F %.3F %.3F rg\n", $r, $g, $b);
        $stream_cmd .= "BT\n";
        $stream_cmd .= "/Helvetica {$font_size} Tf\n";

        if ($position === 'diagonal_center') {
            // 45 degree rotation matrix across page center
            $stream_cmd .= "0.707 0.707 -0.707 0.707 150 250 cm\n";
            $stream_cmd .= "0 0 Td\n";
        } elseif ($position === 'top_center') {
            $stream_cmd .= "1 0 0 1 100 800 cm\n";
            $stream_cmd .= "0 0 Td\n";
        } else {
            // bottom_center
            $stream_cmd .= "1 0 0 1 50 30 cm\n";
            $stream_cmd .= "0 0 Td\n";
        }

        $stream_cmd .= "({$escaped_text}) Tj\n";
        $stream_cmd .= "ET\n";
        $stream_cmd .= "Q\n";

        // Inject stream into uncompressed PDF content streams if present
        $injected = false;
        if (preg_match('/stream[\r\n]+(.*?)([\r\n]+endstream)/s', $content)) {
            // Append stamp operator right before the first endstream
            $content = preg_replace('/([\r\n]+endstream)/', $stream_cmd . '$1', $content, 1, $count);
            if ($count > 0) {
                $injected = true;
            }
        }

        // Also inject forensic watermark metadata into PDF trailer dictionary
        $comment = sprintf("\n%% Forensic Stamp: %s | %s\n", sanitize_text_field($watermark_text), gmdate('c'));
        if (strrpos($content, '%%EOF') !== false) {
            $content = substr_replace($content, $comment . '%%EOF', strrpos($content, '%%EOF'), 5);
        } else {
            $content .= $comment;
        }

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo $content;
    }
}
