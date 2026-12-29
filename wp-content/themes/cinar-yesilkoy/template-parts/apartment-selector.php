<?php
/**
 * Apartment selector. Replace the sample records through cinar_apartment_plans.
 */

$plans = apply_filters(
	'cinar_apartment_plans',
	array(
		array(
			'title' => __( 'Örnek A', 'cinar-yesilkoy' ),
			'image' => '',
			'rooms' => array( __( 'Salon', 'cinar-yesilkoy' ), __( 'Mutfak', 'cinar-yesilkoy' ), __( 'Yatak odası', 'cinar-yesilkoy' ), __( 'Banyo', 'cinar-yesilkoy' ) ),
		),
		array(
			'title' => __( 'Örnek B', 'cinar-yesilkoy' ),
			'image' => '',
			'rooms' => array( __( 'Salon ve mutfak', 'cinar-yesilkoy' ), __( 'Yatak odası', 'cinar-yesilkoy' ), __( 'İkinci yatak odası', 'cinar-yesilkoy' ), __( 'Banyo', 'cinar-yesilkoy' ) ),
		),
	)
);
?>
<section class="shell section apartment-section" id="planlar" aria-labelledby="plan-title">
	<h2 id="plan-title"><?php esc_html_e( 'Daire planları', 'cinar-yesilkoy' ); ?></h2>
	<?php if ( empty( $plans ) ) : ?>
		<p><?php esc_html_e( 'Daire planları henüz yayımlanmadı.', 'cinar-yesilkoy' ); ?></p>
	<?php endif; ?>

	<?php foreach ( $plans as $plan ) : ?>
		<?php $is_sample = empty( $plan['image'] ); ?>
		<details class="apartment-choice" name="cinar-plans">
			<summary><?php echo esc_html( apply_filters( 'cinar_dynamic_text', $plan['title'] ) ); ?></summary>
			<div class="apartment-layout">
				<?php if ( $is_sample ) : ?>
					<div class="plan" aria-label="<?php esc_attr_e( 'Temsili oda yerleşimi', 'cinar-yesilkoy' ); ?>">
						<?php foreach ( $plan['rooms'] as $room ) : ?>
							<span><?php echo esc_html( apply_filters( 'cinar_dynamic_text', $room ) ); ?></span>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<img src="<?php echo esc_url( $plan['image'] ); ?>" alt="<?php echo esc_attr( apply_filters( 'cinar_dynamic_text', $plan['title'] ) ); ?>" loading="lazy">
				<?php endif; ?>
				<div>
					<?php if ( $is_sample ) : ?>
						<p><?php esc_html_e( 'Temsili şema. Çınar’a ait bir satış planı değildir.', 'cinar-yesilkoy' ); ?></p>
					<?php endif; ?>
					<h3><?php esc_html_e( 'Odalar', 'cinar-yesilkoy' ); ?></h3>
					<ul>
						<?php foreach ( $plan['rooms'] as $room ) : ?>
							<li><?php echo esc_html( apply_filters( 'cinar_dynamic_text', $room ) ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="text-link" href="#iletisim"><?php esc_html_e( 'Bilgi alın', 'cinar-yesilkoy' ); ?> ↗</a>
				</div>
			</div>
		</details>
	<?php endforeach; ?>
</section>
