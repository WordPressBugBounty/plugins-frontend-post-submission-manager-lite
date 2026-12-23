<?php defined('ABSPATH') || exit; ?>
<div class="fpsml-each-dropdown">
    <input type="text" name="<?php echo esc_attr($field_name_prefix); ?>[options][]" aria-label="<?php esc_attr_e('Option label', 'frontend-post-submission-manager-lite'); ?>" placeholder="<?php esc_attr_e('Option label', 'frontend-post-submission-manager-lite'); ?>" value="<?php echo esc_attr($choice['label']); ?>"/>
    <input type="text" name="<?php echo esc_attr($field_name_prefix); ?>[values][]" aria-label="<?php esc_attr_e('Option value', 'frontend-post-submission-manager-lite'); ?>" placeholder="<?php esc_attr_e('Option value', 'frontend-post-submission-manager-lite'); ?>" value="<?php echo esc_attr($choice['value']); ?>"/>
    <button type="button" class="button-link fpsml-delete-dropdown-trigger" aria-label="<?php esc_attr_e('Remove option', 'frontend-post-submission-manager-lite'); ?>"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button>
</div>
