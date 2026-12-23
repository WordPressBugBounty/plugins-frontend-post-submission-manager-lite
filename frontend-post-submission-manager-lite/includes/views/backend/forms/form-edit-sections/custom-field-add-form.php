<?php defined('ABSPATH') || exit; ?>
<div class="fpsml-custom-field-add-form">
    <h3><?php esc_html_e('Add a Custom Field', 'frontend-post-submission-manager-lite'); ?></h3>
    <div class="fpsml-field-wrap">
        <label for="fpsml-custom-field-label"><?php esc_html_e('Label', 'frontend-post-submission-manager-lite'); ?></label>
        <div class="fpsml-field">
            <input type="text" id="fpsml-custom-field-label" />
        </div>
    </div>
    <div class="fpsml-field-wrap">
        <label for="fpsml-custom-field-meta-key"><?php esc_html_e('Meta Key', 'frontend-post-submission-manager-lite'); ?></label>
        <div class="fpsml-field">
            <input type="text" id="fpsml-custom-field-meta-key" aria-describedby="fpsml-custom-field-key-help" />
            <p class="description" id="fpsml-custom-field-key-help"><?php esc_html_e('Use plain text with underscores in place of spaces.', 'frontend-post-submission-manager-lite'); ?></p>
        </div>
    </div>
    <fieldset class="fpsml-field-wrap fpsml-field-type-group">
        <legend><?php esc_html_e('Field Type', 'frontend-post-submission-manager-lite'); ?></legend>
        <div class="fpsml-field">
            <select id="fpsml-custom-field-type" style="display:none">
                <?php
                $custom_field_type_list = FPSML_CUSTOM_FIELD_TYPE_LIST;
                foreach ($custom_field_type_list as $custom_field_type => $custom_field_details) {
                    $custom_field_label = $custom_field_details['label'];
                ?>
                    <option value="<?php echo esc_attr($custom_field_type); ?>"><?php echo esc_html($custom_field_label); ?></option>
                <?php
                }
                ?>

            </select>
            <div class="fpsml-custom-field-btns-wrap">
                <?php
                foreach ($custom_field_type_list as $custom_field_type => $custom_field_details) {
                    $custom_field_label = $custom_field_details['label'];
                ?>
                    <button type="button" class="fpsml-custom-fld-btn fpsml-custom-field-type-trigger-btn <?php echo ($custom_field_type == 'textfield') ? 'btn-selected' : ''; ?>" data-field-type="<?php echo esc_attr($custom_field_type); ?>" aria-pressed="<?php echo $custom_field_type === 'textfield' ? 'true' : 'false'; ?>">
                        <i class="<?php echo esc_attr($custom_field_details['icon']); ?>" aria-hidden="true"></i><span><?php echo esc_html($custom_field_label); ?></span>
                    </button>

                <?php }
                ?>
            </div>
        </div>
    </fieldset>

    <div class="fpsml-field-wrap">
        <div class="fpsml-field">
            <input type="button" class="fpsml-button-secondary fpsml-custom-field-add-trigger" value="<?php esc_attr_e('Add Field', 'frontend-post-submission-manager-lite'); ?>" />
        </div>

    </div>
    <section class="fpsml-pro-field-types">
        <h4>
            <span><?php esc_html_e('Pro', 'frontend-post-submission-manager-lite'); ?></span>
            <?php esc_html_e('Additional field types', 'frontend-post-submission-manager-lite'); ?>
        </h4>
        <ul>
            <li><i class="fas fa-hashtag" aria-hidden="true"></i><?php esc_html_e('Number', 'frontend-post-submission-manager-lite'); ?></li>
            <li><i class="far fa-calendar-alt" aria-hidden="true"></i><?php esc_html_e('Date picker', 'frontend-post-submission-manager-lite'); ?></li>
            <li><i class="fas fa-paperclip" aria-hidden="true"></i><?php esc_html_e('File uploader', 'frontend-post-submission-manager-lite'); ?></li>
            <li><i class="fas fa-phone" aria-hidden="true"></i><?php esc_html_e('Telephone', 'frontend-post-submission-manager-lite'); ?></li>
            <li><i class="fab fa-youtube" aria-hidden="true"></i><?php esc_html_e('YouTube embed', 'frontend-post-submission-manager-lite'); ?></li>
            <li><i class="fas fa-eye-slash" aria-hidden="true"></i><?php esc_html_e('Hidden field', 'frontend-post-submission-manager-lite'); ?></li>
            <li><i class="fas fa-align-left" aria-hidden="true"></i><?php esc_html_e('WYSIWYG editor', 'frontend-post-submission-manager-lite'); ?></li>
        </ul>
    </section>
</div>
