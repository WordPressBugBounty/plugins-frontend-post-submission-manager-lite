<?php

defined('ABSPATH') or die('No script kiddies please!!');
if (!class_exists('FPSML_Metabox')) {

    class FPSML_Metabox {

        function __construct() {
            add_action('add_meta_boxes', array($this, 'register_fpsml_metabox'));
            add_action('save_post', array($this, 'save_fpsml_metabox'), 10, 2);
        }

        function register_fpsml_metabox() {
            add_meta_box('fpsml-metabox', esc_html__('Frontend Post Submission Manager', 'frontend-post-submission-manager-lite'), array($this, 'render_fpsml_metabox'));
        }

        function render_fpsml_metabox($post) {
            include(FPSML_PATH . '/includes/cores/fpsml-metabox-render.php');
        }

        function save_fpsml_metabox($post_id, $post) {
            if (empty($_POST['fpsml_metabox_nonce_field']) || empty($_POST['fpsml_included_custom_fields']) || !is_array($_POST['fpsml_included_custom_fields'])) {
                return;
            }
            if (!wp_verify_nonce($_POST['fpsml_metabox_nonce_field'], 'fpsml_metabox_nonce')) {
                return;
            }
            // Check if user has permissions to save data.
            if (!current_user_can('edit_post', $post_id)) {
                return;
            }

            // Check if not an autosave.
            if (wp_is_post_autosave($post_id)) {
                return;
            }

            // Check if not a revision.
            if (wp_is_post_revision($post_id)) {
                return;
            }
            global $fpsml_library_obj;
            $submitted_fields = $_POST['fpsml_custom_fields'] ?? array();
            if (!is_array($submitted_fields)) {
                return;
            }
            $fpsml_custom_fields = $fpsml_library_obj->sanitize_array($submitted_fields);
            $fpsml_included_custom_fields = $fpsml_library_obj->sanitize_array($_POST['fpsml_included_custom_fields']);
            $form_alias = get_post_meta($post_id, '_fpsml_form_alias', true);
            $form_row = $form_alias ? $fpsml_library_obj->get_form_row_by_alias($form_alias) : null;
            $form_details = $form_row ? maybe_unserialize($form_row->form_details) : array();
            foreach ($fpsml_included_custom_fields as $custom_field_key) {
                if (!is_string($custom_field_key)) {
                    continue;
                }
                $field_details = $form_details['form']['fields']['_custom_field|' . $custom_field_key] ?? array();
                if (FPSML_Library::is_basic_custom_field($field_details['field_type'] ?? '')) {
                    $value = FPSML_Library::validate_basic_custom_field(wp_unslash($submitted_fields[$custom_field_key] ?? ''), $field_details);
                    if (!is_wp_error($value)) {
                        update_post_meta($post_id, $custom_field_key, wp_slash($value));
                    }
                    continue;
                }
                $custom_field_value = (isset($fpsml_custom_fields[$custom_field_key])) ? $fpsml_custom_fields[$custom_field_key] : '';
                update_post_meta($post_id, $custom_field_key, $custom_field_value);
            }
        }

    }

    new FPSML_Metabox();
}
