<?php
namespace Cinar\PeraML;
defined( 'ABSPATH' ) || exit;

function editable_strings() {
	$strings = catalogue();
	foreach ( get_theme_mods() ?: array() as $key => $text ) {
		if ( is_string( $text ) && preg_match( '/^cinar_amenity_(intro|.+_(title|copy))$/', $key ) && '' !== trim( $text ) ) {
			$strings[ $text ] = $strings[ $text ] ?? '';
		}
		if ( 0 === strpos( $key, 'cinar_' ) && is_numeric( $text ) && wp_attachment_is_image( (int) $text ) ) {
			foreach ( array( wp_get_attachment_caption( $text ), get_post_meta( $text, '_wp_attachment_image_alt', true ) ) as $label ) {
				if ( is_string( $label ) && '' !== $label ) {
					$strings[ $label ] = $strings[ $label ] ?? '';
				}
			}
		}
	}
	return $strings;
}

function intro_source() {
	return 'page' === get_option( 'show_on_front' ) ? (string) get_post_field( 'post_content', (int) get_option( 'page_on_front' ), 'raw' ) : '';
}

add_action( 'admin_menu', function () {
	add_options_page( 'Çınar · English', 'Çınar · English', 'manage_options', 'cinar-ml', __NAMESPACE__ . '\\editor' );
} );

function editor() {
	$stored = get_option( 'cinar_ml_en', array() );
	$source = intro_source();
	$intro  = get_option( 'cinar_ml_intro', array() );
	?>
	<div class="wrap">
	<h1>Çınar · English</h1>
	<p>Türkçe metnin İngilizce karşılığını düzenleyin. Boş bırakırsanız varsayılan çeviri veya Türkçe metin kullanılır.</p>
	<?php if ( isset( $_GET['saved'] ) ) : ?><p class="notice notice-success">Kaydedildi.</p><?php endif; ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<input type="hidden" name="action" value="cinar_save_english">
	<?php wp_nonce_field( 'cinar_save_english' ); ?>
	<?php if ( '' !== $source ) : ?>
		<h2>Ana sayfa · Giriş</h2>
		<p><?php echo esc_html( wp_strip_all_tags( $source ) ); ?></p>
		<input type="hidden" name="intro_source" value="<?php echo esc_attr( key_for( $source ) ); ?>">
		<textarea aria-label="English introduction" name="intro" rows="5" class="large-text"><?php echo esc_textarea( ( $intro['source'] ?? '' ) === key_for( $source ) ? $intro['text'] : '' ); ?></textarea>
	<?php endif; ?>
	<?php submit_button(); ?>
	<table class="widefat striped"><thead><tr><th>Türkçe</th><th>English</th></tr></thead><tbody>
	<?php foreach ( editable_strings() as $text => $default ) :
		$id = key_for( (string) $text );
		?>
		<tr><td style="width:45%"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $text ); ?></label></td>
		<td><textarea class="large-text" rows="<?php echo strlen( $text ) > 90 ? 5 : 2; ?>" id="<?php echo esc_attr( $id ); ?>" name="strings[<?php echo esc_attr( $id ); ?>]"><?php echo esc_textarea( $stored[ $id ] ?? $default ); ?></textarea></td></tr>
	<?php endforeach; ?>
	</tbody></table>
	<?php submit_button(); ?>
	</form></div>
	<?php
}

add_action( 'admin_post_cinar_save_english', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Forbidden', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'cinar_save_english' );
	$stored = (array) get_option( 'cinar_ml_en', array() );
	foreach ( editable_strings() as $source => $default ) {
		$id = key_for( (string) $source );
		if ( ! isset( $_POST['strings'][ $id ] ) ) {
			continue;
		}
		$value = sanitize_text_field( wp_unslash( $_POST['strings'][ $id ] ) );
		unset( $stored[ $id ] );
		if ( '' !== $value && trim( $default ) !== $value ) {
			$stored[ $id ] = $value;
		}
	}
	update_option( 'cinar_ml_en', $stored, false );
	$source = intro_source();
	if ( '' !== $source && isset( $_POST['intro'] ) && key_for( $source ) === ( $_POST['intro_source'] ?? '' ) ) {
		update_option( 'cinar_ml_intro', array(
			'source' => key_for( $source ),
			'text' => sanitize_textarea_field( wp_unslash( $_POST['intro'] ) ),
		), false );
	}
	wp_safe_redirect( admin_url( 'options-general.php?page=cinar-ml&saved=1' ) );
	exit;
} );
