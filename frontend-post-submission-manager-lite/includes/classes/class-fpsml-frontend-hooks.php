<?php

defined('ABSPATH') or die('No script kiddies please!!');
if (!class_exists('FPSML_Frontend_Hooks')) {

    class FPSML_Frontend_Hooks {

        function __construct() {
            add_action('wp_footer', array($this, 'append_extra_html'));
            
            add_filter('the_content', array($this, 'filter_submitted_media'), 7);
            add_action('the_content', array($this, 'append_custom_fields_before'), 10);
            add_action('the_content', array($this, 'append_custom_fields_after'), 11);
            add_action('template_redirect', array($this, 'generate_form_preview'));
            add_filter('body_class', array($this, 'add_preview_class'));
        }

        /**
         * Protect existing submissions, including previews, before WordPress
         * generates its own players. Leave the stored post and other HTML alone.
         */
        function filter_submitted_media($content) {
            if (!preg_match('/<(?:video|audio)\b/i', $content) || !get_post_meta(get_the_ID(), '_fpsml_form_alias', true)) {
                return $content;
            }

            global $fpsml_library_obj;
            $allowed = wp_kses_allowed_html('post');
            foreach (array('video', 'audio', 'source', 'track') as $tag) {
                if (empty($allowed[$tag]) || !is_array($allowed[$tag])) {
                    continue;
                }
                foreach ($allowed[$tag] as $name => $checks) {
                    if (false === $checks || '' === $checks) {
                        continue;
                    }
                    $checks = is_array($checks) ? $checks : array();
                    $previous = $checks['value_callback'] ?? null;
                    $checks['value_callback'] = function ($value) use ($fpsml_library_obj, $previous) {
                        return $fpsml_library_obj->is_safe_content_attribute($value)
                            && (null === $previous || call_user_func($previous, $value));
                    };
                    $allowed[$tag][$name] = $checks;
                }
            }
            $parts = wp_html_split($content);
            foreach ($parts as $index => $part) {
                if (preg_match('/^<(?:video|audio|source|track)\b/i', $part)) {
                    $parts[$index] = wp_kses($part, $allowed);
                }
            }
            return implode('', $parts);
        }

        function append_extra_html() {
            include(FPSML_PATH . '/includes/views/frontend/wp_footer.php');
        }

        
        function register_frontend_assets() {

            wp_enqueue_style('fpsml-style', FPSML_URL . '/assets/css/fpsml-frontend-style.css', array(), FPSML_VERSION);
            if (is_rtl()) {
                wp_enqueue_style('fpsml-rtl-style', FPSML_URL . '/assets/css/fpsml-rtl-frontend-style.css', array(), FPSML_VERSION);
            }

            wp_enqueue_style('fpsml-fonts', FPSML_URL . '/assets/font-face/NunitoSans/stylesheet.css', array(), FPSML_VERSION);
            wp_enqueue_style('fpsml-fonts', FPSML_URL . '/assets/font-face/comingsoon/stylesheet.css', array(), FPSML_VERSION);
            wp_enqueue_style('fpsml-fonts', FPSML_URL . '/assets/font-face/urbanist/stylesheet.css', array(), FPSML_VERSION);
        }

        function append_custom_fields_before($content) {
            $this->register_frontend_assets();
            $append_content = '';
            $display_position_check = 'before_content';
            include(FPSML_PATH . '/includes/cores/post-content-append.php');
            $content = $append_content . $content;
            return $content;
        }

        function append_custom_fields_after($content) {
            $this->register_frontend_assets();
            $append_content = '';
            $display_position_check = 'after_content';
            include(FPSML_PATH . '/includes/cores/post-content-append.php');
            $content = $content . $append_content;
            return $content;
        }

        function generate_form_preview() {
            if (is_user_logged_in() && !empty($_GET['fpsml_form_preview']) && !empty($_GET['fpsml_form_alias']) && wp_verify_nonce($_GET['_wpnonce'], 'fpsml_preview_nonce')) {
                include(FPSML_PATH . '/includes/views/frontend/frontend-preview-template.php');
                die();
            }
        }

        function add_preview_class($classes) {
            if (isset($_GET['fpsml_form_preview'])) {
                $classes[] = 'fpsml-preview-page';
            }
            return $classes;
        }

    }

    new FPSML_Frontend_Hooks();
}
