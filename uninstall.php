<?php
/**
 * Removes the plugin's settings and per-post data when the plugin is deleted.
 *
 * @package WebtoSpeech
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function webtospeech_uninstall_site() {
	delete_option( 'webtospeech_settings' );
	delete_post_meta_by_key( '_webtospeech_disabled' );
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids' ) ) as $webtospeech_site_id ) {
		switch_to_blog( $webtospeech_site_id );
		webtospeech_uninstall_site();
		restore_current_blog();
	}
} else {
	webtospeech_uninstall_site();
}
