<?php
/**
 * Draws the player block on the front end.
 *
 * @package WebtoSpeech
 *
 * @var array<string, mixed> $attributes The block's attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$webtospeech_player = webtospeech_manual_player( isset( $attributes['theme'] ) ? (string) $attributes['theme'] : '' );

if ( '' !== $webtospeech_player ) {
	printf( '<div %s>%s</div>', get_block_wrapper_attributes(), $webtospeech_player ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Both parts are escaped where they're built.
}
