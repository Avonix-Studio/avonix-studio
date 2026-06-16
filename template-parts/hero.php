<?php
/**
 * Hero section.
 *
 * @package Avonix_Studio
 */

$avonix_headline = array( 'Shopify', 'stores', 'that', 'look', 'premium', 'and', 'actually', 'sell.' );
$avonix_trust    = avonix_trust_items();

$avonix_hero_mock = avonix_store_mock(
	array(
		'brand'    => 'Project Ratchet',
		'tagline'  => 'Fidget rings, engineered.',
		'tint'     => '#E8E2D6',
		'accent'   => '#1A1814',
		'category' => 'Kickstarter — 600% funded',
	)
);
?>
<section id="top" class="avx-hero">
	<div class="avx-container">
		<p class="eyebrow avx-hero__eyebrow avx-reveal"><?php esc_html_e( 'Shopify design and development studio', 'avonix-studio' ); ?></p>

		<h1 class="avx-hero__headline font-display">
			<?php foreach ( $avonix_headline as $i => $word ) : ?>
				<span class="avx-hero__word" style="--i: <?php echo (int) $i; ?>;"><?php echo esc_html( $word ); ?></span>
			<?php endforeach; ?>
		</h1>

		<p class="avx-hero__subline avx-reveal" data-avx-delay="0.7">
			<?php esc_html_e( 'We design, build, and optimize stores for founders who care how their brand looks and how much it converts. 50 plus stores shipped across 6 countries.', 'avonix-studio' ); ?>
		</p>

		<div class="avx-hero__actions avx-reveal" data-avx-delay="0.85">
			<a href="#start" class="avx-btn avx-btn--primary avx-btn--lg"><?php esc_html_e( 'Start a project', 'avonix-studio' ); ?></a>
			<a href="#work" class="avx-link-underline"><?php esc_html_e( 'See the work', 'avonix-studio' ); ?></a>
		</div>

		<div class="avx-hero__frame avx-reveal" data-avx-delay="1">
			<?php echo avonix_browser_frame( $avonix_hero_mock, 'projectratchet.com', '16x9' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<div class="avx-hero__trust avx-reveal" data-avx-delay="1.4">
			<?php foreach ( $avonix_trust as $i => $item ) : ?>
				<span class="avx-hero__trust-item">
					<?php echo esc_html( $item ); ?>
					<?php if ( $i < count( $avonix_trust ) - 1 ) : ?>
						<span class="avx-hero__dot" aria-hidden="true">·</span>
					<?php endif; ?>
				</span>
			<?php endforeach; ?>
		</div>

		<div class="avx-hero__scroll avx-reveal" data-avx-delay="1.6" aria-hidden="true">
			<span>Scroll</span>
			<span class="avx-hero__scroll-line"></span>
		</div>
	</div>
</section>
