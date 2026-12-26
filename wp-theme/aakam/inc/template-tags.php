<?php
/**
 * Small template helpers shared by the page templates.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Find a post of one type by its slug. (get_page_by_path() also matches Media Library
 * items with the same name, so it is not used.)
 */
function aakam_find( $slug, $type = 'page' ) {
	static $cache = array();
	$key = $type . '/' . $slug;
	if ( ! array_key_exists( $key, $cache ) ) {
		$found = get_posts( array(
			'name'           => $slug,
			'post_type'      => $type,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 1,
			'no_found_rows'  => true,
		) );
		$cache[ $key ] = $found ? $found[0] : null;
	}
	return $cache[ $key ];
}

/** URL of a page by its slug, e.g. aakam_page_url( 'contact' ). */
function aakam_page_url( $slug ) {
	$page = aakam_find( $slug, 'page' );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/** Wine banner at the top of inner pages. */
function aakam_page_hero( $badge, $title, $lead = '', $right = '' ) {
	?>
	<section class="page-band">
		<div class="page-hero on-dark">
			<div style="flex:1 1 520px">
				<?php if ( $badge ) : ?><span class="hero-badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?>
				<h1><?php echo esc_html( $title ); ?></h1>
				<?php if ( $lead ) : ?><p class="lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			</div>
			<?php echo $right; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts by callers. ?>
		</div>
	</section>
	<?php
}

/** Big banner heading for a page: the "Big heading" field, or the page title. */
function aakam_heading( $id ) {
	$heading = get_post_meta( $id, '_aakam_heading', true );
	return $heading ? $heading : get_the_title( $id );
}

/** Banner for a page, using its heading, excerpt and "small label" field. */
function aakam_the_page_hero( $right = '' ) {
	$id    = get_queried_object_id();
	$badge = get_post_meta( $id, '_aakam_badge', true );
	$lead  = has_excerpt( $id ) ? get_the_excerpt( $id ) : '';
	aakam_page_hero( $badge, aakam_heading( $id ), $lead, $right );
}

/** Dark "contact us" band near the bottom of pages. */
function aakam_cta_band( $text = '', $btn = '', $url = '' ) {
	$text = $text ? $text : __( 'Not sure which service fits? We\'ll help you choose.', 'aakam' );
	$btn  = $btn ? $btn : __( 'Contact us', 'aakam' );
	$url  = $url ? $url : aakam_page_url( 'contact' );
	?>
	<section class="container section-sm" style="padding-top:40px">
		<div class="tile-deep cta-band" style="border-radius:28px">
			<h2><?php echo esc_html( $text ); ?></h2>
			<a class="btn btn-gold" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $btn ); ?></a>
		</div>
	</section>
	<?php
}

/** One service card. $full = true shows the list of items and the button. */
function aakam_service_card( $post, $full = false ) {
	$text   = get_post_meta( $post->ID, '_aakam_text', true );
	$items  = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $post->ID, '_aakam_items', true ) ) ) );
	$cta    = get_post_meta( $post->ID, '_aakam_cta', true );
	$icon   = get_post_meta( $post->ID, '_aakam_icon', true );
	$colors = aakam_color_choices();
	$color  = get_post_meta( $post->ID, '_aakam_color', true );
	$box    = isset( $colors[ $color ] ) ? $colors[ $color ][1] : $colors['wine'][1];
	$anchor = $post->post_name;

	if ( $full ) {
		?>
		<article class="tile tile-white service-card" id="<?php echo esc_attr( $anchor ); ?>">
			<div class="service-head"><span class="icon-box" style="<?php echo esc_attr( $box ); ?>"><?php echo aakam_icon( $icon ); // phpcs:ignore -- static SVG. ?></span><h2><?php echo esc_html( get_the_title( $post ) ); ?></h2></div>
			<?php if ( $text ) : ?><p class="text"><?php echo esc_html( $text ); ?></p><?php endif; ?>
			<?php if ( $items ) : ?>
				<div class="chips"><?php foreach ( $items as $item ) : ?><span class="chip"><?php echo esc_html( $item ); ?></span><?php endforeach; ?></div>
			<?php endif; ?>
			<a class="card-link" href="<?php echo esc_url( aakam_page_url( 'contact' ) ); ?>"><?php echo esc_html( $cta ? $cta : __( 'Talk to us', 'aakam' ) ); ?> →</a>
		</article>
		<?php
	} else {
		?>
		<a class="tile tile-white service-card" href="<?php echo esc_url( aakam_page_url( 'services' ) . '#' . $anchor ); ?>" style="text-decoration:none;color:inherit">
			<span class="icon-box" style="<?php echo esc_attr( $box ); ?>"><?php echo aakam_icon( $icon ); // phpcs:ignore -- static SVG. ?></span>
			<h3><?php echo esc_html( get_the_title( $post ) ); ?></h3>
			<?php if ( $text ) : ?><p class="text" style="font-size:15px"><?php echo esc_html( $text ); ?></p><?php endif; ?>
		</a>
		<?php
	}
}

