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
    <div class="shell footer-inner"><a class="wordmark" href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#baslangic' ); ?>"><?php esc_html_e( 'Çınar', 'cinar-yesilkoy' ); ?></a><nav aria-label="<?php esc_attr_e( 'Alt menü', 'cinar-yesilkoy' ); ?>">
    <a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#proje' ); ?>"><?php esc_html_e( 'Proje', 'cinar-yesilkoy' ); ?></a>
    <a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#planlar' ); ?>"><?php esc_html_e( 'Daire planları', 'cinar-yesilkoy' ); ?></a>
    <a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#iletisim' ); ?>"><?php esc_html_e( 'İletişim', 'cinar-yesilkoy' ); ?></a>
      <?php if ( get_privacy_policy_url() ) { the_privacy_policy_link(); } ?>
  </nav><a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#baslangic' ); ?>"><?php esc_html_e( 'Yukarı çık ↑', 'cinar-yesilkoy' ); ?></a></div></footer>

  <dialog id="photo" aria-label="<?php esc_attr_e( 'Galeri görseli', 'cinar-yesilkoy' ); ?>">
    <button class="close-photo" type="button" aria-label="<?php esc_attr_e( 'Görseli kapat', 'cinar-yesilkoy' ); ?>">×</button>
    <img alt="">
    <div class="photo-controls">
      <button type="button" data-step="-1" aria-label="<?php esc_attr_e( 'Önceki görsel', 'cinar-yesilkoy' ); ?>">←</button>
      <span aria-live="polite"></span>
      <button type="button" data-step="1" aria-label="<?php esc_attr_e( 'Sonraki görsel', 'cinar-yesilkoy' ); ?>">→</button>
    </div>
  </dialog>
  <?php
  $whatsapp = cinar_whatsapp_number( get_theme_mod( 'cinar_whatsapp', cinar_whatsapp_default() ) );
  if ( $whatsapp ) :
    $message = __( 'Merhaba, Çınar Yeşilköy projesi hakkında bilgi almak istiyorum.', 'cinar-yesilkoy' );
    ?>
    <a class="cinar-wa" href="<?php echo esc_url( 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode( $message ) ); ?>" aria-label="<?php esc_attr_e( 'WhatsApp üzerinden bilgi alın', 'cinar-yesilkoy' ); ?>" target="_blank" rel="noopener noreferrer">
      <svg aria-hidden="true" viewBox="0 0 32 32" fill="currentColor">
        <path fill="none" stroke="currentColor" stroke-width="2" d="M5.3 22.8A12.7 12.7 0 1 1 10 27.2L3.5 29Z"/>
        <path d="M10 8.8q1.4-.6 2 .5l1.6 3.6q.2.6-.4 1.2L12 15.4q1.9 3.5 5.7 4.8l1.6-2q.4-.5 1.2-.2l3.1 1.5q.8.3.5 1.4c-.4 2.1-2.6 3.5-5.1 2.9C13 22.4 8.6 17 8 13.5q-.4-2.9 2-4.7Z"/>
      </svg>
    </a>
  <?php endif; ?>
  <?php wp_footer(); ?>
</body>
</html>
