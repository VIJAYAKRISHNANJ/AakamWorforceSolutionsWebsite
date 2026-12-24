<?php
/**
 * Default page: wine banner (title + excerpt), the page content, then a "contact us" band.
 */

get_header();

while ( have_posts() ) :
	the_post();
	aakam_the_page_hero();
	?>
<section class="container section-sm entry-content">
	<?php the_content(); ?>
	<?php wp_link_pages(); ?>
</section>
	<?php
	if ( ! get_post_meta( get_the_ID(), '_aakam_hide_cta', true ) ) {
		aakam_cta_band();
	}
endwhile;

get_footer();
