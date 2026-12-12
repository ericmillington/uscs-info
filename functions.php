<?php
/**
 * USCS theme functions.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

define( 'USCS_SITE_VERSION', '4.0.0' );

/**
 * Includes.
 */
foreach ( array( 'customizer', 'security', 'locations', 'class-uscs-nav-walker' ) as $uscs_site_inc ) {
	$uscs_site_inc_file = __DIR__ . '/inc/' . $uscs_site_inc . '.php';
	if ( is_readable( $uscs_site_inc_file ) ) {
		require_once $uscs_site_inc_file;
	}
}
unset( $uscs_site_inc, $uscs_site_inc_file );

/**
 * General theme settings.
 *
 * @return void
 */
function uscs_site_setup_theme() {
	load_theme_textdomain( 'uscs-site', __DIR__ . '/languages' );

	global $content_width;
	if ( ! isset( $content_width ) ) {
		$content_width = 800;
	}

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style', 'navigation-widgets' )
	);
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style-editor.css' );

	register_nav_menus(
		array(
			'main-menu'   => __( 'Main Navigation Menu', 'uscs-site' ),
			'footer-menu' => __( 'Footer Menu', 'uscs-site' ),
		)
	);

	add_filter( 'use_default_gallery_style', '__return_false' );
}
add_action( 'after_setup_theme', 'uscs_site_setup_theme' );

/**
 * Default media settings, written once when the theme is activated
 * (previously these were rewritten to the database on every page load).
 *
 * @return void
 */
function uscs_site_on_activate() {
	update_option( 'image_default_align', 'none' );
	update_option( 'image_default_link_type', 'none' );
	update_option( 'image_default_size', 'large' );
}
add_action( 'after_switch_theme', 'uscs_site_on_activate' );

// Disable the Block Directory (installing plugins from inside the editor).
remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );

/**
 * Styles and scripts.
 *
 * @return void
 */
function uscs_site_scripts_loader() {
	$ver = USCS_SITE_VERSION;

	wp_enqueue_style( 'uscs-fonts', 'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'uscs-main', get_theme_file_uri( 'assets/dist/main.css' ), array(), $ver );
	wp_enqueue_style( 'uscs-site', get_theme_file_uri( 'css/site-styles.css' ), array( 'uscs-main' ), $ver );
	wp_enqueue_style( 'uscs-enhancements', get_theme_file_uri( 'css/enhancements.css' ), array( 'uscs-site' ), $ver );

	if ( is_rtl() ) {
		wp_enqueue_style( 'uscs-rtl', get_theme_file_uri( 'assets/dist/rtl.css' ), array( 'uscs-main' ), $ver );
	}

	wp_enqueue_script( 'uscs-bootstrap', get_theme_file_uri( 'assets/dist/main.bundle.js' ), array(), $ver, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_enqueue_script( 'uscs-site', get_theme_file_uri( 'js/site.js' ), array(), $ver, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'uscs_site_scripts_loader' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type.
 * @return array
 */
function uscs_site_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'uscs_site_resource_hints', 10, 2 );

/**
 * Mark the document as JS-capable before paint, so scroll animations
 * never hide content for visitors without JavaScript.
 *
 * @return void
 */
function uscs_site_js_class() {
	echo "<script>document.documentElement.classList.add('js');</script>\n";
}
add_action( 'wp_head', 'uscs_site_js_class', 0 );

/**
 * Favicon fallback when no Site Icon is set in the Customizer.
 *
 * @return void
 */
function uscs_site_favicon() {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'img/favicon/puzzle-piece.ico' ) ) );
	}
}
add_action( 'wp_head', 'uscs_site_favicon', 5 );

/**
 * Widget areas.
 *
 * @return void
 */
function uscs_site_widgets_init() {
	$shared = array(
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	);
	register_sidebar( array_merge( $shared, array( 'name' => __( 'Primary Widget Area (Sidebar)', 'uscs-site' ), 'id' => 'primary_widget_area' ) ) );
	register_sidebar( array_merge( $shared, array( 'name' => __( 'Footer Widget Area', 'uscs-site' ), 'id' => 'third_widget_area', 'description' => __( 'Optional. Appears above the footer columns.', 'uscs-site' ) ) ) );
}
add_action( 'widgets_init', 'uscs_site_widgets_init' );

/**
 * Comments are switched off site-wide: a counseling practice site has no use
 * for them and they are a common spam and privacy risk. Return false from the
 * `uscs_site_disable_comments` filter to turn them back on.
 *
 * @param bool $open Whether comments are open.
 * @return bool
 */
function uscs_site_comments_open( $open ) {
	return apply_filters( 'uscs_site_disable_comments', true ) ? false : $open;
}
add_filter( 'comments_open', 'uscs_site_comments_open', 20 );
add_filter( 'pings_open', 'uscs_site_comments_open', 20 );

/**
 * Hide existing comments too when comments are disabled.
 *
 * @param array $comments Comments.
 * @return array
 */
