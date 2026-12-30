<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="rssdd-thankyou-card">
    <div class="rssdd-thankyou-header">
        <div class="rssdd-thankyou-icon">🎉</div>
        <div>
            <h3><?php esc_html_e('Your Digital Downloads Are Ready!', 'rs-secure-digital-downloads-for-woocommerce'); ?></h3>
            <p><?php esc_html_e('You can download your purchased files immediately below or access them anytime from your account vault.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
        </div>
    </div>

    <div class="rssdd-thankyou-list">
        <?php foreach ($downloads as $rssdd_download): ?>
            <div class="rssdd-thankyou-item">
                <div class="rssdd-thankyou-info">
                    <strong><?php echo esc_html($rssdd_download['product_name']); ?></strong>
                    <span>📁 <?php echo esc_html($rssdd_download['download_name']); ?></span>
                </div>
                <a href="<?php echo esc_url($rssdd_download['download_url']); ?>" class="button button-primary rssdd-btn-instant-dl" download>
                    ⬇️ <?php esc_html_e('Download Now', 'rs-secure-digital-downloads-for-woocommerce'); ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
