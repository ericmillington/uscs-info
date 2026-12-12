<?php
/**
 * 404 page.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<div class="container page-shell">
		<?php get_template_part( 'template-parts/brand-bar' ); ?>

		<section class="content error404 not-found page-body">
			<h1 class="entry-title"><?php esc_html_e( 'We couldn’t find that page', 'uscs-site' ); ?></h1>
			<p class="larger-text"><?php esc_html_e( 'The page may have moved. These links will help you find what you need:', 'uscs-site' ); ?></p>
			<div class="d-flex flex-wrap gap-2 my-4">
				<a class="btn btn-primary btn-lift" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'uscs-site' ); ?></a>
				<a class="btn btn-danger btn-lift" href="<?php echo esc_url( home_url( '/become-a-patient/' ) ); ?>"><?php esc_html_e( 'Become a Patient', 'uscs-site' ); ?></a>
				<a class="btn btn-outline-primary btn-lift" href="<?php echo esc_url( home_url( '/forms-library/' ) ); ?>"><?php esc_html_e( 'Forms Library', 'uscs-site' ); ?></a>
				<a class="btn btn-outline-primary btn-lift" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'uscs-site' ); ?></a>
			</div>
			<?php if ( '1' === (string) get_theme_mod( 'search_enabled', '1' ) ) : ?>
				<div style="max-width:32rem"><?php get_search_form(); ?></div>
			<?php endif; ?>
		</section>
	</div>
</main>
<?php
get_footer();
