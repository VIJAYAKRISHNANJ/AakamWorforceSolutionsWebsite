</main>
<footer class="site-footer">
<div class="container footer-grid">
<div>
<img src="<?php echo esc_url( AAKAM_URI . '/assets/images/logo-name.webp' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="200" height="94" loading="lazy" style="background:#FFFFFF;border-radius:16px;padding:8px 12px;width:200px;height:auto">
<p style="margin-top:14px;font-size:14px;line-height:1.6"><?php echo esc_html( aakam_opt( 'tagline' ) ); ?></p>
</div>
<div><h2><?php esc_html_e( 'Pages', 'aakam' ); ?></h2>
<?php
if ( has_nav_menu( 'footer' ) ) {
	wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) );
} else {
	echo '<ul>';
	aakam_fallback_menu();
	echo '<li><a href="' . esc_url( home_url( '/#faq' ) ) . '">' . esc_html__( 'FAQ', 'aakam' ) . '</a></li></ul>';
}
?>
</div>
<div><h2><?php esc_html_e( 'Our services', 'aakam' ); ?></h2><ul>
<?php foreach ( array_slice( aakam_get_services(), 0, 6 ) as $s ) : ?>
<li><a href="<?php echo esc_url( aakam_page_url( 'services' ) . '#' . $s->post_name ); ?>"><?php echo esc_html( get_the_title( $s ) ); ?></a></li>
<?php endforeach; ?>
</ul></div>
<div><h2><?php esc_html_e( 'Contact', 'aakam' ); ?></h2><ul>
<li><a href="tel:<?php echo esc_attr( aakam_tel() ); ?>"><?php echo esc_html( aakam_opt( 'phone' ) ); ?></a></li>
<li><a href="mailto:<?php echo esc_attr( aakam_opt( 'email' ) ); ?>"><?php echo esc_html( aakam_opt( 'email' ) ); ?></a></li>
<li><?php echo esc_html( aakam_opt( 'office' ) ); ?></li>
<?php
$social = array();
if ( aakam_opt( 'linkedin' ) ) {
	$social[] = '<a href="' . esc_url( aakam_opt( 'linkedin' ) ) . '" rel="noopener" target="_blank">LinkedIn</a>';
}
if ( aakam_opt( 'instagram' ) ) {
	$social[] = '<a href="' . esc_url( aakam_opt( 'instagram' ) ) . '" rel="noopener" target="_blank">Instagram</a>';
}
if ( $social ) {
	echo '<li>' . implode( ' · ', $social ) . '</li>'; // phpcs:ignore -- escaped above.
}
?>
</ul></div>
</div>
<div class="container footer-bottom"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'aakam' ); ?></span>
<?php $privacy = get_privacy_policy_url(); if ( $privacy ) : ?><span><a href="<?php echo esc_url( $privacy ); ?>"><?php esc_html_e( 'Privacy Policy', 'aakam' ); ?></a></span><?php endif; ?></div>
</footer>
<?php if ( aakam_opt( 'whatsapp' ) ) : ?>
<a class="wa-float" href="<?php echo esc_url( aakam_wa() ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat with us on WhatsApp', 'aakam' ); ?>"><?php echo aakam_wa_icon(); // phpcs:ignore -- static SVG. ?></a>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
