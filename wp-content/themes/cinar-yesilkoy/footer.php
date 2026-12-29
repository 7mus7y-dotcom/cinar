  <footer>
    <?php
    $phone = get_theme_mod( 'cinar_phone' );
    $company = get_theme_mod( 'cinar_company' );
    if ( $phone || $company ) :
      ?>
      <div class="shell credits">
        <span><?php echo esc_html( $company ); ?></span>
        <?php if ( $phone ) : ?>
          <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <div class="shell footer-inner"><a class="wordmark" href="<?php echo esc_url( home_url( '/#baslangic' ) ); ?>"><?php esc_html_e( 'Çınar', 'cinar-yesilkoy' ); ?></a><nav aria-label="<?php esc_attr_e( 'Alt menü', 'cinar-yesilkoy' ); ?>">
    <a href="<?php echo esc_url( home_url( '/#proje' ) ); ?>"><?php esc_html_e( 'Proje', 'cinar-yesilkoy' ); ?></a>
    <a href="<?php echo esc_url( home_url( '/#planlar' ) ); ?>"><?php esc_html_e( 'Daire planları', 'cinar-yesilkoy' ); ?></a>
    <a href="<?php echo esc_url( home_url( '/#iletisim' ) ); ?>"><?php esc_html_e( 'İletişim', 'cinar-yesilkoy' ); ?></a>
      <?php if ( get_privacy_policy_url() ) { the_privacy_policy_link(); } ?>
  </nav><a href="<?php echo esc_url( home_url( '/#baslangic' ) ); ?>"><?php esc_html_e( 'Yukarı çık ↑', 'cinar-yesilkoy' ); ?></a></div></footer>

  <dialog id="photo" aria-label="<?php esc_attr_e( 'Galeri görseli', 'cinar-yesilkoy' ); ?>">
    <button class="close-photo" type="button" aria-label="<?php esc_attr_e( 'Görseli kapat', 'cinar-yesilkoy' ); ?>">×</button>
    <img alt="">
    <div class="photo-controls">
      <button type="button" data-step="-1" aria-label="<?php esc_attr_e( 'Önceki görsel', 'cinar-yesilkoy' ); ?>">←</button>
      <span aria-live="polite"></span>
      <button type="button" data-step="1" aria-label="<?php esc_attr_e( 'Sonraki görsel', 'cinar-yesilkoy' ); ?>">→</button>
    </div>
  </dialog>
  <?php wp_footer(); ?>
</body>
</html>
