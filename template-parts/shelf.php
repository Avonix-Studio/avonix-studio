<?php
/**
 * The Shelf: signature horizontal showroom of client storefronts.
 *
 * @package Avonix_Studio
 */

$avonix_featured  = avonix_featured_work();
$avonix_secondary = avonix_secondary_work();
?>
<section id="work" class="avx-shelf">
	<div class="avx-container">
		<div class="avx-shelf__head">
			<div>
				<p class="eyebrow avx-reveal"><?php esc_html_e( 'Selected work', 'avonix-studio' ); ?></p>
				<h2 class="avx-section-title font-display avx-reveal" data-avx-delay="0.05"><?php esc_html_e( 'Brands we built, and the proof they worked.', 'avonix-studio' ); ?></h2>
			</div>
		</div>
	</div>

	<div class="avx-shelf__rail-wrap">
		<div class="avx-container avx-shelf__rail" data-avx-shelf>
			<?php foreach ( $avonix_featured as $i => $work ) : ?>
				<?php
				$mock = avonix_store_mock(
					array(
						'brand'    => $work['brand'],
						'tagline'  => $work['tagline'],
						'tint'     => $work['tint'],
						'accent'   => $work['accent'],
						'category' => $work['category'],
					)
				);
				$number = sprintf( '0%d', $i + 1 );
				?>
				<article class="avx-shelf__card avx-reveal" data-avx-delay="<?php echo esc_attr( $i * 0.1 ); ?>" data-avx-shelf-card>
					<div class="avx-shelf__frame">
						<?php echo avonix_browser_frame( $mock, $work['url'], '16x10', 'avx-frame__view--scroll' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="avx-shelf__badge"><?php echo esc_html( $number ); ?></span>
					</div>
					<div class="avx-shelf__meta">
						<div>
							<h3 class="avx-shelf__brand font-display"><?php echo esc_html( $work['brand'] ); ?></h3>
							<p class="avx-shelf__sub"><?php echo esc_html( $work['meta'] ); ?></p>
						</div>
						<span class="avx-shelf__view" aria-hidden="true">View &rarr;</span>
					</div>
					<p class="avx-shelf__outcome"><?php echo esc_html( $work['outcome'] ); ?></p>
					<p class="avx-shelf__role"><?php printf( /* translators: %s: role description */ esc_html__( 'Role: %s', 'avonix-studio' ), esc_html( $work['role'] ) ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="avx-container">
		<div class="avx-shelf__more">
			<p class="eyebrow avx-reveal"><?php esc_html_e( 'More of the shelf', 'avonix-studio' ); ?></p>
			<div class="avx-shelf__grid avx-stagger">
				<?php foreach ( $avonix_secondary as $item ) : ?>
					<?php
					$mock = avonix_store_mock(
						array(
							'brand'    => $item['brand'],
							'tint'     => $item['tint'],
							'accent'   => $item['accent'],
							'category' => $item['tag'],
						)
					);
					?>
					<div class="avx-shelf__grid-item avx-stagger__item">
						<div class="avx-shelf__grid-frame">
							<?php echo avonix_browser_frame( $mock, avonix_brand_url( $item['brand'] ), '4x3' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<div class="avx-shelf__grid-meta">
							<span class="avx-shelf__grid-brand font-display"><?php echo esc_html( $item['brand'] ); ?></span>
							<span class="avx-shelf__grid-tag"><?php echo esc_html( $item['tag'] ); ?></span>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
