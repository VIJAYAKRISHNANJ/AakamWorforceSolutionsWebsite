<?php
/**
 * Fallback template.
 */

get_header();

aakam_page_hero( '', is_home() ? __( 'Blog', 'aakam' ) : wp_strip_all_tags( get_the_archive_title() ) );

get_template_part( 'template-parts/post-grid' );

get_footer();
