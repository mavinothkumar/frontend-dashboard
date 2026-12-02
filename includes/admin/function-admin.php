<?php
/**
 * Admin Functions.
 *
 * @package Frontend Dashboard.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Common functions
 */

/**
 * Verify Nonce
 *
 * @param  array                 $request  (Added null in version 1.5)
 * @param  null | string | array $permission
 */
function fed_verify_nonce( $request = null, $permission = null ) {

	/**
	 * Added in version 1.5
	 */
	if ( null === $request ) {
		$request = isset( $_REQUEST ) ? wp_unslash( $_REQUEST ) : null;
	}

	if ( ! $request || ! isset( $request['fed_nonce'] ) ) {
		$message = __( 'Invalid Request - 700', 'frontend-dashboard' );
		wp_doing_ajax() ? wp_send_json_error( array( 'message' => esc_attr( $message ) ), 403 ) : wp_die( esc_attr( $message ), 403 );
	}

	if ( ! $request || ! wp_verify_nonce( $request['fed_nonce'], 'fed_nonce' ) ) {
		$message = __( 'Invalid Request - 701', 'frontend-dashboard' );
		wp_doing_ajax() ? wp_send_json_error( array( 'message' => esc_attr( $message ) ), 403 ) : wp_die( esc_attr( $message ), 403 );
	}

	if ( $request && null !== $permission ) {
		$user_role = fed_get_current_user_role_key();
		if ( is_string( $permission ) ) {
			$has_perm = ( $user_role === $permission ) || current_user_can( $permission );
			if ( ! $has_perm ) {
				$message = __( 'Invalid Request - 702', 'frontend-dashboard' );
				wp_doing_ajax() ? wp_send_json_error( array( 'message' => esc_attr( $message ) ), 403 ) : wp_die( esc_attr( $message ), 403 );
			}
		}
		if ( is_array( $permission ) && ! in_array( $user_role, $permission, true ) ) {
			$message = __( 'Invalid Request - 703', 'frontend-dashboard' );
			wp_doing_ajax() ? wp_send_json_error( array( 'message' => esc_attr( $message ) ), 403 ) : wp_die( esc_attr( $message ), 403 );
		}
	}
}

/**
 * Check for Nonce
 *
 * @param  array                 $request  Request.
 * @param  null | array | string $permission  Permission.
 *
 * @internal param string $nonce Nonce.
 * @internal param string $key Key.
 */
function fed_nonce_check( $request, $permission = null ) {
	_deprecated_function( __FUNCTION__, '1.4.11', 'fed_verify_nonce()' );
	fed_verify_nonce( $request, $permission );
}

/**
 * Show form fields on admin dashboard.
 *
 * @param  string $selected  Selected.
 *
 * @return string | array
 */
