<?php
namespace Cinar\PeraML;
defined( 'ABSPATH' ) || exit;

/** Pera_ML_Router port scoped to the bilingual homepage. */
final class Router {
	private $original_uri = '';
	private $english = false;

	public function is_translated() {
		return $this->english;
	}

	public function english_url() {
		$structure = get_option( 'permalink_structure' );
		return $structure && false === strpos( $structure, 'index.php' )
			? home_url( '/en/' ) : add_query_arg( 'lang', 'en', home_url( '/' ) );
	}

	public function detect_and_strip_prefix() {
		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || isset( $_GET['rest_route'] )
			|| empty( $_SERVER['REQUEST_URI'] ) || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
			return;
		}
		$uri  = wp_unslash( (string) $_SERVER['REQUEST_URI'] );
		$path = wp_parse_url( $uri, PHP_URL_PATH );
		$home = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		if ( $path === $home && 'en' === ( $_GET['lang'] ?? '' ) ) {
			$this->english = true;
			return;
		}
		if ( $path !== $home . 'en/' && $path !== $home . 'en' ) {
			return;
		}
		$this->english = true;
		$this->original_uri = $_SERVER['REQUEST_URI'];
		$query = wp_parse_url( $uri, PHP_URL_QUERY );
		$_SERVER['REQUEST_URI'] = $home . ( is_string( $query ) && '' !== $query ? '?' . $query : '' );
	}

	public function restore_public_uri( $wp ) {
		if ( '' === $this->original_uri ) {
			return;
		}
		$_SERVER['REQUEST_URI'] = $this->original_uri;
		// As in Pera, keep the language marker out of the main static front-page query.
		if ( empty( $wp->query_vars ) && 'page' === get_option( 'show_on_front' ) ) {
			$id = (int) get_option( 'page_on_front' );
			if ( $id > 0 ) {
				$wp->query_vars['page_id'] = $id;
			}
		}
	}
}
