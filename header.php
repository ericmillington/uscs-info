<?php
/**
 * Site header.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#189146">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link visually-hidden-focusable" href="#main"><?php esc_html_e( 'Skip to content', 'uscs-site' ); ?></a>

<div id="page" class="site">

	<header id="masthead" class="site-header">
		<nav id="nav-main" class="navbar navbar-expand-lg site-navbar" aria-label="<?php esc_attr_e( 'Main', 'uscs-site' ); ?>">
			<div class="container">

				<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvas-navbar" aria-labelledby="offcanvas-navbar-label">
					<div class="offcanvas-header">
						<span class="h5 mb-0" id="offcanvas-navbar-label"><?php esc_html_e( 'Menu', 'uscs-site' ); ?></span>
						<button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="<?php esc_attr_e( 'Close menu', 'uscs-site' ); ?>"></button>
					</div>
					<div class="offcanvas-body">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'main-menu',
								'container'      => false,
								'menu_class'     => '',
								'fallback_cb'    => '__return_false',
								'items_wrap'     => '<ul id="primary-menu" class="navbar-nav %2$s">%3$s</ul>',
								'depth'          => 2,
								'walker'         => new USCS_Nav_Walker(),
							)
						);
						?>
						<div class="offcanvas-contact d-lg-none">
							<?php foreach ( uscs_site_phone_order() as $uscs_loc ) : ?>
								<a href="<?php echo esc_url( uscs_site_tel( $uscs_loc['phone'] ) ); ?>">
									<?php echo uscs_site_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
									<span><?php echo esc_html( $uscs_loc['name'] ); ?></span> <?php echo esc_html( $uscs_loc['phone'] ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<button class="navbar-toggler-btn d-lg-none ms-auto" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvas-navbar" aria-controls="offcanvas-navbar" aria-label="<?php esc_attr_e( 'Open menu', 'uscs-site' ); ?>">
					<?php echo uscs_site_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
					<span><?php esc_html_e( 'Menu', 'uscs-site' ); ?></span>
				</button>

			</div>
		</nav>
	</header>