/** LinkedIn and Instagram as a row of round buttons. $labels shows the names next to the logos. */
function aakam_social_row( $labels = false ) {
	$links = array(
		'linkedin'  => 'LinkedIn',
		'instagram' => 'Instagram',
	);
	$out = '';
	foreach ( $links as $key => $name ) {
		$url = aakam_opt( $key );
		if ( ! $url ) {
			continue;
		}
		/* translators: %s: LinkedIn or Instagram */
		$label = sprintf( __( 'Aakam on %s', 'aakam' ), $name );
		$out  .= '<a class="social-btn sb-' . esc_attr( $key ) . '" href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $label ) . '">' . aakam_social_icon( $key ) . ( $labels ? '<span>' . esc_html( $name ) . '</span>' : '' ) . '</a>';
	}
	if ( $out ) {
		echo '<div class="social-row' . ( $labels ? ' social-row-labels' : '' ) . '">' . $out . '</div>'; // phpcs:ignore -- built from escaped parts.
	}
}

/** Footer: Instagram, LinkedIn and WhatsApp as small outline icons. */
function aakam_footer_social() {
	$links = array(
		'instagram' => array( 'Instagram', aakam_opt( 'instagram' ) ),
		'linkedin'  => array( 'LinkedIn', aakam_opt( 'linkedin' ) ),
		'whatsapp'  => array( 'WhatsApp', aakam_wa() ),
	);
	$out = '';
	foreach ( $links as $key => $link ) {
		if ( ! $link[1] ) {
			continue;
		}
		/* translators: %s: Instagram, LinkedIn or WhatsApp */
		$out .= '<a class="footer-icon" href="' . esc_url( $link[1] ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( sprintf( __( 'Aakam on %s', 'aakam' ), $link[0] ) ) . '">' . aakam_outline_icon( $key ) . '</a>';
	}
	if ( $out ) {
		echo '<div class="footer-icons">' . $out . '</div>'; // phpcs:ignore -- built from escaped parts.
	}
}

/** Blog card used on the blog page, archives and the home page. */
function aakam_post_card() {
	$cats = get_the_category();
	?>
	<a class="tile tile-white blog-card" href="<?php the_permalink(); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<span class="blog-thumb"><?php the_post_thumbnail( 'aakam-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?></span>
		<?php endif; ?>
		<?php if ( $cats ) : ?><span class="eyebrow"><?php echo esc_html( $cats[0]->name ); ?></span><?php endif; ?>
		<h2><?php the_title(); ?></h2>
		<p class="text" style="font-size:15px"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
		<span class="blog-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time> · <?php echo esc_html( aakam_reading_time() ); ?></span>
		<span class="card-link"><?php esc_html_e( 'Read article →', 'aakam' ); ?></span>
	</a>
	<?php
}

/** "3 min read" estimate. */
function aakam_reading_time( $post = null ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post ) ) );
	$mins  = max( 1, (int) ceil( $words / 200 ) );
	/* translators: %d: minutes */
	return sprintf( _n( '%d min read', '%d min read', $mins, 'aakam' ), $mins );
}

