<?php
/**
 * Render helpers: browser frame and store mock.
 *
 * These reproduce the React BrowserFrame and StoreMock components as PHP so the
 * client work can be shown in clean device frames with placeholder mocks until real
 * screenshots are dropped in.
 *
 * @package Avonix_Studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a store mock: a placeholder storefront layout tinted per brand.
 *
 * @param array $args brand, tagline, tint, accent, category.
 * @return string
 */
function avonix_store_mock( $args = array() ) {
	$defaults = array(
		'brand'    => '',
		'tagline'  => '',
		'tint'     => '#EEF0F4',
		'accent'   => '#131418',
		'category' => 'New drop',
	);
	$a = wp_parse_args( $args, $defaults );

	$headline = '' !== $a['tagline'] ? $a['tagline'] : $a['brand'];

	ob_start();
	?>
	<div class="avx-mock" style="--mock-tint: <?php echo esc_attr( $a['tint'] ); ?>; --mock-accent: <?php echo esc_attr( $a['accent'] ); ?>;">
		<div class="avx-mock__bar">
			<span class="avx-mock__brand font-display"><?php echo esc_html( $a['brand'] ); ?></span>
			<span class="avx-mock__menu">
				<span>SHOP</span><span>ABOUT</span><span>CART (0)</span>
			</span>
		</div>
		<div class="avx-mock__body">
			<div class="avx-mock__feature">
				<span class="avx-mock__eyebrow"><?php echo esc_html( $a['category'] ); ?></span>
				<div>
					<div class="avx-mock__headline font-display"><?php echo esc_html( $headline ); ?></div>
					<span class="avx-mock__pill">Shop now</span>
				</div>
			</div>
			<div class="avx-mock__side">
				<div class="avx-mock__tile"></div>
				<div class="avx-mock__product">
					<span class="avx-mock__product-label">BESTSELLER</span>
					<span class="avx-mock__price font-display">$48.00</span>
				</div>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Render a browser frame wrapping arbitrary inner HTML.
 *
 * @param string $inner       Inner HTML (typically a store mock).
 * @param string $url         Address bar label.
 * @param string $aspect      Aspect ratio modifier: '16x9', '16x10', '4x3'.
 * @param string $extra_class Extra classes for the inner viewport (e.g. scroll-on-hover).
 * @return string
 */
function avonix_browser_frame( $inner, $url = 'avonix.studio', $aspect = '16x9', $extra_class = '' ) {
	$aspect_class = 'avx-frame__view--' . sanitize_html_class( $aspect );

	ob_start();
	?>
	<div class="avx-frame">
		<div class="avx-frame__bar">
			<span class="avx-frame__dots" aria-hidden="true">
				<span></span><span></span><span></span>
			</span>
			<span class="avx-frame__url"><?php echo esc_html( $url ); ?></span>
			<span class="avx-frame__spacer" aria-hidden="true"></span>
		</div>
		<div class="avx-frame__view <?php echo esc_attr( $aspect_class ); ?> <?php echo esc_attr( $extra_class ); ?>">
			<?php echo $inner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- internally generated markup. ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Slugify a brand into a fake .com url for placeholder frames.
 *
 * @param string $brand Brand name.
 * @return string
 */
function avonix_brand_url( $brand ) {
	$slug = strtolower( preg_replace( '/\s+/', '', $brand ) );
	return $slug . '.com';
}
