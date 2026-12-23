<?php
defined('ABSPATH') || exit;
?>
<div class="wrap fpsml-wrap fpsml-help">
    <header class="fpsml-help-header">
        <div>
            <h1><?php esc_html_e('Help and support', 'frontend-post-submission-manager-lite'); ?></h1>
            <p>
                <?php
                /* translators: %s: Installed plugin version. */
                printf(esc_html__('Frontend Post Submission Manager Lite · Version %s', 'frontend-post-submission-manager-lite'), esc_html(FPSML_VERSION));
                ?>
            </p>
        </div>
        <a class="fpsml-button-primary" href="<?php echo esc_url(admin_url('admin.php?page=fpsm')); ?>">
            <?php esc_html_e('All Forms', 'frontend-post-submission-manager-lite'); ?>
        </a>
    </header>

    <div class="fpsml-help-resources">
        <section>
            <h2><span class="dashicons dashicons-book-alt" aria-hidden="true"></span><?php esc_html_e('Plugin guides', 'frontend-post-submission-manager-lite'); ?></h2>
            <p><?php esc_html_e('Learn how to configure the two built-in forms, add custom fields and publish a form with a shortcode.', 'frontend-post-submission-manager-lite'); ?></p>
            <?php echo wp_kses_post($this->documentation_link('help')); ?>
        </section>
        <section>
            <h2><span class="dashicons dashicons-format-chat" aria-hidden="true"></span><?php esc_html_e('WordPress.org support', 'frontend-post-submission-manager-lite'); ?></h2>
            <p><?php esc_html_e('Search the public forum or sign in to WordPress.org to start a topic. Include your plugin version and steps to reproduce the issue. Leave out private information.', 'frontend-post-submission-manager-lite'); ?></p>
            <?php echo wp_kses_post($this->support_link()); ?>
        </section>
    </div>

    <section class="fpsml-help-topics">
        <h2><?php esc_html_e('Common questions', 'frontend-post-submission-manager-lite'); ?></h2>
        <details>
            <summary><?php esc_html_e('How do I publish a submission form?', 'frontend-post-submission-manager-lite'); ?></summary>
            <p><?php esc_html_e('In All Forms, choose the guest form for visitors or the login-required form for members. Save your changes, copy the form shortcode and paste it into a Shortcode block on a page. Publish the page and submit a test post.', 'frontend-post-submission-manager-lite'); ?></p>
        </details>
        <details>
            <summary><?php esc_html_e('Why is a custom field missing from my form?', 'frontend-post-submission-manager-lite'); ?></summary>
            <p><?php esc_html_e('Open the Form tab and expand the field. Check Show on form, save the form and use Preview. If the field appears in Preview, check that the page uses the shortcode for the same form.', 'frontend-post-submission-manager-lite'); ?></p>
        </details>
        <details>
            <summary><?php esc_html_e('How do I switch between guest and member submissions?', 'frontend-post-submission-manager-lite'); ?></summary>
            <p><?php esc_html_e('Each form has its own shortcode. Replace the shortcode on your page with the one for the other form. Open the page in a private window to check what visitors see before signing in.', 'frontend-post-submission-manager-lite'); ?></p>
        </details>
        <details>
            <summary><?php esc_html_e('How do I enable spam protection?', 'frontend-post-submission-manager-lite'); ?></summary>
            <p><?php esc_html_e('Open the Security tab and choose Cloudflare Turnstile or Google reCAPTCHA. Enter the site and secret keys for your domain, enable CAPTCHA for the frontend form and save. Test the form on the published page.', 'frontend-post-submission-manager-lite'); ?></p>
        </details>
        <details>
            <summary><?php esc_html_e('Why am I missing submission emails?', 'frontend-post-submission-manager-lite'); ?></summary>
            <p><?php esc_html_e('In the Notification tab, expand Admin Notification and check that it is enabled. Verify the recipient addresses in Notification Emails. If the list is empty, the plugin uses the site admin email. Save the form, submit a test post and check your spam folder.', 'frontend-post-submission-manager-lite'); ?></p>
        </details>
    </section>

    <section class="fpsml-help-topics">
        <h2><?php esc_html_e('Developer reference', 'frontend-post-submission-manager-lite'); ?></h2>
        <details>
            <summary><?php esc_html_e('Available actions', 'frontend-post-submission-manager-lite'); ?></summary>
            <p><?php esc_html_e('Register a callback with add_action() to run your code at one of these points. Each example shows the hook name and the arguments the plugin passes.', 'frontend-post-submission-manager-lite'); ?></p>
            <div class="fpsml-hooks-wrap">
                <pre>
/**
* Fires on init hook
*
* @since 1.0.0
*/
do_action('fpsml_init');
                </pre>
                <pre>
 /**
* Fires on starting of form edit ajax
*
* @since 1.0.0
*/
do_action('fpsml_before_form_edit_ajax');
                </pre>
                <pre>
