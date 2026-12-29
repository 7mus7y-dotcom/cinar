<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <a class="skip" href="#icerik"><?php esc_html_e( 'İçeriğe geç', 'cinar-yesilkoy' ); ?></a>
  <header class="site-header">
    <div class="shell header-inner">
      <a class="wordmark" href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#baslangic' ); ?>" aria-label="<?php esc_attr_e( 'Çınar Yeşilköy ana sayfa', 'cinar-yesilkoy' ); ?>"><svg viewBox="0 0 46 52" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M23 51V6m0 31L6 25m17 8 17-10M23 26 13 13m10 12 10-13M23 2l5 12 9-6-2 13 9-1-6 11 3 4-13 3-5 6-5-6-13-3 3-4-6-11 9 1L9 8l9 6Z"/></svg><?php esc_html_e( 'Çınar ', 'cinar-yesilkoy' ); ?><small><?php esc_html_e( 'YEŞİLKÖY', 'cinar-yesilkoy' ); ?></small></a>
      <button type="button" class="menu-toggle" aria-controls="menu" aria-expanded="false" hidden><?php esc_html_e( 'Menü', 'cinar-yesilkoy' ); ?></button>
      <nav id="menu" aria-label="<?php esc_attr_e( 'Ana menü', 'cinar-yesilkoy' ); ?>">
        <a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#proje' ); ?>"><?php esc_html_e( 'Proje', 'cinar-yesilkoy' ); ?></a>
        <a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#mimari' ); ?>"><?php esc_html_e( 'Mimari', 'cinar-yesilkoy' ); ?></a>
        <a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#galeri' ); ?>"><?php esc_html_e( 'Galeri', 'cinar-yesilkoy' ); ?></a>
        <a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#planlar' ); ?>"><?php esc_html_e( 'Daire planları', 'cinar-yesilkoy' ); ?></a>
        <?php if ( cinar_amenities() ) : ?>
          <a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#olanaklar' ); ?>"><?php esc_html_e( 'Olanaklar', 'cinar-yesilkoy' ); ?></a>
        <?php endif; ?>
        <a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#yasam' ); ?>"><?php esc_html_e( 'Yaşam', 'cinar-yesilkoy' ); ?></a>
        <a href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#konum' ); ?>"><?php esc_html_e( 'Konum', 'cinar-yesilkoy' ); ?></a>
      </nav>
      <?php do_action( 'cinar_language_switcher' ); ?>
      <a class="header-contact" href="<?php echo esc_url( apply_filters( 'cinar_home', home_url( '/' ) ) . '#iletisim' ); ?>"><?php esc_html_e( 'Bilgi alın ', 'cinar-yesilkoy' ); ?><span aria-hidden="true">↗</span></a>
    </div>
  </header>

