<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="rssdd-card">
    <h3>🛡️ <?php esc_html_e('Dynamic Forensic PDF Watermarking & Stamping', 'rs-secure-digital-downloads-for-woocommerce'); ?></h3>
    <p class="description"><?php esc_html_e('Automatically injects customer-specific identification (Name, Email, Order #, IP, and Date) into PDF files upon download to prevent illegal file sharing.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>

    <div class="rssdd-watermark-split-grid">
        <div class="rssdd-watermark-form-col">
            <table class="form-table">
                <tr>
                    <th scope="row"><?php esc_html_e('Enable PDF Watermarking', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
                    <td>
                        <label class="rssdd-switch">
                            <input type="checkbox" name="enable_pdf_watermark" value="1" <?php checked($opts['enable_pdf_watermark'], 'yes'); ?>>
                            <span class="rssdd-slider"></span>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="watermark_text"><?php esc_html_e('Watermark Text Template', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
                    <td>
                        <input type="text" name="watermark_text" id="watermark_text" value="<?php echo esc_attr($opts['watermark_text']); ?>" class="large-text" />
                        <p class="description"><?php esc_html_e('Available tags: {customer_name}, {customer_email}, {order_id}, {date}, {ip}', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="watermark_position"><?php esc_html_e('Watermark Placement', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
                    <td>
                        <select name="watermark_position" id="watermark_position">
                            <option value="bottom_center" <?php selected($opts['watermark_position'], 'bottom_center'); ?>><?php esc_html_e('Bottom Footer (Clean & Subtle)', 'rs-secure-digital-downloads-for-woocommerce'); ?></option>
                            <option value="diagonal_center" <?php selected($opts['watermark_position'], 'diagonal_center'); ?>><?php esc_html_e('Diagonal Across Center (High Security)', 'rs-secure-digital-downloads-for-woocommerce'); ?></option>
                            <option value="top_center" <?php selected($opts['watermark_position'], 'top_center'); ?>><?php esc_html_e('Top Header Banner', 'rs-secure-digital-downloads-for-woocommerce'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="watermark_font_size"><?php esc_html_e('Font Size (pt)', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
                    <td>
                        <input type="number" name="watermark_font_size" id="watermark_font_size" value="<?php echo esc_attr($opts['watermark_font_size']); ?>" min="6" max="36" /> pt
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="watermark_opacity"><?php esc_html_e('Opacity (%)', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
                    <td>
                        <input type="number" name="watermark_opacity" id="watermark_opacity" value="<?php echo esc_attr($opts['watermark_opacity']); ?>" min="5" max="100" /> %
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="watermark_color"><?php esc_html_e('Watermark Color', 'rs-secure-digital-downloads-for-woocommerce'); ?></label></th>
                    <td>
                        <input type="color" name="watermark_color" id="watermark_color" value="<?php echo esc_attr($opts['watermark_color']); ?>" />
                    </td>
                </tr>
            </table>
        </div>

        <!-- Live Visual PDF Canvas Preview -->
        <div class="rssdd-watermark-preview-col">
            <div class="rssdd-preview-box-card">
                <div class="rssdd-preview-header">
                    <span>📄 <?php esc_html_e('Live PDF Watermark Preview', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
                </div>
                <div class="rssdd-mock-pdf-page" id="rssdd-pdf-canvas">
                    <div class="rssdd-mock-doc-lines">
                        <div class="mock-line-title"></div>
                        <div class="mock-line"></div>
                        <div class="mock-line"></div>
                        <div class="mock-line short"></div>
                        <div class="mock-line"></div>
                        <div class="mock-line"></div>
                    </div>
                    <!-- Dynamic Live Watermark Stamp -->
                    <div id="rssdd-live-watermark-stamp" class="rssdd-live-watermark-stamp position-<?php echo esc_attr($opts['watermark_position']); ?>">
                        <?php
                        $rssdd_sample_text = str_replace(
                            array('{customer_name}', '{customer_email}', '{order_id}', '{date}', '{ip}'),
                            array('Sarah Connor', 'sarah@example.com', '94021', gmdate('Y-m-d'), '192.168.1.1'),
                            $opts['watermark_text']
                        );
                        echo esc_html($rssdd_sample_text);
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
