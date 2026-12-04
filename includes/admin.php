<?php
/**
 * The Settings → WebtoSpeech page, the plugin's Settings link, and suggested privacy policy text.
 *
 * @package WebtoSpeech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_init', 'webtospeech_register_settings' );
add_action( 'admin_init', 'webtospeech_add_privacy_policy_content' );
add_action( 'admin_menu', 'webtospeech_add_settings_page' );
add_filter( 'plugin_action_links_' . plugin_basename( WEBTOSPEECH_FILE ), 'webtospeech_plugin_action_links' );

/**
 * The settings page's slug.
 */
const WEBTOSPEECH_PAGE = 'webtospeech';

/**
 * Register the setting and its fields with the Settings API.
 */
function webtospeech_register_settings() {
	register_setting(
		'webtospeech',
		WEBTOSPEECH_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'webtospeech_sanitize_settings',
			'default'           => webtospeech_default_settings(),
		)
	);

	add_settings_section( 'webtospeech_account', __( 'Your site', 'webtospeech' ), 'webtospeech_render_account_section', WEBTOSPEECH_PAGE );
	add_settings_section( 'webtospeech_player', __( 'Player', 'webtospeech' ), '__return_false', WEBTOSPEECH_PAGE );

	add_settings_field(
		'webtospeech_site_key',
		__( 'Site key', 'webtospeech' ),
		'webtospeech_render_site_key_field',
		WEBTOSPEECH_PAGE,
		'webtospeech_account',
		array( 'label_for' => 'webtospeech_site_key' )
	);

	add_settings_field(
		'webtospeech_verification_token',
		__( 'Verification token', 'webtospeech' ),
		'webtospeech_render_verification_token_field',
		WEBTOSPEECH_PAGE,
		'webtospeech_account',
		array( 'label_for' => 'webtospeech_verification_token' )
	);

	add_settings_field( 'webtospeech_post_types', __( 'Add the player to', 'webtospeech' ), 'webtospeech_render_post_types_field', WEBTOSPEECH_PAGE, 'webtospeech_player' );
	add_settings_field( 'webtospeech_position', __( 'Position', 'webtospeech' ), 'webtospeech_render_position_field', WEBTOSPEECH_PAGE, 'webtospeech_player' );

	add_settings_field(
		'webtospeech_theme',
		__( 'Theme', 'webtospeech' ),
		'webtospeech_render_theme_field',
		WEBTOSPEECH_PAGE,
		'webtospeech_player',
		array( 'label_for' => 'webtospeech_theme' )
	);
}

/**
 * Add the settings page under Settings.
 */
function webtospeech_add_settings_page() {
	add_options_page(
		__( 'WebtoSpeech', 'webtospeech' ),
		__( 'WebtoSpeech', 'webtospeech' ),
		'manage_options',
		WEBTOSPEECH_PAGE,
		'webtospeech_render_settings_page'
	);
}

/**
 * Add a Settings link to the plugin's row on the Plugins screen.
 *
 * @param array<string, string> $links The row's links.
 * @return array<string, string>
 */
function webtospeech_plugin_action_links( $links ) {
	$settings = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=' . WEBTOSPEECH_PAGE ) ),
		esc_html__( 'Settings', 'webtospeech' )
	);

	return array_merge( array( 'settings' => $settings ), $links );
}

/**
 * A link to a page on webtospeech.app.
 *
 * @param string $path The page's path.
 * @return string
 */
function webtospeech_service_url( $path ) {
	return WEBTOSPEECH_SERVICE_URL . $path;
}

/**
 * Draw the settings page.
 */
function webtospeech_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'webtospeech' );
			do_settings_sections( WEBTOSPEECH_PAGE );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Explain where the site key comes from.
 */
