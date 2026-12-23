<?php defined('ABSPATH') || exit; ?>
<aside class="fpsml-upgrade-callout" aria-label="<?php esc_attr_e('Frontend Post Submission Manager Pro upgrade', 'frontend-post-submission-manager-lite'); ?>">
    <div class="fpsml-upgrade-callout__content">
        <span class="fpsml-upgrade-callout__eyebrow"><?php esc_html_e('New in Pro', 'frontend-post-submission-manager-lite'); ?></span>
        <h2><?php esc_html_e('Charge for frontend submissions with PayPal', 'frontend-post-submission-manager-lite'); ?></h2>
        <p><?php esc_html_e('Set a fee per form, choose your currency, and control post status before and after successful payment.', 'frontend-post-submission-manager-lite'); ?></p>
    </div>
    <a class="fpsml-upgrade-callout__cta" href="<?php echo esc_url($this->upgrade_url($placement)); ?>" target="_blank" rel="noopener noreferrer">
        <?php esc_html_e('Upgrade to Pro', 'frontend-post-submission-manager-lite'); ?>
        <span class="screen-reader-text"><?php esc_html_e('(opens in a new tab)', 'frontend-post-submission-manager-lite'); ?></span>
    </a>
</aside>
