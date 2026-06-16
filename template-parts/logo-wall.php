<?php
/**
 * Logo wall: marquee of brand names.
 *
 * @package Avonix_Studio
 */

$avonix_brands = avonix_brands();
$avonix_row    = array_merge( $avonix_brands, $avonix_brands );
?>
<section class="avx-logowall">
	<div class="avx-container">
		<p class="avx-logowall__lead avx-reveal"><?php esc_html_e( 'Brands we have built, across three continents.', 'avonix-studio' ); ?></p>
	</div>
	<div class="avx-logowall__track-wrap">
		<span class="avx-logowall__fade avx-logowall__fade--left" aria-hidden="true"></span>
		<span class="avx-logowall__fade avx-logowall__fade--right" aria-hidden="true"></span>
		<div class="avx-logowall__track avonix-marquee">
			<?php foreach ( $avonix_row as $i => $brand ) : ?>
				<span class="avx-logowall__brand font-display"<?php echo $i >= count( $avonix_brands ) ? ' aria-hidden="true"' : ''; ?>><?php echo esc_html( $brand ); ?></span>
			<?php endforeach; ?>
		</div>
	</div>
</section>
