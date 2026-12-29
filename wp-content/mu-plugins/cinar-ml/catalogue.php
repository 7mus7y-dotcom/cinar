<?php
namespace Cinar\PeraML;
defined( 'ABSPATH' ) || exit;

function catalogue() {
	static $strings;
	if ( ! isset( $strings ) ) {
		$strings = (array) json_decode( file_get_contents( __DIR__ . '/en.json' ), true );
	}
	return $strings;
}

// A changed Turkish source never inherits an unrelated English override.
function key_for( $source ) {
	return hash( 'sha256', $source );
}

function translate_ui( $source ) {
	static $overrides;
	if ( ! is_string( $source ) || '' === $source ) {
		return $source;
	}
	if ( ! isset( $overrides ) ) {
		$overrides = (array) get_option( 'cinar_ml_en', array() );
	}
	$custom = $overrides[ key_for( $source ) ] ?? '';
	if ( '' !== $custom ) {
		return $custom . ( ' ' === substr( $source, -1 ) ? ' ' : '' );
	}
	return catalogue()[ $source ] ?? $source;
}

function english_intro( $html ) {
	if ( ! is_page() || ! in_the_loop() || ! is_main_query() || get_the_ID() !== get_queried_object_id() || post_password_required() ) {
		return $html;
	}
	$intro = get_option( 'cinar_ml_intro', array() );
	if ( ( $intro['source'] ?? '' ) !== key_for( get_post_field( 'post_content', get_the_ID(), 'raw' ) ) || empty( $intro['text'] ) ) {
		return $html;
	}
	return esc_html( $intro['text'] );
}
