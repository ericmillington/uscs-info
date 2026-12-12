<?php
/**
 * Site footer.
 *
 * Quick links use the "Footer Menu" location if one is assigned under
 * Appearance → Menus; otherwise the list below is shown.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

$uscs_quick_links = array(
	'/'                         => __( 'Home', 'uscs-site' ),
	'/about-union-counseling/'  => __( 'Our Services', 'uscs-site' ),
	'/why-choose-uscs/'         => __( 'Why Choose USCS?', 'uscs-site' ),
	'/meet-our-providers/'      => __( 'Meet Our Providers', 'uscs-site' ),
	'/payments-and-insurance/'  => __( 'Payments & Insurance', 'uscs-site' ),
	'/forms-library/'           => __( 'Forms Library', 'uscs-site' ),
	'/employment/'              => __( 'Careers', 'uscs-site' ),
	'/contact-us/'              => __( 'Contact Us', 'uscs-site' ),
);
?>

<footer id="colophon" class="site-footer">

	<div class="footer-crisis">
		<div class="container d-flex flex-wrap align-items-center gap-2 gap-md-3">
			<span class="crisis-icon" aria-hidden="true"><?php echo uscs_site_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<p class="mb-0">
				<strong><?php esc_html_e( 'In crisis or need to talk now?', 'uscs-site' ); ?></strong>
				<?php esc_html_e( 'Call or text', 'uscs-site' ); ?> <a href="tel:988">988</a>
				<?php esc_html_e( '(Suicide & Crisis Lifeline, 24/7) or chat at', 'uscs-site' ); ?>
				<a href="https://988lifeline.org/" target="_blank" rel="noopener">988lifeline.org</a>.
				<?php esc_html_e( 'In an emergency, call', 'uscs-site' ); ?> <a href="tel:911">911</a>.
			</p>
		</div>
	</div>

	<div class="footer-main">
		<div class="container">

			<?php if ( is_active_sidebar( 'third_widget_area' ) ) : ?>
				<div class="footer-widgets mb-4"><?php dynamic_sidebar( 'third_widget_area' ); ?></div>
			<?php endif; ?>

			<div class="row gy-5">

				<div class="col-lg-3 footer-about reveal">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo" rel="home">
						<img src="<?php echo esc_url( get_theme_file_uri( 'img/logo/logo.png' ) ); ?>" width="300" height="95" alt="<?php esc_attr_e( 'USCS Behavioral Health – home', 'uscs-site' ); ?>" loading="lazy">
					</a>
					<p class="mt-3">
						<?php esc_html_e( 'A full spectrum of mental health services for children, adolescents, adults and families in Malta and Niskayuna, New York.', 'uscs-site' ); ?>
					</p>
					<div class="footer-cta d-flex flex-wrap gap-2">
						<a href="<?php echo esc_url( home_url( '/become-a-patient/' ) ); ?>" class="btn btn-danger btn-lift"><?php esc_html_e( 'Become a Patient', 'uscs-site' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/refer-a-patient/' ) ); ?>" class="btn btn-outline-light btn-lift"><?php esc_html_e( 'Refer a Patient', 'uscs-site' ); ?></a>
					</div>
				</div>

				<?php
				$uscs_i = 1;
				foreach ( uscs_site_locations() as $uscs_loc ) :
					?>
					<div class="col-sm-6 col-lg-3 footer-location reveal" style="--reveal-delay:<?php echo esc_attr( ( $uscs_i++ ) * 0.1 ); ?>s">
						<h2 class="footer-heading"><?php echo esc_html( $uscs_loc['name'] ); ?> <?php esc_html_e( 'Office', 'uscs-site' ); ?></h2>
						<address class="mb-2">
							<a href="<?php echo esc_url( $uscs_loc['map_url'] ); ?>" target="_blank" rel="noopener" class="footer-address">
								<?php echo uscs_site_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<span>
									<?php echo esc_html( $uscs_loc['street'] ); ?><br>
									<?php if ( $uscs_loc['suite'] ) : ?>
										<?php echo esc_html( $uscs_loc['suite'] ); ?><br>
									<?php endif; ?>
									<?php echo esc_html( $uscs_loc['city'] ); ?>
								</span>
							</a>
						</address>
						<ul class="list-unstyled footer-contact mb-0">
							<li>
								<a href="<?php echo esc_url( uscs_site_tel( $uscs_loc['phone'] ) ); ?>">
									<?php echo uscs_site_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<span class="visually-hidden"><?php esc_html_e( 'Phone:', 'uscs-site' ); ?></span>
									<?php echo esc_html( $uscs_loc['phone'] ); ?>
								</a>
							</li>
							<li class="footer-fax">
								<?php echo uscs_site_icon( 'fax' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<span class="visually-hidden"><?php esc_html_e( 'Fax:', 'uscs-site' ); ?></span>
								<?php echo esc_html( $uscs_loc['fax'] ); ?> <small>(<?php esc_html_e( 'fax', 'uscs-site' ); ?>)</small>
							</li>
						</ul>
					</div>
				<?php endforeach; ?>

				<nav class="col-sm-6 col-lg-3 footer-links reveal" style="--reveal-delay:.3s" aria-labelledby="footer-links-heading">
					<h2 class="footer-heading" id="footer-links-heading"><?php esc_html_e( 'Quick Links', 'uscs-site' ); ?></h2>
					<?php
					if ( has_nav_menu( 'footer-menu' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer-menu',
								'container'      => false,
								'menu_class'     => 'list-unstyled footer-menu',
								'depth'          => 1,
							)
						);
					} else {
						echo '<ul class="list-unstyled footer-menu">';
						foreach ( $uscs_quick_links as $uscs_path => $uscs_label ) {
							printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( $uscs_path ) ), esc_html( $uscs_label ) );
						}
						echo '</ul>';
					}
					?>
				</nav>

			</div>
		</div>
	</div>

	<div class="bootscore-info footer-bottom">
		<div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
			<small>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'uscs-site' ); ?></small>
			<?php if ( function_exists( 'get_the_privacy_policy_link' ) ) : ?>
				<small><?php the_privacy_policy_link(); ?></small>
			<?php endif; ?>
		</div>
	</div>

</footer>

<a href="#page" class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'uscs-site' ); ?>">
	<?php echo uscs_site_icon( 'up' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</a>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
