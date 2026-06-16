<?php
/**
 * Fallback template.
 *
 * WordPress uses front-page.php for the static front page. This index.php is the
 * required fallback and simply renders the same one-page layout so the theme works
 * even before a static front page is configured.
 *
 * @package Avonix_Studio
 */

get_header();
?>

<main id="main" class="avx-main">
	<?php
	get_template_part( 'template-parts/hero' );
	get_template_part( 'template-parts/logo-wall' );
	get_template_part( 'template-parts/shelf' );
	get_template_part( 'template-parts/services' );
	get_template_part( 'template-parts/process' );
	get_template_part( 'template-parts/about' );
	get_template_part( 'template-parts/testimonials' );
	get_template_part( 'template-parts/cta-band' );
	?>
</main>

<?php
get_footer();