function uscs_site_hide_comments( $comments ) {
	return apply_filters( 'uscs_site_disable_comments', true ) ? array() : $comments;
}
add_filter( 'comments_array', 'uscs_site_hide_comments', 20 );

/**
 * Report zero comments when comments are disabled.
 *
 * @param int $count Comment count.
 * @return int
 */
function uscs_site_comment_count( $count ) {
	return apply_filters( 'uscs_site_disable_comments', true ) ? 0 : $count;
}
add_filter( 'get_comments_number', 'uscs_site_comment_count', 20 );

/**
 * Bootstrap badge style for edit links.
 *
 * @param string $link Edit link HTML.
 * @return string
 */
function uscs_site_custom_edit_post_link( $link ) {
	return str_replace( 'class="post-edit-link"', 'class="post-edit-link badge bg-secondary"', $link );
}
add_filter( 'edit_post_link', 'uscs_site_custom_edit_post_link' );

/**
 * Responsive oEmbed wrapper.
 *
 * @param string $html Embed HTML.
 * @return string
 */
function uscs_site_oembed_filter( $html ) {
	return '<div class="ratio ratio-16x9">' . $html . '</div>';
}
add_filter( 'embed_oembed_html', 'uscs_site_oembed_filter', 10 );

/**
 * Previous / next navigation for archives.
 *
 * @param string $nav_id Element ID.
 * @return void
 */
function uscs_site_content_nav( $nav_id ) {
	global $wp_query;

	if ( $wp_query->max_num_pages > 1 ) {
		?>
		<nav id="<?php echo esc_attr( $nav_id ); ?>" class="d-flex mb-4 justify-content-between" aria-label="<?php esc_attr_e( 'Posts navigation', 'uscs-site' ); ?>">
			<div><?php next_posts_link( '<span aria-hidden="true">&larr;</span> ' . esc_html__( 'Older posts', 'uscs-site' ) ); ?></div>
			<div><?php previous_posts_link( esc_html__( 'Newer posts', 'uscs-site' ) . ' <span aria-hidden="true">&rarr;</span>' ); ?></div>
		</nav>
		<?php
	}
}

/**
 * Button classes for posts navigation links.
 *
 * @return string
 */
function uscs_site_posts_link_attributes() {
	return 'class="btn btn-secondary btn-lg"';
}
add_filter( 'next_posts_link_attributes', 'uscs_site_posts_link_attributes' );
add_filter( 'previous_posts_link_attributes', 'uscs_site_posts_link_attributes' );

/**
 * "Posted on" meta line.
 *
 * @return void
 */
function uscs_site_article_posted_on() {
	printf(
		'<span class="sep">%1$s </span><a href="%2$s" rel="bookmark"><time class="entry-date" datetime="%3$s">%4$s</time></a>',
		esc_html__( 'Posted on', 'uscs-site' ),
		esc_url( get_permalink() ),
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() )
	);
}

/**
 * Password-protected post form (Bootstrap 5 markup).
 *
 * @return string
 */
function uscs_site_password_form() {
	$post  = get_post();
	$label = 'pwbox-' . ( empty( $post->ID ) ? wp_rand() : (int) $post->ID );

	$output  = '<form action="' . esc_url( site_url( 'wp-login.php?action=postpass', 'login_post' ) ) . '" method="post" class="post-password-form my-4">';
	$output .= '<p class="alert alert-warning">' . esc_html__( 'This content is password protected. To view it please enter your password below.', 'uscs-site' ) . '</p>';
	$output .= '<label class="visually-hidden" for="' . esc_attr( $label ) . '">' . esc_html__( 'Password', 'uscs-site' ) . '</label>';
	$output .= '<div class="input-group" style="max-width:28rem">';
	$output .= '<input type="password" name="post_password" id="' . esc_attr( $label ) . '" placeholder="' . esc_attr__( 'Password', 'uscs-site' ) . '" class="form-control" autocomplete="current-password" />';
	$output .= '<button type="submit" class="btn btn-primary">' . esc_html__( 'Submit', 'uscs-site' ) . '</button>';
	$output .= '</div></form>';

	return $output;
}
add_filter( 'the_password_form', 'uscs_site_password_form' );

/**
 * Inline SVG icons used by the theme (no icon font needed).
 *
 * @param string $name Icon name.
 * @return string Safe SVG markup.
 */
function uscs_site_icon( $name ) {
	$paths = array(
		'phone'  => '<path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>',
		'fax'    => '<path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/>',
		'pin'    => '<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>',
		'menu'   => '<path d="M3 6h18v2H3zm0 5h18v2H3zm0 5h18v2H3z"/>',
		'arrow'  => '<path d="M13.2 5.3 19.9 12l-6.7 6.7-1.4-1.4 4.3-4.3H4v-2h12.1l-4.3-4.3z"/>',
		'up'     => '<path d="M12 4.6 4.6 12 6 13.4l5-5V20h2V8.4l5 5 1.4-1.4z"/>',
		'heart'  => '<path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return '<svg class="uscs-icon uscs-icon-' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="1em" height="1em" fill="currentColor" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}
