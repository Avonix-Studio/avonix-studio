<?php
/**
 * Theme footer.
 *
 * @package Avonix_Studio
 */

$avonix_footer_links = array(
	'#work'     => __( 'Work', 'avonix-studio' ),
	'#services' => __( 'Services', 'avonix-studio' ),
	'#process'  => __( 'Process', 'avonix-studio' ),
	'#about'    => __( 'About', 'avonix-studio' ),
);

$avonix_email = avonix_contact_email();
?>
<footer class="avx-footer">
	<div class="avx-container avx-footer__grid">
		<div class="avx-footer__brand">
			<div class="avx-wordmark avx-wordmark--lg font-display">
				Avonix<span class="avx-wordmark__dot">.</span>
			</div>
			<p class="avx-footer__blurb">
				<?php esc_html_e( 'A Shopify design and development studio. Run by Krishna Aggarwal from Delhi, India.', 'avonix-studio' ); ?>
			</p>
		</div>

		<div class="avx-footer__col">
			<p class="eyebrow avx-footer__heading"><?php esc_html_e( 'Navigate', 'avonix-studio' ); ?></p>
			<ul class="avx-footer__nav">
				<?php foreach ( $avonix_footer_links as $href => $label ) : ?>
					<li><a href="<?php echo esc_attr( $href ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="avx-footer__col">
			<p class="eyebrow avx-footer__heading"><?php esc_html_e( 'Contact', 'avonix-studio' ); ?></p>
			<a class="avx-footer__email" href="mailto:<?php echo esc_attr( $avonix_email ); ?>"><?php echo esc_html( $avonix_email ); ?></a>
			<p class="avx-footer__location"><?php esc_html_e( 'Delhi, India', 'avonix-studio' ); ?></p>
			<div class="avx-footer__social">
				<?php
				$avonix_socials = array(
					'Instagram' => 'M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7Zm5 3.5A4.5 4.5 0 1 1 7.5 12 4.5 4.5 0 0 1 12 7.5Zm0 2A2.5 2.5 0 1 0 14.5 12 2.5 2.5 0 0 0 12 9.5ZM17 6.25a.75.75 0 1 1-.75.75.75.75 0 0 1 .75-.75Z',
					'X'         => 'M18.244 2H21.5l-7.5 8.57L23 22h-6.59l-5.16-6.74L5.4 22H2.14l8.02-9.17L1.5 2h6.76l4.66 6.16L18.244 2Zm-1.16 18h1.8L7.02 3.9H5.1L17.084 20Z',
					'LinkedIn'  => 'M4.98 3.5A2.5 2.5 0 1 1 2.5 6a2.5 2.5 0 0 1 2.48-2.5ZM3 8.98h4v12.02H3V8.98ZM9.5 8.98h3.83v1.64h.05a4.2 4.2 0 0 1 3.78-2.08c4.04 0 4.79 2.66 4.79 6.12V21H21V15.4c0-1.34-.02-3.06-1.86-3.06-1.87 0-2.15 1.46-2.15 2.96V21H13.2V8.98Z',
					'Dribbble'  => 'M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm6.6 4.62a8 8 0 0 1 1.8 5A20 20 0 0 0 14.9 11a26 26 0 0 0-.86-1.92 13.5 13.5 0 0 0 4.56-2.46ZM12 4a8 8 0 0 1 5.27 1.98 11.6 11.6 0 0 1-4.16 2.2A33 33 0 0 0 9.4 4.4 8 8 0 0 1 12 4ZM7.5 5.3a31 31 0 0 1 3.7 3.74 25 25 0 0 1-7.07.94A8 8 0 0 1 7.5 5.3ZM4 12v-.2a27 27 0 0 0 8.1-1.13c.26.5.5 1 .73 1.52a13.6 13.6 0 0 0-6.86 5.1A8 8 0 0 1 4 12Zm8 8a8 8 0 0 1-4.6-1.45 11.6 11.6 0 0 1 6.27-4.6 33 33 0 0 1 1.66 6.13A8 8 0 0 1 12 20Zm5.06-1.1a35 35 0 0 0-1.52-5.6 17.6 17.6 0 0 1 4.86.27 8 8 0 0 1-3.34 5.33Z',
				);
				foreach ( $avonix_socials as $label => $path ) :
					?>
					<a class="avx-footer__social-link" href="#" aria-label="<?php echo esc_attr( $label ); ?>">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="<?php echo esc_attr( $path ); ?>" /></svg>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<div class="avx-footer__bar">
		<div class="avx-container avx-footer__bar-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Avonix Studio', 'avonix-studio' ); ?></span>
			<span><?php esc_html_e( 'Designed and built by Avonix.', 'avonix-studio' ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
