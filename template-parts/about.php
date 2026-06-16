<?php
/**
 * About section.
 *
 * @package Avonix_Studio
 */

$avonix_stats = avonix_stats();
?>
<section id="about" class="avx-about">
	<div class="avx-container avx-about__grid">
		<div class="avx-about__copy">
			<p class="eyebrow avx-reveal"><?php esc_html_e( 'Who you work with', 'avonix-studio' ); ?></p>
			<h2 class="avx-section-title font-display avx-reveal" data-avx-delay="0.05"><?php esc_html_e( 'Run by a builder, not a sales team.', 'avonix-studio' ); ?></h2>
			<p class="avx-about__body avx-reveal" data-avx-delay="0.1">
				<?php esc_html_e( 'Avonix is led by Krishna Aggarwal, a Shopify developer and designer with 5 plus years and 50 plus stores behind him. Based in Delhi, working with founders in India, the United States, Singapore, Sweden, and beyond. You talk to the person doing the work, start to finish.', 'avonix-studio' ); ?>
			</p>
		</div>

		<div class="avx-about__stats avx-stagger">
			<?php foreach ( $avonix_stats as $stat ) : ?>
				<div class="avx-about__stat avx-stagger__item">
					<div class="avx-about__stat-value font-display"
						data-avx-count="<?php echo esc_attr( $stat['value'] ); ?>"
						data-avx-suffix="<?php echo esc_attr( $stat['suffix'] ); ?>"
						data-avx-decimals="<?php echo esc_attr( $stat['decimals'] ); ?>">
						<?php echo esc_html( number_format( $stat['value'], $stat['decimals'] ) . $stat['suffix'] ); ?>
					</div>
					<div class="avx-about__stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
