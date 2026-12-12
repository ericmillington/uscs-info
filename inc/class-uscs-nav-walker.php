<?php
/**
 * Bootstrap 5 nav walker (moved out of header.php and escaped).
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bootstrap 5 menu walker with dropdown support.
 */
class USCS_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Current item, used to read dropdown alignment classes.
	 *
	 * @var WP_Post|null
	 */
	private $current_item;

	/**
	 * Allowed dropdown alignment classes.
	 *
	 * @var string[]
	 */
	private $alignment_classes = array(
		'dropdown-menu-start',
		'dropdown-menu-end',
		'dropdown-menu-sm-start',
		'dropdown-menu-sm-end',
		'dropdown-menu-md-start',
		'dropdown-menu-md-end',
		'dropdown-menu-lg-start',
		'dropdown-menu-lg-end',
		'dropdown-menu-xl-start',
		'dropdown-menu-xl-end',
		'dropdown-menu-xxl-start',
		'dropdown-menu-xxl-end',
	);

	/**
	 * Start a submenu.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 * @return void
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$classes = array( 'dropdown-menu', 'depth_' . (int) $depth );
		if ( $depth > 0 ) {
			$classes[] = 'sub-menu';
		}
		if ( $this->current_item && is_array( $this->current_item->classes ) ) {
			$classes = array_merge( $classes, array_intersect( $this->current_item->classes, $this->alignment_classes ) );
		}
		$output .= "\n" . str_repeat( "\t", $depth ) . '<ul class="' . esc_attr( implode( ' ', $classes ) ) . '">' . "\n";
	}

	/**
	 * Start a menu item.
	 *
	 * @param string   $output Output.
	 * @param WP_Post  $item   Item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 * @param int      $id     ID.
	 * @return void
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$this->current_item = $item;

		$has_children = ! empty( $args->walker ) && $args->walker->has_children;
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[]    = 'nav-item';
		$classes[]    = 'nav-item-' . (int) $item->ID;
		if ( $has_children ) {
			$classes[] = 'dropdown';
		}

		$class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
		$li_id       = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );

		$output .= str_repeat( "\t", $depth ) . '<li' . ( $li_id ? ' id="' . esc_attr( $li_id ) . '"' : '' ) . ' class="' . esc_attr( $class_names ) . '">';

		$is_active = $item->current || $item->current_item_ancestor
			|| in_array( 'current_page_parent', $classes, true )
			|| in_array( 'current-post-ancestor', $classes, true );

		$link_classes = array( $depth > 0 ? 'dropdown-item' : 'nav-link' );
		if ( $is_active ) {
			$link_classes[] = 'active';
		}

		$atts = array(
			'href'  => ! empty( $item->url ) ? $item->url : '#',
			'title' => ! empty( $item->attr_title ) ? $item->attr_title : '',
			'class' => '',
		);
		if ( ! empty( $item->target ) ) {
			$atts['target'] = $item->target;
			$atts['rel']    = trim( ( $item->xfn ?? '' ) . ( '_blank' === $item->target ? ' noopener' : '' ) );
		} elseif ( ! empty( $item->xfn ) ) {
			$atts['rel'] = $item->xfn;
		}
		if ( $item->current ) {
			$atts['aria-current'] = 'page';
		}
		if ( $has_children && 0 === $depth ) {
			$link_classes[]          = 'dropdown-toggle';
			$atts['role']            = 'button';
			$atts['data-bs-toggle']  = 'dropdown';
			$atts['aria-expanded']   = 'false';
		}
		$atts['class'] = implode( ' ', $link_classes );

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( '' === $value || null === $value ) {
				continue;
			}
			$value       = 'href' === $attr ? esc_url( $value ) : esc_attr( $value );
			$attributes .= ' ' . esc_attr( $attr ) . '="' . $value . '"';
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$item_output  = $args->before ?? '';
		$item_output .= '<a' . $attributes . '>';
		$item_output .= ( $args->link_before ?? '' ) . wp_kses_post( $title ) . ( $args->link_after ?? '' );
		$item_output .= '</a>';
		$item_output .= $args->after ?? '';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}
}