function fed_admin_user_profile_select( $selected = '' ) {
	$attr = array(
		'class'   => 'fed_admin_input_items',
		'options' => apply_filters(
			'fed_admin_input_item_options',
			array(
				'single_line' => array(
					'name'  => __( 'Single Line', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/single_line.png', BC_FED_PLUGIN ),
				),
				'multi_line'  => array(
					'name'  => __( 'Multi-Line', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/multi_line.png', BC_FED_PLUGIN ),
				),
				'number'      => array(
					'name'  => __( 'Number', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/number.png', BC_FED_PLUGIN ),
				),
				'email'       => array(
					'name'  => __( 'Email', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/email.png', BC_FED_PLUGIN ),
				),
				'checkbox'    => array(
					'name'  => __( 'Checkbox', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/checkbox.png', BC_FED_PLUGIN ),
				),
				'select'      => array(
					'name'  => __( 'Select', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/select.png', BC_FED_PLUGIN ),
				),
				'radio'       => array(
					'name'  => __( 'Radio', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/radio.png', BC_FED_PLUGIN ),
				),
				'password'    => array(
					'name'  => __( 'Password', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/password.png', BC_FED_PLUGIN ),
				),
				'url'         => array(
					'name'  => __( 'URL', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/url.png', BC_FED_PLUGIN ),
				),
				'date'        => array(
					'name'  => __( 'Date', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/date.png', BC_FED_PLUGIN ),
				),
				'file'        => array(
					'name'  => __( 'File', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/file.png', BC_FED_PLUGIN ),
				),
				'color'       => array(
					'name'  => __( 'Color', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/color.png', BC_FED_PLUGIN ),
				),
				'wp_editor'   => array(
					'name'  => __( 'WP Editor', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/wp_editor.png', BC_FED_PLUGIN ),
				),
				'label'       => array(
					'name'  => __( 'Label', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/label.png', BC_FED_PLUGIN ),
				),
				'table'       => array(
					'name'  => __( 'Table', 'frontend-dashboard' ),
					'image' => plugins_url( '/assets/admin/images/inputs/table.png', BC_FED_PLUGIN ),
				),
			)
		),
		'value'   => $selected,
	);

	return apply_filters( 'fed_admin_input_items', $attr );
}

/**
 * Enable or Disable.
 *
 * @param  string|bool $condition  Condition.
 *
 * @return string
 */
function fed_enable_disable( $condition = '' ) {
	if ( ( true === $condition ) || ( 'true' === $condition ) || 'enable' === $condition || 'Enable' === $condition ) {
		return '<div class="fed_enable"></div>';
	}

	return '<div class="fed_disable"></div>';
}

/**
 * Is Required.
 *
 * @param  string $condition  Condition.
 *
 * @return string
 */
function fed_is_required( $condition = '' ) {
	if ( $condition === true || $condition === 'true' || $condition === 'enable' || $condition === 'Enable' ) {
		return '<span class="bg-red-font">*</span>';
	}

	return '';
}

/**
 * Is True or False.
 *
 * @param  string $condition  Condition.
 *
 * @return bool
 */
function fed_is_true_false( $condition = '' ) {
	if ( $condition === true || $condition === 'true' || $condition === 'enable' || $condition === 'Enable' ) {
		return true;
	}

	return false;
}

/**
 * Profile Enable Disable.
 *
 * @param  string $condition  Condition.
 * @param  string $type  Type.
 *
 * @return array
 */
function fed_profile_enable_disable( $condition = '', $type = '' ) {
	$content = ' this field';
	if ( 'register' === $type ) {
		$content = 'Show Register Form';
	}
	if ( 'dashboard' === $type ) {
		$content = 'Show User Dashboard';
	}
	if ( 'user_profile' === $type ) {
		$content = 'Show User Profile Page';
	}

	if ( ( true === $condition ) || ( 'true' === $condition ) || 'enable' === $condition || 'Enable' === $condition ) {
		return array(
			'button'  => 'btn-primary',
			'title'   => 'Enabled',
			'content' => 'This option is enabled in ' . $content,
		);
	}

	return array(
		'button'  => 'btn-danger',
		'title'   => 'Disabled',
		'content' => 'This option is disabled in ' . $content,
	);
}

/**
 * Get Input Details.
 *
 * @param  array $attr  Attributes.
 *
 * @return string
 */
function fed_get_input_details( $attr ) {
	$input = '';

	switch ( $attr['input_type'] ) {
		case 'single_line':
			$input .= fed_form_single_line( $attr );
			break;

		case 'hidden':
			$input .= fed_form_hidden( $attr );
			break;

		case 'email':
			$input .= fed_form_email( $attr );
			break;

		case 'password':
			$input .= fed_form_password( $attr );
			break;

		case 'url':
			$input .= fed_form_url( $attr );
			break;

		case 'multi_line':
			$input .= fed_form_multi_line( $attr );
			break;

		case 'checkbox':
			$input .= fed_form_checkbox( $attr );
			break;

		case 'select':
			$input .= fed_form_select( $attr );
			break;

		case 'number':
			$input .= fed_form_number( $attr );
			break;

		case 'radio':
			$input .= fed_form_radio( $attr );
			break;

		case 'file':
		case 'files':
			$input .= fed_form_file( $attr );
			break;

		case 'date':
			$input .= fed_form_date( $attr );
			break;

		case 'color':
			$input .= fed_form_color( $attr );
			break;

		case 'wp_editor':
			$input .= fed_form_wp_editor( $attr );
			break;

		case 'label':
			$input .= fed_form_label( $attr );
			break;

		case 'table':
			$input .= fed_form_table( $attr );
			break;

	}

	return apply_filters( 'fed_custom_input_fields', $input, $attr );
}

/**
 * Get Input Group.
 *
 * @param  array $attr  Attribute.
 *
 * @return string
 */
function fed_get_input_group( $attr ) {
	if ( ! isset( $attr[0] ) || ! isset( $attr[1] ) ) {
		return 'INVALID FORMAT';
	}

	return '<div class="input-group fed_input_group">
                      ' . $attr[0] . '
                      <div class="input-group-btn">
                      ' . $attr[1] . '
                      </div>
                      </div>';
}

/**
 * Unified Field Options Parser.
 *
 * Seamlessly parses JSON objects/arrays, serialized PHP strings, multi-line strings,
 * and legacy pipe/comma delimited values into a normalized [key => label] array.
 *
 * @param  mixed $input_value  Raw option value in any supported format.
 * @return array Normalized associative array of [key => label].
 */
function fed_parse_field_options( $input_value ) {
	if ( empty( $input_value ) && '0' !== $input_value ) {
		return array();
	}

	// 1. Array handling
	if ( is_array( $input_value ) ) {
		$parsed  = array();
		$is_list = function_exists( 'array_is_list' )
			? array_is_list( $input_value )
			: ( array_keys( $input_value ) === range( 0, count( $input_value ) - 1 ) );

		foreach ( $input_value as $k => $v ) {
			if ( is_array( $v ) ) {
				$key                     = isset( $v['key'] ) ? $v['key'] : ( isset( $v['value'] ) ? $v['value'] : ( isset( $v['id'] ) ? $v['id'] : $k ) );
				$label                   = isset( $v['label'] ) ? $v['label'] : ( isset( $v['text'] ) ? $v['text'] : ( isset( $v['name'] ) ? $v['name'] : ( isset( $v['title'] ) ? $v['title'] : (string) reset( $v ) ) ) );
				$parsed[ (string) $key ] = (string) $label;
			} elseif ( $is_list && is_string( $v ) ) {
				$parsed[ (string) $v ] = (string) $v;
			} else {
				$parsed[ (string) $k ] = (string) $v;
			}
		}
		return $parsed;
	}

	if ( ! is_string( $input_value ) ) {
		return array();
	}

	$unslashed = function_exists( 'wp_unslash' ) ? wp_unslash( $input_value ) : stripslashes( $input_value );
	$trimmed   = trim( $unslashed );
	if ( '' === $trimmed ) {
		return array();
	}

	// 2. Serialized PHP string
	if ( ( str_starts_with( $trimmed, 'a:' ) || str_starts_with( $trimmed, 's:' ) || str_starts_with( $trimmed, 'O:' ) ) && @unserialize( $trimmed ) !== false ) {
		$unserialized = @unserialize( $trimmed );
		if ( is_array( $unserialized ) ) {
			return fed_parse_field_options( $unserialized );
		}
	}

	// 3. JSON format (array or object) - test multiple decoded variations
	$json_candidates = array(
		$trimmed,
		stripslashes( $trimmed ),
		html_entity_decode( $trimmed, ENT_QUOTES, 'UTF-8' ),
		stripslashes( html_entity_decode( $trimmed, ENT_QUOTES, 'UTF-8' ) ),
		trim( $input_value ),
	);

	foreach ( $json_candidates as $candidate ) {
		$cand_trimmed = trim( $candidate );
		if ( ( str_starts_with( $cand_trimmed, '[' ) && str_ends_with( $cand_trimmed, ']' ) ) ||
			( str_starts_with( $cand_trimmed, '{' ) && str_ends_with( $cand_trimmed, '}' ) ) ) {
			$json = json_decode( $cand_trimmed, true );
			if ( is_array( $json ) ) {
				return fed_parse_field_options( $json );
			}
		}
	}

	// 4. Multi-line and delimited strings
	$result = array();
	$lines  = preg_split( '/\r\n|\r|\n/', $trimmed );

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}

		$segments = array( $line );
		if ( substr_count( $line, '|' ) > 1 || ( substr_count( $line, '|' ) >= 1 && substr_count( $line, ',' ) >= 1 ) ) {
			$segments = explode( '|', $line );
		}

		foreach ( $segments as $segment ) {
			$segment = trim( $segment );
			if ( '' === $segment ) {
				continue;
			}

			if ( strpos( $segment, '=>' ) !== false ) {
				$parts = explode( '=>', $segment, 2 );
				$key   = trim( $parts[0] );
				$label = trim( $parts[1] );
			} elseif ( strpos( $segment, '|' ) !== false ) {
				$parts = explode( '|', $segment, 2 );
				$key   = trim( $parts[0] );
				$label = trim( $parts[1] );
			} elseif ( strpos( $segment, ',' ) !== false ) {
				$parts = explode( ',', $segment, 2 );
				$key   = trim( $parts[0] );
				$label = trim( $parts[1] );
			} elseif ( strpos( $segment, ':' ) !== false ) {
				$parts = explode( ':', $segment, 2 );
				$key   = trim( $parts[0] );
				$label = trim( $parts[1] );
			} else {
				$key   = $segment;
				$label = $segment;
			}

			if ( '' !== $key || '' !== $label ) {
				if ( '' === $key ) {
					$key = $label;
				}
				if ( '' === $label ) {
					$label = $key;
				}
				$result[ (string) $key ] = (string) $label;
			}
		}
	}

	return $result;
}

/**
 * Get Select Option Value.
 *
 * @param  string|array $input_value  Input Value.
 * @return array
 */
function fed_get_select_option_value( $input_value ) {
	return fed_parse_field_options( $input_value );
}

/**
 * Get Radio Option Value.
 *
 * @param  string|array $input_value  Input Value.
 * @return array
 */
function fed_get_radio_option_value( $input_value ) {
	return fed_parse_field_options( $input_value );
}

/**
 * Get all user roles.
 *
 * @return array
 */
function fed_get_user_roles() {
	if ( ! function_exists( 'get_editable_roles' ) ) {
		require_once ABSPATH . 'wp-admin/includes/user.php';
	}
	$user_roles = get_editable_roles();
	$roles      = array();
	foreach ( $user_roles as $key => $user_role ) {
		$roles[ $key ] = $user_role['name'];
	}

	return $roles;
}

/**
 * Get all Extra user roles.
 */
function fed_get_extra_user_roles() {
	$user_roles = fed_get_user_roles();

	return array_diff( $user_roles, fed_default_user_roles() );
}

/**
 * Get Use roles without admin.
 *
 * @return array
 */
function fed_get_user_roles_without_admin() {
	$user_roles = fed_get_user_roles();
	unset( $user_roles['administrator'] );

	return $user_roles;
}

/**
 * Default user roles
 */
function fed_default_user_roles() {
	return array(
		'administrator' => 'Administrator',
		'editor'        => 'Editor',
		'author'        => 'Author',
		'contributor'   => 'Contributor',
		'subscriber'    => 'Subscriber',
	);
}

/**
 * Get Default value for User Profile
 *
 * @param  string $action  Action.
 *
 * @return array
 */
function fed_get_empty_value_for_user_profile( $action ) {
	$default = array(
		'label_name'     => '',
		'input_order'    => '',
		'is_required'    => '',
		'input_type'     => '',
		'input_meta'     => '',
		'placeholder'    => '',
		'class_name'     => '',
		'id_name'        => '',
		'input_size'     => '',
		'input_value'    => '',
		'input_location' => '',
		'input_min'      => '',
		'input_max'      => '',
		'input_step'     => '',
		'input_row'      => '',
		'tooltip_body'   => '',
		'is_tooltip'     => 'no',
		'post_type'      => 'post',
		'user_role'      => array_keys( fed_get_user_roles() ),
	);

	$default['extended'] = fed_default_extended_fields();

	$user_profile = array(
		'show_register'     => '',
		'show_dashboard'    => '',
		'menu'              => 'profile',
		'show_user_profile' => 'Enable',
	);

	if ( 'profile' == $action ) {
		$default_value = array_merge( $default, $user_profile );
	} else {
		$default_value = $default;
	}

	apply_filters( 'fed_empty_value_for_user_profile', $default_value );

	return $default_value;
}

/**
 * Process User Profile.
 *
 * @param  array  $row  User Profiles.
 * @param  string $action  Action.
 * @param  string $update  Status.
 *
 * @return array
 */
function fed_process_user_profile( $row, $action, $update = 'no' ) {
	$default = array(
		'id'             => isset( $row['id'] ) ? (int) $row['id'] : ( isset( $row['input_id'] ) ? (int) $row['input_id'] : '' ),
		'label_name'     => isset( $row['label_name'] ) ? sanitize_text_field(
			htmlentities( $row['label_name'] )
		) : '',
		'input_order'    => isset( $row['input_order'] ) ? sanitize_text_field( $row['input_order'] ) : '',
		'is_required'    => isset( $row['is_required'] ) ? sanitize_text_field( $row['is_required'] ) : 'false',
		'placeholder'    => isset( $row['placeholder'] ) ? sanitize_text_field( $row['placeholder'] ) : '',
		'class_name'     => isset( $row['class_name'] ) ? sanitize_text_field( $row['class_name'] ) : '',
		'id_name'        => isset( $row['id_name'] ) ? sanitize_text_field( $row['id_name'] ) : '',
		'input_value'    => isset( $row['input_value'] ) ? ( function_exists( 'wp_unslash' ) ? wp_unslash( $row['input_value'] ) : stripslashes( $row['input_value'] ) ) : '',
		'input_location' => isset( $row['location'] ) ? sanitize_text_field( $row['location'] ) : '',
		'input_min'      => isset( $row['input_min'] ) ? sanitize_text_field( $row['input_min'] ) : '',
		'input_max'      => isset( $row['input_max'] ) ? sanitize_text_field( $row['input_max'] ) : '',
		'input_step'     => isset( $row['input_step'] ) ? sanitize_text_field( $row['input_step'] ) : '',
		'input_row'      => isset( $row['input_row'] ) ? sanitize_text_field( $row['input_row'] ) : '',
		'tooltip_body'   => isset( $row['tooltip_body'] ) ? sanitize_textarea_field( $row['tooltip_body'] ) : '',
		'is_tooltip'     => ! empty( $row['tooltip_body'] ) ? 'yes' : ( isset( $row['is_tooltip'] ) ? sanitize_text_field( $row['is_tooltip'] ) : 'no' ),
		'input_type'     => isset( $row['input_type'] ) ? sanitize_text_field( $row['input_type'] ) : '',
		'input_meta'     => isset( $row['input_meta'] ) ? sanitize_text_field( $row['input_meta'] ) : '',

		'user_role'      => ! empty( $row['user_role'] )
			? ( is_string( $row['user_role'] )
				? ( 'yes' === $update ? $row['user_role'] : maybe_unserialize( $row['user_role'] ) )
				: ( 'yes' === $update ? serialize( array_keys( (array) $row['user_role'] ) ) : array_keys( (array) $row['user_role'] ) ) )
			: ( 'yes' === $update ? serialize( array() ) : array() ),
	);

	$field_width      = '100';
	$default_val      = '';
	$post_placement   = 'below_content';
	$taxonomy_binding = '';
	$validation       = array();
	if ( isset( $row['extended'] ) ) {
		if ( is_array( $row['extended'] ) ) {
			if ( isset( $row['extended']['field_width'] ) ) {
				$field_width = sanitize_text_field( $row['extended']['field_width'] );
			}
			if ( isset( $row['extended']['default_value'] ) ) {
				$default_val = sanitize_text_field( $row['extended']['default_value'] );
			}
			if ( isset( $row['extended']['post_placement'] ) ) {
				$raw_placement  = sanitize_key( $row['extended']['post_placement'] );
				$post_placement = in_array( $raw_placement, array( 'above_content', 'below_content', 'sidebar' ), true ) ? $raw_placement : 'below_content';
			}
			if ( isset( $row['extended']['taxonomy_binding'] ) ) {
				$taxonomy_binding = sanitize_key( $row['extended']['taxonomy_binding'] );
			}
			if ( isset( $row['extended']['validation'] ) && is_array( $row['extended']['validation'] ) ) {
				$raw_v      = $row['extended']['validation'];
				$validation = array(
					'pattern'       => isset( $raw_v['pattern'] ) ? trim( sanitize_text_field( wp_unslash( $raw_v['pattern'] ) ) ) : '',
					'pattern_error' => isset( $raw_v['pattern_error'] ) ? sanitize_text_field( wp_unslash( $raw_v['pattern_error'] ) ) : '',
					'minlength'     => isset( $raw_v['minlength'] ) && '' !== $raw_v['minlength'] ? absint( $raw_v['minlength'] ) : '',
					'maxlength'     => isset( $raw_v['maxlength'] ) && '' !== $raw_v['maxlength'] ? absint( $raw_v['maxlength'] ) : '',
					'min'           => isset( $raw_v['min'] ) && '' !== $raw_v['min'] ? sanitize_text_field( $raw_v['min'] ) : '',
					'max'           => isset( $raw_v['max'] ) && '' !== $raw_v['max'] ? sanitize_text_field( $raw_v['max'] ) : '',
					'step'          => isset( $raw_v['step'] ) && '' !== $raw_v['step'] ? sanitize_text_field( $raw_v['step'] ) : '',
				);
			}
		} elseif ( is_string( $row['extended'] ) ) {
			$tmp_ext = maybe_unserialize( $row['extended'] );
			if ( is_array( $tmp_ext ) ) {
				if ( isset( $tmp_ext['field_width'] ) ) {
					$field_width = sanitize_text_field( $tmp_ext['field_width'] );
				}
				if ( isset( $tmp_ext['default_value'] ) ) {
					$default_val = sanitize_text_field( $tmp_ext['default_value'] );
				}
				if ( isset( $tmp_ext['post_placement'] ) ) {
					$raw_placement  = sanitize_key( $tmp_ext['post_placement'] );
					$post_placement = in_array( $raw_placement, array( 'above_content', 'below_content', 'sidebar' ), true ) ? $raw_placement : 'below_content';
				}
				if ( isset( $tmp_ext['taxonomy_binding'] ) ) {
					$taxonomy_binding = sanitize_key( $tmp_ext['taxonomy_binding'] );
				}
				if ( isset( $tmp_ext['validation'] ) && is_array( $tmp_ext['validation'] ) ) {
					$validation = $tmp_ext['validation'];
				}
			}
		}
	}

	if ( isset( $validation['min'] ) && '' !== $validation['min'] ) {
		$default['input_min'] = $validation['min'];
	}
	if ( isset( $validation['max'] ) && '' !== $validation['max'] ) {
		$default['input_max'] = $validation['max'];
	}
	if ( isset( $validation['step'] ) && '' !== $validation['step'] ) {
		$default['input_step'] = $validation['step'];
	}

	if ( $update === 'yes' ) {
		$extended            = array(
			'disable_user_access' => isset( $row['extended']['disable_user_access'] ) ? wp_kses_post( $row['extended']['disable_user_access'] ) : '',
			'field_width'         => $field_width,
			'default_value'       => $default_val,
			'post_placement'      => $post_placement,
			'taxonomy_binding'    => $taxonomy_binding,
			'validation'          => $validation,
		);
		$default['extended'] = serialize( $extended );
	} else {
		$default['extended'] = $row['extended'];
		if ( is_string( $row['extended'] ) ) {
			$default['extended'] = unserialize( $row['extended'] );
		}
		if ( is_array( $default['extended'] ) ) {
			if ( ! isset( $default['extended']['field_width'] ) ) {
				$default['extended']['field_width'] = $field_width;
			}
			if ( ! isset( $default['extended']['default_value'] ) ) {
				$default['extended']['default_value'] = $default_val;
			}
			if ( ! isset( $default['extended']['post_placement'] ) ) {
				$default['extended']['post_placement'] = $post_placement;
			}
			if ( ! isset( $default['extended']['taxonomy_binding'] ) ) {
				$default['extended']['taxonomy_binding'] = $taxonomy_binding;
			}
			if ( ! isset( $default['extended']['validation'] ) ) {
				$default['extended']['validation'] = $validation;
			}
		}
	}

	if ( $action === 'post' ) {
		$default['post_type'] = ( isset( $row['post_type'] ) && fed_check_post_type(
			$row['post_type']
		) ) ? sanitize_text_field( $row['post_type'] ) : 'post';
	}
	if ( $row['input_type'] === 'select' ) {
		if ( $update === 'yes' ) {
			$extended            = array(
				'multiple'            => isset( $row['extended']['multiple'] ) ? sanitize_text_field(
					$row['extended']['multiple']
				) : 'no',
				'disable_user_access' => isset( $row['extended']['disable_user_access'] ) ? wp_kses_post( $row['extended']['disable_user_access'] ) : '',
				'field_width'         => $field_width,
				'default_value'       => $default_val,
				'post_placement'      => $post_placement,
				'taxonomy_binding'    => $taxonomy_binding,
				'validation'          => $validation,
			);
			$default['extended'] = serialize( $extended );
		} else {
			$default['extended'] = $row['extended'];
			if ( is_string( $row['extended'] ) ) {
				$default['extended'] = unserialize( $row['extended'] );
			}
			if ( is_array( $default['extended'] ) ) {
				if ( ! isset( $default['extended']['field_width'] ) ) {
					$default['extended']['field_width'] = $field_width;
				}
				if ( ! isset( $default['extended']['default_value'] ) ) {
					$default['extended']['default_value'] = $default_val;
				}
				if ( ! isset( $default['extended']['post_placement'] ) ) {
					$default['extended']['post_placement'] = $post_placement;
				}
				if ( ! isset( $default['extended']['taxonomy_binding'] ) ) {
					$default['extended']['taxonomy_binding'] = $taxonomy_binding;
				}
				if ( ! isset( $default['extended']['validation'] ) ) {
					$default['extended']['validation'] = $validation;
				}
			}
		}
	}

	if ( $row['input_type'] === 'checkbox' ) {
		if ( $update === 'yes' ) {
			$extended            = array(
				'label'               => isset( $row['extended']['label'] ) ? wp_kses_post( $row['extended']['label'] ) : '',
				'disable_user_access' => isset( $row['extended']['disable_user_access'] ) ? wp_kses_post( $row['extended']['disable_user_access'] ) : '',
				'field_width'         => $field_width,
				'default_value'       => $default_val,
				'post_placement'      => $post_placement,
				'taxonomy_binding'    => $taxonomy_binding,
				'validation'          => $validation,
			);
			$default['extended'] = serialize( $extended );
		} else {
			$default['extended'] = $row['extended'];
			if ( is_string( $row['extended'] ) ) {
				$default['extended'] = unserialize( $row['extended'] );
			}
			if ( is_array( $default['extended'] ) ) {
				if ( ! isset( $default['extended']['field_width'] ) ) {
					$default['extended']['field_width'] = $field_width;
				}
				if ( ! isset( $default['extended']['default_value'] ) ) {
					$default['extended']['default_value'] = $default_val;
				}
				if ( ! isset( $default['extended']['post_placement'] ) ) {
					$default['extended']['post_placement'] = $post_placement;
				}
				if ( ! isset( $default['extended']['taxonomy_binding'] ) ) {
					$default['extended']['taxonomy_binding'] = $taxonomy_binding;
				}
				if ( ! isset( $default['extended']['validation'] ) ) {
					$default['extended']['validation'] = $validation;
				}
			}
		}
	}

	if ( $row['input_type'] === 'date' ) {
		if ( isset( $row['extended'] ) ) {
			if ( $update === 'yes' ) {
				$extended            = array(
					'date_format'         => isset( $row['extended']['date_format'] ) ? sanitize_text_field( $row['extended']['date_format'] ) : 'd-m-Y',
					'enable_time'         => isset( $row['extended']['enable_time'] ) ? sanitize_text_field( $row['extended']['enable_time'] ) : 'false',
					'date_mode'           => isset( $row['extended']['date_mode'] ) ? sanitize_text_field( $row['extended']['date_mode'] ) : 'single',
					'time_24hr'           => isset( $row['extended']['time_24hr'] ) ? sanitize_text_field( $row['extended']['time_24hr'] ) : 'true',
					'enable_seconds'      => isset( $row['extended']['enable_seconds'] ) ? sanitize_text_field( $row['extended']['enable_seconds'] ) : 'false',
					'min_date'            => isset( $row['extended']['min_date'] ) ? sanitize_text_field( $row['extended']['min_date'] ) : '',
					'max_date'            => isset( $row['extended']['max_date'] ) ? sanitize_text_field( $row['extended']['max_date'] ) : '',
					'disable_user_access' => isset( $row['extended']['disable_user_access'] ) ? wp_kses_post( $row['extended']['disable_user_access'] ) : '',
					'field_width'         => $field_width,
					'default_value'       => $default_val,
					'post_placement'      => $post_placement,
					'validation'          => $validation,
				);
				$default['extended'] = serialize( $extended );
			} else {
				if ( is_string( $row['extended'] ) ) {
					$default['extended'] = unserialize( $row['extended'] );
				}
				if ( is_array( $row['extended'] ) ) {
					$default['extended'] = $row['extended'];
				}
				if ( is_array( $default['extended'] ) ) {
					if ( ! isset( $default['extended']['field_width'] ) ) {
						$default['extended']['field_width'] = $field_width;
					}
					if ( ! isset( $default['extended']['default_value'] ) ) {
						$default['extended']['default_value'] = $default_val;
					}
					if ( ! isset( $default['extended']['validation'] ) ) {
						$default['extended']['validation'] = $validation;
					}
				}
			}
		} else {
			$default['extended'] = fed_default_extended_fields();
		}
	}

	$default = apply_filters( 'fed_process_form_fields', $default, $row, $action, $update );

	if ( 'profile' === $action ) {
		$user_profile = array(
			'show_register'     => fed_filter_show_register( $row ),
			'show_dashboard'    => isset( $row['show_dashboard'] ) ? sanitize_text_field(
				$row['show_dashboard']
			) : 'Disable',
			'menu'              => isset( $row['menu'] ) ? sanitize_text_field( $row['menu'] ) : 'profile',
			'show_user_profile' => isset( $row['show_user_profile'] ) ? sanitize_text_field(
				$row['show_user_profile']
			) : 'Enable',

		);
		$default_value = array_merge( $default, $user_profile );
	} else {
		$default_value = $default;
	}

		return $default_value;
}

		/**
		 * Process Menu

		 * Normalize icon class string to prevent missing spaces or malformed prefixes.
		 *
		 * @param string $icon Icon class string.
		 * @return string
		 */
function fed_normalize_icon_class( $icon ) {
	$icon = trim( (string) $icon );
	if ( empty( $icon ) || 'ERROR' === $icon ) {
		return 'fas fa-link';
	}
	// Correct missing space e.g. fasfa-xxx -> fas fa-xxx, fafa-xxx -> fa fa-xxx
	$icon = preg_replace( '/^(fa[sbr]?)(fa-)/i', '$1 $2', $icon );
	if ( 0 === strpos( $icon, 'fa-' ) ) {
		$icon = 'fas ' . $icon;
	}
	return $icon;
}

		/**
		 * Process Menu.
		 *
		 * @param  array $row  Menu Items.
		 *
		 * @return array
		 */
function fed_process_menu( $row ) {
	$menu_name     = isset( $row['fed_menu_name'] ) ? sanitize_text_field( trim( $row['fed_menu_name'] ) ) : 'ERROR';
	$default_value = array(
		'menu_slug'         => isset( $row['fed_menu_slug'] ) ? sanitize_key( trim( $row['fed_menu_slug'] ) ) : 'ERROR',
		'menu'              => $menu_name,
		'menu_name'         => $menu_name,
		'menu_image_id'     => isset( $row['menu_image_id'] ) ? fed_normalize_icon_class( sanitize_text_field( trim( $row['menu_image_id'] ) ) ) : 'fas fa-link',
		'show_user_profile' => isset( $row['show_user_profile'] ) ? sanitize_text_field(
			trim( $row['show_user_profile'] )
		) : 'Enable',
		'menu_order'        => isset( $row['fed_menu_order'] ) ? sanitize_text_field( trim( $row['fed_menu_order'] ) ) : '9',
		'user_role'         => ( isset( $row['user_role'] ) && ! empty( $row['user_role'] ) ) ? ( is_string(
			$row['user_role']
		) ? unserialize( $row['user_role'] ) : serialize( array_keys( $row['user_role'] ) ) ) : '',
		'extended'          => isset( $row['extended'] ) ? sanitize_text_field( $row['extended'] ) : '',
		'menu_key'          => isset( $row['fed_menu_key'] ) ? sanitize_text_field( $row['fed_menu_key'] ) : null,
		'menu_value'        => '',
	);

	if ( isset( $row['fed_menu_key'] ) && 'yes' === $row['fed_menu_key'] && isset( $row['fed_menu_value'] ) ) {
		$default_value['menu_value'] = sanitize_text_field( $row['fed_menu_value'] );
	} elseif ( isset( $row['fed_menu_key'] ) && 'url' === $row['fed_menu_key'] ) {
		if ( isset( $row['fed_menu_value_url'] ) && is_array( $row['fed_menu_value_url'] ) ) {
			$target                      = isset( $row['fed_menu_value_url']['target'] ) && in_array( $row['fed_menu_value_url']['target'], array( '_blank', '_self' ), true )
				? $row['fed_menu_value_url']['target']
				: '_self';
			$url                         = isset( $row['fed_menu_value_url']['url'] ) ? esc_url_raw( trim( $row['fed_menu_value_url']['url'] ) ) : '';
			$default_value['menu_value'] = serialize(
				array(
					'target' => $target,
					'url'    => $url,
				)
			);
		} elseif ( isset( $row['fed_menu_value_url'] ) && is_string( $row['fed_menu_value_url'] ) ) {
			$default_value['menu_value'] = serialize(
				array(
					'target' => '_self',
					'url'    => esc_url_raw( trim( $row['fed_menu_value_url'] ) ),
				)
			);
		} elseif ( isset( $row['fed_menu_value'] ) && ! empty( $row['fed_menu_value'] ) ) {
			$unserialized = maybe_unserialize( $row['fed_menu_value'] );
			if ( is_array( $unserialized ) && isset( $unserialized['url'] ) ) {
				$default_value['menu_value'] = serialize(
					array(
						'target' => isset( $unserialized['target'] ) && in_array( $unserialized['target'], array( '_blank', '_self' ), true ) ? $unserialized['target'] : '_self',
						'url'    => esc_url_raw( trim( $unserialized['url'] ) ),
					)
				);
			} elseif ( is_string( $row['fed_menu_value'] ) ) {
				$default_value['menu_value'] = serialize(
					array(
						'target' => '_self',
						'url'    => esc_url_raw( trim( $row['fed_menu_value'] ) ),
					)
				);
			}
		}
	}

	return apply_filters( 'fed_process_menu', $default_value, $row );
}

		/**
		 * Convert comma separated and new line into key value pair.
		 *
		 * @param  string $text  String.
		 *
		 * @return array
		 */
function fed_convert_comma_separated_key_value( $text ) {
	return fed_parse_field_options( $text );
}

		/**
		 * Check is the field is belongs to extra profile.
		 *
		 * @param  string $meta_key  Meta Key.
		 *
		 * @return bool
		 */
function fed_check_field_is_belongs_to_extra( $meta_key = '' ) {

	if ( '' == $meta_key ) {
		return false;
	}
	$user_data = fed_get_user_profile_default_meta_values();

	$key = array_reduce(
		$user_data,
		function ( $result, $item ) {
			$result[] = $item['input_meta'];

			return $result;
		},
		array()
	);

	if ( in_array( $meta_key, $key, false ) ) {
		return true;
	}

	return false;
}

		/**
		 * Validation to No Update Fields.
		 *
		 * @return array
		 */
function fed_no_update_fields() {
	$fields = array(
		'user_login',
	);

	return apply_filters( 'fed_no_update_fields', $fields );
}

		/**
		 * Changing Archive page author
		 *
		 * @param  string $single_template  Template.
		 *
		 * @return string
		 */
function get_custom_post_type_archive_template( $single_template ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['fed_user_profile'] ) || is_author() ) {
		$single_template = apply_filters(
			'fed_change_author_frontend_page',
			BC_FED_PLUGIN_DIR
		) . '/templates/author.php';

	}

	return $single_template;
}

		add_filter( 'archive_template', 'get_custom_post_type_archive_template' );

		/**
		 * Font Awesome List.
		 */
function fed_font_awesome_list() {
	return array(
		'fas fa-address-book'                        => 'f2b9',
		'fas fa-address-card'                        => 'f2bb',
		'fas fa-adjust'                              => 'f042',
		'fas fa-align-center'                        => 'f037',
		'fas fa-align-justify'                       => 'f039',
		'fas fa-align-left'                          => 'f036',
		'fas fa-align-right'                         => 'f038',
		'fas fa-allergies'                           => 'f461',
		'fas fa-ambulance'                           => 'f0f9',
		'fas fa-american-sign-language-interpreting' => 'f2a3',
		'fas fa-anchor'                              => 'f13d',
		'fas fa-angle-double-down'                   => 'f103',
		'fas fa-angle-double-left'                   => 'f100',
		'fas fa-angle-double-right'                  => 'f101',
		'fas fa-angle-double-up'                     => 'f102',
		'fas fa-angle-down'                          => 'f107',
		'fas fa-angle-left'                          => 'f104',
		'fas fa-angle-right'                         => 'f105',
		'fas fa-angle-up'                            => 'f106',
		'fas fa-archive'                             => 'f187',
		'fas fa-arrow-alt-circle-down'               => 'f358',
		'fas fa-arrow-alt-circle-left'               => 'f359',
		'fas fa-arrow-alt-circle-right'              => 'f35a',
		'fas fa-arrow-alt-circle-up'                 => 'f35b',
		'fas fa-arrow-circle-down'                   => 'f0ab',
		'fas fa-arrow-circle-left'                   => 'f0a8',
		'fas fa-arrow-circle-right'                  => 'f0a9',
		'fas fa-arrow-circle-up'                     => 'f0aa',
		'fas fa-arrow-down'                          => 'f063',
		'fas fa-arrow-left'                          => 'f060',
		'fas fa-arrow-right'                         => 'f061',
		'fas fa-arrow-up'                            => 'f062',
		'fas fa-arrows-alt'                          => 'f0b2',
		'fas fa-arrows-alt-h'                        => 'f337',
		'fas fa-arrows-alt-v'                        => 'f338',
		'fas fa-assistive-listening-systems'         => 'f2a2',
		'fas fa-asterisk'                            => 'f069',
		'fas fa-at'                                  => 'f1fa',
		'fas fa-audio-description'                   => 'f29e',
		'fas fa-backward'                            => 'f04a',
		'fas fa-balance-scale'                       => 'f24e',
		'fas fa-ban'                                 => 'f05e',
		'fas fa-band-aid'                            => 'f462',
		'fas fa-barcode'                             => 'f02a',
		'fas fa-bars'                                => 'f0c9',
		'fas fa-baseball-ball'                       => 'f433',
		'fas fa-basketball-ball'                     => 'f434',
		'fas fa-bath'                                => 'f2cd',
		'fas fa-battery-empty'                       => 'f244',
		'fas fa-battery-full'                        => 'f240',
		'fas fa-battery-half'                        => 'f242',
		'fas fa-battery-quarter'                     => 'f243',
		'fas fa-battery-three-quarters'              => 'f241',
		'fas fa-bed'                                 => 'f236',
		'fas fa-beer'                                => 'f0fc',
		'fas fa-bell'                                => 'f0f3',
		'fas fa-bell-slash'                          => 'f1f6',
		'fas fa-bicycle'                             => 'f206',
		'fas fa-binoculars'                          => 'f1e5',
		'fas fa-birthday-cake'                       => 'f1fd',
		'fas fa-blender'                             => 'f517',
		'fas fa-blind'                               => 'f29d',
		'fas fa-bold'                                => 'f032',
		'fas fa-bolt'                                => 'f0e7',
		'fas fa-bomb'                                => 'f1e2',
		'fas fa-book'                                => 'f02d',
		'fas fa-book-open'                           => 'f518',
		'fas fa-bookmark'                            => 'f02e',
		'fas fa-bowling-ball'                        => 'f436',
		'fas fa-box'                                 => 'f466',
		'fas fa-box-open'                            => 'f49e',
		'fas fa-boxes'                               => 'f468',
		'fas fa-braille'                             => 'f2a1',
		'fas fa-briefcase'                           => 'f0b1',
		'fas fa-briefcase-medical'                   => 'f469',
		'fas fa-broadcast-tower'                     => 'f519',
		'fas fa-broom'                               => 'f51a',
		'fas fa-bug'                                 => 'f188',
		'fas fa-building'                            => 'f1ad',
		'fas fa-bullhorn'                            => 'f0a1',
		'fas fa-bullseye'                            => 'f140',
		'fas fa-burn'                                => 'f46a',
		'fas fa-bus'                                 => 'f207',
		'fas fa-calculator'                          => 'f1ec',
		'fas fa-calendar'                            => 'f133',
		'fas fa-calendar-alt'                        => 'f073',
		'fas fa-calendar-check'                      => 'f274',
		'fas fa-calendar-minus'                      => 'f272',
		'fas fa-calendar-plus'                       => 'f271',
		'fas fa-calendar-times'                      => 'f273',
		'fas fa-camera'                              => 'f030',
		'fas fa-camera-retro'                        => 'f083',
		'fas fa-capsules'                            => 'f46b',
		'fas fa-car'                                 => 'f1b9',
		'fas fa-caret-down'                          => 'f0d7',
		'fas fa-caret-left'                          => 'f0d9',
		'fas fa-caret-right'                         => 'f0da',
		'fas fa-caret-square-down'                   => 'f150',
		'fas fa-caret-square-left'                   => 'f191',
		'fas fa-caret-square-right'                  => 'f152',
		'fas fa-caret-square-up'                     => 'f151',
		'fas fa-caret-up'                            => 'f0d8',
		'fas fa-cart-arrow-down'                     => 'f218',
		'fas fa-cart-plus'                           => 'f217',
		'fas fa-certificate'                         => 'f0a3',
		'fas fa-chalkboard'                          => 'f51b',
		'fas fa-chalkboard-teacher'                  => 'f51c',
		'fas fa-chart-area'                          => 'f1fe',
		'fas fa-chart-bar'                           => 'f080',
		'fas fa-chart-line'                          => 'f201',
		'fas fa-chart-pie'                           => 'f200',
		'fas fa-check'                               => 'f00c',
		'fas fa-check-circle'                        => 'f058',
		'fas fa-check-square'                        => 'f14a',
		'fas fa-chess'                               => 'f439',
		'fas fa-chess-bishop'                        => 'f43a',
		'fas fa-chess-board'                         => 'f43c',
		'fas fa-chess-king'                          => 'f43f',
		'fas fa-chess-knight'                        => 'f441',
		'fas fa-chess-pawn'                          => 'f443',
		'fas fa-chess-queen'                         => 'f445',
		'fas fa-chess-rook'                          => 'f447',
		'fas fa-chevron-circle-down'                 => 'f13a',
		'fas fa-chevron-circle-left'                 => 'f137',
		'fas fa-chevron-circle-right'                => 'f138',
		'fas fa-chevron-circle-up'                   => 'f139',
		'fas fa-chevron-down'                        => 'f078',
		'fas fa-chevron-left'                        => 'f053',
		'fas fa-chevron-right'                       => 'f054',
		'fas fa-chevron-up'                          => 'f077',
		'fas fa-child'                               => 'f1ae',
		'fas fa-church'                              => 'f51d',
		'fas fa-circle'                              => 'f111',
		'fas fa-circle-notch'                        => 'f1ce',
		'fas fa-clipboard'                           => 'f328',
		'fas fa-clipboard-check'                     => 'f46c',
		'fas fa-clipboard-list'                      => 'f46d',
		'fas fa-clock'                               => 'f017',
		'fas fa-clone'                               => 'f24d',
		'fas fa-closed-captioning'                   => 'f20a',
		'fas fa-cloud'                               => 'f0c2',
		'fas fa-cloud-download-alt'                  => 'f381',
		'fas fa-cloud-upload-alt'                    => 'f382',
		'fas fa-code'                                => 'f121',
		'fas fa-code-branch'                         => 'f126',
		'fas fa-coffee'                              => 'f0f4',
		'fas fa-cog'                                 => 'f013',
		'fas fa-cogs'                                => 'f085',
		'fas fa-coins'                               => 'f51e',
		'fas fa-columns'                             => 'f0db',
		'fas fa-comment'                             => 'f075',
		'fas fa-comment-alt'                         => 'f27a',
		'fas fa-comment-dots'                        => 'f4ad',
		'fas fa-comment-slash'                       => 'f4b3',
		'fas fa-comments'                            => 'f086',
		'fas fa-compact-disc'                        => 'f51f',
		'fas fa-compass'                             => 'f14e',
		'fas fa-compress'                            => 'f066',
		'fas fa-copy'                                => 'f0c5',
		'fas fa-copyright'                           => 'f1f9',
		'fas fa-couch'                               => 'f4b8',
		'fas fa-credit-card'                         => 'f09d',
		'fas fa-crop'                                => 'f125',
		'fas fa-crosshairs'                          => 'f05b',
		'fas fa-crow'                                => 'f520',
		'fas fa-crown'                               => 'f521',
		'fas fa-cube'                                => 'f1b2',
		'fas fa-cubes'                               => 'f1b3',
		'fas fa-cut'                                 => 'f0c4',
		'fas fa-database'                            => 'f1c0',
		'fas fa-deaf'                                => 'f2a4',
		'fas fa-desktop'                             => 'f108',
		'fas fa-diagnoses'                           => 'f470',
		'fas fa-dice'                                => 'f522',
		'fas fa-dice-five'                           => 'f523',
		'fas fa-dice-four'                           => 'f524',
		'fas fa-dice-one'                            => 'f525',
		'fas fa-dice-six'                            => 'f526',
		'fas fa-dice-three'                          => 'f527',
		'fas fa-dice-two'                            => 'f528',
		'fas fa-divide'                              => 'f529',
		'fas fa-dna'                                 => 'f471',
		'fas fa-dollar-sign'                         => 'f155',
		'fas fa-dolly'                               => 'f472',
		'fas fa-dolly-flatbed'                       => 'f474',
		'fas fa-donate'                              => 'f4b9',
		'fas fa-door-closed'                         => 'f52a',
		'fas fa-door-open'                           => 'f52b',
		'fas fa-dot-circle'                          => 'f192',
		'fas fa-dove'                                => 'f4ba',
		'fas fa-download'                            => 'f019',
		'fas fa-dumbbell'                            => 'f44b',
		'fas fa-edit'                                => 'f044',
		'fas fa-eject'                               => 'f052',
		'fas fa-ellipsis-h'                          => 'f141',
		'fas fa-ellipsis-v'                          => 'f142',
		'fas fa-envelope'                            => 'f0e0',
		'fas fa-envelope-open'                       => 'f2b6',
		'fas fa-envelope-square'                     => 'f199',
		'fas fa-equals'                              => 'f52c',
		'fas fa-eraser'                              => 'f12d',
		'fas fa-euro-sign'                           => 'f153',
		'fas fa-exchange-alt'                        => 'f362',
		'fas fa-exclamation'                         => 'f12a',
		'fas fa-exclamation-circle'                  => 'f06a',
		'fas fa-exclamation-triangle'                => 'f071',
		'fas fa-expand'                              => 'f065',
		'fas fa-expand-arrows-alt'                   => 'f31e',
		'fas fa-external-link-alt'                   => 'f35d',
		'fas fa-external-link-square-alt'            => 'f360',
		'fas fa-eye'                                 => 'f06e',
		'fas fa-eye-dropper'                         => 'f1fb',
		'fas fa-eye-slash'                           => 'f070',
		'fas fa-fast-backward'                       => 'f049',
		'fas fa-fast-forward'                        => 'f050',
		'fas fa-fax'                                 => 'f1ac',
		'fas fa-feather'                             => 'f52d',
		'fas fa-female'                              => 'f182',
		'fas fa-fighter-jet'                         => 'f0fb',
		'fas fa-file'                                => 'f15b',
		'fas fa-file-alt'                            => 'f15c',
		'fas fa-file-archive'                        => 'f1c6',
		'fas fa-file-audio'                          => 'f1c7',
		'fas fa-file-code'                           => 'f1c9',
		'fas fa-file-excel'                          => 'f1c3',
		'fas fa-file-image'                          => 'f1c5',
		'fas fa-file-medical'                        => 'f477',
		'fas fa-file-medical-alt'                    => 'f478',
		'fas fa-file-pdf'                            => 'f1c1',
		'fas fa-file-powerpoint'                     => 'f1c4',
		'fas fa-file-video'                          => 'f1c8',
		'fas fa-file-word'                           => 'f1c2',
		'fas fa-film'                                => 'f008',
		'fas fa-filter'                              => 'f0b0',
		'fas fa-fire'                                => 'f06d',
		'fas fa-fire-extinguisher'                   => 'f134',
		'fas fa-first-aid'                           => 'f479',
		'fas fa-flag'                                => 'f024',
		'fas fa-flag-checkered'                      => 'f11e',
		'fas fa-flask'                               => 'f0c3',
		'fas fa-folder'                              => 'f07b',
		'fas fa-folder-open'                         => 'f07c',
		'fas fa-font'                                => 'f031',
		'fas fa-football-ball'                       => 'f44e',
		'fas fa-forward'                             => 'f04e',
		'fas fa-frog'                                => 'f52e',
		'fas fa-frown'                               => 'f119',
		'fas fa-futbol'                              => 'f1e3',
		'fas fa-gamepad'                             => 'f11b',
		'fas fa-gas-pump'                            => 'f52f',
		'fas fa-gavel'                               => 'f0e3',
		'fas fa-gem'                                 => 'f3a5',
		'fas fa-genderless'                          => 'f22d',
		'fas fa-gift'                                => 'f06b',
		'fas fa-glass-martini'                       => 'f000',
		'fas fa-glasses'                             => 'f530',
		'fas fa-globe'                               => 'f0ac',
		'fas fa-golf-ball'                           => 'f450',
		'fas fa-graduation-cap'                      => 'f19d',
		'fas fa-greater-than'                        => 'f531',
		'fas fa-greater-than-equal'                  => 'f532',
		'fas fa-h-square'                            => 'f0fd',
		'fas fa-hand-holding'                        => 'f4bd',
		'fas fa-hand-holding-heart'                  => 'f4be',
		'fas fa-hand-holding-usd'                    => 'f4c0',
		'fas fa-hand-lizard'                         => 'f258',
		'fas fa-hand-paper'                          => 'f256',
		'fas fa-hand-peace'                          => 'f25b',
		'fas fa-hand-point-down'                     => 'f0a7',
		'fas fa-hand-point-left'                     => 'f0a5',
		'fas fa-hand-point-right'                    => 'f0a4',
		'fas fa-hand-point-up'                       => 'f0a6',
		'fas fa-hand-pointer'                        => 'f25a',
		'fas fa-hand-rock'                           => 'f255',
		'fas fa-hand-scissors'                       => 'f257',
		'fas fa-hand-spock'                          => 'f259',
		'fas fa-hands'                               => 'f4c2',
		'fas fa-hands-helping'                       => 'f4c4',
		'fas fa-handshake'                           => 'f2b5',
		'fas fa-hashtag'                             => 'f292',
		'fas fa-hdd'                                 => 'f0a0',
		'fas fa-heading'                             => 'f1dc',
		'fas fa-headphones'                          => 'f025',
		'fas fa-heart'                               => 'f004',
		'fas fa-heartbeat'                           => 'f21e',
		'fas fa-helicopter'                          => 'f533',
		'fas fa-history'                             => 'f1da',
		'fas fa-hockey-puck'                         => 'f453',
		'fas fa-home'                                => 'f015',
		'fas fa-hospital'                            => 'f0f8',
		'fas fa-hospital-alt'                        => 'f47d',
		'fas fa-hospital-symbol'                     => 'f47e',
		'fas fa-hourglass'                           => 'f254',
		'fas fa-hourglass-end'                       => 'f253',
		'fas fa-hourglass-half'                      => 'f252',
		'fas fa-hourglass-start'                     => 'f251',
		'fas fa-i-cursor'                            => 'f246',
		'fas fa-id-badge'                            => 'f2c1',
		'fas fa-id-card'                             => 'f2c2',
		'fas fa-id-card-alt'                         => 'f47f',
		'fas fa-image'                               => 'f03e',
		'fas fa-images'                              => 'f302',
		'fas fa-inbox'                               => 'f01c',
		'fas fa-indent'                              => 'f03c',
		'fas fa-industry'                            => 'f275',
		'fas fa-infinity'                            => 'f534',
		'fas fa-info'                                => 'f129',
		'fas fa-info-circle'                         => 'f05a',
		'fas fa-italic'                              => 'f033',
		'fas fa-key'                                 => 'f084',
		'fas fa-keyboard'                            => 'f11c',
		'fas fa-kiwi-bird'                           => 'f535',
		'fas fa-language'                            => 'f1ab',
		'fas fa-laptop'                              => 'f109',
		'fas fa-leaf'                                => 'f06c',
		'fas fa-lemon'                               => 'f094',
		'fas fa-less-than'                           => 'f536',
		'fas fa-less-than-equal'                     => 'f537',
		'fas fa-level-down-alt'                      => 'f3be',
		'fas fa-level-up-alt'                        => 'f3bf',
		'fas fa-life-ring'                           => 'f1cd',
		'fas fa-lightbulb'                           => 'f0eb',
		'fas fa-link'                                => 'f0c1',
		'fas fa-lira-sign'                           => 'f195',
		'fas fa-list'                                => 'f03a',
		'fas fa-list-alt'                            => 'f022',
		'fas fa-list-ol'                             => 'f0cb',
		'fas fa-list-ul'                             => 'f0ca',
		'fas fa-location-arrow'                      => 'f124',
		'fas fa-lock'                                => 'f023',
		'fas fa-lock-open'                           => 'f3c1',
		'fas fa-long-arrow-alt-down'                 => 'f309',
		'fas fa-long-arrow-alt-left'                 => 'f30a',
		'fas fa-long-arrow-alt-right'                => 'f30b',
		'fas fa-long-arrow-alt-up'                   => 'f30c',
		'fas fa-low-vision'                          => 'f2a8',
		'fas fa-magic'                               => 'f0d0',
		'fas fa-magnet'                              => 'f076',
		'fas fa-male'                                => 'f183',
		'fas fa-map'                                 => 'f279',
		'fas fa-map-marker'                          => 'f041',
		'fas fa-map-marker-alt'                      => 'f3c5',
		'fas fa-map-pin'                             => 'f276',
		'fas fa-map-signs'                           => 'f277',
		'fas fa-mars'                                => 'f222',
		'fas fa-mars-double'                         => 'f227',
		'fas fa-mars-stroke'                         => 'f229',
		'fas fa-mars-stroke-h'                       => 'f22b',
		'fas fa-mars-stroke-v'                       => 'f22a',
		'fas fa-medkit'                              => 'f0fa',
		'fas fa-meh'                                 => 'f11a',
		'fas fa-memory'                              => 'f538',
		'fas fa-mercury'                             => 'f223',
		'fas fa-microchip'                           => 'f2db',
		'fas fa-microphone'                          => 'f130',
		'fas fa-microphone-alt'                      => 'f3c9',
		'fas fa-microphone-alt-slash'                => 'f539',
		'fas fa-microphone-slash'                    => 'f131',
		'fas fa-minus'                               => 'f068',
		'fas fa-minus-circle'                        => 'f056',
		'fas fa-minus-square'                        => 'f146',
		'fas fa-mobile'                              => 'f10b',
		'fas fa-mobile-alt'                          => 'f3cd',
		'fas fa-money-bill'                          => 'f0d6',
		'fas fa-money-bill-alt'                      => 'f3d1',
		'fas fa-money-bill-wave'                     => 'f53a',
		'fas fa-money-bill-wave-alt'                 => 'f53b',
		'fas fa-money-check'                         => 'f53c',
		'fas fa-money-check-alt'                     => 'f53d',
		'fas fa-moon'                                => 'f186',
		'fas fa-motorcycle'                          => 'f21c',
		'fas fa-mouse-pointer'                       => 'f245',
		'fas fa-music'                               => 'f001',
		'fas fa-neuter'                              => 'f22c',
		'fas fa-newspaper'                           => 'f1ea',
		'fas fa-not-equal'                           => 'f53e',
		'fas fa-notes-medical'                       => 'f481',
		'fas fa-object-group'                        => 'f247',
		'fas fa-object-ungroup'                      => 'f248',
		'fas fa-outdent'                             => 'f03b',
		'fas fa-paint-brush'                         => 'f1fc',
		'fas fa-palette'                             => 'f53f',
		'fas fa-pallet'                              => 'f482',
		'fas fa-paper-plane'                         => 'f1d8',
		'fas fa-paperclip'                           => 'f0c6',
		'fas fa-parachute-box'                       => 'f4cd',
		'fas fa-paragraph'                           => 'f1dd',
		'fas fa-parking'                             => 'f540',
		'fas fa-paste'                               => 'f0ea',
		'fas fa-pause'                               => 'f04c',
		'fas fa-pause-circle'                        => 'f28b',
		'fas fa-paw'                                 => 'f1b0',
		'fas fa-pen-square'                          => 'f14b',
		'fas fa-pencil-alt'                          => 'f303',
		'fas fa-people-carry'                        => 'f4ce',
		'fas fa-percent'                             => 'f295',
		'fas fa-percentage'                          => 'f541',
		'fas fa-phone'                               => 'f095',
		'fas fa-phone-slash'                         => 'f3dd',
		'fas fa-phone-square'                        => 'f098',
		'fas fa-phone-volume'                        => 'f2a0',
		'fas fa-piggy-bank'                          => 'f4d3',
		'fas fa-pills'                               => 'f484',
		'fas fa-plane'                               => 'f072',
		'fas fa-play'                                => 'f04b',
		'fas fa-play-circle'                         => 'f144',
		'fas fa-plug'                                => 'f1e6',
		'fas fa-plus'                                => 'f067',
		'fas fa-plus-circle'                         => 'f055',
		'fas fa-plus-square'                         => 'f0fe',
		'fas fa-podcast'                             => 'f2ce',
		'fas fa-poo'                                 => 'f2fe',
		'fas fa-portrait'                            => 'f3e0',
		'fas fa-pound-sign'                          => 'f154',
		'fas fa-power-off'                           => 'f011',
		'fas fa-prescription-bottle'                 => 'f485',
		'fas fa-prescription-bottle-alt'             => 'f486',
		'fas fa-print'                               => 'f02f',
		'fas fa-procedures'                          => 'f487',
		'fas fa-project-diagram'                     => 'f542',
		'fas fa-puzzle-piece'                        => 'f12e',
		'fas fa-qrcode'                              => 'f029',
		'fas fa-question'                            => 'f128',
		'fas fa-question-circle'                     => 'f059',
		'fas fa-quidditch'                           => 'f458',
		'fas fa-quote-left'                          => 'f10d',
		'fas fa-quote-right'                         => 'f10e',
		'fas fa-random'                              => 'f074',
		'fas fa-receipt'                             => 'f543',
		'fas fa-recycle'                             => 'f1b8',
		'fas fa-redo'                                => 'f01e',
		'fas fa-redo-alt'                            => 'f2f9',
		'fas fa-registered'                          => 'f25d',
		'fas fa-reply'                               => 'f3e5',
		'fas fa-reply-all'                           => 'f122',
		'fas fa-retweet'                             => 'f079',
		'fas fa-ribbon'                              => 'f4d6',
		'fas fa-road'                                => 'f018',
		'fas fa-robot'                               => 'f544',
		'fas fa-rocket'                              => 'f135',
		'fas fa-rss'                                 => 'f09e',
		'fas fa-rss-square'                          => 'f143',
		'fas fa-ruble-sign'                          => 'f158',
		'fas fa-ruler'                               => 'f545',
		'fas fa-ruler-combined'                      => 'f546',
		'fas fa-ruler-horizontal'                    => 'f547',
		'fas fa-ruler-vertical'                      => 'f548',
		'fas fa-rupee-sign'                          => 'f156',
		'fas fa-save'                                => 'f0c7',
		'fas fa-school'                              => 'f549',
		'fas fa-screwdriver'                         => 'f54a',
		'fas fa-search'                              => 'f002',
		'fas fa-search-minus'                        => 'f010',
		'fas fa-search-plus'                         => 'f00e',
		'fas fa-seedling'                            => 'f4d8',
		'fas fa-server'                              => 'f233',
		'fas fa-share'                               => 'f064',
		'fas fa-share-alt'                           => 'f1e0',
		'fas fa-share-alt-square'                    => 'f1e1',
		'fas fa-share-square'                        => 'f14d',
		'fas fa-shekel-sign'                         => 'f20b',
		'fas fa-shield-alt'                          => 'f3ed',
		'fas fa-ship'                                => 'f21a',
		'fas fa-shipping-fast'                       => 'f48b',
		'fas fa-shoe-prints'                         => 'f54b',
		'fas fa-shopping-bag'                        => 'f290',
		'fas fa-shopping-basket'                     => 'f291',
		'fas fa-shopping-cart'                       => 'f07a',
		'fas fa-shower'                              => 'f2cc',
		'fas fa-sign'                                => 'f4d9',
		'fas fa-sign-in-alt'                         => 'f2f6',
		'fas fa-sign-language'                       => 'f2a7',
		'fas fa-sign-out-alt'                        => 'f2f5',
		'fas fa-signal'                              => 'f012',
		'fas fa-sitemap'                             => 'f0e8',
		'fas fa-skull'                               => 'f54c',
		'fas fa-sliders-h'                           => 'f1de',
		'fas fa-smile'                               => 'f118',
		'fas fa-smoking'                             => 'f48d',
		'fas fa-smoking-ban'                         => 'f54d',
		'fas fa-snowflake'                           => 'f2dc',
		'fas fa-sort'                                => 'f0dc',
		'fas fa-sort-alpha-down'                     => 'f15d',
		'fas fa-sort-alpha-up'                       => 'f15e',
		'fas fa-sort-amount-down'                    => 'f160',
		'fas fa-sort-amount-up'                      => 'f161',
		'fas fa-sort-down'                           => 'f0dd',
		'fas fa-sort-numeric-down'                   => 'f162',
		'fas fa-sort-numeric-up'                     => 'f163',
		'fas fa-sort-up'                             => 'f0de',
		'fas fa-space-shuttle'                       => 'f197',
		'fas fa-spinner'                             => 'f110',
		'fas fa-square'                              => 'f0c8',
		'fas fa-square-full'                         => 'f45c',
		'fas fa-star'                                => 'f005',
		'fas fa-star-half'                           => 'f089',
		'fas fa-step-backward'                       => 'f048',
		'fas fa-step-forward'                        => 'f051',
		'fas fa-stethoscope'                         => 'f0f1',
		'fas fa-sticky-note'                         => 'f249',
		'fas fa-stop'                                => 'f04d',
		'fas fa-stop-circle'                         => 'f28d',
		'fas fa-stopwatch'                           => 'f2f2',
		'fas fa-store'                               => 'f54e',
		'fas fa-store-alt'                           => 'f54f',
		'fas fa-stream'                              => 'f550',
		'fas fa-street-view'                         => 'f21d',
		'fas fa-strikethrough'                       => 'f0cc',
		'fas fa-stroopwafel'                         => 'f551',
		'fas fa-subscript'                           => 'f12c',
		'fas fa-subway'                              => 'f239',
		'fas fa-suitcase'                            => 'f0f2',
		'fas fa-sun'                                 => 'f185',
		'fas fa-superscript'                         => 'f12b',
		'fas fa-sync'                                => 'f021',
		'fas fa-sync-alt'                            => 'f2f1',
		'fas fa-syringe'                             => 'f48e',
		'fas fa-table'                               => 'f0ce',
		'fas fa-table-tennis'                        => 'f45d',
		'fas fa-tablet'                              => 'f10a',
		'fas fa-tablet-alt'                          => 'f3fa',
		'fas fa-tablets'                             => 'f490',
		'fas fa-tachometer-alt'                      => 'f3fd',
		'fas fa-tag'                                 => 'f02b',
		'fas fa-tags'                                => 'f02c',
		'fas fa-tape'                                => 'f4db',
		'fas fa-tasks'                               => 'f0ae',
		'fas fa-taxi'                                => 'f1ba',
		'fas fa-terminal'                            => 'f120',
		'fas fa-text-height'                         => 'f034',
		'fas fa-text-width'                          => 'f035',
		'fas fa-th'                                  => 'f00a',
		'fas fa-th-large'                            => 'f009',
		'fas fa-th-list'                             => 'f00b',
		'fas fa-thermometer'                         => 'f491',
		'fas fa-thermometer-empty'                   => 'f2cb',
		'fas fa-thermometer-full'                    => 'f2c7',
		'fas fa-thermometer-half'                    => 'f2c9',
		'fas fa-thermometer-quarter'                 => 'f2ca',
		'fas fa-thermometer-three-quarters'          => 'f2c8',
		'fas fa-thumbs-down'                         => 'f165',
		'fas fa-thumbs-up'                           => 'f164',
		'fas fa-thumbtack'                           => 'f08d',
		'fas fa-ticket-alt'                          => 'f3ff',
		'fas fa-times'                               => 'f00d',
		'fas fa-times-circle'                        => 'f057',
		'fas fa-tint'                                => 'f043',
		'fas fa-toggle-off'                          => 'f204',
		'fas fa-toggle-on'                           => 'f205',
		'fas fa-toolbox'                             => 'f552',
		'fas fa-trademark'                           => 'f25c',
		'fas fa-train'                               => 'f238',
		'fas fa-transgender'                         => 'f224',
		'fas fa-transgender-alt'                     => 'f225',
		'fas fa-trash'                               => 'f1f8',
		'fas fa-trash-alt'                           => 'f2ed',
		'fas fa-tree'                                => 'f1bb',
		'fas fa-trophy'                              => 'f091',
		'fas fa-truck'                               => 'f0d1',
		'fas fa-truck-loading'                       => 'f4de',
		'fas fa-truck-moving'                        => 'f4df',
		'fas fa-tshirt'                              => 'f553',
		'fas fa-tty'                                 => 'f1e4',
		'fas fa-tv'                                  => 'f26c',
		'fas fa-umbrella'                            => 'f0e9',
		'fas fa-underline'                           => 'f0cd',
		'fas fa-undo'                                => 'f0e2',
		'fas fa-undo-alt'                            => 'f2ea',
		'fas fa-universal-access'                    => 'f29a',
		'fas fa-university'                          => 'f19c',
		'fas fa-unlink'                              => 'f127',
		'fas fa-unlock'                              => 'f09c',
		'fas fa-unlock-alt'                          => 'f13e',
		'fas fa-upload'                              => 'f093',
		'fas fa-user'                                => 'f007',
		'fas fa-user-alt'                            => 'f406',
		'fas fa-user-alt-slash'                      => 'f4fa',
		'fas fa-user-astronaut'                      => 'f4fb',
		'fas fa-user-check'                          => 'f4fc',
		'fas fa-user-circle'                         => 'f2bd',
		'fas fa-user-clock'                          => 'f4fd',
		'fas fa-user-cog'                            => 'f4fe',
		'fas fa-user-edit'                           => 'f4ff',
		'fas fa-user-friends'                        => 'f500',
		'fas fa-user-graduate'                       => 'f501',
		'fas fa-user-lock'                           => 'f502',
		'fas fa-user-md'                             => 'f0f0',
		'fas fa-user-minus'                          => 'f503',
		'fas fa-user-ninja'                          => 'f504',
		'fas fa-user-plus'                           => 'f234',
		'fas fa-user-secret'                         => 'f21b',
		'fas fa-user-shield'                         => 'f505',
		'fas fa-user-slash'                          => 'f506',
		'fas fa-user-tag'                            => 'f507',
		'fas fa-user-tie'                            => 'f508',
		'fas fa-user-times'                          => 'f235',
		'fas fa-users'                               => 'f0c0',
		'fas fa-users-cog'                           => 'f509',
		'fas fa-utensil-spoon'                       => 'f2e5',
		'fas fa-utensils'                            => 'f2e7',
		'fas fa-venus'                               => 'f221',
		'fas fa-venus-double'                        => 'f226',
		'fas fa-venus-mars'                          => 'f228',
		'fas fa-vial'                                => 'f492',
		'fas fa-vials'                               => 'f493',
		'fas fa-video'                               => 'f03d',
		'fas fa-video-slash'                         => 'f4e2',
		'fas fa-volleyball-ball'                     => 'f45f',
		'fas fa-volume-down'                         => 'f027',
		'fas fa-volume-off'                          => 'f026',
		'fas fa-volume-up'                           => 'f028',
		'fas fa-walking'                             => 'f554',
		'fas fa-wallet'                              => 'f555',
		'fas fa-warehouse'                           => 'f494',
		'fas fa-weight'                              => 'f496',
		'fas fa-wheelchair'                          => 'f193',
		'fas fa-wifi'                                => 'f1eb',
		'fas fa-window-close'                        => 'f410',
		'fas fa-window-maximize'                     => 'f2d0',
		'fas fa-window-minimize'                     => 'f2d1',
		'fas fa-window-restore'                      => 'f2d2',
		'fas fa-wine-glass'                          => 'f4e3',
		'fas fa-won-sign'                            => 'f159',
		'fas fa-wrench'                              => 'f0ad',
		'fas fa-x-ray'                               => 'f497',
		'fas fa-yen-sign'                            => 'f157',
		'far fa-address-book'                        => 'f2b9',
		'far fa-address-card'                        => 'f2bb',
		'far fa-arrow-alt-circle-down'               => 'f358',
		'far fa-arrow-alt-circle-left'               => 'f359',
		'far fa-arrow-alt-circle-right'              => 'f35a',
		'far fa-arrow-alt-circle-up'                 => 'f35b',
		'far fa-bell'                                => 'f0f3',
		'far fa-bell-slash'                          => 'f1f6',
		'far fa-bookmark'                            => 'f02e',
		'far fa-building'                            => 'f1ad',
		'far fa-calendar'                            => 'f133',
		'far fa-calendar-alt'                        => 'f073',
		'far fa-calendar-check'                      => 'f274',
		'far fa-calendar-minus'                      => 'f272',
		'far fa-calendar-plus'                       => 'f271',
		'far fa-calendar-times'                      => 'f273',
		'far fa-caret-square-down'                   => 'f150',
		'far fa-caret-square-left'                   => 'f191',
		'far fa-caret-square-right'                  => 'f152',
		'far fa-caret-square-up'                     => 'f151',
		'far fa-chart-bar'                           => 'f080',
		'far fa-check-circle'                        => 'f058',
		'far fa-check-square'                        => 'f14a',
		'far fa-circle'                              => 'f111',
		'far fa-clipboard'                           => 'f328',
		'far fa-clock'                               => 'f017',
		'far fa-clone'                               => 'f24d',
		'far fa-closed-captioning'                   => 'f20a',
		'far fa-comment'                             => 'f075',
		'far fa-comment-alt'                         => 'f27a',
		'far fa-comment-dots'                        => 'f4ad',
		'far fa-comments'                            => 'f086',
		'far fa-compass'                             => 'f14e',
		'far fa-copy'                                => 'f0c5',
		'far fa-copyright'                           => 'f1f9',
		'far fa-credit-card'                         => 'f09d',
		'far fa-dot-circle'                          => 'f192',
		'far fa-edit'                                => 'f044',
		'far fa-envelope'                            => 'f0e0',
		'far fa-envelope-open'                       => 'f2b6',
		'far fa-eye'                                 => 'f06e',
		'far fa-eye-slash'                           => 'f070',
		'far fa-file'                                => 'f15b',
		'far fa-file-alt'                            => 'f15c',
		'far fa-file-archive'                        => 'f1c6',
		'far fa-file-audio'                          => 'f1c7',
		'far fa-file-code'                           => 'f1c9',
		'far fa-file-excel'                          => 'f1c3',
		'far fa-file-image'                          => 'f1c5',
		'far fa-file-pdf'                            => 'f1c1',
		'far fa-file-powerpoint'                     => 'f1c4',
		'far fa-file-video'                          => 'f1c8',
		'far fa-file-word'                           => 'f1c2',
		'far fa-flag'                                => 'f024',
		'far fa-folder'                              => 'f07b',
		'far fa-folder-open'                         => 'f07c',
		'far fa-frown'                               => 'f119',
		'far fa-futbol'                              => 'f1e3',
		'far fa-gem'                                 => 'f3a5',
		'far fa-hand-lizard'                         => 'f258',
		'far fa-hand-paper'                          => 'f256',
		'far fa-hand-peace'                          => 'f25b',
		'far fa-hand-point-down'                     => 'f0a7',
		'far fa-hand-point-left'                     => 'f0a5',
		'far fa-hand-point-right'                    => 'f0a4',
		'far fa-hand-point-up'                       => 'f0a6',
		'far fa-hand-pointer'                        => 'f25a',
		'far fa-hand-rock'                           => 'f255',
		'far fa-hand-scissors'                       => 'f257',
		'far fa-hand-spock'                          => 'f259',
		'far fa-handshake'                           => 'f2b5',
		'far fa-hdd'                                 => 'f0a0',
		'far fa-heart'                               => 'f004',
		'far fa-hospital'                            => 'f0f8',
		'far fa-hourglass'                           => 'f254',
		'far fa-id-badge'                            => 'f2c1',
		'far fa-id-card'                             => 'f2c2',
		'far fa-image'                               => 'f03e',
		'far fa-images'                              => 'f302',
		'far fa-keyboard'                            => 'f11c',
		'far fa-lemon'                               => 'f094',
		'far fa-life-ring'                           => 'f1cd',
		'far fa-lightbulb'                           => 'f0eb',
		'far fa-list-alt'                            => 'f022',
		'far fa-map'                                 => 'f279',
		'far fa-meh'                                 => 'f11a',
		'far fa-minus-square'                        => 'f146',
		'far fa-money-bill-alt'                      => 'f3d1',
		'far fa-moon'                                => 'f186',
		'far fa-newspaper'                           => 'f1ea',
		'far fa-object-group'                        => 'f247',
		'far fa-object-ungroup'                      => 'f248',
		'far fa-paper-plane'                         => 'f1d8',
		'far fa-pause-circle'                        => 'f28b',
		'far fa-play-circle'                         => 'f144',
		'far fa-plus-square'                         => 'f0fe',
		'far fa-question-circle'                     => 'f059',
		'far fa-registered'                          => 'f25d',
		'far fa-save'                                => 'f0c7',
		'far fa-share-square'                        => 'f14d',
		'far fa-smile'                               => 'f118',
		'far fa-snowflake'                           => 'f2dc',
		'far fa-square'                              => 'f0c8',
		'far fa-star'                                => 'f005',
		'far fa-star-half'                           => 'f089',
		'far fa-sticky-note'                         => 'f249',
		'far fa-stop-circle'                         => 'f28d',
		'far fa-sun'                                 => 'f185',
		'far fa-thumbs-down'                         => 'f165',
		'far fa-thumbs-up'                           => 'f164',
		'far fa-times-circle'                        => 'f057',
		'far fa-trash-alt'                           => 'f2ed',
		'far fa-user'                                => 'f007',
		'far fa-user-circle'                         => 'f2bd',
		'far fa-window-close'                        => 'f410',
		'far fa-window-maximize'                     => 'f2d0',
		'far fa-window-minimize'                     => 'f2d1',
		'far fa-window-restore'                      => 'f2d2',
		'fab fa-500px'                               => 'f26e',
		'fab fa-accessible-icon'                     => 'f368',
		'fab fa-accusoft'                            => 'f369',
		'fab fa-adn'                                 => 'f170',
		'fab fa-adversal'                            => 'f36a',
		'fab fa-affiliatetheme'                      => 'f36b',
		'fab fa-algolia'                             => 'f36c',
		'fab fa-amazon'                              => 'f270',
		'fab fa-amazon-pay'                          => 'f42c',
		'fab fa-amilia'                              => 'f36d',
		'fab fa-android'                             => 'f17b',
		'fab fa-angellist'                           => 'f209',
		'fab fa-angrycreative'                       => 'f36e',
		'fab fa-angular'                             => 'f420',
		'fab fa-app-store'                           => 'f36f',
		'fab fa-app-store-ios'                       => 'f370',
		'fab fa-apper'                               => 'f371',
		'fab fa-apple'                               => 'f179',
		'fab fa-apple-pay'                           => 'f415',
		'fab fa-asymmetrik'                          => 'f372',
		'fab fa-audible'                             => 'f373',
		'fab fa-autoprefixer'                        => 'f41c',
		'fab fa-avianex'                             => 'f374',
		'fab fa-aviato'                              => 'f421',
		'fab fa-aws'                                 => 'f375',
		'fab fa-bandcamp'                            => 'f2d5',
		'fab fa-behance'                             => 'f1b4',
		'fab fa-behance-square'                      => 'f1b5',
		'fab fa-bimobject'                           => 'f378',
		'fab fa-bitbucket'                           => 'f171',
		'fab fa-bitcoin'                             => 'f379',
		'fab fa-bity'                                => 'f37a',
		'fab fa-black-tie'                           => 'f27e',
		'fab fa-blackberry'                          => 'f37b',
		'fab fa-blogger'                             => 'f37c',
		'fab fa-blogger-b'                           => 'f37d',
		'fab fa-bluetooth'                           => 'f293',
		'fab fa-bluetooth-b'                         => 'f294',
		'fab fa-btc'                                 => 'f15a',
		'fab fa-buromobelexperte'                    => 'f37f',
		'fab fa-buysellads'                          => 'f20d',
		'fab fa-cc-amazon-pay'                       => 'f42d',
		'fab fa-cc-amex'                             => 'f1f3',
		'fab fa-cc-apple-pay'                        => 'f416',
		'fab fa-cc-diners-club'                      => 'f24c',
		'fab fa-cc-discover'                         => 'f1f2',
		'fab fa-cc-jcb'                              => 'f24b',
		'fab fa-cc-mastercard'                       => 'f1f1',
		'fab fa-cc-paypal'                           => 'f1f4',
		'fab fa-cc-stripe'                           => 'f1f5',
		'fab fa-cc-visa'                             => 'f1f0',
		'fab fa-centercode'                          => 'f380',
		'fab fa-chrome'                              => 'f268',
		'fab fa-cloudscale'                          => 'f383',
		'fab fa-cloudsmith'                          => 'f384',
		'fab fa-cloudversify'                        => 'f385',
		'fab fa-codepen'                             => 'f1cb',
		'fab fa-codiepie'                            => 'f284',
		'fab fa-connectdevelop'                      => 'f20e',
		'fab fa-contao'                              => 'f26d',
		'fab fa-cpanel'                              => 'f388',
		'fab fa-creative-commons'                    => 'f25e',
		'fab fa-creative-commons-by'                 => 'f4e7',
		'fab fa-creative-commons-nc'                 => 'f4e8',
		'fab fa-creative-commons-nc-eu'              => 'f4e9',
		'fab fa-creative-commons-nc-jp'              => 'f4ea',
		'fab fa-creative-commons-nd'                 => 'f4eb',
		'fab fa-creative-commons-pd'                 => 'f4ec',
		'fab fa-creative-commons-pd-alt'             => 'f4ed',
		'fab fa-creative-commons-remix'              => 'f4ee',
		'fab fa-creative-commons-sa'                 => 'f4ef',
		'fab fa-creative-commons-sampling'           => 'f4f0',
		'fab fa-creative-commons-sampling-plus'      => 'f4f1',
		'fab fa-creative-commons-share'              => 'f4f2',
		'fab fa-css3'                                => 'f13c',
		'fab fa-css3-alt'                            => 'f38b',
		'fab fa-cuttlefish'                          => 'f38c',
		'fab fa-d-and-d'                             => 'f38d',
		'fab fa-dashcube'                            => 'f210',
		'fab fa-delicious'                           => 'f1a5',
		'fab fa-deploydog'                           => 'f38e',
		'fab fa-deskpro'                             => 'f38f',
		'fab fa-deviantart'                          => 'f1bd',
		'fab fa-digg'                                => 'f1a6',
		'fab fa-digital-ocean'                       => 'f391',
		'fab fa-discord'                             => 'f392',
		'fab fa-discourse'                           => 'f393',
		'fab fa-dochub'                              => 'f394',
		'fab fa-docker'                              => 'f395',
		'fab fa-draft2digital'                       => 'f396',
		'fab fa-dribbble'                            => 'f17d',
		'fab fa-dribbble-square'                     => 'f397',
		'fab fa-dropbox'                             => 'f16b',
		'fab fa-drupal'                              => 'f1a9',
		'fab fa-dyalog'                              => 'f399',
		'fab fa-earlybirds'                          => 'f39a',
		'fab fa-ebay'                                => 'f4f4',
		'fab fa-edge'                                => 'f282',
		'fab fa-elementor'                           => 'f430',
		'fab fa-ember'                               => 'f423',
		'fab fa-empire'                              => 'f1d1',
		'fab fa-envira'                              => 'f299',
		'fab fa-erlang'                              => 'f39d',
		'fab fa-ethereum'                            => 'f42e',
		'fab fa-etsy'                                => 'f2d7',
		'fab fa-expeditedssl'                        => 'f23e',
		'fab fa-facebook'                            => 'f09a',
		'fab fa-facebook-f'                          => 'f39e',
		'fab fa-facebook-messenger'                  => 'f39f',
		'fab fa-facebook-square'                     => 'f082',
		'fab fa-firefox'                             => 'f269',
		'fab fa-first-order'                         => 'f2b0',
		'fab fa-first-order-alt'                     => 'f50a',
		'fab fa-firstdraft'                          => 'f3a1',
		'fab fa-flickr'                              => 'f16e',
		'fab fa-flipboard'                           => 'f44d',
		'fab fa-fly'                                 => 'f417',
		'fab fa-font-awesome'                        => 'f2b4',
		'fab fa-font-awesome-alt'                    => 'f35c',
		'fab fa-font-awesome-flag'                   => 'f425',
		'fab fa-fonticons'                           => 'f280',
		'fab fa-fonticons-fi'                        => 'f3a2',
		'fab fa-fort-awesome'                        => 'f286',
		'fab fa-fort-awesome-alt'                    => 'f3a3',
		'fab fa-forumbee'                            => 'f211',
		'fab fa-foursquare'                          => 'f180',
		'fab fa-free-code-camp'                      => 'f2c5',
		'fab fa-freebsd'                             => 'f3a4',
		'fab fa-fulcrum'                             => 'f50b',
		'fab fa-galactic-republic'                   => 'f50c',
		'fab fa-galactic-senate'                     => 'f50d',
		'fab fa-get-pocket'                          => 'f265',
		'fab fa-gg'                                  => 'f260',
		'fab fa-gg-circle'                           => 'f261',
		'fab fa-git'                                 => 'f1d3',
		'fab fa-git-square'                          => 'f1d2',
		'fab fa-github'                              => 'f09b',
		'fab fa-github-alt'                          => 'f113',
		'fab fa-github-square'                       => 'f092',
		'fab fa-gitkraken'                           => 'f3a6',
		'fab fa-gitlab'                              => 'f296',
		'fab fa-gitter'                              => 'f426',
		'fab fa-glide'                               => 'f2a5',
		'fab fa-glide-g'                             => 'f2a6',
		'fab fa-gofore'                              => 'f3a7',
		'fab fa-goodreads'                           => 'f3a8',
		'fab fa-goodreads-g'                         => 'f3a9',
		'fab fa-google'                              => 'f1a0',
		'fab fa-google-drive'                        => 'f3aa',
		'fab fa-google-play'                         => 'f3ab',
		'fab fa-google-plus'                         => 'f2b3',
		'fab fa-google-plus-g'                       => 'f0d5',
		'fab fa-google-plus-square'                  => 'f0d4',
		'fab fa-google-wallet'                       => 'f1ee',
		'fab fa-gratipay'                            => 'f184',
		'fab fa-grav'                                => 'f2d6',
		'fab fa-gripfire'                            => 'f3ac',
		'fab fa-grunt'                               => 'f3ad',
		'fab fa-gulp'                                => 'f3ae',
		'fab fa-hacker-news'                         => 'f1d4',
		'fab fa-hacker-news-square'                  => 'f3af',
		'fab fa-hips'                                => 'f452',
		'fab fa-hire-a-helper'                       => 'f3b0',
		'fab fa-hooli'                               => 'f427',
		'fab fa-hotjar'                              => 'f3b1',
		'fab fa-houzz'                               => 'f27c',
		'fab fa-html5'                               => 'f13b',
		'fab fa-hubspot'                             => 'f3b2',
		'fab fa-imdb'                                => 'f2d8',
		'fab fa-instagram'                           => 'f16d',
		'fab fa-internet-explorer'                   => 'f26b',
		'fab fa-ioxhost'                             => 'f208',
		'fab fa-itunes'                              => 'f3b4',
		'fab fa-itunes-note'                         => 'f3b5',
		'fab fa-java'                                => 'f4e4',
		'fab fa-jedi-order'                          => 'f50e',
		'fab fa-jenkins'                             => 'f3b6',
		'fab fa-joget'                               => 'f3b7',
		'fab fa-joomla'                              => 'f1aa',
		'fab fa-js'                                  => 'f3b8',
		'fab fa-js-square'                           => 'f3b9',
		'fab fa-jsfiddle'                            => 'f1cc',
		'fab fa-keybase'                             => 'f4f5',
		'fab fa-keycdn'                              => 'f3ba',
		'fab fa-kickstarter'                         => 'f3bb',
		'fab fa-kickstarter-k'                       => 'f3bc',
		'fab fa-korvue'                              => 'f42f',
		'fab fa-laravel'                             => 'f3bd',
		'fab fa-lastfm'                              => 'f202',
		'fab fa-lastfm-square'                       => 'f203',
		'fab fa-leanpub'                             => 'f212',
		'fab fa-less'                                => 'f41d',
		'fab fa-line'                                => 'f3c0',
		'fab fa-linkedin'                            => 'f08c',
		'fab fa-linkedin-in'                         => 'f0e1',
		'fab fa-linode'                              => 'f2b8',
		'fab fa-linux'                               => 'f17c',
		'fab fa-lyft'                                => 'f3c3',
		'fab fa-magento'                             => 'f3c4',
		'fab fa-mandalorian'                         => 'f50f',
		'fab fa-mastodon'                            => 'f4f6',
		'fab fa-maxcdn'                              => 'f136',
		'fab fa-medapps'                             => 'f3c6',
		'fab fa-medium'                              => 'f23a',
		'fab fa-medium-m'                            => 'f3c7',
		'fab fa-medrt'                               => 'f3c8',
		'fab fa-meetup'                              => 'f2e0',
		'fab fa-microsoft'                           => 'f3ca',
		'fab fa-mix'                                 => 'f3cb',
		'fab fa-mixcloud'                            => 'f289',
		'fab fa-mizuni'                              => 'f3cc',
		'fab fa-modx'                                => 'f285',
		'fab fa-monero'                              => 'f3d0',
		'fab fa-napster'                             => 'f3d2',
		'fab fa-nintendo-switch'                     => 'f418',
		'fab fa-node'                                => 'f419',
		'fab fa-node-js'                             => 'f3d3',
		'fab fa-npm'                                 => 'f3d4',
		'fab fa-ns8'                                 => 'f3d5',
		'fab fa-nutritionix'                         => 'f3d6',
		'fab fa-odnoklassniki'                       => 'f263',
		'fab fa-odnoklassniki-square'                => 'f264',
		'fab fa-old-republic'                        => 'f510',
		'fab fa-opencart'                            => 'f23d',
		'fab fa-openid'                              => 'f19b',
		'fab fa-opera'                               => 'f26a',
		'fab fa-optin-monster'                       => 'f23c',
		'fab fa-osi'                                 => 'f41a',
		'fab fa-page4'                               => 'f3d7',
		'fab fa-pagelines'                           => 'f18c',
		'fab fa-palfed'                              => 'f3d8',
		'fab fa-patreon'                             => 'f3d9',
		'fab fa-paypal'                              => 'f1ed',
		'fab fa-periscope'                           => 'f3da',
		'fab fa-phabricator'                         => 'f3db',
		'fab fa-phoenix-framework'                   => 'f3dc',
		'fab fa-phoenix-squadron'                    => 'f511',
		'fab fa-php'                                 => 'f457',
		'fab fa-pied-piper'                          => 'f2ae',
		'fab fa-pied-piper-alt'                      => 'f1a8',
		'fab fa-pied-piper-hat'                      => 'f4e5',
		'fab fa-pied-piper-pp'                       => 'f1a7',
		'fab fa-pinterest'                           => 'f0d2',
		'fab fa-pinterest-p'                         => 'f231',
		'fab fa-pinterest-square'                    => 'f0d3',
		'fab fa-playstation'                         => 'f3df',
		'fab fa-product-hunt'                        => 'f288',
		'fab fa-pushed'                              => 'f3e1',
		'fab fa-python'                              => 'f3e2',
		'fab fa-qq'                                  => 'f1d6',
		'fab fa-quinscape'                           => 'f459',
		'fab fa-quora'                               => 'f2c4',
		'fab fa-r-project'                           => 'f4f7',
		'fab fa-ravelry'                             => 'f2d9',
		'fab fa-react'                               => 'f41b',
		'fab fa-readme'                              => 'f4d5',
		'fab fa-rebel'                               => 'f1d0',
		'fab fa-red-river'                           => 'f3e3',
		'fab fa-reddit'                              => 'f1a1',
		'fab fa-reddit-alien'                        => 'f281',
		'fab fa-reddit-square'                       => 'f1a2',
		'fab fa-rendact'                             => 'f3e4',
		'fab fa-renren'                              => 'f18b',
		'fab fa-replyd'                              => 'f3e6',
		'fab fa-researchgate'                        => 'f4f8',
		'fab fa-resolving'                           => 'f3e7',
		'fab fa-rocketchat'                          => 'f3e8',
		'fab fa-rockrms'                             => 'f3e9',
		'fab fa-safari'                              => 'f267',
		'fab fa-sass'                                => 'f41e',
		'fab fa-schlix'                              => 'f3ea',
		'fab fa-scribd'                              => 'f28a',
		'fab fa-searchengin'                         => 'f3eb',
		'fab fa-sellcast'                            => 'f2da',
		'fab fa-sellsy'                              => 'f213',
		'fab fa-servicestack'                        => 'f3ec',
		'fab fa-shirtsinbulk'                        => 'f214',
		'fab fa-simplybuilt'                         => 'f215',
		'fab fa-sistrix'                             => 'f3ee',
		'fab fa-sith'                                => 'f512',
		'fab fa-skyatlas'                            => 'f216',
		'fab fa-skype'                               => 'f17e',
		'fab fa-slack'                               => 'f198',
		'fab fa-slack-hash'                          => 'f3ef',
		'fab fa-slideshare'                          => 'f1e7',
		'fab fa-snapchat'                            => 'f2ab',
		'fab fa-snapchat-ghost'                      => 'f2ac',
		'fab fa-snapchat-square'                     => 'f2ad',
		'fab fa-soundcloud'                          => 'f1be',
		'fab fa-speakap'                             => 'f3f3',
		'fab fa-spotify'                             => 'f1bc',
		'fab fa-stack-exchange'                      => 'f18d',
		'fab fa-stack-overflow'                      => 'f16c',
		'fab fa-staylinked'                          => 'f3f5',
		'fab fa-steam'                               => 'f1b6',
		'fab fa-steam-square'                        => 'f1b7',
		'fab fa-steam-symbol'                        => 'f3f6',
		'fab fa-sticker-mule'                        => 'f3f7',
		'fab fa-strava'                              => 'f428',
		'fab fa-stripe'                              => 'f429',
		'fab fa-stripe-s'                            => 'f42a',
		'fab fa-studiovinari'                        => 'f3f8',
		'fab fa-stumbleupon'                         => 'f1a4',
		'fab fa-stumbleupon-circle'                  => 'f1a3',
		'fab fa-superpowers'                         => 'f2dd',
		'fab fa-supple'                              => 'f3f9',
		'fab fa-teamspeak'                           => 'f4f9',
		'fab fa-telegram'                            => 'f2c6',
		'fab fa-telegram-plane'                      => 'f3fe',
		'fab fa-tencent-weibo'                       => 'f1d5',
		'fab fa-themeisle'                           => 'f2b2',
		'fab fa-trade-federation'                    => 'f513',
		'fab fa-trello'                              => 'f181',
		'fab fa-tripadvisor'                         => 'f262',
		'fab fa-tumblr'                              => 'f173',
		'fab fa-tumblr-square'                       => 'f174',
		'fab fa-twitch'                              => 'f1e8',
		'fab fa-twitter'                             => 'f099',
		'fab fa-twitter-square'                      => 'f081',
		'fab fa-typo3'                               => 'f42b',
		'fab fa-uber'                                => 'f402',
		'fab fa-uikit'                               => 'f403',
		'fab fa-uniregistry'                         => 'f404',
		'fab fa-untappd'                             => 'f405',
		'fab fa-usb'                                 => 'f287',
		'fab fa-ussunnah'                            => 'f407',
		'fab fa-vaadin'                              => 'f408',
		'fab fa-viacoin'                             => 'f237',
		'fab fa-viadeo'                              => 'f2a9',
		'fab fa-viadeo-square'                       => 'f2aa',
		'fab fa-viber'                               => 'f409',
		'fab fa-vimeo'                               => 'f40a',
		'fab fa-vimeo-square'                        => 'f194',
		'fab fa-vimeo-v'                             => 'f27d',
		'fab fa-vine'                                => 'f1ca',
		'fab fa-vk'                                  => 'f189',
		'fab fa-vnv'                                 => 'f40b',
		'fab fa-vuejs'                               => 'f41f',
		'fab fa-weibo'                               => 'f18a',
		'fab fa-weixin'                              => 'f1d7',
		'fab fa-whatsapp'                            => 'f232',
		'fab fa-whatsapp-square'                     => 'f40c',
		'fab fa-whmcs'                               => 'f40d',
		'fab fa-wikipedia-w'                         => 'f266',
		'fab fa-windows'                             => 'f17a',
		'fab fa-wolf-pack-battalion'                 => 'f514',
		'fab fa-wordpress'                           => 'f19a',
		'fab fa-wordpress-simple'                    => 'f411',
		'fab fa-wpbeginner'                          => 'f297',
		'fab fa-wpexplorer'                          => 'f2de',
		'fab fa-wpforms'                             => 'f298',
		'fab fa-xbox'                                => 'f412',
		'fab fa-xing'                                => 'f168',
		'fab fa-xing-square'                         => 'f169',
		'fab fa-y-combinator'                        => 'f23b',
		'fab fa-yahoo'                               => 'f19e',
		'fab fa-yandex'                              => 'f413',
		'fab fa-yandex-international'                => 'f414',
		'fab fa-yelp'                                => 'f1e9',
		'fab fa-yoast'                               => 'f2b1',
		'fab fa-youtube'                             => 'f167',
		'fab fa-youtube-square'                      => 'f431',
	);
}

		/**
		 * Yes Or No
		 *
		 * @param  string $sort  Yes or No.
		 *
		 * @return array
		 */
function fed_yes_no( $sort = 'DESC' ) {
	$value = array(
		'yes' => 'Yes',
		'no'  => 'No',
	);

	if ( 'ASC' === $sort ) {
		asort( $value );
	}

	return $value;
}

		/**
		 * Show or Hide
		 *
		 * @param  string $sort  Yes or No.
		 *
		 * @return array
		 */
function fed_show_hide( $sort = 'DESC' ) {
	$value = array(
		'show' => 'Show',
		'hide' => 'Hide',
	);

	if ( 'ASC' === $sort ) {
		asort( $value );
	}

	return $value;
}

		/**
		 * Show Register Filter
		 *
		 * @param  array $row  Row.
		 *
		 * @return bool | string
		 */
function fed_filter_show_register( $row ) {
	if ( isset( $row['show_register'], $row['input_type'] ) ) {
		/**
		 * un-register user should not upload the file
		 */
		if ( 'file' === $row['input_type'] ) {
			$required = 'Disable';
		} else {
			$required = esc_attr( $row['show_register'] );
		}
	} else {
		$required = 'Disable';
	}

	return $required;
}

		/**
		 * Allow user role to upload files.
		 */
function fed_enable_file_uploads_by_role() {
	global $current_user;
	$user = get_userdata( $current_user->ID );
	$role = isset( $user->roles ) && is_array( $user->roles ) && count( $user->roles ) ? reset( $user->roles ) : null;
	if ( $role ) {
		$fed_admin_options = get_option( 'fed_admin_settings_user', array() );
		if ( isset( $fed_admin_options['user']['upload_permission'] ) ) {
			$fed_upload_permission = array_keys( $fed_admin_options['user']['upload_permission'] );
			if ( in_array( $role, $fed_upload_permission, false ) ) {
				$contributor = get_role( $role );
				$contributor->add_cap( 'upload_files' );
			}
		}
	}
}

		add_action( 'admin_init', 'fed_enable_file_uploads_by_role' );

		/**
		 * Media Library Tab.
		 *
		 * @param  array $tabs
		 *
		 * @return mixed
		 */
function remove_medialibrary_tab( $tabs ) {

	unset( $tabs['library'] );

	return $tabs;
}

		add_filter( 'media_upload_tabs', 'remove_medialibrary_tab' );

		/**
		 * Restricting users to view their own media files.
		 */
		add_action( 'pre_get_posts', 'fed_restrict_user_profile_picture' );
		/**
		 * Restrict User Profile Picture.
		 *
		 * @param  WP_User_Query $wp_query_obj  user query
		 */
function fed_restrict_user_profile_picture( $wp_query_obj ) {

	global $current_user, $pagenow;

	if ( ! is_a( $current_user, 'WP_User' ) ) {
		return;
	}

	if ( fed_is_admin() ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotValidated
	if ( 'admin-ajax.php' != $pagenow || 'query-attachments' != $_REQUEST['action'] ) {
		return;
	}

	if ( ! current_user_can( 'manage_media_library' ) ) {
		$wp_query_obj->set( 'author', $current_user->ID );
	}
}


		/**
		 * Script loading Pages.
		 *
		 * @return  array
		 */
function fed_get_script_loading_pages() {
	$fed_menus      = new FED_AdminMenu();
	$fed_menu_items = array_keys( $fed_menus->fed_get_main_sub_menu() );
	$default        = array(
		'fed_dashboard',
		'fed_settings',
		'fed_settings_menu',
		'fed_user_profile',
		'fed_post_fields',
		'fed_add_user_profile',
		'fed_user_profile_layout',
		'fed_orders',
		'fed_payments',
		'post.php',
		'user-edit.php',
		'post-new.php',
		'profile.php',
		'widgets.php',
	);

	$items = array_merge( $default, $fed_menu_items );

	return apply_filters( 'fed_admin_script_loading_pages', $items );
}

		/**
		 * Get Post Status.
		 *
		 * @return array
		 */
function fed_get_post_status() {
	return apply_filters(
		'fed_update_post_status',
		array(
			'draft'   => __( 'Draft', 'frontend-dashboard' ),
			'pending' => __( 'Pending Review', 'frontend-dashboard' ),
			'publish' => __( 'Publish', 'frontend-dashboard' ),
		)
	);
}

		/**
		 * Get Post Status.
		 *
		 * @param  string $status  Status.
		 *
		 * @return string
		 */
function fed_get_display_post_status( $status ) {
	$post_status = apply_filters(
		'fed_display_post_status',
		array(
			'pending' => __( 'Pending Review', 'frontend-dashboard' ),
			'publish' => __( 'Published', 'frontend-dashboard' ),
			'draft'   => __( 'Draft', 'frontend-dashboard' ),
		)
	);

	return isset( $post_status[ $status ] ) ? $post_status[ $status ] : __( 'Pending Review', 'frontend-dashboard' );
}

		/**
		 * Get all post meta.
		 *
		 * @param  string $postid  Post ID.
		 *
		 * @return array | null
		 *
		 * TODO: DB
		 */
function fed_get_all_post_meta( $postid ) {
	global $wpdb;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	return $wpdb->get_results(
		$wpdb->prepare(
			"SELECT meta_key, meta_value, meta_id, post_id
			FROM $wpdb->postmeta WHERE post_id = %d
			ORDER BY meta_key,meta_id",
			$postid
		),
		ARRAY_A
	);
}

		/**
		 * Get all post meta key.
		 *
		 * @param  string $postid  Post ID.
		 *
		 * @return array
		 */
function fed_get_all_post_meta_key( $postid ) {
	$post_meta          = fed_get_all_post_meta( $postid );
	$post_meta_with_key = array();
	foreach ( $post_meta as $item ) {
		$post_meta_with_key[ $item['meta_key'] ] = $item;
	}

	return $post_meta_with_key;
}

		/**
		 * Check Extension Loaded.
		 *
		 * @param  string $extension  PHP Extensions.
		 *
		 * @return bool
		 */
function fed_check_extension_loaded( $extension ) {
	if ( ! extension_loaded( $extension ) ) {
		return false;
	}

	return true;
}

		/**
		 * Get PayPal Admin Options
		 *
		 * @param  array $options  Options.
		 *
		 * @return array
		 *
		 * TODO: PayPal
		 */
function fed_get_paypal_admin_options( $options ) {
	if ( ! $options || ! isset( $options['paypal'] ) ) {
		return array(
			'status'  => false,
			'message' => 'PayPal Options not set',
		);
	}

	if ( 'live' == $options['paypal']['mode'] ) {
		if ( '' == $options['paypal']['live_client_id'] || '' == $options['paypal']['live_secrete_id'] ) {
			return array(
				'status'  => false,
				'message' => 'Live Client ID / Secrete ID not set',
			);
		}

		return array(
			'mode'       => 'live',
			'client_id'  => $options['paypal']['live_client_id'],
			'secrete_id' => $options['paypal']['live_secrete_id'],
		);
	}

	if ( 'sandbox' == $options['paypal']['mode'] ) {
		if ( '' == $options['paypal']['sandbox_client_id'] || '' == $options['paypal']['sandbox_secrete_id'] ) {
			return array(
				'status'  => false,
				'message' => 'Sandbox Client ID / Secrete ID not set',
			);
		}

		return array(
			'mode'       => 'sandbox',
			'client_id'  => $options['paypal']['sandbox_client_id'],
			'secrete_id' => $options['paypal']['sandbox_secrete_id'],
		);
	}

	return array(
		'status'  => false,
		'message' => 'Oops! Something went wrong',
	);
}

		/**
		 * Currency Type
		 *
		 * @return array
		 */
function fed_currency_type() {
	return array(
		'USD' => array(
			'name'   => 'US Dollar',
			'symbol' => '$',
			'hex'    => '&#x24;',
		),
		'AED' => array(
			'name'   => 'United Arab Emirates Dirham',
			'symbol' => 'د.إ',
			'hex'    => '&#x62f;&#x2e;&#x625;',
		),
		'ANG' => array(
			'name'   => 'NL Antillian Guilder',
			'symbol' => 'ƒ',
			'hex'    => '&#x192;',
		),
		'ARS' => array(
			'name'   => 'Argentine Peso',
			'symbol' => '$',
			'hex'    => '&#x24;',
		),
		'AUD' => array(
			'name'   => 'Australian Dollar',
			'symbol' => 'A$',
			'hex'    => '&#x41;&#x24;',
		),
		'BRL' => array(
			'name'   => 'Brazilian Real',
			'symbol' => 'R$',
			'hex'    => '&#x52;&#x24;',
		),
		'BSD' => array(
			'name'   => 'Bahamian Dollar',
			'symbol' => 'B$',
			'hex'    => '&#x42;&#x24;',
		),
		'CAD' => array(
			'name'   => 'Canadian Dollar',
			'symbol' => '$',
			'hex'    => '&#x24;',
		),
		'CHF' => array(
			'name'   => 'Swiss Franc',
			'symbol' => 'CHF',
			'hex'    => '&#x43;&#x48;&#x46;',
		),
		'CLP' => array(
			'name'   => 'Chilean Peso',
			'symbol' => '$',
			'hex'    => '&#x24;',
		),
		'CNY' => array(
			'name'   => 'Chinese Yuan Renminbi',
			'symbol' => '¥',
			'hex'    => '&#xa5;',
		),
		'COP' => array(
			'name'   => 'Colombian Peso',
			'symbol' => '$',
			'hex'    => '&#x24;',
		),
		'CZK' => array(
			'name'   => 'Czech Koruna',
			'symbol' => 'Kč',
			'hex'    => '&#x4b;&#x10d;',
		),
		'DKK' => array(
			'name'   => 'Danish Krone',
			'symbol' => 'kr',
			'hex'    => '&#x6b;&#x72;',
		),
		'EUR' => array(
			'name'   => 'Euro',
			'symbol' => '€',
			'hex'    => '&#x20ac;',
		),
		'FJD' => array(
			'name'   => 'Fiji Dollar',
			'symbol' => 'FJ$',
			'hex'    => '&#x46;&#x4a;&#x24;',
		),
		'GBP' => array(
			'name'   => 'British Pound',
			'symbol' => '£',
			'hex'    => '&#xa3;',
		),
		'GHS' => array(
			'name'   => 'Ghanaian New Cedi',
			'symbol' => 'GH₵',
			'hex'    => '&#x47;&#x48;&#x20b5;',
		),
		'GTQ' => array(
			'name'   => 'Guatemalan Quetzal',
			'symbol' => 'Q',
			'hex'    => '&#x51;',
		),
		'HKD' => array(
			'name'   => 'Hong Kong Dollar',
			'symbol' => '$',
			'hex'    => '&#x24;',
		),
		'HNL' => array(
			'name'   => 'Honduran Lempira',
			'symbol' => 'L',
			'hex'    => '&#x4c;',
		),
		'HRK' => array(
			'name'   => 'Croatian Kuna',
			'symbol' => 'kn',
			'hex'    => '&#x6b;&#x6e;',
		),
		'HUF' => array(
			'name'   => 'Hungarian Forint',
			'symbol' => 'Ft',
			'hex'    => '&#x46;&#x74;',
		),
		'IDR' => array(
			'name'   => 'Indonesian Rupiah',
			'symbol' => 'Rp',
			'hex'    => '&#x52;&#x70;',
		),
		'ILS' => array(
			'name'   => 'Israeli New Shekel',
			'symbol' => '₪',
			'hex'    => '&#x20aa;',
		),
		'INR' => array(
			'name'   => 'Indian Rupee',
			'symbol' => '₹',
			'hex'    => '&#x20b9;',
		),
		'ISK' => array(
			'name'   => 'Iceland Krona',
			'symbol' => 'kr',
			'hex'    => '&#x6b;&#x72;',
		),
		'JMD' => array(
			'name'   => 'Jamaican Dollar',
			'symbol' => 'J$',
			'hex'    => '&#x4a;&#x24;',
		),
		'JPY' => array(
			'name'   => 'Japanese Yen',
			'symbol' => '¥',
			'hex'    => '&#xa5;',
		),
		'KRW' => array(
			'name'   => 'South-Korean Won',
			'symbol' => '₩',
			'hex'    => '&#x20a9;',
		),
		'LKR' => array(
			'name'   => 'Sri Lanka Rupee',
			'symbol' => '₨',
			'hex'    => '&#x20a8;',
		),
		'MAD' => array(
			'name'   => 'Moroccan Dirham',
			'symbol' => '.د.م',
			'hex'    => '&#x2e;&#x62f;&#x2e;&#x645;',
		),
		'MMK' => array(
			'name'   => 'Myanmar Kyat',
			'symbol' => 'K',
			'hex'    => '&#x4b;',
		),
		'MXN' => array(
			'name'   => 'Mexican Peso',
			'symbol' => '$',
			'hex'    => '&#x24;',
		),
		'MYR' => array(
			'name'   => 'Malaysian Ringgit',
			'symbol' => 'RM',
			'hex'    => '&#x52;&#x4d;',
		),
		'NOK' => array(
			'name'   => 'Norwegian Kroner',
			'symbol' => 'kr',
			'hex'    => '&#x6b;&#x72;',
		),
		'NZD' => array(
			'name'   => 'New Zealand Dollar',
			'symbol' => '$',
			'hex'    => '&#x24;',
		),
		'PAB' => array(
			'name'   => 'Panamanian Balboa',
			'symbol' => 'B/.',
			'hex'    => '&#x42;&#x2f;&#x2e;',
		),
		'PEN' => array(
			'name'   => 'Peruvian Nuevo Sol',
			'symbol' => 'S/.',
			'hex'    => '&#x53;&#x2f;&#x2e;',
		),
		'PHP' => array(
			'name'   => 'Philippine Peso',
			'symbol' => '₱',
			'hex'    => '&#x20b1;',
		),
		'PKR' => array(
			'name'   => 'Pakistan Rupee',
			'symbol' => '₨',
			'hex'    => '&#x20a8;',
		),
		'PLN' => array(
			'name'   => 'Polish Zloty',
			'symbol' => 'zł',
			'hex'    => '&#x7a;&#x142;',
		),
		'RON' => array(
			'name'   => 'Romanian New Lei',
			'symbol' => 'lei',
			'hex'    => '&#x6c;&#x65;&#x69;',
		),
		'RSD' => array(
			'name'   => 'Serbian Dinar',
			'symbol' => 'RSD',
			'hex'    => '&#x52;&#x53;&#x44;',
		),
		'RUB' => array(
			'name'   => 'Russian Rouble',
			'symbol' => 'руб',
			'hex'    => '&#x440;&#x443;&#x431;',
		),
		'SEK' => array(
			'name'   => 'Swedish Krona',
			'symbol' => 'kr',
			'hex'    => '&#x6b;&#x72;',
		),
		'SGD' => array(
			'name'   => 'Singapore Dollar',
			'symbol' => 'S$',
			'hex'    => '&#x53;&#x24;',
		),
		'THB' => array(
			'name'   => 'Thai Baht',
			'symbol' => '฿',
			'hex'    => '&#xe3f;',
		),
		'TND' => array(
			'name'   => 'Tunisian Dinar',
			'symbol' => 'DT',
			'hex'    => '&#x44;&#x54;',
		),
		'TRY' => array(
			'name'   => 'Turkish Lira',
			'symbol' => 'TL',
			'hex'    => '&#x54;&#x4c;',
		),
		'TTD' => array(
			'name'   => 'Trinidad/Tobago Dollar',
			'symbol' => '$',
			'hex'    => '&#x24;',
		),
		'TWD' => array(
			'name'   => 'Taiwan Dollar',
			'symbol' => 'NT$',
			'hex'    => '&#x4e;&#x54;&#x24;',
		),
		'VEF' => array(
			'name'   => 'Venezuelan Bolivar Fuerte',
			'symbol' => 'Bs',
			'hex'    => '&#x42;&#x73;',
		),
		'VND' => array(
			'name'   => 'Vietnamese Dong',
			'symbol' => '₫',
			'hex'    => '&#x20ab;',
		),
		'XAF' => array(
			'name'   => 'CFA Franc BEAC',
			'symbol' => 'FCFA',
			'hex'    => '&#x46;&#x43;&#x46;&#x41;',
		),
		'XCD' => array(
			'name'   => 'East Caribbean Dollar',
			'symbol' => '$',
			'hex'    => '&#x24;',
		),
		'XPF' => array(
			'name'   => 'CFP Franc',
			'symbol' => 'F',
			'hex'    => '&#x46;',
		),
		'ZAR' => array(
			'name'   => 'South African Rand',
			'symbol' => 'R',
			'hex'    => '&#x52;',
		),
	);
}

		/**
		 * Get Currency Symbol
		 *
		 * @param  string $currency  Currency.
		 *
		 * @return mixed
		 */
function fed_get_currency_symbol( $currency ) {
	$type = fed_currency_type();

	return isset( $type[ $currency ]['symbol'] ) ? $type[ $currency ]['symbol'] : '$$';
}

		/**
		 * Country Code.
		 *
		 * @return array
		 */
function fed_get_country_code() {
	return apply_filters(
		'fed_extend_country_code',
		array(
			'empty' => 'Select Country',
			'AF'    => 'AFGHANISTAN',
			'AX'    => 'ÅLAND ISLANDS',
			'AL'    => 'ALBANIA',
			'DZ'    => 'ALGERIA',
			'AS'    => 'AMERICAN SAMOA',
			'AD'    => 'ANDORRA',
			'AO'    => 'ANGOLA',
			'AI'    => 'ANGUILLA',
			'AQ'    => 'ANTARCTICA',
			'AG'    => 'ANTIGUA AND BAR­BUDA',
			'AR'    => 'ARGENTINA',
			'AM'    => 'ARMENIA',
			'AW'    => 'ARUBA',
			'AU'    => 'AUSTRALIA',
			'AT'    => 'AUSTRIA',
			'AZ'    => 'AZERBAIJAN',
			'BS'    => 'BAHAMAS',
			'BH'    => 'BAHRAIN',
			'BD'    => 'BANGLADESH',
			'BB'    => 'BARBADOS',
			'BY'    => 'BELARUS',
			'BE'    => 'BELGIUM',
			'BZ'    => 'BELIZE',
			'BJ'    => 'BENIN',
			'BM'    => 'BERMUDA',
			'BT'    => 'BHUTAN',
			'BO'    => 'BOLIVIA',
			'BA'    => 'BOSNIA AND HERZE­GOVINA',
			'BW'    => 'BOTSWANA',
			'BV'    => 'BOUVET ISLAND',
			'BR'    => 'BRAZIL',
			'IO'    => 'BRITISH INDIAN OCEAN TERRITORY',
			'BN'    => 'BRUNEI DARUSSALAM',
			'BG'    => 'BULGARIA',
			'BF'    => 'BURKINA FASO',
			'BI'    => 'BURUNDI',
			'KH'    => 'CAMBODIA',
			'CM'    => 'CAMEROON',
			'CA'    => 'CANADA',
			'CV'    => 'CAPE VERDE',
			'KY'    => 'CAYMAN ISLANDS',
			'CF'    => 'CENTRAL AFRICAN REPUBLIC',
			'TD'    => 'CHAD',
			'CL'    => 'CHILE',
			'CN'    => 'CHINA',
			'CX'    => 'CHRISTMAS ISLAND',
			'CC'    => 'COCOS (KEELING) ISLANDS',
			'CO'    => 'COLOMBIA',
			'KM'    => 'COMOROS',
			'CG'    => 'CONGO',
			'CD'    => 'CONGO, THE DEMO­CRATIC REPUBLIC OF THE',
			'CK'    => 'COOK ISLANDS',
			'CR'    => 'COSTA RICA',
			'CI'    => 'COTE D IVOIRE',
			'HR'    => 'CROATIA',
			'CU'    => 'CUBA',
			'CY'    => 'CYPRUS',
			'CZ'    => 'CZECH REPUBLIC',
			'DK'    => 'DENMARK',
			'DJ'    => 'DJIBOUTI',
			'DM'    => 'DOMINICA',
			'DO'    => 'DOMINICAN REPUBLIC',
			'EC'    => 'ECUADOR',
			'EG'    => 'EGYPT',
			'SV'    => 'EL SALVADOR',
			'GQ'    => 'EQUATORIAL GUINEA',
			'ER'    => 'ERITREA',
			'EE'    => 'ESTONIA',
			'ET'    => 'ETHIOPIA',
			'FK'    => 'FALKLAND ISLANDS (MALVINAS)',
			'FO'    => 'FAROE ISLANDS',
			'FJ'    => 'FIJI',
			'FI'    => 'FINLAND',
			'FR'    => 'FRANCE',
			'GF'    => 'FRENCH GUIANA',
			'PF'    => 'FRENCH POLYNESIA',
			'TF'    => 'FRENCH SOUTHERN TERRITORIES',
			'GA'    => 'GABON',
			'GM'    => 'GAMBIA',
			'GE'    => 'GEORGIA',
			'DE'    => 'GERMANY',
			'GH'    => 'GHANA',
			'GI'    => 'GIBRALTAR',
			'GR'    => 'GREECE',
			'GL'    => 'GREENLAND',
			'GD'    => 'GRENADA',
			'GP'    => 'GUADELOUPE',
			'GU'    => 'GUAM',
			'GT'    => 'GUATEMALA',
			'GG'    => 'GUERNSEY',
			'GN'    => 'GUINEA',
			'GW'    => 'GUINEA-BISSAU',
			'GY'    => 'GUYANA',
			'HT'    => 'HAITI',
			'HM'    => 'HEARD ISLAND AND MCDONALD ISLANDS',
			'VA'    => 'HOLY SEE (VATICAN CITY STATE)',
			'HN'    => 'HONDURAS',
			'HK'    => 'HONG KONG',
			'HU'    => 'HUNGARY',
			'IS'    => 'ICELAND',
			'IN'    => 'INDIA',
			'ID'    => 'INDONESIA',
			'IR'    => 'IRAN, ISLAMIC REPUB­LIC OF',
			'IQ'    => 'IRAQ',
			'IE'    => 'IRELAND',
			'IM'    => 'ISLE OF MAN',
			'IL'    => 'ISRAEL',
			'IT'    => 'ITALY',
			'JM'    => 'JAMAICA',
			'JP'    => 'JAPAN',
			'JE'    => 'JERSEY',
			'JO'    => 'JORDAN',
			'KZ'    => 'KAZAKHSTAN',
			'KE'    => 'KENYA',
			'KI'    => 'KIRIBATI',
			'KP'    => 'KOREA, DEMOCRATIC PEOPLES REPUBLIC OF',
			'KR'    => 'KOREA, REPUBLIC OF',
			'KW'    => 'KUWAIT',
			'KG'    => 'KYRGYZSTAN',
			'LA'    => 'LAO PEOPLES DEMO­CRATIC REPUBLIC',
			'LV'    => 'LATVIA',
			'LB'    => 'LEBANON',
			'LS'    => 'LESOTHO',
			'LR'    => 'LIBERIA',
			'LY'    => 'LIBYAN ARAB JAMA­HIRIYA',
			'LI'    => 'LIECHTENSTEIN',
			'LT'    => 'LITHUANIA',
			'LU'    => 'LUXEMBOURG',
			'MO'    => 'MACAO',
			'MK'    => 'MACEDONIA, THE FORMER YUGOSLAV REPUBLIC OF',
			'MG'    => 'MADAGASCAR',
			'MW'    => 'MALAWI',
			'MY'    => 'MALAYSIA',
			'MV'    => 'MALDIVES',
			'ML'    => 'MALI',
			'MT'    => 'MALTA',
			'MH'    => 'MARSHALL ISLANDS',
			'MQ'    => 'MARTINIQUE',
			'MR'    => 'MAURITANIA',
			'MU'    => 'MAURITIUS',
			'YT'    => 'MAYOTTE',
			'MX'    => 'MEXICO',
			'FM'    => 'MICRONESIA, FEDER­ATED STATES OF',
			'MD'    => 'MOLDOVA, REPUBLIC OF',
			'MC'    => 'MONACO',
			'MN'    => 'MONGOLIA',
			'MS'    => 'MONTSERRAT',
			'MA'    => 'MOROCCO',
			'MZ'    => 'MOZAMBIQUE',
			'MM'    => 'MYANMAR',
			'NA'    => 'NAMIBIA',
			'NR'    => 'NAURU',
			'NP'    => 'NEPAL',
			'NL'    => 'NETHERLANDS',
			'AN'    => 'NETHERLANDS ANTI­LLES',
			'NC'    => 'NEW CALEDONIA',
			'NZ'    => 'NEW ZEALAND',
			'NI'    => 'NICARAGUA',
			'NE'    => 'NIGER',
			'NG'    => 'NIGERIA',
			'NU'    => 'NIUE',
			'NF'    => 'NORFOLK ISLAND',
			'MP'    => 'NORTHERN MARIANA ISLANDS',
			'NO'    => 'NORWAY',
			'OM'    => 'OMAN',
			'PK'    => 'PAKISTAN',
			'PW'    => 'PALAU',
			'PS'    => 'PALESTINIAN TERRI­TORY, OCCUPIED',
			'PA'    => 'PANAMA',
			'PG'    => 'PAPUA NEW GUINEA',
			'PY'    => 'PARAGUAY',
			'PE'    => 'PERU',
			'PH'    => 'PHILIPPINES',
			'PN'    => 'PITCAIRN',
			'PL'    => 'POLAND',
			'PT'    => 'PORTUGAL',
			'PR'    => 'PUERTO RICO',
			'QA'    => 'QATAR',
			'RE'    => 'REUNION',
			'RO'    => 'ROMANIA',
			'RU'    => 'RUSSIAN FEDERATION',
			'RW'    => 'RWANDA',
			'SH'    => 'SAINT HELENA',
			'KN'    => 'SAINT KITTS AND NEVIS',
			'LC'    => 'SAINT LUCIA',
			'PM'    => 'SAINT PIERRE AND MIQUELON',
			'VC'    => 'SAINT VINCENT AND THE GRENADINES',
			'WS'    => 'SAMOA',
			'SM'    => 'SAN MARINO',
			'ST'    => 'SAO TOME AND PRINC­IPE',
			'SA'    => 'SAUDI ARABIA',
			'SN'    => 'SENEGAL',
			'CS'    => 'SERBIA AND MON­TENEGRO',
			'SC'    => 'SEYCHELLES',
			'SL'    => 'SIERRA LEONE',
			'SG'    => 'SINGAPORE',
			'SK'    => 'SLOVAKIA',
			'SI'    => 'SLOVENIA',
			'SB'    => 'SOLOMON ISLANDS',
			'SO'    => 'SOMALIA',
			'ZA'    => 'SOUTH AFRICA',
			'GS'    => 'SOUTH GEORGIA AND THE SOUTH SANDWICH ISLANDS',
			'ES'    => 'SPAIN',
			'LK'    => 'SRI LANKA',
			'SD'    => 'SUDAN',
			'SR'    => 'SURINAME',
			'SJ'    => 'SVALBARD AND JAN MAYEN',
			'SZ'    => 'SWAZILAND',
			'SE'    => 'SWEDEN',
			'CH'    => 'SWITZERLAND',
			'SY'    => 'SYRIAN ARAB REPUB­LIC',
			'TW'    => 'TAIWAN, PROVINCE OF CHINA',
			'TJ'    => 'TAJIKISTAN',
			'TZ'    => 'TANZANIA, UNITED REPUBLIC OF',
			'TH'    => 'THAILAND',
			'TL'    => 'TIMOR-LESTE',
			'TG'    => 'TOGO',
			'TK'    => 'TOKELAU',
			'TO'    => 'TONGA',
			'TT'    => 'TRINIDAD AND TOBAGO',
			'TN'    => 'TUNISIA',
			'TR'    => 'TURKEY',
			'TM'    => 'TURKMENISTAN',
			'TC'    => 'TURKS AND CAICOS ISLANDS',
			'TV'    => 'TUVALU',
			'UG'    => 'UGANDA',
			'UA'    => 'UKRAINE',
			'AE'    => 'UNITED ARAB EMIR­ATES',
			'GB'    => 'UNITED KINGDOM',
			'US'    => 'UNITED STATES',
			'UM'    => 'UNITED STATES MINOR OUTLYING ISLANDS',
			'UY'    => 'URUGUAY',
			'UZ'    => 'UZBEKISTAN',
			'VU'    => 'VANUATU',
			'VE'    => 'VENEZUELA',
			'VN'    => 'VIET NAM',
			'VG'    => 'VIRGIN ISLANDS, BRIT­ISH',
			'VI'    => 'VIRGIN ISLANDS, U.S.',
			'WF'    => 'WALLIS AND FUTUNA',
			'EH'    => 'WESTERN SAHARA',
			'YE'    => 'YEMEN',
			'ZM'    => 'ZAMBIA',
			'ZW'    => 'ZIMBABWE',
		)
	);
}

		/**
		 * Country Code by ID.
		 *
		 * @param  string $id  Country ID.
		 *
		 * @return mixed|string
		 */
function fed_get_country_code_by_id( $id ) {
	$countries = fed_get_country_code();

	return isset( $countries[ $id ] ) ? $countries[ $id ] : '';
}

		/**
		 * Payment Source.
		 *
		 * @return mixed array
		 */
function fed_get_payment_sources() {
	return apply_filters(
		'fed_payment_sources',
		array(
			'money_transfer' => 'Money Transfer',
			'cheque'         => 'Cheque',
		)
	);
}

		/**
		 * Currency Type Key Value.
		 *
		 * @return array
		 */
function fed_get_currency_type_key_value() {
	$currency  = fed_currency_type();
	$key_value = array();
	foreach ( $currency as $index => $item ) {
		$key_value[ $index ] = '(' . $index . ')' . $item['name'] . '-' . $item['hex'];
	}

	return $key_value;
}

		/**
		 * get current user role.
		 *
		 * @return array
		 */
function fed_get_current_user_role() {
	$user = get_userdata( get_current_user_id() );

	return $user->roles;
}

		/**
		 * Get Current User Role Key.
		 *
		 * @return bool
		 */
function fed_get_current_user_role_key() {
	if ( is_user_logged_in() ) {
		$user = get_userdata( get_current_user_id() );

		return $user ? reset( $user->roles ) : false;
	}

	return false;
}

		/**
		 * Get Amount Based on User Role.
		 *
		 * @return float
		 *
		 * TODO:Payment
		 */
function fed_get_amount_based_on_user_role() {
	$current_user_role = fed_get_current_user_role();
	$settings          = get_option( 'fed_admin_settings_payments' );
	$amount            = '0.00';
	if ( is_array( $settings ) && isset( $settings['role_pricing'] ) && is_array( $settings['role_pricing'] ) ) {
		$role_pricing = $settings['role_pricing'];
		if ( is_array( $current_user_role ) && count( array_intersect( $current_user_role, array_keys( $role_pricing ) ) ) > 0 ) {
			$amount = isset( $role_pricing[ $current_user_role[0] ] ) ? $role_pricing[ $current_user_role[0] ] : '0.00';
		}
	}

	return (float) $amount;
}


		/**
		 * PayPal Payment Success and Cancel URL.
		 *
		 *  TODO: PayPal
		 *
		 * @return array
		 */
function fed_paypal_payment_success_cancel_url() {
	$dashboard_url = fed_get_dashboard_url();

	return array(
		'success' => $dashboard_url ? add_query_arg( array( 'success' => 'yes' ), $dashboard_url ) : site_url(),
		'cancel'  => $dashboard_url ? add_query_arg( array( 'success' => 'no' ), $dashboard_url ) : site_url(),
	);
}

		/**
		 * Default extended Fields.
		 *
		 * @return array
		 */
function fed_default_extended_fields() {
	return apply_filters(
		'fed_default_extended_fields',
		array(
			'field_width'   => '100',
			'default_value' => '',
			'validation'    => array(),
			'date_format'   => 'd-m-Y',
			'enable_time'   => 'no',
			'date_mode'     => 'single',
			'time_24hr'     => '24_hours',
		)
	);
}

		/**
		 * Get Default Post Items.
		 *
		 * @return array
		 */
function fed_get_default_post_items() {
	return array(
		'ID',
		'post_author',
		'post_date',
		'post_date_gmt',
		'post_content',
		'post_title',
		'post_excerpt',
		'post_status',
		'comment_status',
		'ping_status',
		'post_password',
		'post_name',
		'to_ping',
		'pinged',
		'post_modified',
		'post_modified_gmt',
		'post_content_filtered',
		'post_parent',
		'guid',
		'menu_order',
		'post_type',
		'post_mime_type',
		'comment_count',
	);
}

		/**
		 * Get Default Profile Items.
		 *
		 * @return array
		 */
function fed_get_default_profile_items() {
	return array(
		'ID',
		'user_login',
		'user_pass',
		'user_nicename',
		'user_email',
		'user_url',
		'user_registered',
		'user_activation_key',
		'user_status',
		'display_name',
		'nickname',
		'first_name',
		'last_name',
		'description',
		'rich_editing',
		'comment_shortcuts',
		'admin_color',
		'use_ssl',
		'show_admin_bar_front',
		'dismissed_wp_pointers',
	);
}

		/**
		 * Get Payment Cycles.
		 *
		 * @return array
		 * TODO: Payment
		 */
function fed_get_payment_cycles() {
	return array(
		'annually' => __( 'Annually', 'frontend-dashboard' ),
		'monthly'  => __( 'Monthly', 'frontend-dashboard' ),
		'custom'   => __( 'Custom Days', 'frontend-dashboard' ),
	);
}

		/**
		 * Compare Two Array.
		 *
		 * @param  array $array1  Array 1.
		 * @param  array $array2  Array 2.
		 *
		 * @return bool
		 */
function fed_compare_two_array( $array1, $array2 ) {
	return count( array_intersect( $array1, $array2 ) ) > 0;
}

		/**
		 * Convert Payment Cycles to days.
		 *
		 * @param  array $payment_cycle  Payment Cycle.
		 *
		 * @return int|string
		 *
		 * TODO: Payment
		 */
function fed_convert_payment_cycles_to_days( $payment_cycle ) {
	$days = 30;
	switch ( $payment_cycle['payment_cycle'] ) {
		case 'annually':
			$days = '365';
			break;
		case 'monthly':
			$days = '30';
			break;
		case 'custom':
			$days = $payment_cycle['custom_payment_cycle'];
			break;
	}

	return $days;
}

		/**
		 * Get User Name by ID.
		 *
		 * @param  string $id  User ID.
		 *
		 * @return string
		 */
function fed_get_user_name_by_id( $id ) {
	$user = get_userdata( $id );

	return $user->user_login;
}

		/**
		 * Display Name by ID.
		 *
		 * @param  string $id  User ID.
		 *
		 * @return string
		 */
function fed_get_display_name_by_id( $id ) {
	$user = get_userdata( $id );

	return $user->display_name;
}

		/**
		 * Redirect to 404
		 */
function fed_redirect_to_404() {
	header( 'Status: 404 Not Found' );
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
	header( 'location:' . home_url() . '/404' ) or die();
}

		/**
		 * Show helper message
		 *
		 * @param  array $message  Message.
		 *
		 * @return string
		 */
function fed_show_help_message( array $message ) {
	$icon    = isset( $message['icon'] ) ? $message['icon'] : 'fa fa-info-circle';
	$title   = isset( $message['title'] ) ? $message['title'] : 'Note';
	$content = isset( $message['content'] ) ? $message['content'] : '';
	$class   = isset( $message['class'] ) ? $message['class'] : '';

	return '
	<span class="' . $class . '" data-toggle="popover" data-trigger="focus" role="button"  tabindex="0"  title="' . $title . '" data-content="' . $content . '" data-original-title="' . $title . '" data-html="true"><i class="' . $icon . '"></i></span>';
}

		/**
		 * Convert to pricing
		 * TODO: Payment
		 *
		 * @param  string $cycle  Cycle.
		 * @param  string $custom  Custom.
		 *
		 * @return string
		 */
function fed_convert_to_price( $cycle, $custom ) {
	switch ( $cycle ) {
		case 'annually':
			return ' / Year';
		case 'monthly':
			return ' / Month';
		case 'custom':
			return ' / ' . $custom . ' Day(s)';
	}

	return ' / Year';
}

		/**
		 * Public Post Types.
		 *
		 * @return array
		 */
function fed_get_public_post_types() {
	$post_type = get_post_types( array( 'public' => true ), 'objects' );
	$new_type  = array();
	foreach ( $post_type as $index => $type ) {
		if ( 'attachment' === $index ) {
			continue;
		}
		$new_type[ $index ] = $type->label;
	}

	return apply_filters( 'fed_public_post_types', $new_type );
}

		/**
		 * Check Post Type.
		 *
		 * @param $post_type
		 *
		 * @return bool
		 */
function fed_check_post_type( $post_type ) {
	if ( 'attachment' === $post_type ) {
		return false;
	}
	$post_types = fed_get_public_post_types();

	return isset( $post_types[ $post_type ] );
}

		/**
		 * Get Current Screen ID.
		 *
		 * @return string
		 */
function fed_get_current_screen_id() {
	$screen = get_current_screen();

	return $screen->id;
}

		/**
		 * Plugin Versions.
		 *
		 * @return string
		 */
function fed_plugin_versions() {
	$versions = apply_filters( 'fed_plugin_versions', array( 'core' => 'Core' ) );

	return implode( ' | ', $versions );
}

		/**
		 * Convert this to that.
		 *
		 * @param  string $source  Source.
		 * @param  string $_this  This.
		 * @param  string $that  That.
		 *
		 * @return mixed
		 */
function fed_convert_this_to_that( $source, $_this, $that ) {
	return str_replace( $_this, $that, $source );
}

		add_action( 'admin_footer', 'fed_render_menu_icons_popup_footer' );
		/**
		 * Render Menu Icons Popup in Admin Footer for FED pages.
		 */
function fed_render_menu_icons_popup_footer() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ( isset( $_GET['page'] ) && in_array( wp_unslash( $_GET['page'] ), fed_get_script_loading_pages(), false ) ) ||
		( isset( $GLOBALS['pagenow'] ) && in_array( $GLOBALS['pagenow'], fed_get_script_loading_pages(), false ) ) ) {
		fed_menu_icons_popup();
	}
}

		/**
		 * Show Menu Icons Popup.
		 */
function fed_menu_icons_popup() {
	static $rendered = false;
	if ( $rendered ) {
		return;
	}
	$rendered = true;
	$icons    = fed_font_awesome_list();
	?>
	<style>
		#fed_icon_picker_modal {
			overflow: hidden !important;
		}
		#fed_icon_picker_modal .fed-icon-modal-dialog {
			overflow: hidden !important;
		}
		#fed_icon_picker_modal .fed-icon-modal-body {
			overflow-y: auto !important;
			overflow-x: hidden !important;
			flex: 1 1 auto !important;
			min-height: 0 !important;
			scrollbar-width: thin;
			scrollbar-color: #cbd5e1 #f8fafc;
		}
		#fed_icon_picker_modal .fed-icon-modal-body::-webkit-scrollbar {
			width: 6px;
		}
		#fed_icon_picker_modal .fed-icon-modal-body::-webkit-scrollbar-track {
			background: #f8fafc;
		}
		#fed_icon_picker_modal .fed-icon-modal-body::-webkit-scrollbar-thumb {
			background-color: #cbd5e1;
			border-radius: 9999px;
		}
		#fed_icon_picker_modal .fed_fa_container {
			max-height: none !important;
			overflow: visible !important;
		}
		#fed_icon_picker_modal #fed_global_icon_search {
			padding-left: 38px !important;
			padding-right: 14px !important;
			min-height: 42px !important;
			height: 42px !important;
			border-radius: 12px !important;
			box-sizing: border-box !important;
		}
	</style>
	<div class="bc_fed">
		<div id="fed_icon_picker_modal" class="fed_show_fa_list fixed inset-0 z-[99999] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6 md:p-8 transition-all duration-200 hidden opacity-0 pointer-events-none" style="display: none; overflow: hidden !important;" tabindex="-1" role="dialog">
			<div class="fed-icon-modal-dialog bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-4xl w-full h-[82vh] max-h-[720px] min-h-[480px] flex flex-col overflow-hidden transform scale-95 transition-all duration-200" role="document">
				<!-- Header -->
				<div class="px-6 py-4 bg-slate-50 border-b border-slate-200/80 flex items-center justify-between shrink-0">
					<div class="flex items-center gap-3">
						<div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base font-semibold shadow-2xs">
							<i class="fa fa-th-large"></i>
						</div>
						<div>
							<h3 class="text-sm font-bold text-slate-900 m-0"><?php esc_html_e( 'Select Icon', 'frontend-dashboard' ); ?></h3>
							<p class="text-xs text-slate-500 m-0"><?php esc_html_e( 'Click any icon to assign it to your menu item', 'frontend-dashboard' ); ?></p>
						</div>
					</div>
					<button type="button" class="fed_close_icon_modal text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 w-8 h-8 rounded-lg flex items-center justify-center transition-colors text-xl font-bold cursor-pointer leading-none" aria-label="Close">
						&times;
					</button>
				</div>

				<!-- Search Bar -->
				<div class="p-4 border-b border-slate-100 bg-white shrink-0">
					<div class="relative flex items-center" style="position: relative !important;">
						<span class="fed-search-icon-wrapper" style="position: absolute !important; left: 14px !important; top: 50% !important; transform: translateY(-50%) !important; z-index: 10 !important; pointer-events: none !important; color: #94a3b8 !important; display: flex !important; align-items: center !important;">
							<i class="fas fa-search text-xs" style="font-size: 13px !important; color: #94a3b8 !important;"></i>
						</span>
						<input type="text" id="fed_global_icon_search" placeholder="<?php esc_attr_e( 'Search icons (e.g. user, chart, settings, bell, star)...', 'frontend-dashboard' ); ?>" class="w-full text-xs text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all outline-none" style="padding-left: 38px !important; padding-right: 14px !important; min-height: 42px !important; height: 42px !important; border-radius: 12px !important; box-sizing: border-box !important;" />
					</div>
				</div>

				<!-- Body: Icons Grid (Single scrollable container) -->
				<div class="fed-icon-modal-body p-5 overflow-y-auto flex-1 min-h-0" style="overflow-y: auto !important; overflow-x: hidden !important;">
					<input type="hidden" id="fed_menu_box_id" name="fed_menu_box_id" value="" />
					<div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-2.5 fed_fa_container" id="fed_global_icons_grid">
				<?php
				foreach ( $icons as $key => $unicode ) :
					$icon_name = str_replace( array( 'fas fa-', 'fab fa-', 'far fa-', 'fa fa-' ), '', $key );
					?>
							<button type="button" 
								class="fed_single_fa group p-2.5 flex flex-col items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-600 text-slate-700 transition-all duration-150 cursor-pointer shadow-2xs hover:shadow-xs" 
								data-id="<?php echo esc_attr( $key ); ?>" 
								title="<?php echo esc_attr( $key ); ?>">
								<i class="<?php echo esc_attr( $key ); ?> text-lg mb-1 group-hover:scale-110 transition-transform"></i>
								<span class="text-[9px] text-slate-400 group-hover:text-indigo-600 font-mono truncate max-w-full text-center block"><?php echo esc_html( $icon_name ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Footer -->
				<div class="px-6 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between shrink-0 text-xs text-slate-500">
					<span id="fed_global_icon_count_display"><?php echo count( $icons ); ?> <?php esc_html_e( 'icons available', 'frontend-dashboard' ); ?></span>
					<button type="button" class="fed_close_icon_modal px-4 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-medium rounded-lg transition-colors cursor-pointer">
						<?php esc_html_e( 'Cancel', 'frontend-dashboard' ); ?>
					</button>
				</div>
			</div>
		</div>
	</div>
			<?php
}

		/**
		 * Compare two array and get the second array value.
		 *
		 * @param  array $array1  Array 1.
		 * @param  array $array2  Array 2.
		 *
		 * @return array
		 */
function fed_compare_two_arrays_get_second_value( array $array1, array $array2 ) {
	foreach ( $array2 as $index => $key ) {
		if ( isset( $array1[ $index ] ) ) {
			continue;
		}
		unset( $array2[ $index ] );
	}

	return $array2;
}

		/**
		 * Get Key Value Array.
		 *
		 * @param  array  $array
		 * @param  string $key
		 * @param  null   $value
		 *
		 * @return array
		 */
function fed_get_key_value_array( array $array, $key, $value = null ) {
	$new_array = array();
	foreach ( $array as $index => $item ) {
		if ( is_object( $item ) ) {
			if ( isset( $item->$key, $item->$value ) ) {
				$new_array[ $item->$key ] = $item->$value;
			}
			if ( null === $value && isset( $item->$key ) ) {
				$new_array[ $item->$key ] = $item;
			}
		}
		if ( is_array( $item ) ) {
			if ( isset( $item[ $key ], $item[ $value ] ) ) {
				$new_array[ $item[ $key ] ] = $item[ $value ];
			}
			if ( null === $value && isset( $item[ $key ] ) ) {
				$new_array[ $item[ $key ] ] = $item;
			}
		}
	}

	return $new_array;
}

		/**
		 * Get Category Tag Post format.
		 *
		 * @param  string $post_type  Post Type.
		 *
		 * @return array
		 */
function fed_get_category_tag_post_format( $post_type = 'post' ) {
	$taxonomies = get_object_taxonomies( $post_type, 'object' );
	$new_array  = array();
	foreach ( $taxonomies as $index => $taxonomy ) {
		if ( $taxonomy->public && $taxonomy->show_ui ) {
			if ( $taxonomy->hierarchical === false ) {
				$new_array['tag'][ $index ] = $taxonomy;
			} else {
				$new_array['category'][ $index ] = $taxonomy;
			}
		}
		if ( $index === 'post_format' ) {
			$new_array['post_format'][ $index ] = $taxonomy;
			continue;
		}
	}

	return $new_array;
}

		/**
		 * Array Sort.
		 *
		 * @param      $array
		 * @param      $on
		 * @param  int $order
		 *
		 * @return array
		 */
function fed_array_sort( $array, $on, $order = SORT_ASC ) {

	$new_array      = array();
	$sortable_array = array();

	if ( count( $array ) > 0 ) {
		foreach ( $array as $k => $v ) {
			if ( is_array( $v ) ) {
				foreach ( $v as $k2 => $v2 ) {
					if ( $k2 == $on ) {
						$sortable_array[ $k ] = $v2;
					}
				}
			} else {
				$sortable_array[ $k ] = $v;
			}
		}

		switch ( $order ) {
			case SORT_ASC:
				asort( $sortable_array );
				break;
			case SORT_DESC:
				arsort( $sortable_array );
				break;
		}

		foreach ( $sortable_array as $k => $v ) {
			$new_array[ $k ] = $array[ $k ];
		}
	}

	return $new_array;
}

		/**
		 * Request Empty.
		 *
		 * @param  string $request  Request.
		 *
		 * @return bool
		 */
function fed_request_empty( $request = null ) {
	if ( null === $request || '' === trim( (string) $request ) ) {
		return true;
	}

	return false;
}


		/**
		 * Call Function Method.
		 *
		 * @param  array $item  Item.
		 */
function fed_call_function_method( $item ) {
	if ( is_string( $item['callable'] ) && function_exists( $item['callable'] ) ) {
		$parameter = isset( $item['arguments'] ) ? $item['arguments'] : '';
		call_user_func( $item['callable'], $parameter );
	} elseif (
		is_array( $item['callable'] ) && method_exists(
			$item['callable']['object'],
			$item['callable']['method']
		)
	) {
		$parameter = isset( $item['arguments'] ) ? $item['arguments'] : '';
		call_user_func( array( $item['callable']['object'], $item['callable']['method'] ), $parameter );
	} else {
		?>
		<div class="bc_fed fed_add_page_profile_container">
			<?php
			$message = is_array( $item['callable'] ) ? $item['callable']['method'] : $item['callable'];
			/* Translators: %s: Message. */
			fed_show_alert_message(
				sprintf(
					__( 'OOPS! You have not add the callable function ( %s ), please add to show the body container', 'frontend-dashboard' ),
					esc_html( $message )
				)
			);

			?>
		</div>
				<?php
	}
}

		/**
		 * AJAX Call Function Method.
		 *
		 * @param  array $item  Item.
		 */
function fed_ajax_call_function_method( $item ) {
	if ( ! is_array( $item ) || ! isset( $item['callable'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid callable provided.', 'frontend-dashboard' ) ), 400 );
		exit();
	}

	if ( is_string( $item['callable'] ) ) {
		$func = trim( $item['callable'] );

		if ( ! fed_verify_action_fn_authorization( $func ) ) {
			wp_send_json_error(
				array(
					'message' => __( 'Unauthorized or invalid function call.', 'frontend-dashboard' ),
				),
				403
			);
			exit();
		}

		if ( function_exists( $func ) ) {
			$parameter = isset( $item['arguments'] ) ? $item['arguments'] : '';
			call_user_func( $func, $parameter );
			return;
		}

		wp_send_json_error(
			array(
				'message' => __( 'Function does not exist.', 'frontend-dashboard' ),
			),
			404
		);
		exit();
	} elseif (
		is_array( $item['callable'] ) &&
		isset( $item['callable']['object'], $item['callable']['method'] ) &&
		is_string( $item['callable']['method'] ) &&
		0 !== strpos( $item['callable']['method'], '__' ) &&
		method_exists( $item['callable']['object'], $item['callable']['method'] )
	) {
		$class_name  = is_object( $item['callable']['object'] ) ? get_class( $item['callable']['object'] ) : ( is_string( $item['callable']['object'] ) ? $item['callable']['object'] : '' );
		$method_name = $item['callable']['method'];
		$hook_string = $class_name . '@' . $method_name;

		if ( ! fed_verify_action_hook_authorization( $hook_string ) ) {
			wp_send_json_error(
				array(
					'message' => __( 'Unauthorized class method execution.', 'frontend-dashboard' ),
				),
				403
			);
			exit();
		}

		$parameter = isset( $item['arguments'] ) ? $item['arguments'] : '';
		call_user_func( array( $item['callable']['object'], $item['callable']['method'] ), $parameter );
		return;
	} else {
		$error = is_array( $item['callable'] ) ? ( isset( $item['callable']['method'] ) ? $item['callable']['method'] : 'unknown' ) : $item['callable'];

		wp_send_json_error(
			array(
				'message' => __(
					'OOPS! You have not add the callable function, please add ',
					'frontend-dashboard'
				) . esc_html( $error ) . __( ' to show the body container', 'frontend-dashboard' ),
			),
			400
		);
		exit();
	}
}

		/**
		 * Execute Method by String.
		 *
		 * @param  string $item  Item.
		 * @param  null   $parameter  Parameter.
		 */
function fed_execute_method_by_string( $item, $parameter = null ) {
	if ( ! is_string( $item ) || empty( $item ) ) {
		return;
	}

	$class = explode( '@', $item );
	if ( is_array( $class ) && isset( $class[0] ) ) {
		$class_name  = trim( $class[0] );
		$method_name = isset( $class[1] ) && ! empty( $class[1] ) ? trim( $class[1] ) : 'update';

		// Disallow magic methods or invalid method names.
		if ( 0 === strpos( $method_name, '__' ) ) {
			if ( wp_doing_ajax() ) {
				wp_send_json_error( array( 'errorMessage' => __( 'Invalid method call.', 'frontend-dashboard' ) ), 403 );
				exit();
			}
			return;
		}

		// Validate class@method belongs to explicit allowlist and has required capability.
		if ( ! fed_verify_action_hook_authorization( $item ) ) {
			if ( wp_doing_ajax() ) {
				wp_send_json_error( array( 'errorMessage' => __( 'Unauthorized class execution.', 'frontend-dashboard' ) ), 403 );
				exit();
			}
			wp_die( esc_html__( 'Unauthorized class execution.', 'frontend-dashboard' ), 403 );
		}

		if ( class_exists( $class_name ) ) {
			$instance = new $class_name();
			if ( method_exists( $instance, $method_name ) && is_callable( array( $instance, $method_name ) ) ) {
				fed_call_function_method(
					array(
						'callable'  => array(
							'object' => $instance,
							'method' => $method_name,
						),
						'arguments' => $parameter,
					)
				);
			} elseif ( wp_doing_ajax() ) {
					wp_send_json_error(
						array(
							'errorMessage' => sprintf(
							/* Translators: 1: Method name, 2: Class name */
								__( 'Method %1$s does not exist in class %2$s', 'frontend-dashboard' ),
								esc_html( $method_name ),
								esc_html( $class_name )
							),
						),
						404
					);
					exit();
			}
		} else {
			if ( wp_doing_ajax() ) {
				wp_send_json_error(
					array(
						'errorMessage' => sprintf(
									/* Translators: %s : Class name */
							__( 'Class %s does not exist', 'frontend-dashboard' ),
							esc_html( $class_name )
						),
					),
					404
				);
				exit();
			}
			?>
			<div class="bc_fed fed_add_page_profile_container">
				<?php
				fed_show_alert_message(
					sprintf(
					/* Translators: %s : Class */
						__( 'Class %s does not exist', 'frontend-dashboard' ),
						esc_html( $class_name )
					)
				);
				?>
			</div>
					<?php
					/*
					Translators: %s class name */
					// FED_Log::writeLog( 'Class ' . esc_html( $class[0] ) . ' does not exist' );
		}
	}
}

		/**
		 * Isset.
		 *
		 * @param  string $value  Value.
		 * @param  null   $default  Default.
		 *
		 * @return null
		 */
function fed_isset( $value, $default = null ) {
	return isset( $value ) && ! empty( $value ) && $value ? $value : $default;
}

		/**
		 * Isset Sanitize.
		 *
		 * @param  string $value  Value.
		 * @param  null   $default  Default.
		 *
		 * @return null|string
		 */
function fed_isset_sanitize( $value, $default = null ) {
	return isset( $value ) && ! empty( $value ) && $value ? sanitize_text_field( $value ) : $default;
}

		/**
		 * Sanitize Text Field.
		 *
		 * Recursively sanitizes string scalars preserving multi-line enters/newlines
		 * while stripping tags and invalid UTF-8 bytes.
		 *
		 * @param  array|string $var  Var.
		 *
		 * @return array|string
		 */
function fed_sanitize_text_field( $var ) {
	if ( is_array( $var ) ) {
		return array_map( 'fed_sanitize_text_field', $var );
	}

	return is_scalar( $var ) ? sanitize_textarea_field( (string) $var ) : $var;
}

		/**
		 * Isset Request.
		 *
		 * @param  array  $request  Request.
		 * @param  string $key  Key.
		 * @param  null   $default  Default.
		 *
		 * @return null|string
		 */
function fed_isset_request( $request, $key, $default = null ) {

	return isset( $request[ $key ] ) && ! empty( $request[ $key ] ) && $request[ $key ] ? sanitize_text_field(
		$request[ $key ]
	) : $default;
}

		/**
		 * Get Dat.
		 *
		 * @param  string     $key  Key.
		 * @param  null|array $target  Target.
		 * @param  null|mixed $default  Default.
		 *
		 * @param  bool       $sanitize
		 *
		 * @return mixed|null
		 */
function fed_get_data( $key, $target = null, $default = null, $sanitize = true ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $target === null && ! isset( $_REQUEST ) ) {
		return $default;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $target === null && isset( $_REQUEST ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$target = $_REQUEST;
	}

	if ( is_null( $key ) ) {
		return $target;
	}
	foreach ( explode( '.', $key ) as $segment ) {
		if ( is_array( $target ) ) {
			if ( ! array_key_exists( $segment, $target ) ) {
				return fed_get_value( $default, $sanitize );
			}
			$target = $target[ $segment ];
		} elseif ( $target instanceof ArrayAccess ) {
			if ( ! isset( $target[ $segment ] ) ) {
				return fed_get_value( $default, $sanitize );
			}
			$target = $target[ $segment ];
		} elseif ( is_object( $target ) ) {
			if ( ! isset( $target->{$segment} ) ) {
				return fed_get_value( $default, $sanitize );
			}
			$target = $target->{$segment};
		} else {
			return fed_get_value( $default, $sanitize );
		}
	}

	return $target;
}

		/**
		 * Get Value.
		 *
		 * @param  \Closure | array | string $value  Value.
		 * @param  bool                      $sanitize  Sanitize.
		 *
		 * @return mixed
		 */
function fed_get_value( $value, $sanitize = true ) {
	return ( $value instanceof Closure ) ? $value() : ( $sanitize ? fed_sanitize_text_field( $value ) : $value );
}

		/**
		 * Get Column Count.
		 *
		 * @param  string $value  Value.
		 *
		 * @return string
		 */
function fed_get_column_count( $value ) {
	if ( $value && ! empty( $value ) ) {
		switch ( (int) $value ) {
			case 1:
				return 'col-md-12';
			case 2:
				return 'col-md-6';
			case 3:
				return 'col-md-4';
			case 4:
				return 'col-md-3';
			case 6:
				return 'col-md-2';
			case 12:
				return 'col-md-1';
		}
	}

	return 'col-md-12';
}

if ( ! function_exists( 'fed_set_data' ) ) {
	/**
	 * Set an item on an array or object using dot notation.
	 *
	 * @param  mixed        $target  Target.
	 * @param  string|array $key  Key.
	 * @param  mixed        $value  Value.
	 * @param  bool         $overwrite  Overwrite.
	 *
	 * @return mixed
	 */
	function fed_set_data( &$target, $key, $value, $overwrite = true ) {
		$segments = is_array( $key ) ? $key : explode( '.', $key );
		if ( ( $segment = array_shift( $segments ) ) === '*' ) {
			if ( ! fed_accessible( $target ) ) {
				$target = array();
			}
			if ( $segments ) {
				foreach ( $target as &$inner ) {
					fed_set_data( $inner, $segments, $value, $overwrite );
				}
			} elseif ( $overwrite ) {
				foreach ( $target as &$inner ) {
					$inner = $value;
				}
			}
		} elseif ( fed_accessible( $target ) ) {
			if ( $segments ) {
				if ( ! fed_exists( $target, $segment ) ) {
					$target[ $segment ] = array();
				}
				fed_set_data( $target[ $segment ], $segments, $value, $overwrite );
			} elseif ( $overwrite || ! fed_exists( $target, $segment ) ) {
				$target[ $segment ] = $value;
			}
		} elseif ( is_object( $target ) ) {
			if ( $segments ) {
				if ( ! isset( $target->{$segment} ) ) {
					$target->{$segment} = array();
				}
				fed_set_data( $target->{$segment}, $segments, $value, $overwrite );
			} elseif ( $overwrite || ! isset( $target->{$segment} ) ) {
				$target->{$segment} = $value;
			}
		} else {
			$target = array();
			if ( $segments ) {
				fed_set_data( $target[ $segment ], $segments, $value, $overwrite );
			} elseif ( $overwrite ) {
				$target[ $segment ] = $value;
			}
		}

		return $target;
	}
}
		/**
		 * Determine whether the given value is array accessible.
		 *
		 * @param  mixed $value  Value.
		 *
		 * @return bool
		 */
function fed_accessible( $value ) {
	return is_array( $value ) || $value instanceof ArrayAccess;
}

		/**
		 * Determine if the given key exists in the provided array.
		 *
		 * @param  \ArrayAccess|array $array  Array Value.
		 * @param  string|int         $key  Key.
		 *
		 * @return bool
		 */
function fed_exists( $array, $key ) {
	if ( $array instanceof ArrayAccess ) {
		return $array->offsetExists( $key );
	}

	return array_key_exists( $key, $array );
}

		/**
		 * Generate URL.
		 *
		 * @param  array  $parameters  Parameters.
		 * @param  string $url  URL.
		 *
		 * @return string.
		 */
function fed_generate_url( array $parameters, $url ) {
	$parameters = array_merge( $parameters, array( 'fed_nonce' => wp_create_nonce( 'fed_nonce' ) ) );

	return esc_url( add_query_arg( $parameters, $url ) );
}

		/**
		 * Array to Object Sort by Key.
		 *
		 * @param  object $a  Object One.
		 * @param  object $b  Object two.
		 *
		 * @return int
		 */
function fed_array_of_object_sort_key( $a, $b ) {
	return strcmp( $b->create_time, $a->create_time );
}

		/**
		 * Get Table Status for Status Page
		 *
		 * @return mixed
		 */
function fed_get_table_status() {
	global $wpdb;
	$table_status = array();
	/**
	 * Check all table exists
	 */
	$user_profile = $wpdb->prefix . BC_FED_TABLE_USER_PROFILE;
	$menu         = $wpdb->prefix . BC_FED_TABLE_MENU;
	$menu_meta    = $wpdb->prefix . BC_FED_TABLE_MENU_META;
	$post         = $wpdb->prefix . BC_FED_TABLE_POST;

	// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$table_status['user_profile'] = array(
		'title'       => 'User Profile',
		'status'      => $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $user_profile ) ) ) != $user_profile ? fed_enable_disable(
			false
		) : fed_enable_disable( true ),
		'plugin_name' => BC_FED_APP_NAME,
		'position'    => 0,
	);
	$table_status['menu']         = array(
		'title'       => 'Menu',
		'status'      => $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $menu ) ) ) != $menu ? fed_enable_disable(
			false
		) : fed_enable_disable( true ),
		'plugin_name' => BC_FED_APP_NAME,
		'position'    => 0,
	);
	$table_status['menu_meta']    = array(
		'title'       => 'Menu Meta',
		'status'      => $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $menu_meta ) ) ) != $menu_meta ? fed_enable_disable(
			false
		) : fed_enable_disable( true ),
		'plugin_name' => BC_FED_APP_NAME,
		'position'    => 0,
	);

	$table_status['post'] = array(
		'title'       => 'Post',
		'status'      => $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $post ) ) ) != $post ? fed_enable_disable(
			false
		) : fed_enable_disable( true ),
		'plugin_name' => BC_FED_APP_NAME,
		'position'    => 0,
	);
	// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

	$tables = apply_filters( 'fed_status_get_table_status', $table_status );

	return $tables;
}


		/**
		 * Get Tables.
		 *
		 * @return array
		 */
