<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<div class="rssdd-pwyw-box">
    <label for="rssdd-pwyw-input" class="rssdd-pwyw-label">
        💸 <?php esc_html_e('Pay What You Want / Name Your Price:', 'rs-secure-digital-downloads-for-woocommerce'); ?>
    </label>
    
    <div class="rssdd-pwyw-input-wrap">
        <span class="rssdd-currency-prefix"><?php echo esc_html($currency); ?></span>
        <input type="number" step="0.01" min="<?php echo esc_attr($minimum); ?>" id="rssdd-pwyw-input" name="rssdd_pwyw_price" value="<?php echo esc_attr($suggested); ?>" class="rssdd-pwyw-field" />
    </div>

    <?php if (!empty($presets)): ?>
        <div class="rssdd-pwyw-presets">
            <span class="rssdd-presets-label"><?php esc_html_e('Quick Tip:', 'rs-secure-digital-downloads-for-woocommerce'); ?></span>
            <?php foreach ($presets as $rssdd_val): if (!is_numeric($rssdd_val)) continue; ?>
                <button type="button" class="rssdd-preset-btn" data-val="<?php echo esc_attr($rssdd_val); ?>">
                    <?php echo esc_html($currency . $rssdd_val); ?>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
