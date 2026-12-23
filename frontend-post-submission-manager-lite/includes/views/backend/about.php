<?php
defined('ABSPATH') or die('No script kiddies please!!');
?>
<div class="wrap fpsml-wrap fpsml-about">
    <header class="fpsml-about-header">
        <div>
            <h1><?php esc_html_e('Frontend Post Submission Manager Lite', 'frontend-post-submission-manager-lite'); ?></h1>
            <p>
                <?php
                /* translators: %s: Installed plugin version. */
                printf(esc_html__('Version %s', 'frontend-post-submission-manager-lite'), esc_html(FPSML_VERSION));
                ?>
            </p>
        </div>
        <a class="fpsml-button-primary" href="<?php echo esc_url(admin_url('admin.php?page=fpsm')); ?>">
            <?php esc_html_e('All Forms', 'frontend-post-submission-manager-lite'); ?>
        </a>
    </header>

    <p class="fpsml-about-intro"><?php esc_html_e('Let visitors submit WordPress posts from a page on your site. Choose who can submit and review each post before it goes live.', 'frontend-post-submission-manager-lite'); ?></p>
    <?php echo wp_kses_post($this->resource_links('about')); ?>

    <section class="fpsml-about-features">
        <h2><?php esc_html_e('What you can do with Lite', 'frontend-post-submission-manager-lite'); ?></h2>
        <ul>
            <li>
                <span class="dashicons dashicons-feedback" aria-hidden="true"></span>
                <h3><?php esc_html_e('Start with two forms', 'frontend-post-submission-manager-lite'); ?></h3>
                <p><?php esc_html_e('Use the guest form for visitors or require contributors to log in. Drag fields into place and choose which ones are required.', 'frontend-post-submission-manager-lite'); ?></p>
            </li>
            <li>
                <span class="dashicons dashicons-editor-table" aria-hidden="true"></span>
                <h3><?php esc_html_e('Add unlimited custom fields', 'frontend-post-submission-manager-lite'); ?></h3>
                <p><?php esc_html_e('Add text fields, textareas, dropdowns, checkboxes, radio buttons, email fields and URL fields. Choose which values appear on the published post.', 'frontend-post-submission-manager-lite'); ?></p>
            </li>
            <li>
                <span class="dashicons dashicons-layout" aria-hidden="true"></span>
                <h3><?php esc_html_e('Publish a form on any page', 'frontend-post-submission-manager-lite'); ?></h3>
                <p><?php esc_html_e('Choose from five templates and preview your form. Copy its shortcode into a Shortcode block on the page where you want it to appear.', 'frontend-post-submission-manager-lite'); ?></p>
            </li>
            <li>
                <span class="dashicons dashicons-admin-post" aria-hidden="true"></span>
                <h3><?php esc_html_e('Review posts before publishing', 'frontend-post-submission-manager-lite'); ?></h3>
                <p><?php esc_html_e('Set the default post status to Draft or Pending Review. Choose who gets the byline and which post format to use.', 'frontend-post-submission-manager-lite'); ?></p>
            </li>
            <li>
                <span class="dashicons dashicons-shield" aria-hidden="true"></span>
                <h3><?php esc_html_e('Reduce spam', 'frontend-post-submission-manager-lite'); ?></h3>
                <p><?php esc_html_e('Select Cloudflare Turnstile or Google reCAPTCHA in the Security tab, then enter the site key and secret key from your provider.', 'frontend-post-submission-manager-lite'); ?></p>
            </li>
            <li>
                <span class="dashicons dashicons-email-alt" aria-hidden="true"></span>
                <h3><?php esc_html_e('Keep contributors informed', 'frontend-post-submission-manager-lite'); ?></h3>
                <p><?php esc_html_e('Email administrators when a post arrives and notify the author when it goes live. Choose where to send visitors after they submit a post.', 'frontend-post-submission-manager-lite'); ?></p>
            </li>
        </ul>
    </section>

    <section class="fpsml-upgrade-callout">
        <div class="fpsml-upgrade-callout__content">
            <h2><?php esc_html_e('When to upgrade to Pro', 'frontend-post-submission-manager-lite'); ?></h2>
            <p><?php esc_html_e('Choose Pro for unlimited forms, custom post types, file upload fields, a frontend dashboard for authors or PayPal submission fees.', 'frontend-post-submission-manager-lite'); ?></p>
        </div>
        <div class="fpsml-about-actions">
            <button type="button" class="compare-click" aria-expanded="false"><?php esc_html_e('Free vs Pro', 'frontend-post-submission-manager-lite'); ?></button>
            <a class="fpsml-upgrade-callout__cta" href="<?php echo esc_url($this->upgrade_url('about')); ?>" target="_blank" rel="noopener noreferrer">
                <?php esc_html_e('Upgrade to Pro', 'frontend-post-submission-manager-lite'); ?>
                <span class="screen-reader-text"><?php esc_html_e('(opens in a new tab)', 'frontend-post-submission-manager-lite'); ?></span>
            </a>
        </div>
    </section>

    <section>
        <h2><?php esc_html_e('About WP Shuffle', 'frontend-post-submission-manager-lite'); ?></h2>
        <p><?php esc_html_e('WP Shuffle builds WordPress plugins and themes. For help with Lite, search the WordPress.org support forum or sign in to ask a question.', 'frontend-post-submission-manager-lite'); ?></p>
        <div class="fpsml-resource-links">
            <?php echo wp_kses_post($this->support_link()); ?>
            <a href="<?php echo esc_url($this->campaign_url('https://wpshuffle.com/wordpress-plugins/', 'discovery', 'about_plugins')); ?>"><?php esc_html_e('Browse plugins', 'frontend-post-submission-manager-lite'); ?></a>
            <a href="<?php echo esc_url($this->campaign_url('https://wpshuffle.com/wordpress-themes/', 'discovery', 'about_themes')); ?>"><?php esc_html_e('Browse themes', 'frontend-post-submission-manager-lite'); ?></a>
        </div>
    </section>
</div>
