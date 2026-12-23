<?php

defined('ABSPATH') or die('No script kiddies please!!');
if (!class_exists('FPSML_Admin')) {

    class FPSML_Admin {

        const DOCUMENTATION_URL = 'https://wpshuffle.com/docs/frontend-post-submission-manager-lite/';
        const SUPPORT_URL = 'https://wordpress.org/support/plugin/frontend-post-submission-manager-lite/';

        function __construct() {
            add_filter('plugin_action_links_' . FPSML_BASENAME, array($this, 'add_resource_links'));
            add_action('admin_menu', array($this, 'add_admin_menus'));
            add_action('admin_notices', array($this, 'show_upgrade_link_disclosure'));
            add_action('admin_enqueue_scripts', array($this, 'enqueue_first_success_assets'));
            add_action('admin_post_fpsml_dismiss_first_success', array($this, 'dismiss_first_success'));
            add_action('admin_footer', array($this, 'add_extra_html'));
            add_action('admin_footer', array($this, 'compare_plugin_html'));
        }

        // Use fixed campaign and placement names only. Escape the URL when rendering it.
        private function campaign_url($url, $campaign, $placement) {
            return add_query_arg(array(
                'utm_source' => 'fpsm_lite',
                'utm_medium' => 'referral',
                'utm_campaign' => 'fpsm_' . $campaign,
                'utm_content' => $placement,
            ), $url);
        }

        private function documentation_url($placement, $article = '') {
            return $this->campaign_url(self::DOCUMENTATION_URL . $article, 'docs', $placement);
        }

        private function upgrade_url($placement) {
            if ('https://1.envato.market/fpsm' !== FPSML_UPGRADE_LINK) {
                return $this->campaign_url(FPSML_UPGRADE_LINK, 'upgrade', $placement);
            }

            $item_url = $this->campaign_url(
                'https://codecanyon.net/item/frontend-post-submission-manager/26583105',
                'upgrade',
                $placement
            );
            $item_url = add_query_arg(array(
                'aid' => 'wpshuffle',
                'aso' => 'fpsm_lite',
                'aca' => $placement,
            ), $item_url);

            // Set the destination on the full Impact link so the CodeCanyon campaign tags survive the redirect.
            return add_query_arg(array(
                'subId1' => 'fpsm_lite',
                'subId2' => $placement,
                'u' => rawurlencode($item_url),
            ), 'https://1.envato.market/c/1720960/275988/4415');
        }

        private function demo_url($placement, $path = '') {
            return $this->campaign_url('https://demo.wpshuffle.com/frontend-post-submission-manager/' . $path, 'demo', $placement);
        }

        public function show_upgrade_link_disclosure() {
            if ('https://1.envato.market/fpsm' !== FPSML_UPGRADE_LINK || !current_user_can('manage_options')) {
                return;
            }

            $page = isset($_GET['page']) && is_string($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
            if (!in_array($page, array('fpsm', 'fpsml-settings', 'fpsml-help', 'fpsml-about', 'fpsml-upgrade'), true)) {
                return;
            }

            echo '<div class="notice notice-info"><p>' .
                esc_html__('Pro purchase links are Envato affiliate links. WP Shuffle may earn a commission on eligible purchases.', 'frontend-post-submission-manager-lite') .
                '</p></div>';
        }

        private function render_upgrade_banner($placement) {
            include(FPSML_PATH . '/includes/views/backend/upgrade-banner.php');
        }

        private function render_upgrade_section($placement) {
            include(FPSML_PATH . '/includes/views/backend/upgrade-to-pro-section.php');
        }

        function add_resource_links($links) {
            // WordPress hides nested spans in plugin row actions on small screens.
            $links['fpsml_documentation'] = $this->resource_link($this->documentation_url('installed_plugins'), __('Documentation', 'frontend-post-submission-manager-lite'), false);
            $links['fpsml_support'] = $this->resource_link(self::SUPPORT_URL, __('Support', 'frontend-post-submission-manager-lite'), false);
            return $links;
        }

        function resource_links($placement, $article = '') {
            return '<div class="fpsml-resource-links">' . $this->documentation_link($placement, $article) . $this->support_link() . '</div>';
        }

        function documentation_link($placement, $article = '') {
            return $this->resource_link($this->documentation_url($placement, $article), __('Documentation', 'frontend-post-submission-manager-lite'));
        }

        function support_link() {
            return $this->resource_link(self::SUPPORT_URL, __('Get Support', 'frontend-post-submission-manager-lite'));
        }

        private function resource_link($url, $label, $show_icon = true) {
            $content = esc_html($label);
            if ($show_icon) {
                $content = '<span>' . $content . '</span><span class="fpsml-resource-icon" aria-hidden="true"></span>';
            }
            return sprintf(
                '<a class="fpsml-resource-link" href="%s" target="_blank" rel="noopener noreferrer">%s <span class="screen-reader-text">%s</span></a>',
                esc_url($url),
                $content,
                esc_html__('(opens in a new tab)', 'frontend-post-submission-manager-lite')
            );
        }

        /**
         * Loads onboarding styles only on the FPSM form-list screen.
         *
         * @param string $hook_suffix Current admin page hook.
         */
        function enqueue_first_success_assets($hook_suffix) {
            if ('toplevel_page_fpsm' !== $hook_suffix || !empty($_GET['action'])) {
                return;
            }

            wp_enqueue_style(
                'fpsml-first-success',
                FPSML_URL . '/assets/css/fpsml-first-success.css',
                array('fpsml-fonts'),
                FPSML_VERSION
            );
        }

        function add_admin_menus() {
            if (!empty($_GET['action']) && $_GET['action'] == 'edit_form') {
                $page_title = esc_html__('Edit Form', 'frontend-post-submission-manager-lite');
            } else {
                $page_title = esc_html__('All forms', 'frontend-post-submission-manager-lite');
            }
            add_menu_page(esc_html__('Frontend Post Submission', 'frontend-post-submission-manager-lite'), esc_html__('Frontend Post Submission', 'frontend-post-submission-manager-lite'), 'manage_options', 'fpsm', array($this, 'form_lists'), 'dashicons-format-aside');
            add_submenu_page('fpsm', $page_title, esc_html__('All Forms', 'frontend-post-submission-manager-lite'), 'manage_options', 'fpsm', array($this, 'form_lists'));
            add_submenu_page('fpsm', esc_html__('Setting', 'frontend-post-submission-manager-lite'), esc_html__('Settings', 'frontend-post-submission-manager-lite'), 'manage_options', 'fpsml-settings', array($this, 'render_form_settings_page'));
            add_submenu_page('fpsm', esc_html__('Help', 'frontend-post-submission-manager-lite'), esc_html__('Help', 'frontend-post-submission-manager-lite'), 'manage_options', 'fpsml-help', array($this, 'render_form_help_page'));
            add_submenu_page('fpsm', esc_html__('About', 'frontend-post-submission-manager-lite'), esc_html__('About', 'frontend-post-submission-manager-lite'), 'manage_options', 'fpsml-about', array($this, 'render_form_about_page'));
            add_submenu_page('fpsm', esc_html__('Upgrade to PRO', 'frontend-post-submission-manager-lite'), esc_html__('Upgrade to PRO', 'frontend-post-submission-manager-lite'), 'manage_options', 'fpsml-upgrade', array($this, 'render_upgrade_page'));
        }

        function form_lists() {
            if (isset($_GET['action'])) {
                $action = $_GET['action'];
                switch ($action) {
                    case 'edit_form':
                        include(FPSML_PATH . '/includes/views/backend/forms/form-edit.php');
                        break;
                }
            } else {
                include(FPSML_PATH . '/includes/views/backend/forms/form-list.php');
            }
        }

        /**
         * Renders the first-success guide until the current user dismisses it.
         */
        function render_first_success_panel() {
            if (!current_user_can('manage_options') || get_user_meta(get_current_user_id(), 'fpsml_first_success_dismissed', true)) {
                return;
            }

            global $wpdb;
            $form_table = FPSML_FORM_TABLE;
            $primary_form = $wpdb->get_row(
                $wpdb->prepare(
                    "SELECT form_id, form_title, form_alias FROM {$form_table} WHERE form_alias = %s LIMIT 1",
                    'guest_post_form'
                )
            );

            if (!$primary_form) {
                $primary_form = $wpdb->get_row("SELECT form_id, form_title, form_alias FROM {$form_table} ORDER BY form_id ASC LIMIT 1");
            }

            include(FPSML_PATH . '/includes/views/backend/first-success.php');
        }

        /**
         * Stores a per-user dismissal for the first-success guide.
         */
        function dismiss_first_success() {
            if (!current_user_can('manage_options')) {
                wp_die(esc_html__('You are not allowed to dismiss this guide.', 'frontend-post-submission-manager-lite'));
            }

            check_admin_referer('fpsml_dismiss_first_success');

            $updated = update_user_meta(get_current_user_id(), 'fpsml_first_success_dismissed', 1);
            $redirect_args = array('page' => 'fpsm');

            if (false === $updated) {
                $redirect_args['fpsml_first_success_error'] = 'dismiss';
            }

            wp_safe_redirect(add_query_arg($redirect_args, admin_url('admin.php')));
            exit;
        }

        function compare_plugin_html() {
            include(FPSML_PATH . '/includes/views/backend/compare_plugin_html.php');
        }

        function render_form_settings_page() {
            include(FPSML_PATH . '/includes/views/backend/settings.php');
        }

        function render_form_help_page() {
            include(FPSML_PATH . '/includes/views/backend/help.php');
        }

        function render_form_about_page() {
            include(FPSML_PATH . '/includes/views/backend/about.php');
        }

        function render_upgrade_page() {
            include(FPSML_PATH . '/includes/views/backend/upgrade.php');
        }

        function add_extra_html() {
            include(FPSML_PATH . '/includes/views/backend/admin-footer.php');
        }

    }

    new FPSML_Admin();
}
