<?php
/**
 * Template Name: Homepage
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

get_header();

$uscs_img = static function ( $file ) {
	return esc_url( get_theme_file_uri( 'img/' . $file ) );
};
?>
<main id="main" class="site-main">

	<section class="home-hero">
		<div class="container">
			<div class="row align-items-center header-spacing">

				<div class="col-md-6 center-for-phone">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-logo reveal" rel="home">
						<img src="<?php echo $uscs_img( 'logo/logo.svg' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" width="300" height="94" alt="<?php esc_attr_e( 'USCS Behavioral Health – Union Counseling', 'uscs-site' ); ?>">
					</a>

					<h1 class="visually-hidden"><?php bloginfo( 'name' ); ?></h1>

					<p class="homepage-copy reveal" style="--reveal-delay:.1s">
						<?php
						printf(
							/* translators: %s: practice name */
							esc_html__( 'Providers at %s locations cover a full spectrum of mental health services to children, adolescents, adults and families. We have offices conveniently located in Malta and Niskayuna.', 'uscs-site' ),
							'<span class="home-highlight">Union Counseling</span>' // phpcs:ignore WordPress.Security.EscapeOutput
						);
						?>
					</p>

					<p class="larger-text home-phones reveal" style="--reveal-delay:.2s">
						<?php foreach ( uscs_site_phone_order() as $uscs_loc ) : ?>
							<span class="d-block">
								<span class="home-highlight"><?php echo esc_html( $uscs_loc['name'] ); ?>, NY</span>
								<a href="<?php echo esc_url( uscs_site_tel( $uscs_loc['phone'] ) ); ?>" class="phone-link"><?php echo esc_html( $uscs_loc['phone'] ); ?></a>
							</span>
						<?php endforeach; ?>
					</p>

					<div class="btn-group-lg button-padding hero-actions reveal" style="--reveal-delay:.3s">
						<a href="<?php echo esc_url( home_url( '/become-a-patient/' ) ); ?>" class="btn btn-danger btn-lift"><?php esc_html_e( 'Become a Patient', 'uscs-site' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/refer-a-patient/' ) ); ?>" class="btn btn-primary btn-lift"><?php esc_html_e( 'Refer a Patient', 'uscs-site' ); ?></a>
					</div>
				</div>

				<div class="col-md-6 center-for-phone hero-art">
					<picture class="reveal reveal-zoom" style="--reveal-delay:.15s">
						<source type="image/webp" srcset="<?php echo $uscs_img( 'uscs-puzzle-man-600.webp' ); // phpcs:ignore ?> 600w, <?php echo $uscs_img( 'uscs-puzzle-man-900.webp' ); // phpcs:ignore ?> 900w" sizes="(min-width: 768px) 450px, 75vw">
						<img class="img-fluid puzzle-guy" src="<?php echo $uscs_img( 'uscs-puzzle-man-900.jpg' ); // phpcs:ignore ?>" srcset="<?php echo $uscs_img( 'uscs-puzzle-man-600.jpg' ); // phpcs:ignore ?> 600w, <?php echo $uscs_img( 'uscs-puzzle-man-900.jpg' ); // phpcs:ignore ?> 900w" sizes="(min-width: 768px) 450px, 75vw" width="900" height="879" alt="" fetchpriority="high">
					</picture>
				</div>

			</div>
		</div>
	</section>

	<section class="locations header-spacing" aria-labelledby="locations-heading">
		<div class="container">
			<h2 id="locations-heading" class="visually-hidden"><?php esc_html_e( 'Our offices', 'uscs-site' ); ?></h2>
			<div class="row gy-4">
				<?php
				$uscs_i = 0;
				foreach ( uscs_site_locations() as $uscs_loc ) :
					?>
					<div class="col-md-6 reveal" style="--reveal-delay:<?php echo esc_attr( ( $uscs_i++ ) * 0.12 ); ?>s">
						<div class="row align-items-center location-card">
							<div class="col-4">
								<a class="map-link map-thumb" href="<?php echo esc_url( $uscs_loc['map_url'] ); ?>" target="_blank" rel="noopener">
									<img src="<?php echo esc_url( home_url( $uscs_loc['image'] ) ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: %s: office name */ __( 'Map of the %s office (opens Google Maps)', 'uscs-site' ), $uscs_loc['name'] ) ); ?>" class="rounded-circle img-fluid" width="215" height="215" loading="lazy">
								</a>
							</div>
							<div class="col-8">
								<p>
									<span class="name-highlight"><?php echo esc_html( $uscs_loc['name'] ); ?> <?php esc_html_e( 'Location', 'uscs-site' ); ?></span><br>
									<?php echo esc_html( $uscs_loc['street'] ); ?><br>
									<?php if ( $uscs_loc['suite'] ) : ?>
										<?php echo esc_html( $uscs_loc['suite'] ); ?><br>
									<?php endif; ?>
									<?php echo esc_html( $uscs_loc['city'] ); ?><br>
									<a class="map-link locations-link" href="<?php echo esc_url( $uscs_loc['map_url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View Map', 'uscs-site' ); ?></a>
								</p>
								<p class="mb-0">
									<strong><?php esc_html_e( 'Phone:', 'uscs-site' ); ?></strong> <a class="locations-link" href="<?php echo esc_url( uscs_site_tel( $uscs_loc['phone'] ) ); ?>"><?php echo esc_html( $uscs_loc['phone'] ); ?></a><br>
									<strong><?php esc_html_e( 'Fax:', 'uscs-site' ); ?></strong> <?php echo esc_html( $uscs_loc['fax'] ); ?>
								</p>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

</main>
<?php
get_footer();
