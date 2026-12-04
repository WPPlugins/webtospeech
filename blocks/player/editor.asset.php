<?php
/**
 * Dependencies of the player block's editor script, which is plain JavaScript with no build step.
 *
 * @package WebtoSpeech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'dependencies' => array( 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-element', 'wp-i18n' ),
	'version'      => '1.0.0',
);
