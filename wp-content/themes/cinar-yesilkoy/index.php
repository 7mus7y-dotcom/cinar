<?php get_header(); ?>

<main id="icerik" class="shell section">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<?php if ( is_singular() ) : ?>
					<?php the_title( '<h1>', '</h1>' ); ?>
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				<?php else : ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php elseif ( is_404() ) : ?>
		<h1><?php esc_html_e( 'Sayfa bulunamadı', 'cinar-yesilkoy' ); ?></h1>
	<?php else : ?>
		<p><?php esc_html_e( 'İçerik bulunamadı.', 'cinar-yesilkoy' ); ?></p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
