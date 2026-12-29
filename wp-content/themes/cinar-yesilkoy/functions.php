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
		wp_enqueue_style( 'cinar-apartments', get_theme_file_uri( 'assets/apartments.css' ), array( 'cinar-yesilkoy' ), $version );
	}
	wp_enqueue_script( 'cinar-yesilkoy', get_theme_file_uri( 'assets/site.js' ), array(), $version, true );
}
add_action( 'wp_enqueue_scripts', 'cinar_theme_assets' );

function cinar_preload_hero( $resources ) {
	if ( is_front_page() ) {
		$resources[] = array(
			'href'          => cinar_picture( 'hero', 'concept' ),
			'as'            => 'image',
			'fetchpriority' => 'high',
		);
	}

	return $resources;
}
add_filter( 'wp_preload_resources', 'cinar_preload_hero' );

// The bundled concept images are always identified as illustrative.
function cinar_picture( $slot, $fallback = '' ) {
	$attachment = absint( get_theme_mod( 'cinar_' . $slot ) );
	$url = $attachment ? wp_get_attachment_image_url( $attachment, 'full' ) : false;
	return $url ?: ( $fallback ? get_theme_file_uri( 'assets/' . $fallback . '.webp' ) : '' );
}

require_once get_theme_file_path( 'inc/history.php' );
require_once get_theme_file_path( 'inc/amenities.php' );

function cinar_whatsapp_default() {
	return '905452054356';
}

function cinar_whatsapp_number( $value ) {
	$number = preg_replace( '/[\s().-]+/', '', (string) $value );
	return preg_match( '/^\+?([1-9][0-9]{7,14})$/D', $number, $matches ) ? $matches[1] : '';
}

function cinar_customizer( $manager ) {
	$manager->add_section( 'cinar_media', array( 'title' => __( 'Çınar · Proje', 'cinar-yesilkoy' ) ) );
	$slots = array(
		'hero'       => __( 'Ana görsel', 'cinar-yesilkoy' ),
		'detail'     => __( 'Mimari detay', 'cinar-yesilkoy' ),
		'facade'     => __( 'Galeri · Cephe', 'cinar-yesilkoy' ),
		'landscape'  => __( 'Galeri · Peyzaj', 'cinar-yesilkoy' ),
		'interior'   => __( 'Galeri · İç mekân', 'cinar-yesilkoy' ),
		'life'       => __( 'Galeri · Yaşam', 'cinar-yesilkoy' ),
		'coast'      => __( 'Yeşilköy sahili', 'cinar-yesilkoy' ),
		'closing'    => __( 'Kapanış', 'cinar-yesilkoy' ),
	);
	foreach ( $slots as $slot => $label ) {
		$key = 'cinar_' . $slot;
		$manager->add_setting( $key, array( 'sanitize_callback' => 'absint' ) );
		$manager->add_control( new WP_Customize_Media_Control( $manager, $key, array(
			'label' => $label, 'section' => 'cinar_media', 'mime_type' => 'image',
		) ) );
	}
	$manager->add_section( 'cinar_archive', array(
		'title' => __( 'Çınar · Tarihçe', 'cinar-yesilkoy' ),
		'description' => __( 'Yalnızca yayın izni alınmış fotoğrafları seçin. Fotoğrafın kaynağını medya açıklamasına, görsel tarifini alternatif metne yazın.', 'cinar-yesilkoy' ),
	) );
	foreach ( cinar_history() as $year => $item ) {
		$key = 'cinar_archive_' . $year;
		$manager->add_setting( $key, array( 'sanitize_callback' => 'absint' ) );
		$manager->add_control( new WP_Customize_Media_Control( $manager, $key, array(
			'label' => $item[0] . ' · ' . $item[1], 'section' => 'cinar_archive', 'mime_type' => 'image',
		) ) );
	}
	$manager->add_setting( 'cinar_whatsapp', array( 'default' => cinar_whatsapp_default(), 'sanitize_callback' => 'cinar_whatsapp_number' ) );
	$manager->add_control( 'cinar_whatsapp', array(
		'label' => __( 'WhatsApp numarası', 'cinar-yesilkoy' ),
		'description' => __( 'Ülke koduyla girin. Boşsa düğme gizlenir.', 'cinar-yesilkoy' ),
		'section' => 'cinar_media',
	) );
	$fields = array(
		'address' => __( 'Onaylı proje adresi', 'cinar-yesilkoy' ),
		'phone'   => __( 'İletişim telefonu', 'cinar-yesilkoy' ),
		'company' => __( 'Proje geliştiricisi', 'cinar-yesilkoy' ),
	);
	foreach ( $fields as $slot => $label ) {
		$key = 'cinar_' . $slot;
		$manager->add_setting( $key, array( 'sanitize_callback' => 'sanitize_text_field' ) );
		$manager->add_control( $key, array( 'label' => $label, 'section' => 'cinar_media' ) );
	}
}
add_action( 'customize_register', 'cinar_customizer' );

function cinar_is_preview() {
	return 'cinar-preview.peraproperty.com' === wp_parse_url( home_url(), PHP_URL_HOST );
}

add_filter( 'wp_robots', function ( $robots ) {
	return cinar_is_preview() ? wp_robots_no_robots( $robots ) : $robots;
} );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( cinar_is_preview() && is_front_page() ) {
		return array( 'title' => __( 'Çınar Yeşilköy | İstanbul', 'cinar-yesilkoy' ) );
	}
	return $parts;
} );
