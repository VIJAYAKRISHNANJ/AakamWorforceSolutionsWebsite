<?php
/**
 * Blog page (the page chosen as "Posts page" in Settings → Reading).
 */

get_header();

$blog_id = (int) get_option( 'page_for_posts' );
$title   = $blog_id ? aakam_heading( $blog_id ) : __( 'Blog', 'aakam' );
$lead    = $blog_id && has_excerpt( $blog_id ) ? get_the_excerpt( $blog_id ) : __( 'Practical advice for employers and job seekers from the Aakam team.', 'aakam' );
$badge   = $blog_id ? get_post_meta( $blog_id, '_aakam_badge', true ) : '';
aakam_page_hero( $badge ? $badge : __( 'Blog', 'aakam' ), $title, $lead );

get_template_part( 'template-parts/post-grid' );

aakam_cta_band( __( 'Need help with hiring or HR? Talk to our team.', 'aakam' ) );

get_footer();