function fed_get_tables() {
	return apply_filters(
		'fed_get_tables',
		array(
			'fed_user_profile' => array( 'order' => 'input_order' ),
			'fed_post'         => array( 'order' => 'input_order' ),
			'fed_menu'         => array( 'order' => 'menu_order' ),
			'fed_menu_meta'    => array(),
		)
	);
}

		/**
		 * Get Menu Value.
		 *
		 * @param  array $values  Values.
		 * @param  array $menus  Menus.
		 *
		 * @return array
		 */
function fed_get_menu_value( $values, $menus ) {
	$new_array = array();
	foreach ( $menus as $index => $menu ) {
		foreach ( $values as $value ) {
			if ( $value['menu'] === $index ) {
				$new_array[ $index ][] = $value;
			}
		}
	}

	return $new_array;
}


		/**
		 * Get Help Video.
		 *
		 * @return array
		 */
function fed_get_help_video_items() {
	return array(
		array(
			'name'  => 'How to Translate Frontend Dashboard WordPress Plugin',
			'url'   => 'https://buffercode.com/post/how-to-translate-frontend-dashboard',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to create custom login for Frontend Dashboard WordPress Plugin',
			'url'   => 'https://buffercode.com/post/how-to-create-custom-login-for-frontend-dashboard-wordpress-plugin',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to create Dashboard for Frontend Dashboard WordPress plugin',
			'url'   => 'https://buffercode.com/post/how-to-create-dashboard-for-frontend-dashboard-wordpress-plugin',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to set Redirect on Login for Frontend Dashboard WordPress plugin',
			'url'   => 'https://buffercode.com/post/how-to-set-redirect-on-login-for-frontend-dashboard-wordpress-plugin',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),

		array(
			'name'  => 'How to set Widget for Frontend Dashboard WordPress plugin',
			'url'   => 'https://buffercode.com/post/how-to-set-widget-for-frontend-dashboard-wordpress-plugin',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to Create Custom User Role in Frontend Dashboard WordPress Plugin',
			'url'   => 'https://buffercode.com/post/how-to-create-custom-user-role-in-frontend-dashboard-wordpress-plugin',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),

		array(
			'name'  => 'How to create a page for Users, based on their User Role',
			'url'   => 'https://buffercode.com/post/how-to-create-a-page-for-users-based-on-their-user-role',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How new user can select user role on registration',
			'url'   => 'https://buffercode.com/post/how-new-user-can-select-user-role-on-registration',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to customise the layout colours in Frontend Dashboard',
			'url'   => 'https://buffercode.com/post/how-to-customise-the-layout-colours-in-frontend-dashboard',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to manage post options in Frontend Dashboard',
			'url'   => 'https://buffercode.com/post/how-to-manage-post-options-in-frontend-dashboard',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to create custom menu in Frontend Dashboard',
			'url'   => 'https://buffercode.com/post/how-to-create-custom-menu-in-frontend-dashboard',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'Disable Frontend Dashboard Menu based on User Role',
			'url'   => 'https://buffercode.com/post/disable-frontend-dashboard-menu-based-on-user-role',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to add Captcha to Frontend Dashboard',
			'url'   => 'https://buffercode.com/post/how-to-add-captcha-to-frontend-dashboard',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to show pages content in Frontend Dashboard menu',
			'url'   => 'https://buffercode.com/post/how-to-show-pages-content-in-frontend-dashboard-menu',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to install Frontend Dashboard Templates',
			'url'   => 'https://buffercode.com/post/how-to-install-frontend-dashboard-templates',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to add profile picture in Template 1',
			'url'   => 'https://buffercode.com/post/how-to-add-profile-picture-in-template-1',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
		array(
			'name'  => 'How to hide admin menu bar in Frontend Dashboard',
			'url'   => 'https://buffercode.com/post/how-to-hide-admin-menu-bar-in-frontend-dashboard',
			'order' => 5,
			'icon'  => 'fa fa-youtube',
		),
	);
}

		// add_filter( 'contextual_help', 'fed_remove_contextual_help', 999, 3 );
		// **
		// * Remove Contextual Help.
		// *
		// * @param  string $old_help  Old Help.
		// * @param  string $screen_id  Screen ID.
		// * @param  object $screen  Screen.
		// *
		// * @return string
		// */
		// function fed_remove_contextual_help( $old_help, $screen_id, $screen ) {
		// if ( $screen_id === 'toplevel_page_fed_settings_menu' ) {
		// $screen->remove_help_tabs();
		//
		// return '';
		// }
		//
		// return $old_help;
		// }

		add_action( 'admin_footer_text', 'fed_show_help_icons' );
		/**
		 * Show Modern Floating Quick Resources Hub.
		 */
function fed_show_help_icons() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET, $_GET['page'] ) && in_array( $_GET['page'], fed_get_script_loading_pages() ) ) {
		?>
		<style>
			.fed-floating-hub {
				position: fixed !important;
				right: 0 !important;
				top: 50% !important;
				transform: translateY(-50%) !important;
				z-index: 99990 !important;
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif !important;
				box-sizing: border-box !important;
			}
			.fed-floating-hub * {
				box-sizing: border-box !important;
			}
			.fed-hub-vertical-tab {
				display: flex !important;
				flex-direction: column !important;
				align-items: center !important;
				justify-content: center !important;
				gap: 8px !important;
				padding: 14px 10px 14px 8px !important;
				background: linear-gradient(180deg, #2563eb, #1d4ed8) !important;
				color: #ffffff !important;
				border: none !important;
				border-radius: 12px 0 0 12px !important;
				box-shadow: -4px 0 20px rgba(37, 99, 235, 0.35), -1px 0 3px rgba(0, 0, 0, 0.1) !important;
				cursor: pointer !important;
				outline: none !important;
				transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
			}
			.fed-hub-vertical-tab:hover {
				padding-left: 14px !important;
				background: linear-gradient(180deg, #1d4ed8, #1e40af) !important;
				box-shadow: -6px 0 24px rgba(37, 99, 235, 0.45) !important;
			}
			.fed-hub-vertical-tab.is-active {
				background: #0f172a !important;
				box-shadow: -4px 0 20px rgba(15, 23, 42, 0.4) !important;
			}
			.fed-hub-tab-icon {
				font-size: 18px !important;
				line-height: 1 !important;
			}
			.fed-hub-tab-label {
				writing-mode: vertical-rl !important;
				transform: rotate(180deg) !important;
				font-size: 11px !important;
				font-weight: 800 !important;
				letter-spacing: 2.5px !important;
				text-transform: uppercase !important;
				line-height: 1 !important;
			}
			.fed-hub-menu-panel {
				position: absolute !important;
				right: calc(100% + 10px) !important;
				top: 50% !important;
				transform: translateY(-50%) !important;
				width: 270px !important;
				max-height: 85vh !important;
				background: #ffffff !important;
				border-radius: 18px !important;
				border: 1px solid rgba(226, 232, 240, 0.9) !important;
				box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.25), 0 1px 3px 0 rgba(0, 0, 0, 0.05) !important;
				overflow: hidden !important;
				display: flex !important;
				flex-direction: column !important;
				transform-origin: right center !important;
				transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
			}
			.fed-hub-menu-panel.is-hidden {
				opacity: 0 !important;
				transform: translateY(-50%) translateX(16px) scale(0.95) !important;
				pointer-events: none !important;
				display: none !important;
			}
			.fed-hub-header {
				background: linear-gradient(135deg, #1e293b, #0f172a) !important;
				padding: 12px 14px !important;
				color: #ffffff !important;
				display: flex !important;
				align-items: center !important;
				justify-content: space-between !important;
			}
			.fed-hub-close-btn {
				background: rgba(255, 255, 255, 0.12) !important;
				border: none !important;
				border-radius: 8px !important;
				color: #cbd5e1 !important;
				width: 28px !important;
				height: 28px !important;
				display: flex !important;
				align-items: center !important;
				justify-content: center !important;
				cursor: pointer !important;
				font-size: 14px !important;
				line-height: 1 !important;
				transition: all 0.15s ease-in-out !important;
				padding: 0 !important;
			}
			.fed-hub-close-btn:hover {
				background: rgba(255, 255, 255, 0.25) !important;
				color: #ffffff !important;
			}
			.fed-hub-title {
				display: block !important;
				font-size: 13px !important;
				font-weight: 700 !important;
				color: #ffffff !important;
				line-height: 1.2 !important;
			}
			.fed-hub-subtitle {
				display: block !important;
				font-size: 10px !important;
				color: #94a3b8 !important;
				margin-top: 2px !important;
			}
			.fed-hub-items {
				padding: 6px !important;
				max-height: min(380px, calc(80vh - 120px)) !important;
				overflow-y: auto !important;
			}
			.fed-hub-item {
				display: flex !important;
				align-items: center !important;
				padding: 7px 10px !important;
				border-radius: 10px !important;
				text-decoration: none !important;
				color: #334155 !important;
				transition: background 0.15s ease-in-out !important;
				margin-bottom: 2px !important;
			}
			.fed-hub-item:hover {
				background: #f1f5f9 !important;
				text-decoration: none !important;
			}
			.fed-hub-icon-wrap {
				width: 30px !important;
				height: 30px !important;
				border-radius: 8px !important;
				display: flex !important;
				align-items: center !important;
				justify-content: center !important;
				font-size: 13px !important;
				margin-right: 10px !important;
				flex-shrink: 0 !important;
				color: #ffffff !important;
			}
			.fed-hub-item-label {
				font-size: 12px !important;
				font-weight: 600 !important;
				color: #1e293b !important;
				line-height: 1.2 !important;
			}
			.fed-hub-item-sub {
				font-size: 10px !important;
				color: #64748b !important;
				line-height: 1.1 !important;
			}
			.fed-hub-footer {
				border-top: 1px solid #f1f5f9 !important;
				padding: 8px 12px !important;
				background: #f8fafc !important;
				text-align: center !important;
			}
			.fed-hub-footer-close-btn {
				width: 100% !important;
				padding: 6px 12px !important;
				background: #ffffff !important;
				border: 1px solid #e2e8f0 !important;
				border-radius: 8px !important;
				color: #64748b !important;
				font-size: 11px !important;
				font-weight: 600 !important;
				cursor: pointer !important;
				display: flex !important;
				align-items: center !important;
				justify-content: center !important;
				gap: 6px !important;
				transition: all 0.15s ease-in-out !important;
			}
			.fed-hub-footer-close-btn:hover {
				background: #fee2e2 !important;
				border-color: #fca5a5 !important;
				color: #dc2626 !important;
			}
			@media screen and (max-width: 600px) {
				.fed-hub-menu-panel {
					right: 8px !important;
					width: calc(100vw - 16px) !important;
					max-width: 320px !important;
				}
			}
		</style>

		<div class="bc_fed fed-floating-hub" id="fed_floating_hub">
			<!-- Vertical HELP Trigger Tab -->
			<button type="button" id="fed_floating_hub_btn" class="fed-hub-vertical-tab" title="<?php esc_attr_e( 'Frontend Dashboard Quick Resources', 'frontend-dashboard' ); ?>" aria-label="<?php esc_attr_e( 'Help & Resources', 'frontend-dashboard' ); ?>">
				<i id="fed_hub_fab_icon" class="fas fa-question-circle fed-hub-tab-icon"></i>
				<span class="fed-hub-tab-label"><?php esc_html_e( 'HELP', 'frontend-dashboard' ); ?></span>
			</button>

			<!-- Collapsible Menu Panel -->
			<div class="fed-hub-menu-panel is-hidden" id="fed_hub_menu_panel">
				<div class="fed-hub-header">
					<div>
						<span class="fed-hub-title"><?php esc_html_e( 'Quick Resources', 'frontend-dashboard' ); ?></span>
						<span class="fed-hub-subtitle"><?php esc_html_e( 'Frontend Dashboard Hub', 'frontend-dashboard' ); ?></span>
					</div>
					<button type="button" id="fed_hub_close_btn_top" class="fed-hub-close-btn" title="<?php esc_attr_e( 'Close', 'frontend-dashboard' ); ?>" aria-label="<?php esc_attr_e( 'Close', 'frontend-dashboard' ); ?>">
						<i class="fas fa-times"></i>
					</button>
				</div>
				<div class="fed-hub-items">
					<!-- Demo -->
					<a target="_blank" rel="noopener noreferrer" href="https://demo.frontenddashboard.com" class="fed-hub-item">
						<div class="fed-hub-icon-wrap" style="background: linear-gradient(135deg, #ec4899, #f43f5e);">
							<i class="fas fa-eye"></i>
						</div>
						<div>
							<div class="fed-hub-item-label"><?php esc_html_e( 'Live Demo', 'frontend-dashboard' ); ?></div>
							<div class="fed-hub-item-sub"><?php esc_html_e( 'Interactive preview', 'frontend-dashboard' ); ?></div>
						</div>
					</a>
					<!-- Rate Us -->
					<a target="_blank" rel="noopener noreferrer" href="https://wordpress.org/support/plugin/frontend-dashboard/reviews/#new-post" class="fed-hub-item">
						<div class="fed-hub-icon-wrap" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
							<i class="fas fa-star"></i>
						</div>
						<div>
							<div class="fed-hub-item-label"><?php esc_html_e( 'Leave a Review', 'frontend-dashboard' ); ?></div>
							<div class="fed-hub-item-sub"><?php esc_html_e( 'Support plugin', 'frontend-dashboard' ); ?></div>
						</div>
					</a>
					<!-- Donate -->
					<a target="_blank" rel="noopener noreferrer" href="https://paypal.me/buffercode" class="fed-hub-item">
						<div class="fed-hub-icon-wrap" style="background: linear-gradient(135deg, #10b981, #059669);">
							<i class="fas fa-hand-holding-usd"></i>
						</div>
						<div>
							<div class="fed-hub-item-label"><?php esc_html_e( 'Donate', 'frontend-dashboard' ); ?></div>
							<div class="fed-hub-item-sub"><?php esc_html_e( 'Support creation', 'frontend-dashboard' ); ?></div>
						</div>
					</a>
					<!-- Addons -->
					<a href="<?php menu_page_url( 'fed_plugin_pages' ); ?>" class="fed-hub-item">
						<div class="fed-hub-icon-wrap" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
							<i class="fas fa-puzzle-piece"></i>
						</div>
						<div>
							<div class="fed-hub-item-label"><?php esc_html_e( 'Add-Ons', 'frontend-dashboard' ); ?></div>
							<div class="fed-hub-item-sub"><?php esc_html_e( 'Extensions store', 'frontend-dashboard' ); ?></div>
						</div>
					</a>
					<!-- Help & Docs -->
					<a href="<?php menu_page_url( 'fed_help' ); ?>" class="fed-hub-item">
						<div class="fed-hub-icon-wrap" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
							<i class="fas fa-question-circle"></i>
						</div>
						<div>
							<div class="fed-hub-item-label"><?php esc_html_e( 'Help & Docs', 'frontend-dashboard' ); ?></div>
							<div class="fed-hub-item-sub"><?php esc_html_e( 'Documentation', 'frontend-dashboard' ); ?></div>
						</div>
					</a>
					<!-- Videos -->
					<a target="_blank" rel="noopener noreferrer" href="https://buffercode.com/category/name/frontend-dashboard" class="fed-hub-item">
						<div class="fed-hub-icon-wrap" style="background: linear-gradient(135deg, #ef4444, #b91c1c);">
							<i class="fab fa-youtube"></i>
						</div>
						<div>
							<div class="fed-hub-item-label"><?php esc_html_e( 'Video Tutorials', 'frontend-dashboard' ); ?></div>
							<div class="fed-hub-item-sub"><?php esc_html_e( 'Watch guides', 'frontend-dashboard' ); ?></div>
						</div>
					</a>
					<!-- Twitter / X -->
					<a target="_blank" rel="noopener noreferrer" href="https://twitter.com/buffercode/" class="fed-hub-item">
						<div class="fed-hub-icon-wrap" style="background: #0f172a;">
							<i class="fab fa-twitter"></i>
						</div>
						<div>
							<div class="fed-hub-item-label"><?php esc_html_e( 'Twitter / X', 'frontend-dashboard' ); ?></div>
							<div class="fed-hub-item-sub"><?php esc_html_e( '@buffercode', 'frontend-dashboard' ); ?></div>
						</div>
					</a>
					<!-- Facebook -->
					<a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/buffercode/" class="fed-hub-item">
						<div class="fed-hub-icon-wrap" style="background: #1877f2;">
							<i class="fab fa-facebook-f"></i>
						</div>
						<div>
							<div class="fed-hub-item-label"><?php esc_html_e( 'Community', 'frontend-dashboard' ); ?></div>
							<div class="fed-hub-item-sub"><?php esc_html_e( 'Facebook group', 'frontend-dashboard' ); ?></div>
						</div>
					</a>
				</div>
				<div class="fed-hub-footer">
					<button type="button" id="fed_hub_close_btn_bottom" class="fed-hub-footer-close-btn" title="<?php esc_attr_e( 'Close', 'frontend-dashboard' ); ?>">
						<i class="fas fa-times"></i> <?php esc_html_e( 'Close', 'frontend-dashboard' ); ?>
					</button>
				</div>
			</div>
		</div>

		<script>
		(function() {
			const hubBtn = document.getElementById('fed_floating_hub_btn');
			const hubPanel = document.getElementById('fed_hub_menu_panel');
			const hubIcon = document.getElementById('fed_hub_fab_icon');
			const closeBtnTop = document.getElementById('fed_hub_close_btn_top');
			const closeBtnBottom = document.getElementById('fed_hub_close_btn_bottom');
			const storageKey = 'fed_floating_hub_state';

			if (!hubBtn || !hubPanel) return;

			function openHub(saveState) {
				hubPanel.classList.remove('is-hidden');
				hubBtn.classList.add('is-active');
				if (hubIcon) {
					hubIcon.className = 'fas fa-times fed-hub-tab-icon';
				}
				if (saveState) {
					localStorage.setItem(storageKey, 'open');
				}
			}

			function closeHub(saveState) {
				hubPanel.classList.add('is-hidden');
				hubBtn.classList.remove('is-active');
				if (hubIcon) {
					hubIcon.className = 'fas fa-question-circle fed-hub-tab-icon';
				}
				if (saveState) {
					localStorage.setItem(storageKey, 'closed');
				}
			}

			// Initialize from localStorage (default is closed)
			const savedState = localStorage.getItem(storageKey);
			if (savedState === 'open') {
				openHub(false);
			} else {
				closeHub(false);
			}

			// Toggle on button click
			hubBtn.addEventListener('click', function(e) {
				e.stopPropagation();
				if (hubPanel.classList.contains('is-hidden')) {
					openHub(true);
				} else {
					closeHub(true);
				}
			});

			// Top & bottom close buttons
			if (closeBtnTop) {
				closeBtnTop.addEventListener('click', function(e) {
					e.stopPropagation();
					closeHub(true);
				});
			}
			if (closeBtnBottom) {
				closeBtnBottom.addEventListener('click', function(e) {
					e.stopPropagation();
					closeHub(true);
				});
			}

			// Close when clicking outside
			document.addEventListener('click', function(e) {
				if (!e.target.closest('#fed_floating_hub')) {
					if (!hubPanel.classList.contains('is-hidden')) {
						closeHub(true);
					}
				}
			});

			// Close on Escape key
			document.addEventListener('keydown', function(e) {
				if (e.key === 'Escape') {
					if (!hubPanel.classList.contains('is-hidden')) {
						closeHub(true);
					}
				}
			});
		})();
		</script>
				<?php
	}
}


		/**
		 * Get Keys from Menu.
		 *
		 * @param  array $menus  Menus.
		 *
		 * @return array
		 */
function fed_get_keys_from_menu( $menus ) {
	$keys = array();
	foreach ( $menus as $k => $menu ) {
		$keys[] = $menu['menu_slug'];
		if ( isset( $menu['submenu'] ) && is_array( $menu['submenu'] ) ) {
			$keys = array_merge( $keys, fed_get_keys_from_menu( $menus[ $k ]['submenu'] ) );
		}
	}

	return $keys;
}

		/**
		 * Search Index From Array Recursively.
		 *
		 * @param  array  $array  Array Values.
		 * @param  string $index  Array Index.
		 * @param  string $submenu  Submenu.
		 *
		 * @return mixed
		 */
function fed_search_index_from_array_recursively( $array, $index, $submenu = 'submenu' ) {
	foreach ( $array as $key => $value ) {
		if ( $key == $index ) {
			return $value;
		}
		if ( isset( $value[ $submenu ] ) && array_key_exists( $index, $value[ $submenu ] ) ) {
			return $value[ $submenu ][ $index ];
		}
	}

	return false;
}

		/**
		 * Get Domain Name.
		 *
		 * @return mixed
		 */
function fed_get_domain_name() {
	$url = wp_parse_url( home_url() );

	return $url['host'];
}

		/**
		 * Get Admin Email.
		 *
		 * @return mixed|void
		 */
function fed_get_admin_email() {
	return get_option( 'admin_email' );
}

		/**
		 * Get First Element In Array.
		 *
		 * @param  array $array  Array.
		 *
		 * @return bool|int|string|null
		 */
function fed_get_first_element_in_array( $array ) {
	if ( is_array( $array ) ) {
		return reset( $array );

	}

	return false;
}

		/**
		 * Get First Key in Array.
		 *
		 * @param  array $array  Array.
		 *
		 * @return bool|int|string|null
		 */
function fed_get_first_key_in_array( $array ) {
	if ( is_array( $array ) ) {
		reset( $array );

		return key( $array );
	}

	return false;
}

		add_filter( 'wp_nav_menu_items', 'login_logout_menu', 10, 2 );

		/**
		 * Login Logout Menu.
		 *
		 * @param  string $items  Items.
		 * @param  object $args  Object.
		 *
		 * @return mixed|void
		 */
function login_logout_menu( $items, $args ) {
	$fed_login = get_option( 'fed_admin_login' );

	if ( ! empty( $args->theme_location ) && $args->theme_location === fed_get_data(
		'login_menu.menu_item',
		$fed_login
	)
	) {
		if ( is_user_logged_in() ) {
			$items .= '<li><a href="' . fed_get_dashboard_url() . '">Dashboard</a></li>';
			$items .= '<li><a href="' . wp_logout_url() . '">Log Out</a></li>';
		} else {
			$items .= '<li><a href="' . wp_login_url( get_permalink() ) . '">Log In</a></li>';
		}
	}

	return $items;
}

		/**
		 * User Role Checkboxes.
		 *
		 * @param  string $meta  Meta.
		 * @param  array  $user_roles  User Roles.

		 * Render Reusable Modern User Role Checkboxes Component.
		 * Features: Live instant search, Select All, Clear All, selected counter, and responsive card layout.
		 *
		 * @param  string $meta        Field name prefix (e.g. 'settings[users][allow]').
		 * @param  array  $user_roles  Currently selected user roles array/keys.
		 * @param  string $column      Column size (legacy support: '3', '4', '6', '12').
		 * @param  array  $extra       Extra custom roles (e.g. array('unregistered' => 'Unregistered')).
		 * @param  array  $remove      Roles to exclude from list.
		 *
		 * @return string  Rendered HTML.
		 */
function fed_user_role_checkboxes( $meta, $user_roles = array(), $column = '4', $extra = array(), $remove = null ) {
	$all_roles = array_merge( $extra, fed_get_user_roles() );
	if ( $remove && is_array( $remove ) ) {
		foreach ( $remove as $remove_user_role ) {
			unset( $all_roles[ $remove_user_role ] );
		}
	}

	if ( empty( $all_roles ) ) {
		return '<div style="color: #94a3b8; font-size: 13px; font-style: italic;">' . esc_html__( 'No user roles found.', 'frontend-dashboard' ) . '</div>';
	}

	// Normalize selected roles into simple array of keys
	$selected_keys = array();
	if ( is_array( $user_roles ) ) {
		foreach ( $user_roles as $k => $v ) {
			if ( is_numeric( $k ) && is_string( $v ) ) {
				$selected_keys[] = $v;
			} elseif ( ! empty( $v ) && 'Disable' !== $v ) {
				$selected_keys[] = (string) $k;
			}
		}
	}

	$unique_id      = 'fed_roles_' . wp_rand( 1000, 9999 );
	$total_roles    = count( $all_roles );
	$selected_count = count( array_intersect( array_keys( $all_roles ), $selected_keys ) );

	ob_start();
	?>
	<div class="fed-user-roles-component" id="<?php echo esc_attr( $unique_id ); ?>" style="font-family: inherit; margin-top: 6px;">
		
		<!-- Search & Quick Action Toolbar -->
		<div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; flex-wrap: wrap;">
			
			<!-- Search Bar -->
			<div style="position: relative; flex: 1; min-width: 200px; max-width: 320px;">
				<i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; pointer-events: none;"></i>
				<input type="text" class="fed-role-search-input" placeholder="<?php esc_attr_e( 'Search user roles...', 'frontend-dashboard' ); ?>" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 7px 12px 7px 34px; font-size: 13px; color: #1e293b; background: #ffffff; outline: none; box-shadow: 0 1px 2px rgba(0,0,0,0.02); transition: border-color 0.15s ease;" />
			</div>

			<!-- Select All / Clear All & Badge Counter -->
			<div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
				<button type="button" class="fed-role-select-all" style="background: #ffffff; border: 1px solid #cbd5e1; color: #334155; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s ease;">
					<i class="fas fa-check-double" style="color: #16a34a; font-size: 11px;"></i> <?php esc_html_e( 'Select All', 'frontend-dashboard' ); ?>
				</button>
				<button type="button" class="fed-role-clear-all" style="background: #ffffff; border: 1px solid #cbd5e1; color: #334155; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s ease;">
					<i class="fas fa-times" style="color: #ef4444; font-size: 11px;"></i> <?php esc_html_e( 'Clear All', 'frontend-dashboard' ); ?>
				</button>
				<span class="fed-role-counter-pill" style="background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 600; padding: 5px 12px; border-radius: 9999px; border: 1px solid #e2e8f0; display: inline-flex; align-items: center; gap: 4px;">
					<span class="fed-role-selected-count"><?php echo esc_html( $selected_count ); ?></span> / <?php echo esc_html( $total_roles ); ?> <?php esc_html_e( 'selected', 'frontend-dashboard' ); ?>
				</span>
			</div>

		</div>

		<!-- Roles Card Grid -->
		<div class="fed-roles-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
			<?php
			foreach ( $all_roles as $key => $role ) {
				$is_checked  = in_array( (string) $key, $selected_keys, true );
				$card_bg     = $is_checked ? '#f0fdf4' : '#f8fafc';
				$card_border = $is_checked ? '#86efac' : '#e2e8f0';
				$card_color  = $is_checked ? '#15803d' : '#334155';
				?>
				<label class="fed-role-item" data-role-name="<?php echo esc_attr( strtolower( $role . ' ' . $key ) ); ?>" style="display: flex; align-items: center; gap: 10px; background: <?php echo esc_attr( $card_bg ); ?>; border: 1px solid <?php echo esc_attr( $card_border ); ?>; padding: 10px 14px; border-radius: 8px; cursor: pointer; transition: all 0.15s ease; user-select: none; margin: 0;">
					<input type="checkbox" name="<?php echo esc_attr( $meta . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $key ); ?>" class="fed-role-checkbox" <?php checked( $is_checked ); ?> style="width: 16px; height: 16px; accent-color: #128c7e; cursor: pointer; flex-shrink: 0;" />
					<span class="fed-role-name" style="font-size: 13px; font-weight: <?php echo $is_checked ? '700' : '500'; ?>; color: <?php echo esc_attr( $card_color ); ?>; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
						<?php echo esc_html( $role ); ?>
					</span>
				</label>
			<?php } ?>
		</div>

		<!-- No Results Found Message (Hidden by default) -->
		<div class="fed-roles-no-results" style="display: none; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 18px; text-align: center; color: #64748b; font-size: 13px; margin-top: 8px;">
			<i class="fas fa-search" style="margin-right: 6px; color: #94a3b8;"></i> <?php esc_html_e( 'No matching user roles found.', 'frontend-dashboard' ); ?>
		</div>

		<!-- Interactive Helper Script for Search, Select All, Clear All -->
		<script type="text/javascript">
		(function() {
			if ( typeof window.fedInitRoleSelectors === 'undefined' ) {
				window.fedInitRoleSelectors = function() {
					if ( typeof jQuery === 'undefined' ) return;
					var $ = jQuery;

					// Live Search Filter
					$( document ).off( 'input.fedRoleSearch', '.fed-role-search-input' ).on( 'input.fedRoleSearch', '.fed-role-search-input', function() {
						var query = $( this ).val().toLowerCase().trim();
						var $container = $( this ).closest( '.fed-user-roles-component' );
						var $items = $container.find( '.fed-role-item' );
						var visibleCount = 0;

						$items.each( function() {
							var name = $( this ).data( 'role-name' ) || '';
							if ( ! query || name.indexOf( query ) > -1 ) {
								$( this ).show();
								visibleCount++;
							} else {
								$( this ).hide();
							}
						} );

						$container.find( '.fed-roles-no-results' ).toggle( visibleCount === 0 );
					} );

					// Update Card State & Selected Counter
					function updateRoleComponentState( $container ) {
						var $checkboxes = $container.find( '.fed-role-checkbox' );
						var selected = 0;

						$checkboxes.each( function() {
							var checked = $( this ).is( ':checked' );
							var $item = $( this ).closest( '.fed-role-item' );
							var $name = $item.find( '.fed-role-name' );

							if ( checked ) {
								selected++;
								$item.css( { 'background': '#f0fdf4', 'border-color': '#86efac' } );
								$name.css( { 'color': '#15803d', 'font-weight': '700' } );
							} else {
								$item.css( { 'background': '#f8fafc', 'border-color': '#e2e8f0' } );
								$name.css( { 'color': '#334155', 'font-weight': '500' } );
							}
						} );

						$container.find( '.fed-role-selected-count' ).text( selected );
					}

					// Checkbox Change Handler
					$( document ).off( 'change.fedRoleCheck', '.fed-role-checkbox' ).on( 'change.fedRoleCheck', '.fed-role-checkbox', function() {
						var $container = $( this ).closest( '.fed-user-roles-component' );
						updateRoleComponentState( $container );
					} );

					// Select All Button
					$( document ).off( 'click.fedRoleSelectAll', '.fed-role-select-all' ).on( 'click.fedRoleSelectAll', '.fed-role-select-all', function( e ) {
						e.preventDefault();
						var $container = $( this ).closest( '.fed-user-roles-component' );
						$container.find( '.fed-role-item:visible .fed-role-checkbox' ).prop( 'checked', true );
						updateRoleComponentState( $container );
					} );

					// Clear All Button
					$( document ).off( 'click.fedRoleClearAll', '.fed-role-clear-all' ).on( 'click.fedRoleClearAll', '.fed-role-clear-all', function( e ) {
						e.preventDefault();
						var $container = $( this ).closest( '.fed-user-roles-component' );
						$container.find( '.fed-role-item:visible .fed-role-checkbox' ).prop( 'checked', false );
						updateRoleComponentState( $container );
					} );
				};

				if ( document.readyState === 'loading' ) {
					document.addEventListener( 'DOMContentLoaded', window.fedInitRoleSelectors );
				} else {
					window.fedInitRoleSelectors();
				}
			} else {
				window.fedInitRoleSelectors();
			}
		})();
		</script>

	</div>
			<?php
			return ob_get_clean();
}

		/**
		 * Append message to the plugin debug/activity log file.
		 *
		 * @param string|array|object $message
		 */
if ( ! function_exists( 'fed_log' ) ) {
	function fed_log( $message ) {
		$log_file = BC_FED_PLUGIN_DIR . '/log/dashboard.log';
		$dir      = dirname( $log_file );
		if ( ! file_exists( $dir ) ) {
			wp_mkdir_p( $dir );
		}
		$text      = is_string( $message ) ? $message : wp_json_encode( $message );
		$formatted = '[' . current_time( 'Y-m-d H:i:s' ) . '] ' . $text . PHP_EOL;
		@file_put_contents( $log_file, $formatted, FILE_APPEND );
	}
}

		/**
		 * Log an administrative / system activity to the Database and Log File.
		 *
		 * @param string $action_type e.g. 'seeder', 'database', 'option', 'cron', 'settings', 'auth'
		 * @param string $action_title e.g. 'Seeder: 1-Click Bootstrap Suite'
		 * @param string|array $description Detailed description or data
		 * @param string $status 'success' | 'warning' | 'error'
		 * @param int|null $user_id Optional user ID
		 * @return int|false Insert ID or false
		 */
if ( ! function_exists( 'fed_log_activity' ) ) {
	function fed_log_activity( $action_type, $action_title, $description = '', $status = 'success', $user_id = null ) {
		global $wpdb;

		if ( null === $user_id ) {
			$user_id = get_current_user_id();
		}

		$user              = $user_id ? get_userdata( $user_id ) : null;
		$user_login        = $user ? $user->user_login : ( 0 === (int) $user_id ? 'System' : 'Guest' );
		$user_email        = $user ? $user->user_email : '';
		$user_display_name = $user ? $user->display_name : ( 0 === (int) $user_id ? 'System / Cron' : 'Guest' );

		$ip_address = '';
		if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {
			$ip_address = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CLIENT_IP'] ) );
		} elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			$ip_address = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
		} elseif ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip_address = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		}

		if ( is_array( $description ) || is_object( $description ) ) {
			$description = wp_json_encode( $description, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
		}

		$table_name = $wpdb->prefix . ( defined( 'BC_FED_TABLE_ACTIVITY_LOG' ) ? BC_FED_TABLE_ACTIVITY_LOG : 'fed_activity_log' );

		// Ensure table exists
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table_name ) ) ) !== $table_name ) {
			if ( function_exists( 'fed_plugin_activation' ) ) {
				fed_plugin_activation();
			}
		}

		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 255 ) : '';

		// Map status to PSR level
		$level = $status;
		if ( 'success' === $status ) {
			$level = 'info';
		}

		$data = array(
			'user_id'           => (int) $user_id,
			'user_login'        => sanitize_text_field( $user_login ),
			'user_email'        => sanitize_email( $user_email ),
			'user_display_name' => sanitize_text_field( $user_display_name ),
			'channel'           => sanitize_text_field( $action_type ),
			'level'             => sanitize_text_field( $level ),
			'action'            => sanitize_text_field( $action_title ),
			'message'           => (string) $description,
			'context'           => is_array( $description ) ? wp_json_encode( $description ) : null,
			'action_type'       => sanitize_text_field( $action_type ),
			'action_title'      => sanitize_text_field( $action_title ),
			'description'       => (string) $description,
			'status'            => sanitize_text_field( $status ),
			'ip_address'        => sanitize_text_field( $ip_address ),
			'user_agent'        => sanitize_text_field( $user_agent ),
			'created_at'        => current_time( 'mysql' ),
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
		$inserted = $wpdb->insert( $table_name, $data );

		// Also write to file log
		if ( function_exists( 'fed_log' ) ) {
			fed_log( sprintf( '[%s] [%s] %s by %s (%s) - %s', strtoupper( $status ), strtoupper( $action_type ), $action_title, $user_login, $ip_address, substr( wp_strip_all_tags( (string) $description ), 0, 200 ) ) );
		}

		return $inserted ? $wpdb->insert_id : false;
	}
}

