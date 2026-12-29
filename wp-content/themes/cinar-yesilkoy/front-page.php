<?php get_header(); ?>
  <main id="icerik">
    <section class="hero" id="baslangic" aria-labelledby="hero-title">
      <div class="shell hero-inner">
        <div class="hero-copy">
          <p class="label"><?php esc_html_e( 'Yeşilköy · İstanbul', 'cinar-yesilkoy' ); ?></p>
          <h1 id="hero-title"><?php esc_html_e( 'Yeşilköy’de', 'cinar-yesilkoy' ); ?><br><em><?php esc_html_e( 'Çınar.', 'cinar-yesilkoy' ); ?></em></h1>
          <a class="button button-light" href="#proje"><?php esc_html_e( 'Projeyi keşfedin ', 'cinar-yesilkoy' ); ?><span aria-hidden="true">↓</span></a>
        </div>
        <figure class="hero-media" style="background-image:url('<?php echo esc_url( cinar_picture( 'hero', 'concept' ) ); ?>')" aria-label="<?php esc_attr_e( 'Çınar · Temsili görsel', 'cinar-yesilkoy' ); ?>">
          <figcaption><?php esc_html_e( 'Temsili görsel', 'cinar-yesilkoy' ); ?></figcaption>
        </figure>
      </div>
    </section>

    <section class="shell project-overview section" id="proje" aria-labelledby="project-title">
      <p class="eyebrow"><?php esc_html_e( 'Çınar projesi', 'cinar-yesilkoy' ); ?></p>
      <h2 id="project-title"><?php esc_html_e( 'Yeşilköy’de, kıyı ile mahalle arasında', 'cinar-yesilkoy' ); ?></h2>
      <div>
        <?php if ( is_page() && have_posts() && get_the_content() ) : ?>
          <?php while ( have_posts() ) : the_post(); ?>
            <div class="project-content"><?php the_content(); ?></div>
          <?php endwhile; ?>
        <?php else : ?>
          <p><?php esc_html_e( 'Çınar, İstanbul’un Yeşilköy semtinde bir konut projesi. Bu kıyının hikâyesinde, yıllarca misafirlerini ağırlayan Çınar Oteli’nin ayrı bir yeri var.', 'cinar-yesilkoy' ); ?></p>
        <?php endif; ?>
        <a class="text-link" href="#miras"><?php esc_html_e( 'Çınar’ın hikâyesi', 'cinar-yesilkoy' ); ?> ↓</a>
        <a class="text-link" href="#planlar"><?php esc_html_e( 'Daire planları ', 'cinar-yesilkoy' ); ?><span aria-hidden="true">↗</span></a>
      </div>
    </section>

    <?php
    get_template_part( 'template-parts/history' );
    get_template_part( 'template-parts/story' );
    get_template_part( 'template-parts/residences' );
    get_template_part( 'template-parts/gallery' );
    get_template_part( 'template-parts/apartment-selector' );
    get_template_part( 'template-parts/amenities' );
    get_template_part( 'template-parts/life' );
    ?>

  <section class="shell split section" id="yesilkoy" aria-labelledby="neighbourhood-title">
    <div>
      <figure class="coast"><img src="<?php echo esc_url( cinar_picture( 'coast', 'landscape' ) ); ?>" alt="" loading="lazy"><figcaption><?php esc_html_e( 'Temsili görsel', 'cinar-yesilkoy' ); ?></figcaption></figure>
    </div>
    <div>
    <h2 id="neighbourhood-title"><?php esc_html_e( 'Yeşilköy’de yaşam', 'cinar-yesilkoy' ); ?></h2>
      <details open>
        <summary><?php esc_html_e( 'Sahil', 'cinar-yesilkoy' ); ?></summary>
        <p><?php esc_html_e( 'Marmara kıyısında yürüyüş yapmak veya deniz kenarında vakit geçirmek için Yeşilköy sahilini keşfedin.', 'cinar-yesilkoy' ); ?></p>
      </details>
      <details>
        <summary><?php esc_html_e( 'Mahalle ve ulaşım', 'cinar-yesilkoy' ); ?></summary>
        <p><?php esc_html_e( 'Yeşilköy’ün sokaklarını ve Marmaray bağlantısını çevre haritasında inceleyin.', 'cinar-yesilkoy' ); ?></p>
        <a class="text-link" href="#konum"><?php esc_html_e( 'Yakın çevreyi görün', 'cinar-yesilkoy' ); ?></a>
      </details>
    </div>
  </section>

    <section class="location section" id="konum" aria-labelledby="location-title">
    <div class="shell">
      <h2 id="location-title"><?php esc_html_e( 'Yeşilköy ve çevresi', 'cinar-yesilkoy' ); ?></h2>
      <?php $address = get_theme_mod( 'cinar_address' ); ?>
      <?php if ( $address ) : ?>
        <p class="address"><a class="text-link" href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address ) ); ?>"><?php echo esc_html( $address ); ?> ↗</a></p>
      <?php endif; ?>
      <ul class="location-track" tabindex="0" aria-label="<?php esc_attr_e( 'Yakın çevredeki yerler', 'cinar-yesilkoy' ); ?>">
        <?php
        $places = array(
          array( 'Yeşilköy Sahili', __( 'Sahil', 'cinar-yesilkoy' ) ),
          array( 'Yeşilköy Marmaray', __( 'Ulaşım', 'cinar-yesilkoy' ) ),
          array( 'İstanbul Hava Kuvvetleri Müzesi', __( 'Kültür', 'cinar-yesilkoy' ) ),
          array( 'Ataköy Marina', __( 'Marina', 'cinar-yesilkoy' ) ),
        );
        foreach ( $places as $place ) :
          $map_url = add_query_arg( array( 'api' => 1, 'query' => rawurlencode( $place[0] . ', İstanbul' ) ), 'https://www.google.com/maps/search/' );
          ?>
          <li><a href="<?php echo esc_url( $map_url ); ?>">
            <span><?php echo esc_html( $place[1] ); ?></span>
            <strong><?php echo esc_html( apply_filters( 'cinar_dynamic_text', $place[0] ) ); ?></strong>
            <span><?php esc_html_e( 'Haritada görün', 'cinar-yesilkoy' ); ?> ↗</span>
          </a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <?php
  // Add the approved project MP4 URL as the cinar_project_video_url homepage custom field.
  $project_video = is_page() ? esc_url( get_post_meta( get_queried_object_id(), 'cinar_project_video_url', true ), array( 'https' ) ) : '';
  if ( $project_video ) :
    ?>
    <section id="film" class="project-film section" aria-labelledby="film-title">
      <div class="shell">
        <h2 id="film-title"><?php esc_html_e( 'Proje filmi', 'cinar-yesilkoy' ); ?></h2>
        <video controls playsinline preload="none" poster="<?php echo esc_url( cinar_picture( 'closing', 'concept' ) ); ?>">
          <source src="<?php echo $project_video; ?>" type="video/mp4">
        </video>
      </div>
    </section>
  <?php endif; ?>

  <section class="shell split section" id="iletisim" aria-labelledby="contact-title">
      <div>
        <p class="eyebrow"><?php esc_html_e( 'İletişim', 'cinar-yesilkoy' ); ?></p>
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
    <section id="kapanis" class="closing-banner" aria-labelledby="closing-title">
    <img src="<?php echo esc_url( cinar_picture( 'closing', 'concept' ) ); ?>" width="1672" height="941" loading="lazy" alt="">
    <div class="shell closing-copy">
      <h2 id="closing-title"><?php esc_html_e( 'Çınar hakkında bilgi alın', 'cinar-yesilkoy' ); ?></h2>
      <a class="button button-light" href="#iletisim"><?php esc_html_e( 'İletişim', 'cinar-yesilkoy' ); ?> <span aria-hidden="true">↗</span></a>
    </div>
    <span class="closing-caption"><?php esc_html_e( 'Temsili görsel', 'cinar-yesilkoy' ); ?></span>
  </section>
</main>
<?php get_footer(); ?>
