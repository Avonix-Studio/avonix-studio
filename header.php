<?php
/**
 * Theme header: document head and the fixed site navigation.
 *
 * @package Avonix_Studio
 */

$avonix_nav_links = array(
	'#work'     => __( 'Work', 'avonix-studio' ),
	'#services' => __( 'Services', 'avonix-studio' ),
	'#process'  => __( 'Process', 'avonix-studio' ),
	'#about'    => __( 'About', 'avonix-studio' ),
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="avx-skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'avonix-studio' ); ?></a>

<header class="avx-nav" id="avx-nav" data-avx-nav>
	<nav class="avx-container avx-nav__inner" aria-label="<?php esc_attr_e( 'Primary', 'avonix-studio' ); ?>">
		<a href="<?php echo esc_url( home_url( '/#top' ) ); ?>" class="avx-wordmark font-display">
			Avonix<span class="avx-wordmark__dot">.</span>
		</a>

		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'avx-nav__links',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		<?php else : ?>
			<div class="avx-nav__links">
				<?php foreach ( $avonix_nav_links as $href => $label ) : ?>
					<a href="<?php echo esc_attr( $href ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<a href="#start" class="avx-btn avx-btn--primary avx-nav__cta"><?php esc_html_e( 'Start a project', 'avonix-studio' ); ?></a>

		<button class="avx-nav__toggle" type="button" aria-expanded="false" aria-controls="avx-mobile-menu" data-avx-menu-toggle>
			<span class="avx-sr-only"><?php esc_html_e( 'Toggle menu', 'avonix-studio' ); ?></span>
			<span class="avx-nav__toggle-bar" aria-hidden="true"></span>
			<span class="avx-nav__toggle-bar" aria-hidden="true"></span>
		</button>
	</nav>

	<div class="avx-mobile-menu" id="avx-mobile-menu" hidden>
		<?php foreach ( $avonix_nav_links as $href => $label ) : ?>
			<a href="<?php echo esc_attr( $href ); ?>" data-avx-menu-link><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
		<a href="#start" class="avx-btn avx-btn--primary" data-avx-menu-link><?php esc_html_e( 'Start a project', 'avonix-studio' ); ?></a>
	</div>
</header>
