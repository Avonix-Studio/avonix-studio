<?php
/**
 * Front page: the single-page Avonix Studio site.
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
