<?php
/**
 * Template Name: Page (Full width)
 * Description: Full-width page without the logo bar.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<div class="container-fluid page-shell">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/page-content' );
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
