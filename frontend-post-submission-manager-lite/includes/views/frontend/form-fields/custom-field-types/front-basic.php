<?php
defined('ABSPATH') || exit;

$field_label = $field_details['field_label'] ?? '';
$value = is_scalar($custom_field_value) ? (string) $custom_field_value : '';

if (!FPSML_Library::is_choice_custom_field($field_type)) : ?>
    <input class="fpsml-basic-control" aria-required="<?php echo $basic_required ? 'true' : 'false'; ?>" type="<?php echo esc_attr($field_type); ?>" name="<?php echo esc_attr($custom_field_name); ?>" id="<?php echo esc_attr($control_id); ?>" aria-describedby="<?php echo esc_attr($control_id); ?>-error" aria-label="<?php echo esc_attr($field_label); ?>" value="<?php echo esc_attr($value); ?>"/>
<?php else : ?>
    <?php $choices = FPSML_Library::get_custom_field_options($field_details); ?>
    <?php if ($field_type === 'select') : ?>
        <select class="fpsml-basic-control" aria-required="<?php echo $basic_required ? 'true' : 'false'; ?>" name="<?php echo esc_attr($custom_field_name); ?>" id="<?php echo esc_attr($control_id); ?>" aria-describedby="<?php echo esc_attr($control_id); ?>-error" aria-label="<?php echo esc_attr($field_label); ?>">
            <option value=""><?php esc_html_e('Select an option', 'frontend-post-submission-manager-lite'); ?></option>
            <?php foreach ($choices as $choice) : ?>
                <option value="<?php echo esc_attr($choice['value']); ?>" <?php selected($value, $choice['value']); ?>><?php echo esc_html($choice['label']); ?></option>
            <?php endforeach; ?>
        </select>
    <?php else : ?>
        <?php
        $multiple = $field_type === 'checkbox';
        $input_name = $custom_field_name . ($multiple ? '[]' : '');
        $selected = array_map('strval', array_filter((array) $custom_field_value, 'is_scalar'));
        $display = ($field_details['display_type'] ?? '') === 'inline' ? 'inline' : 'block';
        if ($field_type === 'radio' && empty($field_details['required'])) {
            array_unshift($choices, array('label' => __('No selection', 'frontend-post-submission-manager-lite'), 'value' => ''));
        }
        ?>
        <div class="fpsml-checkbox-list-wrap fpsml-basic-options fpsml-<?php echo esc_attr($field_type . '-' . $display); ?>" role="<?php echo $multiple ? 'group' : 'radiogroup'; ?>" aria-labelledby="<?php echo esc_attr($control_id); ?>-label"<?php if (!$multiple && $basic_required) : ?> aria-required="true"<?php endif; ?> id="<?php echo esc_attr($control_id); ?>" aria-describedby="<?php echo esc_attr($control_id); ?>-error" aria-label="<?php echo esc_attr($field_label); ?>">
            <?php foreach ($choices as $choice) : ?>
                <?php $input_id = wp_unique_id('fpsml-option-'); ?>
                <div class="fpsml-<?php echo esc_attr($field_type); ?>">
                    <input type="<?php echo esc_attr($field_type); ?>" id="<?php echo esc_attr($input_id); ?>" name="<?php echo esc_attr($input_name); ?>" value="<?php echo esc_attr($choice['value']); ?>" class="fpsml-disable-checkbox-toggle" <?php checked(in_array($choice['value'], $selected, true)); ?>/>
                    <label for="<?php echo esc_attr($input_id); ?>"><?php echo esc_html($choice['label']); ?></label>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