/**
* Fires when the successful form submission is complete
*
* @param int $insert_update_post_id
* @param array $form_row
* @param string $action
*/
do_action( 'fpsml_form_submission_success', $insert_update_post_id, $form_row, $action );
                </pre>
                <pre>
/**
* Fires after the custom field options are displayed
*
* @param type string $field_key
* @param type array $field_details
*
* @since 1.0.0
*/
do_action('fpsml_custom_field_admin_end', $field_key, $field_details);
                </pre>
                <pre>
/**
* Fires while building the nav
*
* @since 1.0.0
*/
do_action('fpsml_form_nav');
                </pre>
                <pre>
/**
* Fires on start of the form sections
*
* @since 1.0.0
*
* @param array $form_row
*
*/
do_action('fpsml_form_sections_start', $form_row);
                </pre>
                <pre>
/**
* Fires on end of the form sections
*
* @since 1.0.0
*
* @param array $form_row
*
*/
do_action('fpsml_form_sections_end', $form_row);
                </pre>
                <pre>
/**
* Fires at the start of form
*
* @since 1.0.0
*/
do_action( 'fpsml_form_start', $form_row );
                </pre>
                <pre>
/**
* Fires at the end of form
*
* @since 1.0.0
*/
do_action('fpsml_form_end', $form_row);
                </pre>
                <pre>
/**
* Fires just before displaying the login form
*
* @param obj $form_row
* @param array $form_details
*
* @since 1.0.0
*/
do_action('fpsml_login_form_before', $form_row, $form_details);
                </pre>
                <pre>
/**
* Fires just after displaying the login form
*
* @param obj $form_row
* @param array $form_details
*
* @since 1.0.0
*/
do_action('fpsml_login_after_before', $form_row, $form_details);
                </pre>
                <pre>
/**
* Trigger on start of ajax process
*
* @since 1.1.0
*
*/
do_action('fpsml_submission_before_process_ajax');
</pre>
            </div>
        </details>
        <details>
            <summary><?php esc_html_e('Available filters', 'frontend-post-submission-manager-lite'); ?></summary>
            <p><?php esc_html_e('Use add_filter() to change a value before the plugin uses it. Return the updated value from your callback.', 'frontend-post-submission-manager-lite'); ?></p>
            <div class="fpsml-hooks-wrap">
                <pre>
/**
* Filters allowed html for processing form data
*
* @param array $allowed_html
*
* @since 1.0.0
*/
$allowed_html = apply_filters( 'fpsml_allowed_html', $allowed_html );
                </pre>
                <pre>
/**
* Filter the default fields for form
* @param array $default_fields
*
* @since 1.0.0
*/
return apply_filters( 'fpsml_default_fields', $default_fields );
                </pre>
                <pre>
/**
* Filters the post array before inserting the post into db
*
* @param array $postarr
* @param array $form_data
* @param obj $form_row
*
* @since 1.0.0
*/
$postarr = apply_filters( 'fpsml_insert_postdata', $postarr, $form_data, $form_row );
                </pre>
                <pre>
/**
* Filters the custom field value before storing it in the database
*
* @param mixed $custom_field_value
* @param string $custom_field_key
* @param obj $form_row
*
* @since 1.0.0
*/
$custom_field_value = apply_filters( 'fpsml_custom_field_value', $custom_field_value, $custom_field_key, $form_row );
                </pre>
                <pre>
/**
* Filters the form process response array
*
* @param array $response
* @param array $form_data
* @param obj $form_row
*
* @since 1.0.0
*/
$response = apply_filters( 'fpsml_form_response', $response, $form_data, $form_row );
                </pre>
                <pre>
/**
 * Filters custom field type list
 *
 * @param array $custom_field_type_list
 *
 * @since 1.0.0
 */
$custom_field_type_list = apply_filters('fpsml_custom_field_type_list', $custom_field_type_list);
                </pre>
                <pre>
/**
* Filters user arguments while fetching the users
*
* @param array $user_args
*
* @since 1.0.0
*/
$user_args = apply_filters( 'fpsml_user_list_args', $user_args );
                </pre>
                <pre>
/**
* Filters custom field value html being printed
*
* @param mixed $custom_field_value
* @param string $custom_field_meta_key
*
* @since 1.0.0
*/
$filterd_custom_field_value = apply_filters('fpsml_custom_field_html', $custom_field_value, $custom_field_meta_key);
                </pre>
            </div>
        </details>
    </section>

    <div class="fpsml-about-actions fpsml-help-actions">
        <button type="button" class="compare-click" aria-expanded="false"><?php esc_html_e('Free vs Pro', 'frontend-post-submission-manager-lite'); ?></button>
        <a class="fpsml-upgrade-callout__cta" href="<?php echo esc_url($this->upgrade_url('help')); ?>" target="_blank" rel="noopener noreferrer">
            <?php esc_html_e('Upgrade to Pro', 'frontend-post-submission-manager-lite'); ?>
            <span class="screen-reader-text"><?php esc_html_e('(opens in a new tab)', 'frontend-post-submission-manager-lite'); ?></span>
        </a>
    </div>
</div>
