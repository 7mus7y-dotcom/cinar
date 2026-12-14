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
      <a class="wordmark" href="<?php echo esc_url( home_url( '/#baslangic' ) ); ?>" aria-label="<?php esc_attr_e( 'Çınar Yeşilköy ana sayfa', 'cinar-yesilkoy' ); ?>"><?php esc_html_e( 'Çınar ', 'cinar-yesilkoy' ); ?><small><?php esc_html_e( 'YEŞİLKÖY', 'cinar-yesilkoy' ); ?></small></a>
      <button type="button" class="menu-toggle" aria-controls="menu" aria-expanded="false" hidden><?php esc_html_e( 'Menü', 'cinar-yesilkoy' ); ?></button>
      <nav id="menu" aria-label="<?php esc_attr_e( 'Ana menü', 'cinar-yesilkoy' ); ?>">
        <a href="<?php echo esc_url( home_url( '/#proje' ) ); ?>"><?php esc_html_e( 'Proje', 'cinar-yesilkoy' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/#galeri' ) ); ?>"><?php esc_html_e( 'Galeri', 'cinar-yesilkoy' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/#planlar' ) ); ?>"><?php esc_html_e( 'Daire planları', 'cinar-yesilkoy' ); ?></a>
        <a href="<?php echo esc_url( home_url( '/#konum' ) ); ?>"><?php esc_html_e( 'Konum', 'cinar-yesilkoy' ); ?></a>
      </nav>
      <a class="header-contact" href="<?php echo esc_url( home_url( '/#iletisim' ) ); ?>"><?php esc_html_e( 'Bilgi alın ', 'cinar-yesilkoy' ); ?><span aria-hidden="true">↗</span></a>
    </div>
  </header>

