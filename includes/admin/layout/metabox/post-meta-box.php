<?php
/**
 * Meta Box.
 *
 * @package Frontend Dashboard.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post Meta Boxes
 */

add_action( 'admin_init', 'fed_add_meta_boxes', 1 );
/**
 * Add Post Meta Boxes
 */
function fed_add_meta_boxes() {
	$post_types = array_keys( fed_get_public_post_types() );
	add_meta_box(
		'fed_meta_boxes',
		esc_html__( 'Frontend Dashboard Custom Fields', 'frontend-dashboard' ),
		'fed_add_meta_boxes_display',
		$post_types,
		'normal',
		'high'
	);
	add_meta_box(
		'fed_sidebar_meta_boxes',
		esc_html__( 'Frontend Dashboard Sidebar Fields', 'frontend-dashboard' ),
		'fed_add_sidebar_meta_boxes_display',
		$post_types,
		'side',
		'default'
	);
}

/**
 * Render Post Meta Box Fields by Placement Context.
 *
 * @param string $context Meta box context ('normal' or 'side').
 */
function fed_render_post_meta_box_fields( $context = 'normal' ) {
	$extra_fields = fed_fetch_table_rows_with_key( BC_FED_TABLE_POST, 'input_meta' );
	global $post;
	$post_meta = fed_get_all_post_meta_key( $post->ID );
	$screen_id = fed_get_current_screen_id();
	$has_any   = false;
	?>
	<div class="bc_fed">
		<div class="row">
		<?php
		foreach ( $extra_fields as $item ) {
			if ( $screen_id !== $item['post_type'] ) {
				continue;
			}
			$placement = function_exists( 'fed_get_post_field_placement' ) ? fed_get_post_field_placement( $item ) : 'below_content';
			if ( 'side' === $context && 'sidebar' !== $placement ) {
				continue;
			}
			if ( 'normal' === $context && 'sidebar' === $placement ) {
				continue;
			}

			$has_any            = true;
			$temp               = $item;
			$temp['user_value'] = isset( $post_meta[ $item['input_meta'] ] ) ? $post_meta[ $item['input_meta'] ]['meta_value'] : '';
			if ( function_exists( 'fed_prepare_post_field_for_render' ) ) {
				$temp = fed_prepare_post_field_for_render( $temp, $post->ID );
			}
			$temp['input_meta'] = 'fed_meta[' . $item['input_meta'] . ']';
			$col_class          = ( 'side' === $context ) ? 'col-md-12' : fed_get_field_bootstrap_col_class( $item );
			?>
			<div class="<?php echo esc_attr( $col_class ); ?> fed_dashboard_item_field p-b-20">
				<div class="fed_header_font_color"><?php echo esc_html( $temp['label_name'] ); ?></div>
				<?php
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo fed_get_input_details( $temp );
				if ( ! empty( $item['tooltip_body'] ) ) {
					echo '<p class="description text-xs text-slate-500 mt-1">' . esc_html( $item['tooltip_body'] ) . '</p>';
				}
				?>
			</div>
			<?php
		}
		if ( ! $has_any ) {
			echo '<p class="description col-md-12" style="padding: 8px 15px; color: #64748b;">' . esc_html__( 'No custom fields assigned to this placement for this post type.', 'frontend-dashboard' ) . '</p>';
		}
		?>
		</div>
	</div>
	<?php
}

/**
 * Show Custom Post Meta on Admin Post Page (Main/Normal Context).
 */
function fed_add_meta_boxes_display() {
	fed_wp_nonce_field( 'fed_nonce', 'fed_nonce' );
	fed_render_post_meta_box_fields( 'normal' );
}

/**
 * Show Custom Post Meta on Admin Post Page (Sidebar Context).
 */
function fed_add_sidebar_meta_boxes_display() {
	fed_render_post_meta_box_fields( 'side' );
}

add_action( 'save_post', 'fed_save_meta_boxes_display', 10, 2 );

/**
 * Save Meta Boxes.
 *
 * @param  int    $post_id  Post ID.
 * @param  object $post  Post.
 *
 * @return mixed
 */
function fed_save_meta_boxes_display( $post_id, $post ) {
	$post_payload = isset( $_POST ) ? fed_sanitize_text_field( wp_unslash( $_POST ) ) : array();
	/* Verify the nonce before proceeding */
	if ( ! isset( $post_payload['fed_nonce'], $post_payload['fed_meta'] ) || ! wp_verify_nonce( $post_payload['fed_nonce'], 'fed_nonce' ) ) {
		return $post_id;
	}
	/* Get the post type object. */
	$post_type = get_post_type_object( $post->post_type );

	/* Check if the current user has permission to edit the post. */
	if ( ! current_user_can( $post_type->cap->edit_post, $post_id ) ) {
		return $post_id;
	}

	/**
	 * Get all post meta key
	 */
	$post_meta = fed_fetch_table_rows_with_key( BC_FED_TABLE_POST, 'input_meta' );
	/**
	 * Check with post meta to save the meta
	 */
	if ( count( $post_meta ) > 0 ) {
		foreach ( $post_meta as $index => $extra ) {
			if ( isset( $post_payload['fed_meta'] ) ) {
				if ( array_key_exists( $index, $post_payload['fed_meta'] ) ) {
					$input_type = isset( $extra['input_type'] ) ? $extra['input_type'] : '';
					if ( in_array( $input_type, array( 'textarea', 'multi_line', 'multiline' ), true ) ) {
						$meta_value = isset( $post_payload['fed_meta'][ $index ] ) ? sanitize_textarea_field( $post_payload['fed_meta'][ $index ] ) : '';
					} elseif ( is_array( $post_payload['fed_meta'][ $index ] ) ) {
						$meta_value = array_map( 'sanitize_text_field', $post_payload['fed_meta'][ $index ] );
					} else {
						$meta_value = isset( $post_payload['fed_meta'][ $index ] ) ? sanitize_text_field( $post_payload['fed_meta'][ $index ] ) : '';
					}
					update_post_meta( $post_id, $index, $meta_value );
				} else {
					/**
					 * Delete the unwanted post metas
					 */
					delete_post_meta( $post_id, $index );
				}
			}
		}
		if ( function_exists( 'fed_sync_post_taxonomy_binding_fields' ) && isset( $post_payload['fed_meta'] ) && is_array( $post_payload['fed_meta'] ) ) {
			fed_sync_post_taxonomy_binding_fields( $post_id, $post->post_type, $post_payload['fed_meta'], $post_meta );
		}
	}
}

/**
 * Remove Post Custom Meta Default Fields
 */
function fed_remove_post_custom_fields() {
	remove_meta_box( 'postcustom', 'post', 'normal' );
}

add_action( 'admin_menu', 'fed_remove_post_custom_fields' );
