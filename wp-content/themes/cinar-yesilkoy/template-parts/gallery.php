<?php
$categories = array(
	'facade'    => __( 'Cephe', 'cinar-yesilkoy' ),
	'landscape' => __( 'Peyzaj', 'cinar-yesilkoy' ),
	'interior'  => __( 'İç mekân', 'cinar-yesilkoy' ),
	'life'      => __( 'Yaşam', 'cinar-yesilkoy' ),
);
$photos = array();
foreach ( $categories as $key => $label ) {
	$url = cinar_picture( $key, in_array( $key, array( 'facade', 'landscape' ), true ) ? $key : '' );
	if ( $url ) {
		$photos[ $key ] = $url;
	}
}
?>
<section class="gallery section" id="galeri" aria-labelledby="gallery-title">
  <div class="shell">
    <div class="gallery-head">
      <h2 id="gallery-title"><?php esc_html_e( 'Galeri', 'cinar-yesilkoy' ); ?></h2>
      <div class="filters" aria-label="<?php esc_attr_e( 'Galeri filtresi', 'cinar-yesilkoy' ); ?>" role="group" hidden>
        <button type="button" data-filter="all" aria-pressed="true"><?php esc_html_e( 'Tümü', 'cinar-yesilkoy' ); ?></button>
        <?php foreach ( $photos as $key => $url ) : ?>
          <button type="button" data-filter="<?php echo esc_attr( $key ); ?>" aria-pressed="false"><?php echo esc_html( $categories[ $key ] ); ?></button>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="gallery-grid">
      <?php foreach ( $photos as $key => $url ) :
        $alt = get_post_meta( absint( get_theme_mod( 'cinar_' . $key ) ), '_wp_attachment_image_alt', true );
        ?>
        <figure data-category="<?php echo esc_attr( $key ); ?>">
          <a href="<?php echo esc_url( $url ); ?>"><img src="<?php echo esc_url( $url ); ?>" loading="lazy" alt="<?php echo esc_attr( apply_filters( 'cinar_dynamic_text', $alt ?: $categories[ $key ] ) ); ?>"></a>
          <figcaption><?php echo esc_html( $categories[ $key ] ); ?> · <?php esc_html_e( 'Temsili görsel', 'cinar-yesilkoy' ); ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