if ( ! function_exists( 'fed_get_date_formats' ) ) {
	/**
	 * Get Supported Date Formats
	 *
	 * @return array
	 */
	function fed_get_date_formats() {
		$date_formats = array(
			'd-m-Y'  => 'Date-Month-Year (14-09-2026)',
			'm-d-Y'  => 'Month-Date-Year (09-14-2026)',
			'Y-m-d'  => 'Year-Month-Date (2026-09-14)',
			'd/m/Y'  => 'Date/Month/Year (14/09/2026)',
			'm/d/Y'  => 'Month/Date/Year (09/14/2026)',
			'Y/m/d'  => 'Year/Month/Date (2026/09/14)',
			'd.m.Y'  => 'Date.Month.Year (14.09.2026)',
			'F j, Y' => 'Full Month Date, Year (September 14, 2026)',
			'M j, Y' => 'Short Month Date, Year (Sep 14, 2026)',
		);

		return apply_filters( 'fed_get_date_formats_filter', $date_formats );
	}
}

if ( ! function_exists( 'fed_get_date_mode' ) ) {
	/**
	 * Get Date Picker Selection Modes
	 *
	 * @return array
	 */
	function fed_get_date_mode() {
		return array(
			'single'   => __( 'Single Date', 'frontend-dashboard' ),
			'multiple' => __( 'Multiple Dates', 'frontend-dashboard' ),
			'range'    => __( 'Date Range', 'frontend-dashboard' ),
		);
	}
}

