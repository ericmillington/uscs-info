<?php
/**
 * Template Name: Page (No Sidebar)
 * Description: Standard interior page: logo and phone numbers on top, full-width content.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<div class="container page-shell">
		<?php get_template_part( 'template-parts/brand-bar' ); ?>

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
