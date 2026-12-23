<?php
defined('ABSPATH') || exit;
include FPSML_PATH . '/includes/views/backend/forms/form-edit-sections/form-fields/common-fields.php';
?>

<?php if (FPSML_Library::is_choice_custom_field($field_type)) : ?>
    <?php
    $choices = FPSML_Library::get_custom_field_options($field_details);
    $blank_choice = array('label' => '', 'value' => '');
    ?>
    <div class="fpsml-field-wrap fpsml-choice-settings fpsml-show-fields-ref-<?php echo esc_attr($show_hide_toggle_class); ?> <?php echo empty($field_details['show_on_form']) ? 'fpsml-display-none' : ''; ?>">
        <label><?php esc_html_e('Options', 'frontend-post-submission-manager-lite'); ?></label>
        <div class="fpsml-field">
            <p class="description"><?php esc_html_e('Enter a label for each option. Leave its value blank to save the label as the value.', 'frontend-post-submission-manager-lite'); ?></p>
            <div class="fpsml-dropdown-list-wrap">
                <?php foreach ($choices ?: array($blank_choice) as $choice) : ?>
                    <?php include FPSML_PATH . '/includes/views/backend/forms/custom-field-types/choice-option.php'; ?>
                <?php endforeach; ?>
            </div>
            <template class="fpsml-choice-option-template">
                <?php
                $choice = $blank_choice;
                include FPSML_PATH . '/includes/views/backend/forms/custom-field-types/choice-option.php';
                ?>
            </template>
            <button type="button" class="button-secondary fpsml-add-option-trigger"><?php esc_html_e('Add Option', 'frontend-post-submission-manager-lite'); ?></button>
        </div>
    </div>
<?php endif; ?>
