<?php
if (!defined('ABSPATH')) {
    exit;
}

$logs       = RSSDD_Protection::get_download_logs();
$logs_count = count($logs);
?>

<div class="rssdd-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
        <div>
            <h3 style="margin: 0 0 6px 0;"><?php esc_html_e('Customer Download Audit Logs', 'rs-secure-digital-downloads-for-woocommerce'); ?></h3>
            <p class="description" style="margin: 0;">
                <?php esc_html_e('Complete audit trail of all customer digital download events, timestamps, customer identity, file names, and IP addresses.', 'rs-secure-digital-downloads-for-woocommerce'); ?>
            </p>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <span class="rssdd-badge-hpos" style="background: #334155; font-size: 12px; padding: 6px 12px;">
                <?php
                /* translators: %d: number of log entries */
                printf(esc_html__('%d Logged Events', 'rs-secure-digital-downloads-for-woocommerce'), absint($logs_count));
                ?>
            </span>
            <?php if ($logs_count > 0) : ?>
                <form method="post" action="" style="display: inline-block; margin: 0;">
                    <?php wp_nonce_field('rssdd_clear_logs_nonce'); ?>
                    <button type="submit" name="rssdd_clear_logs" class="button button-secondary" onclick="return confirm('<?php echo esc_js(__('Are you sure you want to clear all download logs? This action cannot be undone.', 'rs-secure-digital-downloads-for-woocommerce')); ?>');">
                        🗑️ <?php esc_html_e('Clear Logs', 'rs-secure-digital-downloads-for-woocommerce'); ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($logs)) : ?>
        <div style="text-align: center; padding: 48px 24px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px;">
            <div style="font-size: 40px; margin-bottom: 12px;">📊</div>
            <h4 style="margin: 0 0 8px 0; font-size: 16px; color: #1e293b;"><?php esc_html_e('No Download Activity Recorded Yet', 'rs-secure-digital-downloads-for-woocommerce'); ?></h4>
            <p style="margin: 0 auto; max-width: 520px; color: #64748b; font-size: 13px; line-height: 1.5;">
                <?php esc_html_e('When customers access their digital files through tokenized links or the account vault, complete forensic audit entries (customer, timestamp, file name, order ID, and IP address) will appear here automatically.', 'rs-secure-digital-downloads-for-woocommerce'); ?>
            </p>
        </div>
    <?php else : ?>
        <table class="wp-list-table widefat fixed striped" style="border-radius: 6px; overflow: hidden; margin-top: 10px;">
            <thead>
                <tr>
                    <th scope="col" style="width: 17%;"><?php esc_html_e('Timestamp', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
                    <th scope="col" style="width: 20%;"><?php esc_html_e('Customer', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
                    <th scope="col" style="width: 10%;"><?php esc_html_e('Order', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
                    <th scope="col" style="width: 20%;"><?php esc_html_e('Product', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
                    <th scope="col" style="width: 15%;"><?php esc_html_e('File Name', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
                    <th scope="col" style="width: 18%;"><?php esc_html_e('IP Address', 'rs-secure-digital-downloads-for-woocommerce'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log) : ?>
                    <tr>
                        <td>
                            <strong><?php echo esc_html($log['timestamp']); ?></strong>
                        </td>
                        <td>
                            <strong><?php echo esc_html($log['customer_name']); ?></strong>
                            <?php if (!empty($log['customer_email'])) : ?>
                                <br><small style="color: #64748b;"><?php echo esc_html($log['customer_email']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($log['order_id'])) : ?>
                                <a href="<?php echo esc_url(admin_url('post.php?post=' . absint($log['order_id']) . '&action=edit')); ?>" target="_blank">
                                    #<?php echo esc_html($log['order_id']); ?>
                                </a>
                            <?php else : ?>
                                <span style="color: #94a3b8;">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($log['product_id'])) : ?>
                                <a href="<?php echo esc_url(admin_url('post.php?post=' . absint($log['product_id']) . '&action=edit')); ?>" target="_blank">
                                    <?php echo esc_html($log['product_name']); ?>
                                </a>
                            <?php else : ?>
                                <?php echo esc_html($log['product_name']); ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <code style="font-size: 11px; word-break: break-all;"><?php echo esc_html($log['file_name']); ?></code>
                        </td>
                        <td>
                            <code style="font-size: 12px; background: #e2e8f0; padding: 2px 6px; border-radius: 4px;"><?php echo esc_html($log['ip_address']); ?></code>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
