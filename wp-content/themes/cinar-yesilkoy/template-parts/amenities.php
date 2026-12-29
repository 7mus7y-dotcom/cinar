<?php
$cards = cinar_amenities();
if ( ! $cards ) {
	return;
}
?>
<section id="olanaklar" class="amenities shell section" aria-labelledby="amenities-title">
  <div class="amenities-intro">
    <p class="eyebrow"><?php esc_html_e( 'Çınar’da yaşam', 'cinar-yesilkoy' ); ?></p>
    <h2 id="amenities-title"><?php esc_html_e( 'Hizmetler ve olanaklar', 'cinar-yesilkoy' ); ?></h2>
    <p><?php echo esc_html( apply_filters( 'cinar_dynamic_text', cinar_amenity_intro() ) ); ?></p>
  </div>
  <ul class="amenities-track" id="amenities-track" tabindex="0" aria-labelledby="amenities-title">
    <?php foreach ( $cards as $key => $card ) :
      $photo = $card['image'] ? wp_get_attachment_image( $card['image'], 'large', false, array( 'loading' => 'lazy' ) ) : '';
      ?>
      <li class="amenity amenity-<?php echo esc_attr( $key ); ?>">
        <div class="amenity-media">
          <?php if ( $photo ) : ?>
            <?php echo $photo; ?>
          <?php else : ?>
            <div class="amenity-concept" aria-hidden="true"></div>
            <span><?php esc_html_e( 'Temsili görsel', 'cinar-yesilkoy' ); ?></span>
          <?php endif; ?>
        </div>
        <h3><?php echo esc_html( apply_filters( 'cinar_dynamic_text', $card['title'] ) ); ?></h3>
        <p><?php echo esc_html( apply_filters( 'cinar_dynamic_text', $card['copy'] ) ); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="amenities-actions" hidden>
    <button type="button" data-auto aria-controls="amenities-track" aria-label="<?php esc_attr_e( 'Otomatik geçiş', 'cinar-yesilkoy' ); ?>" aria-pressed="false"></button>
    <span class="amenities-line" aria-hidden="true"></span>
    <span class="amenities-count"></span>
    <button type="button" data-dir="-1" aria-controls="amenities-track" aria-label="<?php esc_attr_e( 'Önceki olanak', 'cinar-yesilkoy' ); ?>">←</button>
    <button type="button" data-dir="1" aria-controls="amenities-track" aria-label="<?php esc_attr_e( 'Sonraki olanak', 'cinar-yesilkoy' ); ?>">→</button>
  </div>
</section>
