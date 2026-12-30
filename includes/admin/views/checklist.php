<?php
if (!defined('ABSPATH')) {
    exit;
}

$rssdd_is_dismissed = get_user_meta(get_current_user_id(), 'rssdd_checklist_dismissed', true);
if ($rssdd_is_dismissed === 'yes') {
    return;
}

$rssdd_step1_done = ($opts['enable_modern_vault'] ?? 'yes') === 'yes';
$rssdd_step2_done = ($opts['enable_secure_masking'] ?? 'yes') === 'yes';
$rssdd_step3_done = ($opts['enable_pwyw'] ?? 'yes') === 'yes';

$rssdd_completed_count = ($rssdd_step1_done ? 1 : 0) + ($rssdd_step2_done ? 1 : 0) + ($rssdd_step3_done ? 1 : 0);
$rssdd_progress_pct    = intval(($rssdd_completed_count / 3) * 100);
?>
<div class="rssdd-checklist-card" id="rssdd-checklist-box">
    <div class="rssdd-checklist-header">
        <div>
            <h3>🚀 <?php esc_html_e('Quick-Start Digital Store Setup', 'rs-secure-digital-downloads-for-woocommerce'); ?></h3>
            <p><?php esc_html_e('Complete these 3 key steps to protect your assets and boost digital download conversions.', 'rs-secure-digital-downloads-for-woocommerce'); ?></p>
        </div>
        <div class="rssdd-checklist-actions">
            <div class="rssdd-progress-pill">
                <span><?php echo esc_html($rssdd_completed_count); ?> / 3 <?php esc_html_e('Completed', 'rs-secure-digital-downloads-for-woocommerce'); ?> (<?php echo esc_html($rssdd_progress_pct); ?>%)</span>
                <div class="rssdd-progress-mini-bar">
                    <div class="rssdd-progress-mini-fill" style="width: <?php echo esc_attr($rssdd_progress_pct); ?>%;"></div>
                </div>
            </div>
            <button type="button" class="button button-link rssdd-checklist-dismiss-btn" id="rssdd-dismiss-checklist" title="<?php esc_attr_e('Dismiss Checklist', 'rs-secure-digital-downloads-for-woocommerce'); ?>">&times;</button>
        </div>
    </div>

    <div class="rssdd-checklist-steps">
        <div class="rssdd-step-item <?php echo $rssdd_step1_done ? 'is-completed' : ''; ?>">
            <div class="rssdd-step-checkbox"><?php echo $rssdd_step1_done ? '✓' : '1'; ?></div>
            <div class="rssdd-step-info">
                <strong><?php esc_html_e('1. Modern Download Vault Active', 'rs-secure-digital-downloads-for-woocommerce'); ?></strong>
                <span><?php esc_html_e('Sleek card-based asset library is replacing default WooCommerce table.', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
            </div>
            <a href="?page=rssdd-settings&tab=vault" class="button button-small"><?php echo $rssdd_step1_done ? esc_html__('Configured', 'rs-secure-digital-downloads-for-woocommerce') : esc_html__('Configure', 'rs-secure-digital-downloads-for-woocommerce'); ?></a>
        </div>

        <div class="rssdd-step-item <?php echo $rssdd_step2_done ? 'is-completed' : ''; ?>">
            <div class="rssdd-step-checkbox"><?php echo $rssdd_step2_done ? '✓' : '2'; ?></div>
            <div class="rssdd-step-info">
                <strong><?php esc_html_e('2. Anti-Hotlink Protection Enabled', 'rs-secure-digital-downloads-for-woocommerce'); ?></strong>
                <span><?php esc_html_e('Time-expiring signed tokens protect raw files from public leaks.', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
            </div>
            <a href="?page=rssdd-settings&tab=general" class="button button-small"><?php echo $rssdd_step2_done ? esc_html__('Active (24h)', 'rs-secure-digital-downloads-for-woocommerce') : esc_html__('Enable', 'rs-secure-digital-downloads-for-woocommerce'); ?></a>
        </div>

        <div class="rssdd-step-item <?php echo $rssdd_step3_done ? 'is-completed' : ''; ?>">
            <div class="rssdd-step-checkbox"><?php echo $rssdd_step3_done ? '✓' : '3'; ?></div>
            <div class="rssdd-step-info">
                <strong><?php esc_html_e('3. Pay-What-You-Want Enabled', 'rs-secure-digital-downloads-for-woocommerce'); ?></strong>
                <span><?php esc_html_e('Allow buyers to optionally tip or name their price on digital downloads.', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
            </div>
            <a href="?page=rssdd-settings&tab=pwyw" class="button button-small"><?php echo $rssdd_step3_done ? esc_html__('Active', 'rs-secure-digital-downloads-for-woocommerce') : esc_html__('Configure', 'rs-secure-digital-downloads-for-woocommerce'); ?></a>
        </div>
    </div>
</div>