if ( ! function_exists( 'fed_image_mime_types' ) ) {
	/**
	 * Get MIME Type Icon Mapping
	 *
	 * @return array
	 */
	function fed_image_mime_types() {
		$base = site_url() . '/wp-includes/images/media/';
		return array(
			'video/x-ms-asf'                              => $base . 'video.png',
			'video/x-ms-wmv'                              => $base . 'video.png',
			'video/x-ms-wmx'                              => $base . 'video.png',
			'video/x-ms-wm'                               => $base . 'video.png',
			'video/avi'                                   => $base . 'video.png',
			'video/divx'                                  => $base . 'video.png',
			'video/x-flv'                                 => $base . 'video.png',
			'video/quicktime'                             => $base . 'video.png',
			'video/mpeg'                                  => $base . 'video.png',
			'video/mp4'                                   => $base . 'video.png',
			'video/ogg'                                   => $base . 'video.png',
			'video/webm'                                  => $base . 'video.png',
			'video/x-matroska'                            => $base . 'video.png',
			'video/3gpp'                                  => $base . 'video.png',
			'video/3gpp2'                                 => $base . 'video.png',
			'text/plain'                                  => $base . 'text.png',
			'text/csv'                                    => $base . 'text.png',
			'text/tab-separated-values'                   => $base . 'text.png',
			'text/calendar'                               => $base . 'text.png',
			'text/richtext'                               => $base . 'text.png',
			'text/css'                                    => $base . 'text.png',
			'text/html'                                   => $base . 'text.png',
			'text/vtt'                                    => $base . 'text.png',
			'application/ttaf+xml'                        => $base . 'text.png',
			'audio/mpeg'                                  => $base . 'audio.png',
			'audio/x-realaudio'                           => $base . 'audio.png',
			'audio/wav'                                   => $base . 'audio.png',
			'audio/ogg'                                   => $base . 'audio.png',
			'audio/midi'                                  => $base . 'audio.png',
			'audio/x-ms-wma'                              => $base . 'audio.png',
			'audio/x-ms-wax'                              => $base . 'audio.png',
			'audio/x-matroska'                            => $base . 'audio.png',
			'application/rtf'                             => $base . 'archive.png',
			'application/javascript'                      => $base . 'archive.png',
			'application/pdf'                             => $base . 'document.png',
			'application/x-shockwave-flash'               => $base . 'archive.png',
			'application/java'                            => $base . 'archive.png',
			'application/x-tar'                           => $base . 'archive.png',
			'application/zip'                             => $base . 'archive.png',
			'application/x-gzip'                          => $base . 'archive.png',
			'application/rar'                             => $base . 'archive.png',
			'application/x-7z-compressed'                 => $base . 'archive.png',
			'application/x-msdownload'                    => $base . 'archive.png',
			'application/octet-stream'                    => $base . 'document.png',
			'application/msword'                          => $base . 'document.png',
			'application/vnd.ms-powerpoint'               => $base . 'document.png',
			'application/vnd.ms-write'                    => $base . 'document.png',
			'application/vnd.ms-excel'                    => $base . 'document.png',
			'application/vnd.ms-access'                   => $base . 'document.png',
			'application/vnd.ms-project'                  => $base . 'document.png',
			'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => $base . 'document.png',
			'application/vnd.ms-word.document.macroEnabled.12' => $base . 'document.png',
			'application/vnd.openxmlformats-officedocument.wordprocessingml.template' => $base . 'document.png',
			'application/vnd.ms-word.template.macroEnabled.12' => $base . 'document.png',
			'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => $base . 'document.png',
			'application/vnd.ms-excel.sheet.macroEnabled.12' => $base . 'document.png',
			'application/vnd.ms-excel.sheet.binary.macroEnabled.12' => $base . 'document.png',
			'application/vnd.openxmlformats-officedocument.spreadsheetml.template' => $base . 'document.png',
			'application/vnd.ms-excel.template.macroEnabled.12' => $base . 'document.png',
			'application/vnd.ms-excel.addin.macroEnabled.12' => $base . 'document.png',
			'application/vnd.openxmlformats-officedocument.presentationml.presentation' => $base . 'document.png',
			'application/vnd.ms-powerpoint.presentation.macroEnabled.12' => $base . 'document.png',
			'application/vnd.openxmlformats-officedocument.presentationml.slideshow' => $base . 'document.png',
			'application/vnd.ms-powerpoint.slideshow.macroEnabled.12' => $base . 'document.png',
			'application/vnd.openxmlformats-officedocument.presentationml.template' => $base . 'document.png',
			'application/vnd.ms-powerpoint.template.macroEnabled.12' => $base . 'document.png',
			'application/vnd.ms-powerpoint.addin.macroEnabled.12' => $base . 'document.png',
			'application/vnd.openxmlformats-officedocument.presentationml.slide' => $base . 'document.png',
			'application/vnd.ms-powerpoint.slide.macroEnabled.12' => $base . 'document.png',
			'application/onenote'                         => $base . 'document.png',
			'application/oxps'                            => $base . 'document.png',
			'application/vnd.ms-xpsdocument'              => $base . 'document.png',
			'application/vnd.oasis.opendocument.text'     => $base . 'document.png',
			'application/vnd.oasis.opendocument.presentation' => $base . 'document.png',
			'application/vnd.oasis.opendocument.spreadsheet' => $base . 'document.png',
			'application/vnd.oasis.opendocument.graphics' => $base . 'document.png',
			'application/vnd.oasis.opendocument.chart'    => $base . 'document.png',
			'application/vnd.oasis.opendocument.database' => $base . 'document.png',
			'application/vnd.oasis.opendocument.formula'  => $base . 'document.png',
			'application/wordperfect'                     => $base . 'document.png',
			'application/vnd.apple.keynote'               => $base . 'document.png',
			'application/vnd.apple.numbers'               => $base . 'document.png',
			'application/vnd.apple.pages'                 => $base . 'document.png',
		);
	}
}

