<?php
/**
 * Page body used by the page templates.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'content page-body' ); ?>>
	<h1 class="entry-title reveal"><?php the_title(); ?></h1>
	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before'   => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'uscs-site' ) . '">',
				'after'    => '</nav>',
				'pagelink' => esc_html__( 'Page %', 'uscs-site' ),
			)
		);
		?>
	</div>
	<?php edit_post_link( esc_html__( 'Edit', 'uscs-site' ), '<span class="edit-link">', '</span>' ); ?>
</article>
<?php
if ( comments_open() || get_comments_number() ) {
	comments_template();
}
