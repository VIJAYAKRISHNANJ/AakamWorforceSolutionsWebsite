<?php
/**
 * Home page. Top section is edited in Appearance → Customize → Aakam settings.
 * The "Why Aakam" part is the Home page's own content (Pages → Home).
 * Services, blog posts and FAQs come from their own menus in the dashboard.
 */

if ( 'posts' === get_option( 'show_on_front' ) ) {
	// The home page is set to show latest posts: use the blog layout instead.
	get_template_part( 'home' );
	return;
}

get_header();

$hero_img = (int) get_theme_mod( 'aakam_hero_image', 0 );
?>
<section class="hero-full">
<div class="hero-full-grid">
<div>
<?php if ( aakam_opt( 'hero_badge' ) ) : ?><span class="hero-badge"><?php echo esc_html( aakam_opt( 'hero_badge' ) ); ?></span><?php endif; ?>
<h1><?php echo esc_html( aakam_opt( 'hero_before' ) ); ?> <span class="gold"><?php echo esc_html( aakam_opt( 'hero_gold' ) ); ?></span><?php echo esc_html( aakam_opt( 'hero_after' ) ); ?></h1>
<?php if ( aakam_opt( 'hero_lead' ) ) : ?><p class="lead"><?php echo esc_html( aakam_opt( 'hero_lead' ) ); ?></p><?php endif; ?>
<div class="btn-row">
<?php if ( aakam_opt( 'hero_btn1' ) ) : ?><a class="btn btn-gold" href="<?php echo esc_url( aakam_link( aakam_opt( 'hero_btn1_url' ) ) ); ?>"><?php echo esc_html( aakam_opt( 'hero_btn1' ) ); ?></a><?php endif; ?>
<?php if ( aakam_opt( 'hero_btn2' ) ) : ?><a class="btn btn-ghost" href="<?php echo esc_url( aakam_link( aakam_opt( 'hero_btn2_url' ) ) ); ?>"><?php echo esc_html( aakam_opt( 'hero_btn2' ) ); ?></a><?php endif; ?>
</div>
</div>
<div class="hero-circle">
<?php if ( $hero_img ) : ?>
	<div class="hero-circle-inner"><?php echo wp_get_attachment_image( $hero_img, 'large', false, array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?></div>
<?php else : ?>
	<div class="hero-circle-inner hero-circle-logo"><img src="<?php echo esc_url( AAKAM_URI . '/assets/images/logo-mark-hero.webp' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) . ' logo' ); ?>" width="480" height="447" fetchpriority="high"></div>
<?php endif; ?>
</div>
</div>
</section>

<section class="container section-sm" style="padding-top:24px">
<div class="grid grid-3">
<div class="tile tile-gold" style="display:flex;flex-direction:column;justify-content:space-between;gap:12px;min-height:180px">
<span style="font-size:14px;font-weight:700"><?php echo esc_html( aakam_opt( 'stat_label' ) ); ?></span><span class="stat-big"><?php echo esc_html( aakam_opt( 'stat_value' ) ); ?></span>
</div>
<div class="tile tile-white" style="display:flex;flex-direction:column;gap:14px;min-height:180px">
<span style="font-size:14px;font-weight:700;color:#E3C9CF"><?php esc_html_e( 'Who we serve', 'aakam' ); ?></span>
<div class="chips"><?php foreach ( array_filter( array_map( 'trim', explode( ',', aakam_opt( 'serve_list' ) ) ) ) as $who ) : ?><span class="chip"><?php echo esc_html( $who ); ?></span><?php endforeach; ?></div>
</div>
<div class="tile tile-deep" style="display:flex;flex-direction:column;justify-content:space-between;gap:14px;min-height:180px">
<span style="font-size:14px;font-weight:700;color:#F5C518"><?php esc_html_e( 'Talk to a consultant', 'aakam' ); ?></span>
<a href="tel:<?php echo esc_attr( aakam_tel() ); ?>" style="color:#FFFFFF;font-size:24px;font-weight:800;text-decoration:none"><?php echo esc_html( aakam_opt( 'phone' ) ); ?></a>
<a class="btn btn-whatsapp" href="<?php echo esc_url( aakam_wa() ); ?>" target="_blank" rel="noopener" style="align-self:flex-start"><?php esc_html_e( 'Chat on WhatsApp', 'aakam' ); ?></a>
</div>
</div>
</section>

<?php $services = aakam_get_services(); if ( $services ) : ?>
<section class="container section">
<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:baseline;justify-content:space-between;margin-bottom:20px">
<h2 class="h2"><?php esc_html_e( 'Our core services', 'aakam' ); ?></h2><a href="<?php echo esc_url( aakam_page_url( 'services' ) ); ?>" style="font-weight:800;text-decoration:none"><?php esc_html_e( 'All services →', 'aakam' ); ?></a>
</div>
<div class="grid grid-3">
<?php foreach ( $services as $s ) { aakam_service_card( $s ); } ?>
</div>
</section>
<?php endif; ?>

<?php
while ( have_posts() ) :
	the_post();
	if ( trim( get_the_content() ) ) :
		?>
<section class="container section entry-content">
		<?php the_content(); ?>
</section>
		<?php
	endif;
endwhile;

$latest = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
if ( $latest->have_posts() ) :
	?>
<section class="container section">
<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:baseline;justify-content:space-between;margin-bottom:20px">
<h2 class="h2"><?php esc_html_e( 'Latest from our blog', 'aakam' ); ?></h2><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>" style="font-weight:800;text-decoration:none"><?php esc_html_e( 'All articles →', 'aakam' ); ?></a>
</div>
<div class="grid grid-3">
	<?php
	while ( $latest->have_posts() ) {
		$latest->the_post();
		aakam_post_card();
	}
	wp_reset_postdata();
	?>
</div>
</section>
<?php endif; ?>

<section class="container section">
<div class="grid grid-3">
<a class="tile tile-white" href="<?php echo esc_url( aakam_page_url( 'gallery' ) ); ?>" style="text-decoration:none;display:flex;flex-direction:column;gap:10px;min-height:170px"><span class="eyebrow"><?php esc_html_e( 'Gallery', 'aakam' ); ?></span><span style="font-size:24px;font-weight:800;color:#FFFFFF"><?php esc_html_e( 'See our services in action', 'aakam' ); ?></span><span style="margin-top:auto;font-weight:800"><?php esc_html_e( 'View gallery →', 'aakam' ); ?></span></a>
<a class="tile tile-white" href="<?php echo esc_url( aakam_page_url( 'about' ) ); ?>" style="text-decoration:none;display:flex;flex-direction:column;gap:10px;min-height:170px"><span class="eyebrow"><?php esc_html_e( 'About us', 'aakam' ); ?></span><span style="font-size:24px;font-weight:800;color:#FFFFFF"><?php esc_html_e( 'Our story, mission and values', 'aakam' ); ?></span><span style="margin-top:auto;font-weight:800"><?php esc_html_e( 'Read more →', 'aakam' ); ?></span></a>
<a class="tile tile-wine" href="<?php echo esc_url( aakam_page_url( 'contact' ) ); ?>" style="text-decoration:none;display:flex;flex-direction:column;gap:10px;min-height:170px"><span class="eyebrow" style="color:#F5C518"><?php esc_html_e( 'Contact', 'aakam' ); ?></span><span style="font-size:24px;font-weight:800;color:#FFFFFF"><?php esc_html_e( 'Have a role to fill?', 'aakam' ); ?></span><span style="margin-top:auto;font-weight:800;color:#F5C518"><?php esc_html_e( 'Get in touch →', 'aakam' ); ?></span></a>
</div>
</section>

<?php
$faqs = aakam_faq_section();

// Structured data: organisation + FAQ, for Google.
$ld = array(
	array(
		'@context'  => 'https://schema.org',
		'@type'     => 'EmploymentAgency',
		'name'      => get_bloginfo( 'name' ),
		'url'       => home_url( '/' ),
		'logo'      => AAKAM_URI . '/assets/images/logo-name.webp',
		'telephone' => aakam_tel(),
		'email'     => aakam_opt( 'email' ),
		'address'   => array( '@type' => 'PostalAddress', 'addressLocality' => 'Chennai', 'addressRegion' => 'Tamil Nadu', 'addressCountry' => 'IN' ),
		'areaServed' => 'IN',
		'sameAs'    => array_values( array_filter( array( aakam_opt( 'linkedin' ), aakam_opt( 'instagram' ) ) ) ),
	),
);
if ( $faqs ) {
	$ld[] = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array_map( function ( $f ) {
			return array(
				'@type'          => 'Question',
				'name'           => get_the_title( $f ),
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $f->post_content ) ) ) ),
			);
		}, $faqs ),
	);
}
foreach ( $ld as $item ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $item, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

get_footer();
