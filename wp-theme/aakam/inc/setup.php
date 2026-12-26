<?php
/**
 * Theme setup: supports, menus, styles, scripts and block styles.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'aakam', AAKAM_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/site.css', 'assets/css/wp.css', 'assets/css/editor.css' ) );

	add_theme_support( 'editor-color-palette', array(
		array( 'name' => 'Brown', 'slug' => 'brown', 'color' => '#4A0F1E' ),
		array( 'name' => 'Card brown', 'slug' => 'card', 'color' => '#5A1626' ),
		array( 'name' => 'Dark brown', 'slug' => 'brown-dark', 'color' => '#2E0811' ),
		array( 'name' => 'Yellow', 'slug' => 'yellow', 'color' => '#F5C518' ),
		array( 'name' => 'White', 'slug' => 'white', 'color' => '#FFFFFF' ),
		array( 'name' => 'Soft text', 'slug' => 'soft', 'color' => '#E3C9CF' ),
	) );

	add_image_size( 'aakam-card', 800, 500, true );

	register_nav_menus( array(
		'primary' => __( 'Main menu', 'aakam' ),
		'footer'  => __( 'Footer menu', 'aakam' ),
	) );

	// Pages get a short "intro" (excerpt) shown under the page title.
	add_post_type_support( 'page', 'excerpt' );
} );

/** Version string for a theme file: changes whenever the file changes, so browsers fetch the new copy. */
function aakam_asset_ver( $file ) {
	$path = AAKAM_DIR . '/' . $file;
	return file_exists( $path ) ? AAKAM_VERSION . '.' . filemtime( $path ) : AAKAM_VERSION;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'aakam-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Mulish:wght@600;700;800&family=Cormorant:ital,wght@1,500;1,600&display=swap', array(), null );
	wp_enqueue_style( 'aakam-site', AAKAM_URI . '/assets/css/site.css', array(), aakam_asset_ver( 'assets/css/site.css' ) );
	wp_enqueue_style( 'aakam-wp', AAKAM_URI . '/assets/css/wp.css', array( 'aakam-site' ), aakam_asset_ver( 'assets/css/wp.css' ) );
	wp_enqueue_script( 'aakam-site', AAKAM_URI . '/assets/js/site.js', array(), aakam_asset_ver( 'assets/js/site.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script( 'aakam-site', 'aakamForm', array(
		'url'   => admin_url( 'admin-ajax.php' ),
		'nonce' => wp_create_nonce( 'aakam_contact' ),
		'fail'  => sprintf(
			/* translators: 1: phone number, 2: email */
			__( 'Sorry, your message could not be sent. Please call %1$s or email %2$s.', 'aakam' ),
			aakam_opt( 'phone' ),
			aakam_opt( 'email' )
		),
	) );
} );

add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_style( 'aakam-editor-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Mulish:wght@600;700;800&family=Cormorant:ital,wght@1,500;1,600&display=swap', array(), null );
} );

// Preconnect for Google Fonts.
add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

// Favicon fallback when no Site Icon is set in Customizer.
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( AAKAM_URI . '/assets/images/favicon-32.png' ) . '">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( AAKAM_URI . '/assets/images/apple-touch-icon.png' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#4A0F1E">' . "\n";
}, 5 );

// Google Analytics (GA4) — ID set in Customizer.
add_action( 'wp_head', function () {
	$id = trim( (string) aakam_opt( 'ga_id' ) );
	if ( ! $id || is_user_logged_in() ) {
		return;
	}
	if ( ! preg_match( '/^G-[A-Z0-9]+$/', $id ) ) {
		return;
	}
	echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr( $id ) . '"></script>' . "\n";
	echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . esc_js( $id ) . "');</script>\n";
}, 20 );

// Basic security headers.
add_action( 'send_headers', function () {
	if ( is_admin() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
} );

// Block styles the client can pick for Group blocks (cards in the brand colours).
add_action( 'init', function () {
	$styles = array(
		'tile-white' => 'Brown card',
		'tile-wine'  => 'Brown card with yellow edge',
		'tile-deep'  => 'Dark brown card',
		'tile-gold'  => 'Yellow card',
	);
	foreach ( $styles as $name => $label ) {
		register_block_style( 'core/group', array( 'name' => $name, 'label' => $label ) );
	}
	register_block_style( 'core/paragraph', array( 'name' => 'eyebrow', 'label' => 'Small yellow label' ) );
	register_block_style( 'core/paragraph', array( 'name' => 'stat', 'label' => 'Big number' ) );
	register_block_style( 'core/gallery', array( 'name' => 'bento', 'label' => 'Bento gallery' ) );
} );

// Shorter, cleaner excerpts.
add_filter( 'excerpt_length', function () {
	return 26;
} );
add_filter( 'excerpt_more', function () {
	return '…';
} );

// Body class for pages using the full-width hero.
add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'aakam';
	return $classes;
} );

// Archive titles without the "Category:" / "Tag:" prefix.
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
