<?php
defined( 'ABSPATH' ) || exit;

// Fixed keys keep each image paired with its caption when cards are omitted.
function cinar_amenity_defaults() {
	return array(
		'concierge' => array( __( 'Karşılama ve concierge', 'cinar-yesilkoy' ), __( 'Misafir karşılama, rezervasyon ve ulaşım desteği', 'cinar-yesilkoy' ) ),
		'pool'      => array( __( 'Havuz ve spa', 'cinar-yesilkoy' ), __( 'Kapalı yüzme havuzu ve dinlenme alanları', 'cinar-yesilkoy' ) ),
		'garden'    => array( __( 'Bahçe ve teras', 'cinar-yesilkoy' ), __( 'Ağaçların gölgesinde açık hava oturma alanları', 'cinar-yesilkoy' ) ),
		'fitness'   => array( __( 'Spor stüdyosu', 'cinar-yesilkoy' ), __( 'Kardiyo, kuvvet antrenmanı ve esneme alanları', 'cinar-yesilkoy' ) ),
		'lounge'    => array( __( 'Okuma salonu', 'cinar-yesilkoy' ), __( 'Kitaplık, sessiz çalışma ve sohbet köşeleri', 'cinar-yesilkoy' ) ),
		'dining'    => array( __( 'Özel davetler', 'cinar-yesilkoy' ), __( 'Aile yemekleri ve kutlamalar için özel salon', 'cinar-yesilkoy' ) ),
	);
}

function cinar_amenities() {
	$cards = array();
	foreach ( cinar_amenity_defaults() as $key => $default ) {
		$prefix = 'cinar_amenity_' . $key;
		$title  = trim( get_theme_mod( $prefix . '_title', $default[0] ) );
		if ( '' !== $title ) {
			$cards[ $key ] = array(
				'title' => $title,
				'copy'  => get_theme_mod( $prefix . '_copy', $default[1] ),
				'image' => absint( get_theme_mod( $prefix . '_image' ) ),
			);
		}
	}
	return $cards;
}

function cinar_amenity_intro() {
	return get_theme_mod( 'cinar_amenity_intro', __( 'Çınar’da hedefimiz, beş yıldızlı otel hizmetlerini ev yaşamının rahatlığıyla buluşturmak. Aşağıdaki hizmet ve mekânlar örnek olarak sunulmuştur. Nihai kapsam henüz kesinleşmemiştir.', 'cinar-yesilkoy' ) );
}

add_action( 'customize_register', function ( $manager ) {
	$section = 'cinar_amenities';
	$manager->add_section( $section, array(
		'title'       => __( 'Çınar · Hizmetler ve olanaklar', 'cinar-yesilkoy' ),
		'description' => __( 'Kartı gizlemek için başlığını silin. Görsel seçilmezse temsili çizim gösterilir.', 'cinar-yesilkoy' ),
	) );
	$manager->add_setting( 'cinar_amenity_intro', array(
		'default' => cinar_amenity_intro(), 'sanitize_callback' => 'sanitize_text_field',
	) );
	$manager->add_control( 'cinar_amenity_intro', array(
		'section' => $section, 'label' => __( 'Giriş metni', 'cinar-yesilkoy' ), 'type' => 'textarea',
	) );
	foreach ( cinar_amenity_defaults() as $key => $default ) {
		$prefix = 'cinar_amenity_' . $key;
		foreach ( array( '_title', '_copy' ) as $i => $field ) {
			$id = $prefix . $field;
			$manager->add_setting( $id, array( 'default' => $default[ $i ], 'sanitize_callback' => 'sanitize_text_field' ) );
			$manager->add_control( $id, array(
				'section' => $section,
				'label'   => $default[0] . ' · ' . ( $i ? __( 'Açıklama', 'cinar-yesilkoy' ) : __( 'Başlık', 'cinar-yesilkoy' ) ),
			) );
		}
		$id = $prefix . '_image';
		$manager->add_setting( $id, array( 'sanitize_callback' => 'absint' ) );
		$manager->add_control( new WP_Customize_Media_Control( $manager, $id, array(
			'section' => $section, 'label' => $default[0] . ' · 4:5', 'mime_type' => 'image',
		) ) );
	}
} );
