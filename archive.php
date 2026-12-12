<?php
/**
 * The Template for displaying Archive pages.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<div class="container page-shell">
		<?php get_template_part( 'template-parts/brand-bar' ); ?>
<?php

if ( have_posts() ) :
?>
<header class="page-header">
	<h1 class="page-title">
		<?php
			if ( is_day() ) :
				printf( esc_html__( 'Daily Archives: %s', 'uscs-site' ), esc_html( get_the_date() ) );
			elseif ( is_month() ) :
				printf( esc_html__( 'Monthly Archives: %s', 'uscs-site' ), esc_html( get_the_date( _x( 'F Y', 'monthly archives date format', 'uscs-site' ) ) ) );
			elseif ( is_year() ) :
				printf( esc_html__( 'Yearly Archives: %s', 'uscs-site' ), esc_html( get_the_date( _x( 'Y', 'yearly archives date format', 'uscs-site' ) ) ) );
			else :
				esc_html_e( 'Blog Archives', 'uscs-site' );
			endif;
		?>
	</h1>
</header>
<?php
	get_template_part( 'archive', 'loop' );
else :
	// 404.
	get_template_part( 'content', 'none' );
endif;

wp_reset_postdata(); // End of the loop.

?>
	</div>
</main>
<?php
get_footer();
