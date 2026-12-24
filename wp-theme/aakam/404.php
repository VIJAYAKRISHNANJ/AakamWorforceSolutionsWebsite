<?php
/**
 * Page not found.
 */

get_header();

aakam_page_hero(
	'404',
	__( 'This page could not be found.', 'aakam' ),
	__( 'It may have moved. Try one of these instead.', 'aakam' ),
	'<div class="btn-row"><a class="btn btn-gold" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Go to homepage', 'aakam' ) . '</a><a class="btn btn-outline-gold" href="' . esc_url( aakam_page_url( 'contact' ) ) . '">' . esc_html__( 'Contact us', 'aakam' ) . '</a></div>'
);

get_footer();
