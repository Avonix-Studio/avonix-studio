<?php
/**
 * Testimonials section.
 *
 * @package Avonix_Studio
 */

$avonix_quotes = avonix_testimonials();
?>
<section class="avx-testimonials">
	<div class="avx-container">
		<p class="eyebrow avx-reveal"><?php esc_html_e( 'What clients say', 'avonix-studio' ); ?></p>
		<h2 class="avx-section-title font-display avx-reveal" data-avx-delay="0.05"><?php esc_html_e( 'The reviews do the talking.', 'avonix-studio' ); ?></h2>

		<div class="avx-testimonials__grid avx-stagger">
			<?php foreach ( $avonix_quotes as $quote ) : ?>
				<figure class="avx-testimonials__card avx-stagger__item">
					<blockquote class="avx-testimonials__quote">&ldquo;<?php echo esc_html( $quote['quote'] ); ?>&rdquo;</blockquote>
					<figcaption class="avx-testimonials__by">&mdash; <?php echo esc_html( $quote['by'] ); ?></figcaption>
				</figure>
			<?php endforeach; ?>
		</div>

		<div class="avx-testimonials__rating avx-reveal">
			<span class="avx-testimonials__stars" aria-hidden="true">★★★★★</span>
			<span><?php esc_html_e( '4.9 stars across 30 plus reviews', 'avonix-studio' ); ?></span>
			<span class="avx-dot" aria-hidden="true">·</span>
			<span><?php esc_html_e( '5.0 score on quality of delivery', 'avonix-studio' ); ?></span>
		</div>
	</div>
</section>
