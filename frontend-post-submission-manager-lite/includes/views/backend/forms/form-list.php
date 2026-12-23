<?php
defined('ABSPATH') or die('No script kiddies please!!');
?>
<div class="wrap fpsml-wrap fpsml-form-list-page">
    <div class="fpsml-header">
        <h1 class="fpsml-floatLeft">
            <?php esc_html_e('Frontend Post Submission Manager', 'frontend-post-submission-manager-lite'); ?>
            <span><?php esc_html_e('Lite', 'frontend-post-submission-manager-lite'); ?></span>
        </h1>
        <div class="fpsml-add-wrap">
            <a href="<?php echo esc_url(admin_url('admin.php?page=fpsml-upgrade')); ?>" class="fpsml-pro-feature-btn"><input type="button" class="fpsml-button-primary" value="<?php esc_html_e('Add new form', 'frontend-post-submission-manager-lite'); ?>"></a>
            <div class="fpsml-compare-btn"><button type="button" class="compare-click" aria-expanded="false"><?php esc_html_e('Free vs Pro', 'frontend-post-submission-manager-lite'); ?></button></div>
        </div>
    </div>
    <?php $this->render_first_success_panel(); ?>
<?php $this->render_upgrade_banner('all_forms_banner');?>

    <div class="fpsml-grid-wrap">
        <div class="fpsml-title-wrap fpsml-docs-heading">
            <h2><?php esc_html_e('Form Lists', 'frontend-post-submission-manager-lite'); ?></h2>
            <?php echo wp_kses_post($this->resource_links('all_forms')); ?>
        </div>
        <table class="widefat fixed fpsml-form-lists-table" role="table">
            <thead>
                <tr>
                    <th><?php esc_html_e('Form Title', 'frontend-post-submission-manager-lite'); ?></th>
                    <th><?php esc_html_e('Shortcode', 'frontend-post-submission-manager-lite'); ?></th>
                    <th><?php esc_html_e('Post Type', 'frontend-post-submission-manager-lite'); ?></th>
                    <th><?php esc_html_e('Form Type', 'frontend-post-submission-manager-lite'); ?></th>
                    <th><?php esc_html_e('Status', 'frontend-post-submission-manager-lite'); ?></th>
                    <th><?php esc_html_e('Action', 'frontend-post-submission-manager-lite'); ?></th>
                </tr>
            </thead>
            <tbody role="rowgroup">
                <?php
                global $wpdb;
                $form_table = FPSML_FORM_TABLE;
                $form_rows = $wpdb->get_results("select * from $form_table order by form_title asc");
                if (!empty($form_rows)) {
                    foreach ($form_rows as $form_row) {
                ?>
                        <tr role="row">
                            <td role="cell" class="fpsml-form-list-title"><a href="<?php echo esc_url(admin_url('admin.php?page=fpsm&form_id=' . intval($form_row->form_id) . '&action=edit_form')); ?>"><?php echo esc_html($form_row->form_title); ?></a></td>
                            <td role="cell" class="fpsml-form-list-shortcode" data-colname="<?php esc_attr_e('Shortcode', 'frontend-post-submission-manager-lite'); ?>">
                                <div class="fpsml-shortcode-control">
                                    <span class="fpsml-shortcode-preview">[fpsm alias="<?php echo esc_html(($form_row->form_alias)); ?>"]</span>
                                    <button type="button" class="fpsml-clipboard-copy" aria-label="<?php echo esc_attr(sprintf(/* translators: %s: form title. */ __('Copy shortcode for %s', 'frontend-post-submission-manager-lite'), $form_row->form_title)); ?>"><i class="fas fa-clipboard-list" aria-hidden="true"></i></button>
                                </div>
                            </td>
                            <td role="cell" data-colname="<?php esc_attr_e('Post Type', 'frontend-post-submission-manager-lite'); ?>"><?php echo esc_html($form_row->post_type); ?></td>
                            <td role="cell" data-colname="<?php esc_attr_e('Form Type', 'frontend-post-submission-manager-lite'); ?>"><?php
                                $form_type_label = array('login_require' => esc_html__('Login Require Form', 'frontend-post-submission-manager-lite'), 'guest' => esc_html__('Guest Form', 'frontend-post-submission-manager-lite'));
                                echo esc_html($form_type_label[$form_row->form_type]);
                                ?></td>
                            <td role="cell" data-colname="<?php esc_attr_e('Status', 'frontend-post-submission-manager-lite'); ?>"><?php echo (!empty($form_row->form_status)) ? esc_html__('Active', 'frontend-post-submission-manager-lite') : esc_html__('Inactive', 'frontend-post-submission-manager-lite'); ?></td>
                            <td role="cell" class="fpsml-form-list-actions">
                                <div class="fpsml-form-actions">
                                    <a class="fpsml-edit" href="<?php echo esc_url(admin_url('admin.php?page=fpsm&form_id=' . intval($form_row->form_id) . '&action=edit_form')); ?>" title="<?php esc_html_e('Edit Form', 'frontend-post-submission-manager-lite'); ?>"><?php esc_html_e('Edit', 'frontend-post-submission-manager-lite'); ?></a>
                                    <a class="fpsml-preview" href="<?php echo esc_url(add_query_arg(array('fpsml_form_preview' => 'true', 'fpsml_form_alias' => rawurlencode($form_row->form_alias), '_wpnonce' => wp_create_nonce('fpsml_preview_nonce')), site_url())); ?>" target="_blank" title="<?php esc_html_e('Preview', 'frontend-post-submission-manager-lite'); ?>"><?php esc_html_e('Preview', 'frontend-post-submission-manager-lite'); ?></a>
                                </div>
                            </td>
                        </tr>
                    <?php
                    }
                } else {
                    ?>
                    <tr role="row">
                        <td role="cell" colspan="6"><?php esc_html_e('No forms added yet.', 'frontend-post-submission-manager-lite'); ?></td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th><?php esc_html_e('Form Title', 'frontend-post-submission-manager-lite'); ?></th>
                    <th><?php esc_html_e('Shortcode', 'frontend-post-submission-manager-lite'); ?></th>
                    <th><?php esc_html_e('Post Type', 'frontend-post-submission-manager-lite'); ?></th>
                    <th><?php esc_html_e('Form Type', 'frontend-post-submission-manager-lite'); ?></th>
                    <th><?php esc_html_e('Status', 'frontend-post-submission-manager-lite'); ?></th>
                    <th><?php esc_html_e('Action', 'frontend-post-submission-manager-lite'); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