if ( ! function_exists( 'fed_get_image_by_type' ) ) {
	/**
	 * Get Image or Fallback MIME Icon for Attachment
	 *
	 * @param array $options Options array containing 'user_value' (attachment ID).
	 * @return string URL of image or mime icon.
	 */
	function fed_get_image_by_type( $options ) {
		$attachment_id = isset( $options['user_value'] ) ? (int) $options['user_value'] : 0;
		if ( ! $attachment_id ) {
			return site_url() . '/wp-includes/images/media/default.png';
		}
		$mime_type = get_post_mime_type( $attachment_id );
		$defaults  = fed_image_mime_types();

		if ( false !== strpos( (string) $mime_type, 'image' ) ) {
			$url = wp_get_attachment_image_url( $attachment_id, array( 100, 100 ) );
			if ( $url ) {
				return $url;
			}
		}

		if ( isset( $defaults[ $mime_type ] ) ) {
			return $defaults[ $mime_type ];
		}

		return site_url() . '/wp-includes/images/media/default.png';
	}
}

if ( ! function_exists( 'fede_get_image_by_type' ) ) {
	/**
	 * Backward compatibility wrapper.
	 */
	function fede_get_image_by_type( $options ) {
		return fed_get_image_by_type( $options );
	}
}

		/**
		 * Process Extended Form Fields for Built-in Extra Types
		 */
		add_filter( 'fed_process_form_fields', 'fed_core_process_extended_form_fields', 10, 4 );
