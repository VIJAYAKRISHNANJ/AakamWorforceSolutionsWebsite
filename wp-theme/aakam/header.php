<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'aakam' ); ?></a>
<header class="site-header">
<div class="container">
<nav class="nav-bar" aria-label="<?php esc_attr_e( 'Main', 'aakam' ); ?>">
<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'home', 'aakam' ) ); ?>">
<?php if ( has_custom_logo() ) : ?>
	<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'class' => 'brand-name-img', 'alt' => '' ) ); ?>
<?php else : ?>
	<img class="brand-symbol" src="<?php echo esc_url( AAKAM_URI . '/assets/images/logo-symbol.webp' ); ?>" alt="" width="56" height="56">
	<img class="brand-name-img" src="<?php echo esc_url( AAKAM_URI . '/assets/images/logo-name-light.webp' ); ?>" alt="" width="128" height="60">
<?php endif; ?>
</a>
<button class="menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'aakam' ); ?>" aria-expanded="false" aria-controls="nav-links"><?php echo aakam_menu_icon(); // phpcs:ignore -- static SVG. ?></button>
<ul class="nav-links" id="nav-links">
<?php
if ( has_nav_menu( 'primary' ) ) {
	wp_nav_menu( array(
		'theme_location' => 'primary',
		'container'      => false,
		'items_wrap'     => '%3$s',
		'depth'          => 1,
	) );
} else {
	aakam_fallback_menu();
}
$btn = aakam_opt( 'header_btn' );
if ( $btn ) :
	$btn_url = aakam_link( aakam_opt( 'header_btn_url' ) );
	$current = untrailingslashit( $btn_url ) === untrailingslashit( home_url( add_query_arg( array() ) ) );
	?>
<li><a class="nav-cta" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $btn ); ?></a></li>
<?php endif; ?>
</ul>
</nav>
</div>
</header>
<main id="main">
