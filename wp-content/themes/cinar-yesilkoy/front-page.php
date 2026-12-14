<?php get_header(); ?>
  <main id="icerik">
    <section class="hero" id="baslangic" aria-labelledby="hero-title">
      <div class="shell hero-inner">
        <div class="hero-copy">
          <p class="label"><?php esc_html_e( 'Yeşilköy · İstanbul', 'cinar-yesilkoy' ); ?></p>
          <h1 id="hero-title"><?php esc_html_e( 'Yeşilköy’de', 'cinar-yesilkoy' ); ?><br><em><?php esc_html_e( 'Çınar.', 'cinar-yesilkoy' ); ?></em></h1>
          <a class="button button-light" href="#proje"><?php esc_html_e( 'Projeyi keşfedin ', 'cinar-yesilkoy' ); ?><span aria-hidden="true">↓</span></a>
        </div>
        <figure class="hero-media">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/concept.webp' ) ); ?>" width="1672" height="941" fetchpriority="high" alt="<?php esc_attr_e( 'Ağaçlarla çevrili, taş cepheli bir konut binasının temsili görseli', 'cinar-yesilkoy' ); ?>">
          <figcaption><?php esc_html_e( 'Temsili görsel', 'cinar-yesilkoy' ); ?></figcaption>
        </figure>
      </div>
    </section>

    <section class="shell split section" id="proje" aria-labelledby="project-title">
      <h2 id="project-title"><?php esc_html_e( 'Çınar projesi', 'cinar-yesilkoy' ); ?></h2>
      <div>
        <?php if ( is_page() && have_posts() && get_the_content() ) : ?>
          <?php while ( have_posts() ) : the_post(); ?>
            <div class="project-content"><?php the_content(); ?></div>
          <?php endwhile; ?>
        <?php else : ?>
          <p><?php esc_html_e( 'Çınar, İstanbul’un Yeşilköy semtinde bir konut projesi. Projeyi inceleyin, Yeşilköy’ü haritada keşfedin ve satış bilgileri için iletişim bölümüne göz atın.', 'cinar-yesilkoy' ); ?></p>
        <?php endif; ?>
        <a class="text-link" href="#planlar"><?php esc_html_e( 'Daire planları ', 'cinar-yesilkoy' ); ?><span aria-hidden="true">↗</span></a>
      </div>
    </section>

    <section class="gallery section" id="galeri" aria-labelledby="gallery-title">
      <div class="shell">
        <h2 id="gallery-title"><?php esc_html_e( 'Galeri', 'cinar-yesilkoy' ); ?></h2>
        <div class="filters" aria-label="<?php esc_attr_e( 'Galeri filtresi', 'cinar-yesilkoy' ); ?>" hidden>
          <button type="button" data-filter="all" aria-pressed="true"><?php esc_html_e( 'Tümü', 'cinar-yesilkoy' ); ?></button>
          <button type="button" data-filter="facade" aria-pressed="false"><?php esc_html_e( 'Cephe', 'cinar-yesilkoy' ); ?></button>
          <button type="button" data-filter="landscape" aria-pressed="false"><?php esc_html_e( 'Peyzaj', 'cinar-yesilkoy' ); ?></button>
        </div>
        <div class="gallery-grid">
          <figure data-category="facade">
            <a href="<?php echo esc_url( get_theme_file_uri( 'assets/facade.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/facade.webp' ) ); ?>" width="900" height="680" loading="lazy" alt="<?php esc_attr_e( 'Taş cephe ve balkon detayı', 'cinar-yesilkoy' ); ?>"></a>
            <figcaption><?php esc_html_e( 'Cephe · Temsili görsel', 'cinar-yesilkoy' ); ?></figcaption>
          </figure>
          <figure data-category="landscape">
            <a href="<?php echo esc_url( get_theme_file_uri( 'assets/landscape.webp' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/landscape.webp' ) ); ?>" width="900" height="680" loading="lazy" alt="<?php esc_attr_e( 'Konut çevresindeki ağaçlar ve bahçe', 'cinar-yesilkoy' ); ?>"></a>
            <figcaption><?php esc_html_e( 'Peyzaj · Temsili görsel', 'cinar-yesilkoy' ); ?></figcaption>
          </figure>
        </div>
      </div>
    </section>

    <section class="shell split section" id="planlar" aria-labelledby="plan-title">
      <h2 id="plan-title"><?php esc_html_e( 'Daire planları', 'cinar-yesilkoy' ); ?></h2>
      <div>
        <p><?php esc_html_e( 'Onaylı daire planları ve metrekare bilgileri henüz bu önizlemeye eklenmedi.', 'cinar-yesilkoy' ); ?></p>
        <details>
          <summary><?php esc_html_e( 'Örnek planı inceleyin', 'cinar-yesilkoy' ); ?></summary>
          <div class="plan" aria-label="<?php esc_attr_e( 'Temsili oda yerleşimi', 'cinar-yesilkoy' ); ?>">
            <span><?php esc_html_e( 'Salon', 'cinar-yesilkoy' ); ?></span><span><?php esc_html_e( 'Mutfak', 'cinar-yesilkoy' ); ?></span><span><?php esc_html_e( 'Yatak odası', 'cinar-yesilkoy' ); ?></span><span><?php esc_html_e( 'Banyo', 'cinar-yesilkoy' ); ?></span>
          </div>
          <p class="note"><?php esc_html_e( 'Temsili şema. Çınar’a ait bir satış planı değildir.', 'cinar-yesilkoy' ); ?></p>
        </details>
      </div>
    </section>

    <section class="location section" id="konum" aria-labelledby="location-title">
      <div class="shell split">
        <h2 id="location-title"><?php esc_html_e( 'Yeşilköy', 'cinar-yesilkoy' ); ?></h2>
        <div>
          <p><?php esc_html_e( 'Bakırköy, İstanbul', 'cinar-yesilkoy' ); ?></p>
          <a class="button" href="https://www.google.com/maps/search/?api=1&amp;query=Ye%C5%9Filk%C3%B6y%2C+Bak%C4%B1rk%C3%B6y%2C+%C4%B0stanbul"><?php esc_html_e( 'Semti haritada görün ', 'cinar-yesilkoy' ); ?><span aria-hidden="true">↗</span></a>
        </div>
      </div>
    </section>

    <section class="shell split section" id="iletisim" aria-labelledby="contact-title">
      <div>
        <h2 id="contact-title"><?php esc_html_e( 'Bilgi alın', 'cinar-yesilkoy' ); ?></h2>
        <?php if ( ! has_action( 'cinar_enquiry_form' ) ) : ?>
          <p><?php esc_html_e( 'Satış ekibi bağlantısı henüz etkin değil.', 'cinar-yesilkoy' ); ?></p>
        <?php endif; ?>
      </div>
      <?php if ( has_action( 'cinar_enquiry_form' ) ) : ?>
        <?php do_action( 'cinar_enquiry_form' ); ?>
      <?php else : ?>
      <form class="enquiry" data-demo-enquiry>
        <fieldset disabled>
          <legend><?php esc_html_e( 'Bilgi talebi', 'cinar-yesilkoy' ); ?></legend>
          <label><?php esc_html_e( 'Adınız Soyadınız ', 'cinar-yesilkoy' ); ?><input name="name" autocomplete="name" required></label>
          <label><?php esc_html_e( 'Telefon ', 'cinar-yesilkoy' ); ?><input name="phone" type="tel" autocomplete="tel" required></label>
          <label><?php esc_html_e( 'E-posta ', 'cinar-yesilkoy' ); ?><input name="email" type="email" autocomplete="email"></label>
          <label><?php esc_html_e( 'Mesajınız ', 'cinar-yesilkoy' ); ?><textarea name="message" rows="3"></textarea></label>
          <button type="submit" class="button"><?php esc_html_e( 'Talebi gönder', 'cinar-yesilkoy' ); ?></button>
        </fieldset>
      </form>
      <?php endif; ?>
    </section>
  </main>
<?php get_footer(); ?>