/** FAQ list with filter buttons. Returns the FAQs shown, for structured data. */
function aakam_faq_section() {
	$faqs = aakam_get_faqs();
	if ( ! $faqs ) {
		return array();
	}
	?>
	<section class="container section" id="faq" style="scroll-margin-top:100px">
		<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:20px">
			<h2 class="h2"><?php esc_html_e( 'Frequently asked questions', 'aakam' ); ?></h2>
			<div class="faq-tabs faq-tabs-light" role="group" aria-label="<?php esc_attr_e( 'Filter questions', 'aakam' ); ?>">
				<button class="faq-tab" type="button" data-cat="all" aria-pressed="true"><?php esc_html_e( 'All', 'aakam' ); ?></button>
				<?php foreach ( aakam_faq_groups() as $k => $label ) : ?>
					<button class="faq-tab" type="button" data-cat="<?php echo esc_attr( $k ); ?>" aria-pressed="false"><?php echo esc_html( $label ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
		<div style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-start">
			<div class="faq-list" style="flex:999 1 560px;min-width:0">
				<?php foreach ( $faqs as $i => $faq ) : ?>
					<details class="faq-item" data-cat="<?php echo esc_attr( get_post_meta( $faq->ID, '_aakam_faq_cat', true ) ); ?>"<?php echo 0 === $i ? ' open' : ''; ?>>
						<summary><?php echo esc_html( get_the_title( $faq ) ); ?></summary>
						<div class="faq-answer"><?php echo wp_kses_post( wpautop( $faq->post_content ) ); ?></div>
					</details>
				<?php endforeach; ?>
			</div>
			<aside class="tile tile-deep" style="flex:1 1 300px;display:flex;flex-direction:column;gap:14px">
				<h3 style="font-size:20px;font-weight:700"><?php esc_html_e( 'Still have questions?', 'aakam' ); ?></h3>
				<p style="font-size:15px;line-height:1.6;color:#E3C9CF"><?php esc_html_e( 'We\'re here to help. Reach out to our team directly.', 'aakam' ); ?></p>
				<a class="btn btn-gold" href="tel:<?php echo esc_attr( aakam_tel() ); ?>"><?php echo esc_html( sprintf( __( 'Call %s', 'aakam' ), aakam_opt( 'phone' ) ) ); ?></a>
				<a class="btn btn-whatsapp" href="<?php echo esc_url( aakam_wa() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat on WhatsApp', 'aakam' ); ?></a>
				<a href="mailto:<?php echo esc_attr( aakam_opt( 'email' ) ); ?>" style="color:#FFFFFF;font-size:14px;text-align:center"><?php echo esc_html( aakam_opt( 'email' ) ); ?></a>
				<?php aakam_social_row(); ?>
			</aside>
		</div>
	</section>
	<?php
	return $faqs;
}

/** Menu shown before a menu is set up under Appearance → Menus. */
function aakam_fallback_menu() {
	$links = array(
		home_url( '/' )              => __( 'Home', 'aakam' ),
		aakam_page_url( 'services' ) => __( 'Services', 'aakam' ),
		aakam_page_url( 'gallery' )  => __( 'Gallery', 'aakam' ),
		aakam_page_url( 'about' )    => __( 'About Us', 'aakam' ),
		aakam_page_url( 'blog' )     => __( 'Blog', 'aakam' ),
		aakam_page_url( 'contact' )  => __( 'Contact', 'aakam' ),
	);
	foreach ( $links as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
}

// Mark the Blog menu item as current on single posts, archives and the blog page.
add_filter( 'nav_menu_link_attributes', function ( $atts, $item ) {
	if ( empty( $atts['aria-current'] ) && in_array( 'current_page_parent', (array) $item->classes, true ) && ( is_singular( 'post' ) || is_home() || is_category() || is_tag() || is_author() || is_date() ) ) {
		$atts['aria-current'] = 'page';
	}
	return $atts;
}, 10, 2 );
