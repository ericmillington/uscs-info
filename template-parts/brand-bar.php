<?php
/**
 * Logo + phone numbers bar shown at the top of interior pages.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="row align-items-center brand-bar">
	<div class="col-md-5 col-lg-4">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-logo" rel="home">
			<img src="<?php echo esc_url( get_theme_file_uri( 'img/logo/logo.png' ) ); ?>" width="300" height="95" alt="<?php esc_attr_e( 'USCS Behavioral Health – home', 'uscs-site' ); ?>">
		</a>
	</div>
	<div class="col-md-7 col-lg-8 text-md-end">
		<p class="larger-text brand-phones mb-0">
			<?php foreach ( uscs_site_phone_order() as $uscs_loc ) : ?>
				<span class="d-block">
					<span class="home-highlight"><?php echo esc_html( $uscs_loc['name'] ); ?>, NY</span>
					<a href="<?php echo esc_url( uscs_site_tel( $uscs_loc['phone'] ) ); ?>" class="phone-link"><?php echo esc_html( $uscs_loc['phone'] ); ?></a>
				</span>
			<?php endforeach; ?>
		</p>
	</div>
</div>
