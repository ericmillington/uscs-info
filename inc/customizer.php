<?php
/**
 * Customizer settings.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function uscs_site_customize( $wp_customize ) {
	$wp_customize->add_section(
		'theme_header_section',
		array(
			'title'    => __( 'USCS Theme Options', 'uscs-site' ),
			'priority' => 1000,
		)
	);

	$wp_customize->add_setting(
		'search_enabled',
		array(
			'default'           => '1',
			'sanitize_callback' => 'uscs_site_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'search_enabled',
		array(
			'type'    => 'checkbox',
			'label'   => __( 'Show a search box on “not found” pages', 'uscs-site' ),
			'section' => 'theme_header_section',
		)
	);
}
add_action( 'customize_register', 'uscs_site_customize' );

/**
 * Checkbox sanitizer.
 *
 * @param mixed $value Value.
 * @return string '1' or ''.
 */
function uscs_site_sanitize_checkbox( $value ) {
	return ( true === $value || '1' === $value || 1 === $value ) ? '1' : '';
}
