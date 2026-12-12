<?php
/**
 * Template Name: Page (No Sidebar)
 * Description: Page template with no sidebar.
 *
 */

get_header();

the_post();
?>


<div class="container" style="padding-top: 2%;">

<div class="row">
<div class="col-md-4">

  <a href="http://www.uscs.info">
  <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/logo/logo.png" alt="USCS Logo" />
  </a>

</div>

<div class="col-md-8" style="text-align: right;">

  <p class="larger-text text-right"><span class="home-highlight">Malta, NY</span> (518) 289-5072<br />
  <span class="home-highlight">Niskayuna, NY</span> (518) 374-6263</p>

</div>

</div>



<div class="pt-5 pb-5" id="post-<?php the_ID(); ?>" <?php post_class( 'content' ); ?>>
	<h1 class="entry-title"><?php the_title(); ?></h1>
	<?php
		the_content();

		wp_link_pages(
			array(
				'before'   => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'uscs-site' ) . '">',
				'after'    => '</nav>',
				'pagelink' => esc_html__( 'Page %', 'uscs-site' ),
			)
		);
		edit_post_link(
			esc_attr__( 'Edit', 'uscs-site' ),
			'<span class="edit-link">',
			'</span>'
		);
	?></div>
</div><!-- /#post-<?php the_ID(); ?> -->
<?php
	// If comments are open or we have at least one comment, load up the comment template.
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}

get_footer();