function fed_core_process_extended_form_fields( $default, $row, $action, $update ) {
	$type = isset( $row['input_type'] ) ? $row['input_type'] : '';

	$field_width      = '100';
	$default_val      = '';
	$post_placement   = 'below_content';
	$taxonomy_binding = '';
	$validation       = array();
	if ( isset( $row['extended'] ) ) {
		if ( is_array( $row['extended'] ) ) {
			if ( isset( $row['extended']['field_width'] ) ) {
				$field_width = sanitize_text_field( $row['extended']['field_width'] );
			}
			if ( isset( $row['extended']['default_value'] ) ) {
				$default_val = sanitize_text_field( $row['extended']['default_value'] );
			}
			if ( isset( $row['extended']['post_placement'] ) ) {
				$raw_placement  = sanitize_key( $row['extended']['post_placement'] );
				$post_placement = in_array( $raw_placement, array( 'above_content', 'below_content', 'sidebar' ), true ) ? $raw_placement : 'below_content';
			}
			if ( isset( $row['extended']['taxonomy_binding'] ) ) {
				$taxonomy_binding = sanitize_key( $row['extended']['taxonomy_binding'] );
			}
			if ( isset( $row['extended']['validation'] ) && is_array( $row['extended']['validation'] ) ) {
				$raw_v      = $row['extended']['validation'];
				$validation = array(
					'pattern'       => isset( $raw_v['pattern'] ) ? trim( sanitize_text_field( wp_unslash( $raw_v['pattern'] ) ) ) : '',
					'pattern_error' => isset( $raw_v['pattern_error'] ) ? sanitize_text_field( wp_unslash( $raw_v['pattern_error'] ) ) : '',
					'minlength'     => isset( $raw_v['minlength'] ) && '' !== $raw_v['minlength'] ? absint( $raw_v['minlength'] ) : '',
					'maxlength'     => isset( $raw_v['maxlength'] ) && '' !== $raw_v['maxlength'] ? absint( $raw_v['maxlength'] ) : '',
					'min'           => isset( $raw_v['min'] ) && '' !== $raw_v['min'] ? sanitize_text_field( $raw_v['min'] ) : '',
					'max'           => isset( $raw_v['max'] ) && '' !== $raw_v['max'] ? sanitize_text_field( $raw_v['max'] ) : '',
					'step'          => isset( $raw_v['step'] ) && '' !== $raw_v['step'] ? sanitize_text_field( $raw_v['step'] ) : '',
				);
			}
		} elseif ( is_string( $row['extended'] ) ) {
			$tmp_ext = maybe_unserialize( $row['extended'] );
			if ( is_array( $tmp_ext ) ) {
				if ( isset( $tmp_ext['field_width'] ) ) {
					$field_width = sanitize_text_field( $tmp_ext['field_width'] );
				}
				if ( isset( $tmp_ext['default_value'] ) ) {
					$default_val = sanitize_text_field( $tmp_ext['default_value'] );
				}
				if ( isset( $tmp_ext['post_placement'] ) ) {
					$raw_placement  = sanitize_key( $tmp_ext['post_placement'] );
					$post_placement = in_array( $raw_placement, array( 'above_content', 'below_content', 'sidebar' ), true ) ? $raw_placement : 'below_content';
				}
				if ( isset( $tmp_ext['taxonomy_binding'] ) ) {
					$taxonomy_binding = sanitize_key( $tmp_ext['taxonomy_binding'] );
				}
				if ( isset( $tmp_ext['validation'] ) && is_array( $tmp_ext['validation'] ) ) {
					$validation = $tmp_ext['validation'];
				}
			}
		}
	}

	if ( 'wp_editor' === $type ) {
		if ( 'yes' === $update ) {
			$default['extended'] = serialize(
				array(
					'disable_user_access' => isset( $row['extended']['disable_user_access'] ) ? wp_kses_post( $row['extended']['disable_user_access'] ) : '',
					'field_width'         => $field_width,
					'default_value'       => $default_val,
					'post_placement'      => $post_placement,
					'validation'          => $validation,
					'settings'            => array(
						'textarea_name' => fed_get_data( 'input_meta', $row ),
						'media_buttons' => fed_get_data( 'extended.settings.media_buttons', $row, 'true' ),
						'textarea_rows' => fed_get_data( 'extended.settings.textarea_rows', $row, 10 ),
						'editor_class'  => fed_get_data( 'class_name', $row ),
						'editor_height' => fed_get_data( 'extended.settings.editor_height', $row, 250 ),
						'quicktags'     => fed_get_data( 'extended.settings.quicktags', $row, 'true' ),
					),
				)
			);
			return $default;
		}
	}

	if ( 'table' === $type ) {
		if ( 'yes' === $update ) {
			$default['extended'] = serialize(
				array(
					'table_mode'          => isset( $row['extended']['table_mode'] ) ? sanitize_text_field( $row['extended']['table_mode'] ) : 'editable',
					'table_template'      => isset( $row['extended']['table_template'] ) ? sanitize_text_field( $row['extended']['table_template'] ) : 'bordered',
					'disable_user_access' => isset( $row['extended']['disable_user_access'] ) ? wp_kses_post( $row['extended']['disable_user_access'] ) : '',
					'field_width'         => $field_width,
					'default_value'       => $default_val,
					'post_placement'      => $post_placement,
					'validation'          => $validation,
				)
			);
			return $default;
		}
	}

	if ( 'date' === $type ) {
		if ( 'yes' === $update ) {
			$default['extended'] = serialize(
				array(
					'date_format'         => isset( $row['extended']['date_format'] ) ? sanitize_text_field( $row['extended']['date_format'] ) : 'd-m-Y',
					'enable_time'         => isset( $row['extended']['enable_time'] ) ? sanitize_text_field( $row['extended']['enable_time'] ) : 'false',
					'date_mode'           => isset( $row['extended']['date_mode'] ) ? sanitize_text_field( $row['extended']['date_mode'] ) : 'single',
					'time_24hr'           => isset( $row['extended']['time_24hr'] ) ? sanitize_text_field( $row['extended']['time_24hr'] ) : 'false',
					'enable_seconds'      => isset( $row['extended']['enable_seconds'] ) ? sanitize_text_field( $row['extended']['enable_seconds'] ) : 'false',
					'min_date'            => isset( $row['extended']['min_date'] ) ? sanitize_text_field( $row['extended']['min_date'] ) : '',
					'max_date'            => isset( $row['extended']['max_date'] ) ? sanitize_text_field( $row['extended']['max_date'] ) : '',
					'disable_user_access' => isset( $row['extended']['disable_user_access'] ) ? wp_kses_post( $row['extended']['disable_user_access'] ) : '',
					'field_width'         => $field_width,
					'default_value'       => $default_val,
					'post_placement'      => $post_placement,
					'validation'          => $validation,
				)
			);
			return $default;
		}
	}

	return $default;
}

		add_filter( 'fed_default_extended_fields', 'fed_core_default_extended_fields' );
function fed_core_default_extended_fields( $fields ) {
	$array = array(
		'settings'       => array(),
		'table_mode'     => 'editable',
		'table_template' => 'bordered',
	);

	return array_merge( (array) $fields, $array );
}

