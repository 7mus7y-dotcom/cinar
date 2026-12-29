<?php
$heritage = 'heritage' === $args['slot'];
$slot = $args['slot'];
?>
<section class="story <?php echo $heritage ? 'heritage' : 'architecture'; ?>" id="<?php echo $heritage ? 'miras' : 'mimari'; ?>">
  <div class="shell story-inner">
    <figure>
      <img loading="lazy" src="<?php echo esc_url( cinar_picture( $slot, $heritage ? 'landscape' : 'facade' ) ); ?>" alt="">
      <figcaption><?php esc_html_e( 'Temsili görsel', 'cinar-yesilkoy' ); ?></figcaption>
    </figure>
    <div class="story-copy">
      <?php if ( $heritage ) : ?>
        <p class="eyebrow"><?php esc_html_e( 'Semtin hafızası', 'cinar-yesilkoy' ); ?></p>
        <h2><?php esc_html_e( 'Bir ağacın gölgesinde', 'cinar-yesilkoy' ); ?></h2>
        <p><?php esc_html_e( 'Bir semti bazen tek bir ağaçla hatırlarız. Altında buluştuğumuz, yazın gölgesine sığındığımız, her mevsim önünden geçtiğimiz bir çınarla.', 'cinar-yesilkoy' ); ?></p>
        <a class="text-link" href="#yesilkoy"><?php esc_html_e( 'Yeşilköy’de yaşam', 'cinar-yesilkoy' ); ?> ↓</a>
      <?php else : ?>
        <p class="eyebrow"><?php esc_html_e( 'Mimari', 'cinar-yesilkoy' ); ?></p>
        <h2><?php esc_html_e( 'Işığın izinde', 'cinar-yesilkoy' ); ?></h2>
        <p><?php esc_html_e( 'Çınar’ın konsept çiziminde açık renkli taş yüzeylere yakından bakın. Balkonların yatay çizgileri, ahşap tonları ve yaprakların cepheye düşen gölgeleri bir araya geliyor.', 'cinar-yesilkoy' ); ?></p>
        <a class="text-link" href="#galeri"><?php esc_html_e( 'Galeriye geçin', 'cinar-yesilkoy' ); ?> ↓</a>
      <?php endif; ?>
    </div>
  </div>
</section>
