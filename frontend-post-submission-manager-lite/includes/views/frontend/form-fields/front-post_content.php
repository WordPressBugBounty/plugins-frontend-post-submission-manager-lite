<?php
defined('ABSPATH') or die('No script kiddies please!!');
$editor_type = (!empty($field_details['editor_type'])) ? $field_details['editor_type'] : 'simple';
$post_content = (!empty($edit_post)) ? $edit_post->post_content : '';
$editor_height = (!empty($field_details['editor_height'])) ? intval($field_details['editor_height']) : '';
if ($editor_type == 'simple') {
?>
    <textarea name="<?php echo esc_attr($field_key); ?>" <?php if (!empty($editor_height)) : ?>style="height:<?php echo esc_attr(absint($editor_height)); ?>px"<?php endif; ?>><?php echo esc_textarea($post_content); ?></textarea>
<?php
} else {
    switch ($editor_type) {
        case 'rich':
            $teeny = false;
            $show_quicktags = true;
            $tinymce = true;
            break;
        case 'visual':
            $teeny = false;
            $show_quicktags = false;
            $tinymce = true;
            break;
        case 'html':
            $teeny = true;
            $show_quicktags = true;
            $tinymce = false;
            break;
    }
    $media_upload = (!empty($field_details['media_upload'])) ? true : false;
    $editor_settings = array(
        'textarea_name' => $field_key,
        'media_buttons' => $media_upload,
        'teeny' => $teeny,
        'tinymce' => $tinymce,
        'wpautop' => true,
        'quicktags' => $show_quicktags,
        'editor_height' => $editor_height,
        'editor_class' => apply_filters('fpsml_editor_class', 'fpsml-post-content-editor')
    );
    if ($media_upload && current_user_can('upload_files')) {
        // Initialize media before the editor can use the page hosting the form as the parent.
        $media_args = array();
        if (!empty($edit_post->ID) && current_user_can('edit_post', $edit_post->ID)) {
            $media_args['post'] = $edit_post;
        }
        wp_enqueue_media($media_args);
    }
    wp_editor($post_content, 'fpsml_' . $form_row->form_alias, $editor_settings);
}
?>
