<?php
/**
 * Theme-level hardening. Nothing here changes how pages look.
 *
 * Server- and wp-config-level steps (DISALLOW_FILE_EDIT, HTTPS redirects,
 * file permissions, login rate limiting) belong outside the theme; see README.md.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stop advertising the WordPress version and unused endpoints in <head>.
 */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'the_generator', '__return_empty_string' );

/**
 * Strip the core version number from core script/style URLs
 * (theme assets keep their own version for cache-busting).
 *
 * @param string $src Asset URL.
 * @return string
 */
function uscs_site_strip_core_version( $src ) {
	if ( $src && false !== strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'uscs_site_strip_core_version', 20 );
add_filter( 'script_loader_src', 'uscs_site_strip_core_version', 20 );

/**
 * XML-RPC is a frequent brute-force target and this site doesn't use it.
 * If you later add Jetpack or a mobile publishing app, remove this line.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Remove the X-Pingback header that advertises xmlrpc.php.
 *
 * @param array $headers Headers.
 * @return array
 */
function uscs_site_remove_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'uscs_site_remove_pingback_header' );

/**
 * Basic security headers on front-end responses.
 *
 * @return void
 */
function uscs_site_security_headers() {
	if ( headers_sent() || is_admin() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()' );
}
add_action( 'send_headers', 'uscs_site_security_headers' );

/**
 * Block username discovery via /?author=N for logged-out visitors.
 *
 * @return void
 */
function uscs_site_block_author_enum() {
	if ( is_admin() || is_user_logged_in() ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['author'] ) || is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'uscs_site_block_author_enum', 1 );

/**
 * Hide the REST API users list from logged-out visitors.
 *
 * @param array $endpoints REST endpoints.
 * @return array
 */
function uscs_site_rest_hide_users( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'uscs_site_rest_hide_users' );

/**
 * Remove usernames from the public user sitemap.
 *
 * @param WP_Sitemaps_Provider $provider Provider.
 * @param string               $name     Provider name.
 * @return WP_Sitemaps_Provider|false
 */
function uscs_site_sitemap_no_users( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'uscs_site_sitemap_no_users', 10, 2 );

/**
 * Generic login error so attackers can't tell whether a username exists.
 *
 * @return string
 */
function uscs_site_login_errors() {
	return esc_html__( 'The username or password is incorrect.', 'uscs-site' );
}
add_filter( 'login_errors', 'uscs_site_login_errors' );

/**
 * Add rel="noopener" to links that open a new tab in post content.
 *
 * @param string $content Post content.
 * @return string
 */
function uscs_site_noopener( $content ) {
	if ( false === strpos( $content, 'target="_blank"' ) ) {
		return $content;
	}
	return preg_replace_callback(
		'/<a\b[^>]*target="_blank"[^>]*>/i',
		static function ( $m ) {
			$tag = $m[0];
			if ( preg_match( '/\brel="([^"]*)"/i', $tag, $rel ) ) {
				return false !== stripos( $rel[1], 'noopener' ) ? $tag : str_replace( $rel[0], 'rel="' . trim( $rel[1] . ' noopener' ) . '"', $tag );
			}
			return substr( $tag, 0, -1 ) . ' rel="noopener">';
		},
		$content
	);
}
add_filter( 'the_content', 'uscs_site_noopener', 99 );

/**
 * Turn off the built-in theme and plugin code editors (same effect as
 * DISALLOW_FILE_EDIT). Admins can still install and update plugins.
 *
 * @param string[] $caps Primitive caps.
 * @param string   $cap  Requested cap.
 * @return string[]
 */
function uscs_site_no_file_editor( $caps, $cap ) {
	if ( in_array( $cap, array( 'edit_themes', 'edit_plugins', 'edit_files' ), true ) ) {
		$caps[] = 'do_not_allow';
	}
	return $caps;
}
add_filter( 'map_meta_cap', 'uscs_site_no_file_editor', 10, 2 );

/**
 * https check that also trusts the usual proxy/CDN header, so hosts that
 * terminate SSL in front of WordPress don't get a redirect loop.
 *
 * @return bool
 */
function uscs_site_is_https() {
	if ( is_ssl() ) {
		return true;
	}
	$proto = isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ) ) : '';
	$cf    = isset( $_SERVER['HTTP_CF_VISITOR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_VISITOR'] ) ) : '';
	return 'https' === $proto || false !== strpos( $cf, 'https' );
}

/**
 * Send visitors who arrive over plain http to the https address,
 * but only when the site itself is configured for https.
 *
 * @return void
 */
function uscs_site_force_https() {
	if ( uscs_site_is_https() || 'https' !== wp_parse_url( home_url(), PHP_URL_SCHEME ) || wp_doing_ajax() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	wp_safe_redirect( 'https://' . $host . '/' . ltrim( $uri, '/' ), 301 );
	exit;
}
add_action( 'template_redirect', 'uscs_site_force_https', 0 );

/**
 * Tell browsers to always use https for this site (HSTS, one year).
 * Sub-domains are deliberately not included.
 *
 * @return void
 */
function uscs_site_hsts() {
	if ( uscs_site_is_https() && ! headers_sent() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
}
add_action( 'send_headers', 'uscs_site_hsts' );
