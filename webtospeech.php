<?php
/**
 * Plugin Name:       WebtoSpeech – Text to Speech Audio Player
 * Plugin URI:        https://webtospeech.app/publishers
 * Description:       Adds a WebtoSpeech audio player to your posts, so readers can listen to each article read aloud in a natural voice.
 * Version:           1.0.1
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            WebtoSpeech
 * Author URI:        https://webtospeech.app
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       webtospeech
 *
 * @package WebtoSpeech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WEBTOSPEECH_VERSION', '1.0.1' );
define( 'WEBTOSPEECH_FILE', __FILE__ );
define( 'WEBTOSPEECH_DIR', plugin_dir_path( __FILE__ ) );
define( 'WEBTOSPEECH_SERVICE_URL', 'https://webtospeech.app' );

require_once WEBTOSPEECH_DIR . 'includes/settings.php';
require_once WEBTOSPEECH_DIR . 'includes/player.php';
require_once WEBTOSPEECH_DIR . 'includes/meta-box.php';
require_once WEBTOSPEECH_DIR . 'includes/admin.php';
