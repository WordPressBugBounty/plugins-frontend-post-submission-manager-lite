<?php defined('ABSPATH') || exit; ?>
<textarea name="<?php echo esc_attr( $field_key ); ?>"><?php echo esc_textarea($fpsml_library_obj->sanitize_html( $custom_field_saved_value )); ?></textarea>