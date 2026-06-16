<?php
/**
 * Process section.
 *
 * @package Avonix_Studio
 */

$avonix_steps = avonix_process();
?>
<section id="process" class="avx-process">
	<div class="avx-container">
		<p class="eyebrow avx-reveal"><?php esc_html_e( 'How we work', 'avonix-studio' ); ?></p>
		<h2 class="avx-section-title font-display avx-reveal" data-avx-delay="0.05"><?php esc_html_e( 'A clear path from idea to a store you can run.', 'avonix-studio' ); ?></h2>

		<div class="avx-process__list">
			<?php foreach ( $avonix_steps as $i => $step ) : ?>
				<div class="avx-process__row avx-reveal" data-avx-delay="<?php echo esc_attr( $i * 0.08 ); ?>">
					<span class="avx-process__num">
						<?php echo esc_html( $step['n'] ); ?>
						<span class="avx-process__line" aria-hidden="true"></span>
					</span>
					<h3 class="avx-process__title font-display"><?php echo esc_html( $step['title'] ); ?></h3>
					<p class="avx-process__copy"><?php echo esc_html( $step['copy'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
