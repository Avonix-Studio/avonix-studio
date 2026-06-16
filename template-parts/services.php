<?php
/**
 * Services section.
 *
 * @package Avonix_Studio
 */

$avonix_services = avonix_services();
?>
<section id="services" class="avx-services">
	<div class="avx-container">
		<p class="eyebrow avx-reveal"><?php esc_html_e( 'What we do', 'avonix-studio' ); ?></p>
		<h2 class="avx-section-title font-display avx-reveal" data-avx-delay="0.05"><?php esc_html_e( 'Everything your store needs, under one roof.', 'avonix-studio' ); ?></h2>

		<div class="avx-services__grid avx-stagger">
			<?php foreach ( $avonix_services as $i => $service ) : ?>
				<article class="avx-services__cell avx-stagger__item">
					<span class="avx-services__num"><?php echo esc_html( sprintf( '0%d', $i + 1 ) ); ?></span>
					<h3 class="avx-services__title font-display"><?php echo esc_html( $service['title'] ); ?></h3>
					<p class="avx-services__copy"><?php echo esc_html( $service['copy'] ); ?></p>
					<div class="avx-services__tags">
						<?php foreach ( $service['tags'] as $tag ) : ?>
							<span class="avx-tag"><?php echo esc_html( $tag ); ?></span>
						<?php endforeach; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
