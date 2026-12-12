<?php
/**
 * The Template for displaying Category Archive pages.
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
		<h1 class="page-title"><?php printf( esc_html__( 'Category Archives: %s', 'uscs-site' ), esc_html( single_cat_title( '', false ) ) ); ?></h1>
		<?php
			$category_description = category_description();
			if ( ! empty( $category_description ) ) :
				echo wp_kses_post( apply_filters( 'category_archive_meta', '<div class="category-archive-meta">' . $category_description . '</div>' ) );
			endif;
		?>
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
