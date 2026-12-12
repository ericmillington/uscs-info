<?php
/**
 * Template Name: Page (Default)
 * Description: Page with the sidebar on the left.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<div class="container page-shell">
		<?php get_template_part( 'template-parts/brand-bar' ); ?>
		<div class="row">
			<div class="col-md-8 order-md-2 col-sm-12">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/page-content' );
				endwhile;
				?>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</main>
<?php
get_footer();
