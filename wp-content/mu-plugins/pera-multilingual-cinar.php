<?php
/**
 * Plugin Name: Pera Multilingual — Çınar
 * Description: Turkish source, English homepage, local translation catalogue and editor.
 * Version: 1.0.0
 * Author: Pera Property
 */
namespace Cinar\PeraML;
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/cinar-ml/router.php';
require_once __DIR__ . '/cinar-ml/catalogue.php';

add_action( 'plugins_loaded', function () {
	if ( 'cinar-yesilkoy' !== get_option( 'stylesheet' ) ) {
		return;
	}
	if ( is_admin() ) {
		require_once __DIR__ . '/cinar-ml/editor.php';
		return;
	}
	$router = new Router();
	$router->detect_and_strip_prefix();
	add_action( 'parse_request', array( $router, 'restore_public_uri' ), 0 );
	add_action( 'wp', function () use ( $router ) {
		if ( ! is_front_page() || is_feed() || is_embed() || is_customize_preview() ) {
			return;
		}
		$english = $router->is_translated();
		$code    = $english ? 'en' : 'tr';
		$urls    = array( 'tr' => home_url( '/' ), 'en' => $router->english_url() );
		if ( $english ) {
			add_filter( 'redirect_canonical', '__return_false' );
			add_filter( 'gettext_cinar-yesilkoy', function ( $translated, $source ) {
				return translate_ui( $source );
			}, 10, 2 );
			add_filter( 'cinar_dynamic_text', __NAMESPACE__ . '\\translate_ui' );
			add_filter( 'wp_get_attachment_image_attributes', function ( $attributes ) {
				if ( ! empty( $attributes['alt'] ) ) {
					$attributes['alt'] = translate_ui( $attributes['alt'] );
				}
				return $attributes;
			} );
			add_filter( 'the_content', __NAMESPACE__ . '\\english_intro', 8 );
		}
		add_filter( 'language_attributes', function ( $attributes ) use ( $code ) {
			return preg_replace( '/\blang="[^"]*"/', 'lang="' . ( 'en' === $code ? 'en-GB' : 'tr-TR' ) . '"', $attributes );
		} );
		add_filter( 'cinar_home', function () use ( $urls, $code ) {
			return $urls[ $code ];
		} );
		add_action( 'cinar_language_switcher', function () use ( $english, $urls ) {
			$target = $english ? 'tr' : 'en';
			printf(
				'<a class="cinar-language" lang="%1$s" hreflang="%1$s" href="%2$s" aria-label="%3$s">%4$s</a>',
				esc_attr( $target ), esc_url( $urls[ $target ] ),
				$english ? 'Türkçe' : 'English', esc_html( strtoupper( $target ) )
			);
		} );
		remove_action( 'wp_head', 'rel_canonical' );
		add_action( 'wp_head', function () use ( $urls, $code ) {
			printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $urls[ $code ] ) );
			foreach ( $urls + array( 'x-default' => $urls['tr'] ) as $lang => $url ) {
				printf( "<link rel=\"alternate\" hreflang=\"%s\" href=\"%s\">\n", esc_attr( $lang ), esc_url( $url ) );
			}
			printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( __( 'Çınar Yeşilköy konut projesinin mimarisini, daire planlarını ve Yeşilköy sahilindeki geçmişini keşfedin.', 'cinar-yesilkoy' ) ) );
		}, 2 );
		add_filter( 'document_title_parts', function () {
			return array( 'title' => __( 'Çınar Yeşilköy | İstanbul', 'cinar-yesilkoy' ) );
		}, 30 );
	} );
}, 1 );
