<?php $history = cinar_history(); ?>
<section class="chronicle section" id="miras" aria-labelledby="history-title">
  <div class="shell">
    <div class="history-head">
      <div>
        <p class="eyebrow"><?php esc_html_e( 'Yeşilköy · İstanbul', 'cinar-yesilkoy' ); ?></p>
        <h2 id="history-title"><?php esc_html_e( 'Çınar’ın hikâyesi', 'cinar-yesilkoy' ); ?></h2>
      </div>
      <div class="history-controls" hidden>
        <span aria-live="polite" aria-atomic="true"></span>
        <button type="button" data-move="-1" aria-label="<?php esc_attr_e( 'Önceki dönem', 'cinar-yesilkoy' ); ?>">←</button>
        <button type="button" data-move="1" aria-label="<?php esc_attr_e( 'Sonraki dönem', 'cinar-yesilkoy' ); ?>">→</button>
      </div>
    </div>
    <div class="history-years" hidden>
      <?php foreach ( $history as $key => $item ) : ?>
        <button type="button" aria-controls="era-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $item[0] ); ?></button>
      <?php endforeach; ?>
    </div>
    <div class="history-track" tabindex="0" role="group" aria-labelledby="history-title">
      <?php foreach ( $history as $key => $item ) :
        list( $year, $title, $copy, $label, $source ) = $item;
        $id = absint( get_theme_mod( 'cinar_archive_' . $key ) );
        $photo = $id ? wp_get_attachment_image( $id, 'large', false, array( 'loading' => 'lazy' ) ) : '';
        ?>
        <article id="era-<?php echo esc_attr( $key ); ?>">
          <figure>
            <?php if ( $photo ) : ?>
              <?php echo $photo; ?>
              <?php if ( wp_get_attachment_caption( $id ) ) : ?>
                <figcaption><?php echo esc_html( apply_filters( 'cinar_dynamic_text', wp_get_attachment_caption( $id ) ) ); ?></figcaption>
              <?php endif; ?>
            <?php elseif ( 'today' === $key ) : ?>
              <img src="<?php echo esc_url( cinar_picture( 'hero', 'concept' ) ); ?>" alt="" loading="lazy">
              <figcaption><?php esc_html_e( 'Temsili görsel', 'cinar-yesilkoy' ); ?></figcaption>
            <?php else : ?>
              <?php get_template_part( 'template-parts/postcard', null, array( 'year' => $key ) ); ?>
              <figcaption><?php esc_html_e( 'Temsili illüstrasyon', 'cinar-yesilkoy' ); ?></figcaption>
            <?php endif; ?>
          </figure>
          <div class="era-copy">
            <p class="era-year"><?php echo esc_html( $year ); ?></p>
            <h3><?php echo esc_html( $title ); ?></h3>
            <p><?php echo esc_html( $copy ); ?></p>
            <a class="text-link" href="<?php echo esc_url( $source ); ?>" <?php if ( 'today' !== $key ) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>><?php echo esc_html( $label ); ?> <span aria-hidden="true">↗</span></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
