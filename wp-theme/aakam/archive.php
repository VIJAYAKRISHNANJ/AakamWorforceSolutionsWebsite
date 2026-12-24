<?php
/**
 * Category, tag, author and date archives.
 */

get_header();

aakam_page_hero( __( 'Blog', 'aakam' ), wp_strip_all_tags( get_the_archive_title() ), wp_strip_all_tags( get_the_archive_description() ) );

get_template_part( 'template-parts/post-grid' );

get_footer();
