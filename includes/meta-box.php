<?php
/**
 * The "Disable player" checkbox on each post's edit screen.
 *
 * A classic meta box works the same in the block editor and the classic editor, with no JavaScript to build.
 *
 * @package WebtoSpeech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'add_meta_boxes', 'webtospeech_add_meta_box' );
add_action( 'save_post', 'webtospeech_save_meta_box', 10, 2 );

/**
 * Add the meta box to every post type a player can appear on.
 *
 * @param string $post_type The post type being edited.
 */
function webtospeech_add_meta_box( $post_type ) {
	if ( ! array_key_exists( $post_type, webtospeech_available_post_types() ) ) {
		return;
	}

	add_meta_box(
		'webtospeech',
		__( 'WebtoSpeech', 'webtospeech' ),
		'webtospeech_render_meta_box',
		$post_type,
		'side',
		'low',
		array( '__back_compat_meta_box' => false )
	);
}

/**
 * Draw the meta box.
 *
 * @param WP_Post $post The post being edited.
 */
function webtospeech_render_meta_box( $post ) {
	wp_nonce_field( 'webtospeech_save_meta_box', 'webtospeech_meta_box_nonce' );
	?>
	<p>
		<label>
			<input type="checkbox" name="webtospeech_disabled" value="1" <?php checked( webtospeech_is_disabled_for( $post ) ); ?>>
			<?php esc_html_e( 'Disable the audio player on this post', 'webtospeech' ); ?>
		</label>
	</p>
	<?php
}

/**
 * Save the checkbox when the post is saved.
 *
 * @param int     $post_id The post's ID.
 * @param WP_Post $post    The post.
 */
function webtospeech_save_meta_box( $post_id, $post ) {
	if ( ! isset( $_POST['webtospeech_meta_box_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['webtospeech_meta_box_nonce'] ) ), 'webtospeech_save_meta_box' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( ! array_key_exists( $post->post_type, webtospeech_available_post_types() ) ) {
		return;
	}

	if ( ! empty( $_POST['webtospeech_disabled'] ) ) {
		update_post_meta( $post_id, WEBTOSPEECH_DISABLED_META, true );
	} else {
		delete_post_meta( $post_id, WEBTOSPEECH_DISABLED_META );
	}
}
