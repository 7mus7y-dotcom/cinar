<?php
/**
 * Theme setup and front-end assets.
 */

defined( 'ABSPATH' ) || exit;

function cinar_theme_setup() {
	load_theme_textdomain( 'cinar-yesilkoy', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'cinar_theme_setup' );

function cinar_theme_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'cinar-yesilkoy', get_stylesheet_uri(), array(), $version );
	if ( is_front_page() ) {
		wp_enqueue_style( 'cinar-apartments', get_theme_file_uri( 'assets/apartments.css' ), array( 'cinar-yesilkoy' ), '1.0.0' );
	}
	wp_enqueue_script( 'cinar-yesilkoy', get_theme_file_uri( 'assets/site.js' ), array(), $version, true );
}
add_action( 'wp_enqueue_scripts', 'cinar_theme_assets' );

function cinar_preload_hero( $resources ) {
	if ( is_front_page() ) {
		$resources[] = array(
			'href'          => get_theme_file_uri( 'assets/concept.webp' ),
			'as'            => 'image',
			'fetchpriority' => 'high',
		);
	}

	return $resources;
}
add_filter( 'wp_preload_resources', 'cinar_preload_hero' );
