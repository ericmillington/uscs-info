<?php
/**
 * Office locations: one source of truth for the homepage, page header and footer.
 * Update phone numbers or addresses here and they change everywhere.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Office data.
 *
 * @return array[]
 */
function uscs_site_locations() {
	$locations = array(
		'niskayuna' => array(
			'name'    => 'Niskayuna',
			'street'  => '2310 Nott Street East',
			'suite'   => '',
			'city'    => 'Niskayuna, NY 12309',
			'phone'   => '(518) 374-6263',
			'fax'     => '(518) 374-1778',
			'map_url' => 'https://maps.app.goo.gl/72ob7VfKzcYkaDYJ8',
			'image'   => '/wp-content/uploads/2023/07/malta.png',
		),
		'malta'     => array(
			'name'    => 'Malta',
			'street'  => '5 Hemphill Place',
			'suite'   => 'Suite 121',
			'city'    => 'Malta, NY 12020',
			'phone'   => '(518) 289-5072',
			'fax'     => '(518) 289-5225',
			'map_url' => 'https://goo.gl/maps/HT4nnVXzHWZmL3CP8',
			'image'   => '/wp-content/uploads/2023/07/niskayuna.png',
		),
	);

	return apply_filters( 'uscs_site_locations', $locations );
}

/**
 * Phone numbers in the order the site has always listed them (Malta first).
 *
 * @return array[]
 */
function uscs_site_phone_order() {
	$all = uscs_site_locations();
	return array_filter( array( $all['malta'] ?? null, $all['niskayuna'] ?? null ) );
}

/**
 * tel: link for a display phone number.
 *
 * @param string $number Display number.
 * @return string
 */
function uscs_site_tel( $number ) {
	return 'tel:+1' . preg_replace( '/\D+/', '', $number );
}

/**
 * Absolute, scheme-correct URL for an uploads path.
 *
 * @param string $path Site-relative path.
 * @return string
 */
function uscs_site_local_url( $path ) {
	return home_url( $path );
}
