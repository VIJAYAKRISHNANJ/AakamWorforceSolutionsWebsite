<?php
/**
 * Customizer: Appearance → Customize → Aakam settings.
 * Contact details, social links, home hero and Google Analytics.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aakam_defaults() {
	return array(
		'phone'        => '+91 96294 02221',
		'whatsapp'     => '919629402221',
		'email'        => 'info@aakamworkforcesolution.com',
		'office'       => 'Chennai, Tamil Nadu, India',
		'office_note'  => 'Serving clients across Tamil Nadu and pan-India',
		'linkedin'     => 'https://www.linkedin.com/company/aakam-workforce-solution/',
		'instagram'    => 'https://www.instagram.com/aakamworkforcesolution',
		'tagline'      => 'Your trusted workforce partner for recruitment, training, HR consulting and business operations.',
		'ga_id'        => 'G-441PTSF1GT',
		'hero_badge'   => 'Your trusted workforce partner',
		'hero_before'  => 'Empowering',
		'hero_gold'    => 'Growth',
		'hero_after'   => 'Through People',
		'hero_lead'    => 'End-to-end Recruitment, Training, HR Consulting, Business Operations, Business Consulting & B2B support — customised for every organisation.',
		'hero_btn1'    => 'Explore Services →',
		'hero_btn1_url' => '/services/',
		'hero_btn2'    => 'Contact Us',
		'hero_btn2_url' => '/contact/',
		'hero_image'   => '',
		'stat_value'   => '5+ yrs',
		'stat_label'   => 'Consultant experience',
		'serve_list'   => 'Startups, SMEs, Corporates, Schools, Colleges',
		'header_btn'   => 'Sign In',
		'header_btn_url' => '/signin/',
	);
}

/** Read one theme setting, falling back to the default. */
function aakam_opt( $key ) {
	$defaults = aakam_defaults();
	$value    = get_theme_mod( 'aakam_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
	return is_string( $value ) ? $value : '';
}

/** Phone number in tel: format. */
function aakam_tel() {
	return preg_replace( '/[^0-9+]/', '', aakam_opt( 'phone' ) );
}

/** WhatsApp chat link. */
function aakam_wa() {
	return 'https://wa.me/' . preg_replace( '/[^0-9]/', '', aakam_opt( 'whatsapp' ) );
}

/** Turn a site-relative URL like /contact/ into a full URL. */
function aakam_link( $url ) {
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		return home_url( $url );
	}
	return $url;
}

add_action( 'customize_register', function ( $wp ) {
	$d = aakam_defaults();

	$wp->add_panel( 'aakam', array(
		'title'    => __( 'Aakam settings', 'aakam' ),
		'priority' => 20,
	) );

	$sections = array(
		'aakam_contact' => __( 'Contact details', 'aakam' ),
		'aakam_hero'    => __( 'Home page top section', 'aakam' ),
		'aakam_header'  => __( 'Header & footer', 'aakam' ),
		'aakam_tracking' => __( 'Google Analytics', 'aakam' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp->add_section( $id, array( 'title' => $title, 'panel' => 'aakam' ) );
	}

	$fields = array(
		// key => [section, label, type, description]
		'phone'       => array( 'aakam_contact', 'Phone number', 'text', 'Shown on the site, e.g. +91 96294 02221' ),
		'whatsapp'    => array( 'aakam_contact', 'WhatsApp number', 'text', 'Country code and number, digits only, e.g. 919629402221' ),
		'email'       => array( 'aakam_contact', 'Email', 'email', 'Shown on the site. Contact form messages are also sent here.' ),
		'office'      => array( 'aakam_contact', 'Office location', 'text', '' ),
		'office_note' => array( 'aakam_contact', 'Office note', 'text', '' ),
		'linkedin'    => array( 'aakam_contact', 'LinkedIn link', 'url', '' ),
		'instagram'   => array( 'aakam_contact', 'Instagram link', 'url', '' ),

		'hero_badge'  => array( 'aakam_hero', 'Small label above the heading', 'text', '' ),
		'hero_before' => array( 'aakam_hero', 'Heading — first part', 'text', '' ),
		'hero_gold'   => array( 'aakam_hero', 'Heading — gold word', 'text', '' ),
		'hero_after'  => array( 'aakam_hero', 'Heading — last part', 'text', '' ),
		'hero_lead'   => array( 'aakam_hero', 'Text under the heading', 'textarea', '' ),
		'hero_btn1'   => array( 'aakam_hero', 'Gold button text', 'text', '' ),
		'hero_btn1_url' => array( 'aakam_hero', 'Gold button link', 'text', 'e.g. /services/' ),
		'hero_btn2'   => array( 'aakam_hero', 'Outline button text', 'text', '' ),
		'hero_btn2_url' => array( 'aakam_hero', 'Outline button link', 'text', 'e.g. /contact/' ),
		'stat_value'  => array( 'aakam_hero', 'Gold box — number', 'text', 'e.g. 5+ yrs' ),
		'stat_label'  => array( 'aakam_hero', 'Gold box — label', 'text', '' ),
		'serve_list'  => array( 'aakam_hero', '"Who we serve" list', 'text', 'Separate with commas' ),

		'header_btn'     => array( 'aakam_header', 'Header button text', 'text', 'Leave empty to hide the button' ),
		'header_btn_url' => array( 'aakam_header', 'Header button link', 'text', '' ),
		'tagline'        => array( 'aakam_header', 'Footer text under the logo', 'textarea', '' ),

		'ga_id' => array( 'aakam_tracking', 'GA4 Measurement ID', 'text', 'Starts with G-. Leave empty to turn off. Not loaded for logged-in users.' ),
	);

	foreach ( $fields as $key => $f ) {
		$sanitize = 'sanitize_text_field';
		if ( 'url' === $f[2] ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'email' === $f[2] ) {
			$sanitize = 'sanitize_email';
		} elseif ( 'textarea' === $f[2] ) {
			$sanitize = 'sanitize_textarea_field';
		}
		$wp->add_setting( 'aakam_' . $key, array(
			'default'           => isset( $d[ $key ] ) ? $d[ $key ] : '',
			'sanitize_callback' => $sanitize,
		) );
		$wp->add_control( 'aakam_' . $key, array(
			'label'       => $f[1],
			'section'     => $f[0],
			'type'        => $f[2],
			'description' => $f[3],
		) );
	}

	// Optional photo for the home hero circle (otherwise the logo is shown).
	$wp->add_setting( 'aakam_hero_image', array(
		'default'           => '',
		'sanitize_callback' => 'absint',
	) );
	$wp->add_control( new WP_Customize_Media_Control( $wp, 'aakam_hero_image', array(
		'label'       => __( 'Picture in the circle', 'aakam' ),
		'description' => __( 'Optional. Leave empty to show the Aakam logo.', 'aakam' ),
		'section'     => 'aakam_hero',
		'mime_type'   => 'image',
	) ) );
} );