function webtospeech_render_account_section() {
	?>
	<p>
		<?php esc_html_e( 'WebtoSpeech reads your posts aloud in a natural voice and plays them in a player on each post. It needs a WebtoSpeech Publisher subscription.', 'webtospeech' ); ?>
	</p>
	<ol>
		<li>
			<?php
			printf(
				/* translators: %s: link to sign up at webtospeech.app */
				esc_html__( '%s, or sign in.', 'webtospeech' ),
				'<a href="' . esc_url( webtospeech_service_url( '/publishers' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Sign up at webtospeech.app', 'webtospeech' ) . '</a>'
			);
			?>
		</li>
		<li>
			<?php
			printf(
				/* translators: %s: link to the Sites settings page at webtospeech.app */
				esc_html__( 'Add this site under %s.', 'webtospeech' ),
				'<a href="' . esc_url( webtospeech_service_url( '/settings/sites' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Settings → Sites', 'webtospeech' ) . '</a>'
			);
			?>
		</li>
		<li><?php esc_html_e( 'Paste its verification token below and save, then press Verify on webtospeech.app.', 'webtospeech' ); ?></li>
		<li><?php esc_html_e( 'Once the site is verified, paste its site key below and save.', 'webtospeech' ); ?></li>
	</ol>
	<?php
}

/**
 * Draw the site key field.
 */
function webtospeech_render_site_key_field() {
	?>
	<input type="text" id="webtospeech_site_key" class="regular-text code" name="<?php echo esc_attr( WEBTOSPEECH_OPTION ); ?>[site_key]" value="<?php echo esc_attr( webtospeech_setting( 'site_key' ) ); ?>" placeholder="ws_…" autocomplete="off" spellcheck="false">
	<p class="description">
		<?php esc_html_e( 'Starts with “ws_”. You can paste the whole snippet from webtospeech.app and the key will be picked out of it. Players appear only once a key is saved.', 'webtospeech' ); ?>
	</p>
	<?php
}

/**
 * Draw the verification token field.
 */
function webtospeech_render_verification_token_field() {
	?>
	<input type="text" id="webtospeech_verification_token" class="regular-text code" name="<?php echo esc_attr( WEBTOSPEECH_OPTION ); ?>[verification_token]" value="<?php echo esc_attr( webtospeech_setting( 'verification_token' ) ); ?>" autocomplete="off" spellcheck="false">
	<p class="description">
		<?php esc_html_e( 'Optional. Adds the verification meta tag to your home page, so you can verify this site without adding a DNS record. Leave it empty if you verified with DNS.', 'webtospeech' ); ?>
	</p>
	<?php
}

/**
 * Draw the post type checkboxes.
 */
function webtospeech_render_post_types_field() {
	$enabled = (array) webtospeech_setting( 'post_types' );
	?>
	<fieldset>
		<legend class="screen-reader-text"><?php esc_html_e( 'Add the player to', 'webtospeech' ); ?></legend>
		<?php foreach ( webtospeech_available_post_types() as $name => $type ) : ?>
			<label>
				<input type="checkbox" name="<?php echo esc_attr( WEBTOSPEECH_OPTION ); ?>[post_types][]" value="<?php echo esc_attr( $name ); ?>" <?php checked( in_array( $name, $enabled, true ) ); ?>>
				<?php echo esc_html( $type->labels->name ); ?>
			</label><br>
		<?php endforeach; ?>
		<p class="description">
			<?php esc_html_e( 'Each one gets a player on its own page. To place the player yourself instead, use the WebtoSpeech Player block or the [webtospeech] shortcode.', 'webtospeech' ); ?>
		</p>
	</fieldset>
	<?php
}

/**
 * Draw the position radio buttons.
 */
function webtospeech_render_position_field() {
	$position = webtospeech_setting( 'position' );
	$choices  = array(
		'above' => __( 'Above the content', 'webtospeech' ),
		'below' => __( 'Below the content', 'webtospeech' ),
	);
	?>
	<fieldset>
		<legend class="screen-reader-text"><?php esc_html_e( 'Position', 'webtospeech' ); ?></legend>
		<?php foreach ( $choices as $value => $label ) : ?>
			<label>
				<input type="radio" name="<?php echo esc_attr( WEBTOSPEECH_OPTION ); ?>[position]" value="<?php echo esc_attr( $value ); ?>" <?php checked( $position, $value ); ?>>
				<?php echo esc_html( $label ); ?>
			</label><br>
		<?php endforeach; ?>
	</fieldset>
	<?php
}

/**
 * Draw the theme select.
 */
function webtospeech_render_theme_field() {
	$theme   = webtospeech_setting( 'theme' );
	$choices = array(
		'auto'  => __( 'Match the reader’s system', 'webtospeech' ),
		'light' => __( 'Light', 'webtospeech' ),
		'dark'  => __( 'Dark', 'webtospeech' ),
	);
	?>
	<select id="webtospeech_theme" name="<?php echo esc_attr( WEBTOSPEECH_OPTION ); ?>[theme]">
		<?php foreach ( $choices as $value => $label ) : ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $theme, $value ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select>
	<?php
}

/**
 * Suggest text for the site's privacy policy, under Settings → Privacy.
 */
function webtospeech_add_privacy_policy_content() {
	if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
		return;
	}

	$content = sprintf(
		'<p>%s</p><p>%s</p>',
		esc_html__( 'Posts on this site include an audio player from WebtoSpeech (webtospeech.app), which reads the post aloud. When you view a post, your browser loads the player from webtospeech.app and sends it the post’s address, title and last-updated date. Like any web request, this also reveals your IP address and browser details to WebtoSpeech. The player does not set cookies.', 'webtospeech' ),
		sprintf(
			/* translators: %s: link to WebtoSpeech's privacy policy */
			esc_html__( 'See WebtoSpeech’s privacy policy: %s', 'webtospeech' ),
			'<a href="' . esc_url( webtospeech_service_url( '/privacy' ) ) . '">' . esc_html( webtospeech_service_url( '/privacy' ) ) . '</a>'
		)
	);

	wp_add_privacy_policy_content( __( 'WebtoSpeech', 'webtospeech' ), wp_kses_post( $content ) );
}
