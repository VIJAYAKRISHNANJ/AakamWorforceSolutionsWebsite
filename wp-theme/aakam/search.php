<?php
/**
 * Search results.
 */

get_header();

/* translators: %s: search words */
aakam_page_hero( __( 'Search', 'aakam' ), sprintf( __( 'Results for "%s"', 'aakam' ), get_search_query() ) );

get_template_part( 'template-parts/post-grid' );

get_footer();
