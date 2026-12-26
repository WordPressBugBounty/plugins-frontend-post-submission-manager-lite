<?php

defined( 'ABSPATH' ) or die( 'No script kiddies please!!' );
if ( !class_exists( 'FPSML_Library' ) ) {

    class FPSML_Library {

        /**
         * Returns all the publicly registered post types
         *
         * @return array $post_types
         *
         * @since 1.0.0
         */
        function get_registered_post_types() {
            $post_types = get_post_types( array( 'public' => true ), 'objects' );
            return $post_types;
        }

        /**
         * Returns all the registered post statuses
         *
         * @return array
         *
         * @since 1.0.0
         */
        function get_all_post_statuses() {
            return get_post_statuses();
        }

        /**
         * Prints array in pre format
         *
         * @param array $array
         *
         * @since 1.0.0
         */
        function print_array( $array ) {
            echo "<pre>";
            print_r( $array );
            echo "</pre>";
        }

        /**
         * Prevents unauthorized access
         *
         * @since 1.0.0
         */
        function permission_denied() {
            die( 'No script kiddies please!!' );
        }

        /**
         * Sanitizes Multi Dimensional Array
         * @param array $array
         * @param array $sanitize_rule
         * @return array
         *
         * @since 1.0.0
         */
        function sanitize_array( $array = array(), $sanitize_rule = array() ) {
            if ( !is_array( $array ) || count( $array ) == 0 ) {
                return array();
            }

            foreach ( $array as $k => $v ) {
                if ( !is_array( $v ) ) {

                    $default_sanitize_rule = (is_numeric( $k )) ? 'html' : 'text';
                    $sanitize_type = isset( $sanitize_rule[$k] ) ? $sanitize_rule[$k] : $default_sanitize_rule;
                    $array[$k] = $this->sanitize_value( $v, $sanitize_type );
                }
                if ( is_array( $v ) ) {
                    $array[$k] = $this->sanitize_array( $v, $sanitize_rule );
                }
            }

            return $array;
        }

        /**
         * Sanitizes Value
         *
         * @param type $value
         * @param type $sanitize_type
         * @return string
         *
         * @since 1.0.0
         */
        function sanitize_value( $value = '', $sanitize_type = 'text' ) {
            switch( $sanitize_type ) {
                case 'post_content':
                    return $this->sanitize_post_content( $value );
                case 'html':
                    return $this->sanitize_html( $value );
                    break;
                case 'to_br':
                    return $this->sanitize_escaping_linebreaks( $value );
                    break;
                default:
                    return sanitize_text_field( $value );
                    break;
            }
        }

        /**
         * Limit frontend submissions by the submitter's capabilities, regardless
         * of the account configured as the guest post author.
         */
        function sanitize_post_content( $value ) {
            if ( is_user_logged_in() && current_user_can( 'unfiltered_html' ) ) {
                return $this->sanitize_html( $value );
            }

            // Keep editor formatting without media players, widget classes or data attributes.
            $allowed = array_fill_keys( array(
                'p', 'br', 'div', 'span', 'hr', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
                'strong', 'b', 'em', 'i', 'u', 's', 'del', 'ins', 'sub', 'sup',
                'blockquote', 'cite', 'pre', 'code', 'ul', 'ol', 'li',
            ), array() );
            $attribute = array( 'value_callback' => array( $this, 'is_safe_content_attribute' ) );
            $allowed['a'] = array( 'href' => $attribute, 'title' => $attribute );
            $allowed['img'] = array( 'src' => $attribute, 'alt' => $attribute );
            $value = wp_kses( $value, $allowed );

            // Keep standalone URLs readable without asking WordPress to auto-embed them.
            $value = preg_replace( '~(^|>)(\s*https?)://~im', '$1$2&#58;//', $value );

            // KSES alone leaves shortcodes and block directives active during rendering.
            return str_replace( array( '[', '<!--' ), array( '&#91;', '&lt;!--' ), $value );
        }

        /** Reject delimiters that client-side code could reinsert into HTML. */
        function is_safe_content_attribute( $value ) {
            $decoded = html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
            return false === strpbrk( $decoded, "\"'<>" );
        }

        /**
         *
         * Sanitizes HTML
         *
         * @param string $value
         *
         * @since 1.0.0
         */
        function sanitize_html( $value ) {
            $allowed_html = wp_kses_allowed_html( 'post' );
            $allowed_html['option'] = array( 'value' => array(), 'selected' => array() );
            $allowed_html['input'] = array( 'name' => array(), 'id' => array(), 'value' => array(), 'type' => array(), 'class' => array(), 'checked' => array() );

            /**
             * Filters allowed html for processing form data
             *
             * @param array $allowed_html
             *
             * @since 1.0.0
             */
            $allowed_html = apply_filters( 'fpsml_allowed_html', $allowed_html );
            // Submitted HTML must not create active plugin uploader widgets.
            foreach ( $allowed_html as &$attributes ) {
                if ( !is_array( $attributes ) || !isset( $attributes['class'] ) || '' === $attributes['class'] ) {
                    continue;
                }
                $checks = is_array( $attributes['class'] ) ? $attributes['class'] : array();
                $previous_callback = isset( $checks['value_callback'] ) ? $checks['value_callback'] : null;
                $checks['value_callback'] = function ( $class_value ) use ( $previous_callback ) {
                    $decoded = html_entity_decode( $class_value, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
                    if ( preg_match( '/(?:^|[\x20\t\r\n\f])fpsml-file-uploader(?:$|[\x20\t\r\n\f])/', $decoded ) ) {
                        return false;
                    }
                    return null === $previous_callback || call_user_func( $previous_callback, $class_value );
                };
                $attributes['class'] = $checks;
            }
            unset( $attributes );
            return wp_kses( $value, $allowed_html );
        }

        function sort_terms_hierarchicaly( Array &$cats, Array &$into, $parentId = 0 ) {
            foreach ( $cats as $i => $cat ) {
                if ( $cat->parent == $parentId ) {
                    $into[$cat->term_id] = $cat;
                    unset( $cats[$i] );
                }
            }

            foreach ( $into as $topCat ) {
                $topCat->children = array();
                $this->sort_terms_hierarchicaly( $cats, $topCat->children, $topCat->term_id );
            }
        }

        function check_parent( $term, $space = '' ) {
            if ( is_object( $term ) ) {
                if ( $term->parent != 0 ) {
                    $space .= str_repeat( '&nbsp;', 2 );
                    $parent_term = get_term_by( 'id', $term->parent, $term->taxonomy );
                    $space .= $this->check_parent( $parent_term, $space );
                }
            }

            return $space;
        }

        /**
         * Prints terms as checkbox with hierarchical format
         *
         * @since 1.0.0
         *         *
         */
        function print_terms_as_checkbox( $args ) {

            $default_args = array( 'terms' => array(),
                'exclude' => array(),
                'hierarchical' => 1,
                'html' => '',
                'field_name' => '',
                'checked_terms' => array(),
                'class' => 'fpsml-inline-checkbox'
            );
            $args = array_merge( $default_args, $args );
            foreach ( $args as $key => $val ) {
                $$key = $val;
            }
            foreach ( $terms as $term ) {
                if ( !in_array( $term->slug, $exclude ) ) {
                    $space = $this->check_parent( $term );
                    $value = ($args['hierarchical']) ? $term->term_id : $term->name;
                    $checked = (in_array( $value, $checked_terms )) ? 'checked="checked"' : '';
                    $html .= '<div class="fpsml-each-term-checkbox ' . $class . '"><div class="fpsml-checkbox">' . $space . '<input type="checkbox" name="' . $field_name . '[]"   value="' . $value . '" ' . $checked . '/><label for="' . $field_name . '">' . $term->name . '</label></div></div>';
                }

                if ( !empty( $term->children ) ) {
                    $child_args = array( 'terms' => $term->children,
                        'exclude' => $exclude,
                        'hierarchical' => $hierarchical,
                        'html' => '',
                        'field_name' => $field_name,
                        'checked_terms' => $checked_terms,
                        'class' => $class
                    );
                    $html .= $this->print_terms_as_checkbox( $child_args );
                }
            }

            return $html;
        }

        /**
         * Prints terms in checkbox with hierarchical format
         *
         * @since 1.0.0
         *
         */
        function print_terms_as_option( $args ) {
            $default_args = array( 'terms' => array(),
                'exclude' => array(),
                'hierarchical' => 1,
                'html' => '',
                'selected_terms' => array()
            );
            $args = array_merge( $default_args, $args );
            foreach ( $args as $key => $val ) {
                $$key = $val;
            }
            foreach ( $terms as $term ) {
                if ( !in_array( $term->slug, $exclude ) ) {
                    $space = $this->check_parent( $term );
                    $value = (empty( $hierarchical )) ? $term->name : $term->term_id;
                    if ( is_array( $selected_terms ) ) {
                        $selected = (in_array( $value, $selected_terms )) ? 'selected="selected"' : '';
                    } else {

                        $selected = ($selected_terms == $value) ? 'selected="selected"' : '';
                    }

                    $html .= '<option value="' . $value . '" ' . $selected . '>' . $space . $term->name . '</option>';
                }


                if ( !empty( $term->children ) ) {
                    $child_args = array( 'terms' => $term->children,
                        'exclude' => $exclude,
                        'hierarchical' => $hierarchical,
                        'html' => '',
                        'selected_terms' => $selected_terms
                    );
                    $html .= $this->print_terms_as_option( $child_args );
                }
            }

            return $html;
        }

        /**
         * Returns id of first author of WordPress
         *
         * @since 1.0.0
         *
         * @return int
         */
        function get_first_author() {
            $users = get_users( array( 'number' => 1 ) );
            return $users[0]->ID;
        }

        /**
         * Prints display none
         *
         * @param string $first_param
         * @param string $second_param
         *
         * @since 1.0.0
         *
         * @return void
         */
        function display_none( $first_param, $second_param ) {
            echo ($first_param != $second_param) ? 'style="display:none"' : '';
        }

        /**
         * Generates current page URL
         *
         * @return string $pageURL
         *
         * @since 1.0.0
         */
        function get_current_page_url() {
            $pageURL = 'http';
            if ( isset( $_SERVER["HTTPS"] ) && $_SERVER["HTTPS"] == "on" ) {
                $pageURL .= "s";
            }
            $pageURL .= "://";
            if ( $_SERVER["SERVER_PORT"] != "80" ) {
                $pageURL .= $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . $_SERVER["REQUEST_URI"];
            } else {
                $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
            }
            $pageURL = explode( '?', $pageURL );
            $pageURL = $pageURL[0];
            return $pageURL;
        }

        /**
         * Sanitizes field by converting line breaks to <br /> tags
         *
         * @since 1.0.0
         *
         * @return string $text
         */
        function sanitize_escaping_linebreaks( $text ) {
            $text = implode( "<br \>", array_map( 'sanitize_text_field', explode( "\n", $text ) ) );
            return $text;
        }

        /**
         * Outputs by converting <Br/> tags into line breaks
         *
         * @since 1.0.0
         *
         * @return string $text
         */
        function output_converting_br( $text ) {
            $text = implode( "\n", array_map( 'sanitize_text_field', explode( "<br \>", $text ) ) );
            return $text;
        }

        /**
         * Returns Post Formats
         *
         * @return array
         *
         * @since 1.0.0
         */
        function get_registered_post_formats() {
            return get_theme_support( 'post-formats' );
        }

        /**
         * Check if alias has already been used or not
         *
         * @param string $form_alias
         * @param int $form_id
         *
         * @since 1.0.0
         */
        function is_alias_available( $form_alias, $form_id = 0 ) {
            $form_table = FPSML_FORM_TABLE;
            global $wpdb;
            if ( empty( $form_id ) ) {
                $alias_count = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $form_table WHERE form_alias like %s", $form_alias ) );
            } else {
                $alias_count = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $form_table WHERE form_alias like %s  AND form_id !=%d", $form_alias, $form_id ) );
            }
            if ( $alias_count == 0 ) {
                return true;
            } else {
                return false;
            }
        }

        /**
         * Returns form row by form id
         *
         * @param int $form_id
         *
         * @return array $form_row
         */
        function get_form_row_by_id( $form_id ) {
            global $wpdb;
            $form_table = FPSML_FORM_TABLE;
            $form_row = $wpdb->get_row( $wpdb->prepare( "select * from $form_table where form_id = %d", $form_id ) );
            return $form_row;
        }

        /**
         * Returns the list of registered users
         *
         * @param array $args
         *
         * @return array $users
         */
        function get_users( $args = '' ) {
            $users = get_users( $args );
            return $users;
        }

        /**
         * Returns the default field for frontend form         *
         * @return array $default_fields
         *
         * @since 1.0.0         *
         */
        function get_default_fields( $post_type = 'post', $form_type = 'login_require' ) {
            $default_fields = array( 'post_title' => array( 'show_on_form' => 1, 'field_label' => esc_html__( 'Post Title', 'frontend-post-submission-manager-lite' ) ),
                'post_content' => array( 'show_on_form' => 1, 'field_label' => esc_html__( 'Post Content', 'frontend-post-submission-manager-lite' ), 'editor_type' => 'simple' ),
                'post_image' => array(),
                'post_excerpt' => array()
            );
            if ( $form_type == 'guest' ) {
                $default_fields['author_name'] = array();
                $default_fields['author_email'] = array();
            }
            $taxonomies = get_object_taxonomies( $post_type, 'objects' );
            if ( $post_type == 'post' ) {
                unset( $taxonomies['post_format'] );
            }

            if ( !empty( $taxonomies ) ) {
                foreach ( $taxonomies as $taxonomy => $taxonomy_details ) {
                    $key = '_taxonomy|' . $taxonomy;
                    $default_fields[$key] = array();
                }
            }
            /**
             * Filter the default fields for form
             * @param array $default_fields
             *
             * @since 1.0.0
             */
            return apply_filters( 'fpsml_default_fields', $default_fields );
        }

        /**
         *  Returns the default form details
         *
         * @param string $post_type
         * @param string $form_type
         *
         * @return array
         *
         * @since 1.0.0
         */
        function get_default_form_details( $post_type = 'post', $form_type = 'login_require' ) {
            $form_default_fields = $this->get_default_fields( $post_type, $form_type );
            $form_details['form']['fields'] = $form_default_fields;
            $form_details['basic']['review_before_submit'] = 1;
            return $form_details;
        }

        /**
         * Returns the respective file name for respective field type
         *
         * @param string $field_key
         * @return string $field_file
         *
         * @since 1.0.0
         */
        function generate_field_file( $field_key ) {
            if ( strpos( $field_key, '_taxonomy' ) === 0 ) {
                $field_file = 'taxonomy.php';
            } else if ( strpos( $field_key, '_custom_field' ) === 0 ) {
                $field_file = 'custom_field.php';
            } else {
                $field_file = "$field_key.php";
            }
            return $field_file;
        }

        /**
         * Gets the form row as per the alias
         *
         * @param string $alias
         *
         * @return object
         *
         * @since 1.0.0
         */
        function get_form_row_by_alias( $alias ) {
            global $wpdb;
            $form_table = FPSML_FORM_TABLE;
            $form_row = $wpdb->get_row( $wpdb->prepare( "select * from $form_table where form_alias = %s", $alias ) );
            return $form_row;
        }

        /**
         * Generates field class from field key
         *
         * @param string $field_key
         *
         * @since 1.0.0
         */
        function generate_field_class( $field_key ) {
            if ( $this->is_custom_field_key( $field_key ) ) {
                $field_class_prefix = 'fpsml-meta-';
            } else {
                $field_class_prefix = 'fpsml-';
            }
            if ( strpos( $field_key, '_taxonomy' ) === 0 ) {
                $field_key = str_replace( '_taxonomy|', '', $field_key );
            } else if ( strpos( $field_key, '_custom_field' ) === 0 ) {
                $field_key = str_replace( '_custom_field|', '', $field_key );
            }
            $field_class = str_replace( '_', '-', $field_key );
            if ( $field_class[0] == '-' ) {
                $field_class = substr( $field_class, 1, strlen( $field_class ) );
            }

            $field_class = $field_class_prefix . $field_class;

            return $field_class;
        }

        function save_media_to_library() {
            $filetype = wp_check_filetype( $filename . '.' . $ext );
            $mime_type = $filetype['type'];
            $file_url = $upload_url . '/' . $filename . '.' . $ext;
            $file_path = $uploadDirectory . $filename . '.' . $ext;
            $attachment = array(
                'post_mime_type' => $mime_type,
                'post_title' => preg_replace( '/\.[^.]+$/', '', basename( $filename . '.' . $ext ) ),
                'post_content' => '',
                'post_status' => 'inherit',
                'guid' => $file_url
            );
            require_once( ABSPATH . 'wp-admin/includes/admin.php' );
            $attachment_id = wp_insert_attachment( $attachment, $file_path );
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            $attachment_data = wp_generate_attachment_metadata( $attachment_id, $file_path );
            $check = wp_update_attachment_metadata( $attachment_id, $attachment_data );
            $attachment_date = get_the_date( "U", $attachment_id );
            $attachment_code = md5( $attachment_date );
            $media_details = array( 'attachment_id' => $attachment_id, 'attachment_code' => $attachment_code );
            return $media_details;
        }

        /**
         * Generates random string
         *
         * @param int $length
         * @return string
         */
        function generate_random_string( $length = 7 ) {
            $random_string = '';
            $string = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890';
            for ( $i = 1; $i <= $length; $i++ ) {
                $random_string .= $string[wp_rand(0, 61)];
            }
            return $random_string;
        }

        /**
         * Formats file size
         *
         * @param int $bytes
         * @return string
         */
        function format_file_size( $bytes ) {
            if ( $bytes >= 1073741824 ) {
                $bytes = number_format( $bytes / 1073741824, 2 ) . ' GB';
            } elseif ( $bytes >= 1048576 ) {
                $bytes = number_format( $bytes / 1048576, 2 ) . ' MB';
            } elseif ( $bytes >= 1024 ) {
                $bytes = number_format( $bytes / 1024, 2 ) . ' KB';
            } elseif ( $bytes > 1 ) {
                $bytes = $bytes . ' bytes';
            } elseif ( $bytes == 1 ) {
                $bytes = $bytes . ' byte';
            } else {
                $bytes = '0 bytes';
            }

            return $bytes;
        }

        function is_taxonomy_key( $field_key ) {
            if ( strpos( $field_key, '_taxonomy' ) === 0 ) {
                return true;
            } else {
                return false;
            }
        }

        public static function is_choice_custom_field( $field_type ) {
            return in_array( $field_type, array( 'select', 'checkbox', 'radio' ), true );
        }

        public static function is_basic_custom_field( $field_type ) {
            return self::is_choice_custom_field( $field_type ) || in_array( $field_type, array( 'email', 'url' ), true );
        }

        public static function get_custom_field_options( $field_details ) {
            $options = array();
            foreach ( (array) ( $field_details['options'] ?? array() ) as $index => $label ) {
                if ( ! is_scalar( $label ) || trim( (string) $label ) === '' ) {
                    continue;
                }

                $value = $field_details['values'][$index] ?? '';
                $label = trim( (string) $label );
                $value = is_scalar( $value ) ? trim( (string) $value ) : '';
                $options[] = array( 'label' => $label, 'value' => $value === '' ? $label : $value );
            }
            return $options;
        }

        /**
         * Validate an unslashed basic field value for a submission or post edit.
         *
         * @return string|string[]|WP_Error
         */
        public static function validate_basic_custom_field( $value, $field_details ) {
            $field_type = $field_details['field_type'];
            $multiple = $field_type === 'checkbox';
            if ( $value === '' || ( is_string( $value ) && trim( $value ) === '' ) ) {
                return $multiple ? array() : '';
            }

            if ( self::is_choice_custom_field( $field_type ) ) {
                $allowed = array_column( self::get_custom_field_options( $field_details ), 'value' );
                $choices = $multiple ? $value : array( $value );
                if ( is_array( $choices ) ) {
                    foreach ( $choices as $choice ) {
                        if ( ! in_array( $choice, $allowed, true ) ) {
                            return new WP_Error( 'fpsml_invalid_choice', __( 'Select a valid option.', 'frontend-post-submission-manager-lite' ) );
                        }
                    }
                    return $multiple ? array_values( array_unique( $choices ) ) : $value;
                }
                return new WP_Error( 'fpsml_invalid_choice', __( 'Select a valid option.', 'frontend-post-submission-manager-lite' ) );
            }

            $value = is_string( $value ) ? trim( $value ) : '';
            if ( $field_type === 'email' ) {
                return is_email( $value ) ? $value : new WP_Error( 'fpsml_invalid_email', __( 'Enter a valid email address.', 'frontend-post-submission-manager-lite' ) );
            }

            if ( filter_var( $value, FILTER_VALIDATE_URL ) && in_array( strtolower( wp_parse_url( $value, PHP_URL_SCHEME ) ?? '' ), array( 'http', 'https' ), true ) ) {
                return esc_url_raw( $value, array( 'http', 'https' ) );
            }
            return new WP_Error( 'fpsml_invalid_url', __( 'Enter a valid URL beginning with http:// or https://.', 'frontend-post-submission-manager-lite' ) );
        }

        function is_custom_field_key( $field_key ) {
            if ( strpos( $field_key, '_custom_field' ) === 0 ) {
                return true;
            } else {
                return false;
            }
        }

        function get_meta_key_by_field_key( $field_key ) {
            $field_key_array = explode( '|', $field_key );
            return end( $field_key_array );
        }

        function get_attachment_filesize( $attachment_id ) {
            $attahment_file = get_attached_file( $attachment_id );
            $bytes_filesize = filesize( $attahment_file );
            $formatted_filesize = $this->format_file_size( $bytes_filesize );
            return $formatted_filesize;
        }

        /**
         * Returns the post edit url
         *
         * @param int $post_id
         */
        function get_post_edit_url( $post_id ) {
            $current_page_url = $this->get_current_page_url();
            $get_param = $_GET;
            $get_param['action'] = 'edit_post';
            $get_param['post_id'] = $post_id;
            $query_string_array = array();
            foreach ( $get_param as $key => $val ) {
                $query_string_array[] = "$key=$val";
            }
            $query_string = implode( '&', $query_string_array );
            $post_edit_url = untrailingslashit( $current_page_url ) . '/?' . $query_string;
            return $post_edit_url;
        }

        function default_admin_notification() {
            $default_admin_notification_message = esc_html(sprintf(/* translators: %s: website name. */ __('Hello There,

A new post has been submitted via Frontend Post Submission Manager plugin in your %s website. Please find details below:

Post Title: [post_title]

You can check the submitted post in below link:
[post_admin_link]

Thank you', 'frontend-post-submission-manager-lite'), get_bloginfo('name')));
            return $default_admin_notification_message;
        }

        function default_publish_notification() {
            $default_publish_notification_message = esc_html(sprintf(/* translators: %s: website name. */ __('Hello There,

Your post has been published in our %s website. Please find details below:

Post Title: [post_title]

You can view your post from below link:
[post_link]

Thank you', 'frontend-post-submission-manager-lite'), get_bloginfo('name')));
            return $default_publish_notification_message;
        }

        function default_trash_notification() {
            $default_trash_notification_message = esc_html(sprintf(/* translators: %s: website name. */ __('Hello There,

We are sorry to inform you that your post has been rejected in our %s website. Please find details below:

Post Title: [post_title]

Thank you', 'frontend-post-submission-manager-lite'), get_bloginfo('name')));
            return $default_trash_notification_message;
        }

        function get_captcha_provider( $form_details ) {
            $provider = (!empty( $form_details['security']['captcha_provider'] )) ? $form_details['security']['captcha_provider'] : 'recaptcha';
            $allowed_providers = array( 'recaptcha', 'turnstile' );

            return in_array( $provider, $allowed_providers, true ) ? $provider : 'recaptcha';
        }

        function get_captcha_site_key( $form_details ) {
            $provider = $this->get_captcha_provider( $form_details );

            if ( $provider === 'turnstile' ) {
                return (!empty( $form_details['security']['turnstile_site_key'] )) ? $form_details['security']['turnstile_site_key'] : '';
            }

            return (!empty( $form_details['security']['site_key'] )) ? $form_details['security']['site_key'] : '';
        }

        function get_captcha_secret_key( $form_details ) {
            $provider = $this->get_captcha_provider( $form_details );

            if ( $provider === 'turnstile' ) {
                return (!empty( $form_details['security']['turnstile_secret_key'] )) ? $form_details['security']['turnstile_secret_key'] : '';
            }

            return (!empty( $form_details['security']['secret_key'] )) ? $form_details['security']['secret_key'] : '';
        }

        function get_captcha_response_field( $provider ) {
            return ($provider === 'turnstile') ? 'cf-turnstile-response' : 'g-recaptcha-response';
        }

        function get_captcha_script_url( $provider ) {
            // These provider-hosted scripts are required to render the configured CAPTCHA widget.
            return ($provider === 'turnstile') ? 'https://challenges.cloudflare.com/turnstile/v0/api.js' : 'https://www.google.com/recaptcha/api.js'; // phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- External CAPTCHA service.
        }

        function enqueue_captcha_script( $provider ) {
            $handle = 'fpsml-captcha-' . $provider;
            wp_enqueue_script( $handle, $this->get_captcha_script_url( $provider ), array(), null, true );
            wp_script_add_data( $handle, 'strategy', 'defer' );
        }

        function verify_captcha_response( $provider, $captcha, $secret_key ) {
            if ( empty( $captcha ) || empty( $secret_key ) ) {
                return false;
            }

            if ( $provider === 'turnstile' ) {
                $request_body = array(
                    'secret' => $secret_key,
                    'response' => $captcha
                );
                if ( !empty( $_SERVER['REMOTE_ADDR'] ) && filter_var( wp_unslash( $_SERVER['REMOTE_ADDR'] ), FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
                    $request_body['remoteip'] = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
                }
                $verify_response = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', array( // phpcs:ignore PluginCheck.CodeAnalysis.Offloading.OffloadedContent -- Server-side CAPTCHA verification.
                    'body' => $request_body,
                    'timeout' => 15
                ) );
            } else {
                $verify_response = wp_remote_get( add_query_arg( array(
                    'secret' => $secret_key,
                    'response' => $captcha
                ), 'https://www.google.com/recaptcha/api/siteverify' ), array(
                    'timeout' => 15
                ) );
            }

            if ( is_wp_error( $verify_response ) ) {
                return false;
            }

            $verify_body = json_decode( wp_remote_retrieve_body( $verify_response ) );

            return (!empty( $verify_body->success ));
        }

        function default_from_email() {
            $domain_name = $_SERVER['HTTP_HOST'];
            return 'noreply@' . $domain_name;
        }

    }

    $GLOBALS['fpsml_library_obj'] = new FPSML_Library();
}
