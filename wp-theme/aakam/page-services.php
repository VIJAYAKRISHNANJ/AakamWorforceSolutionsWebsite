<?php
/**
 * Services page (slug "services"): banner, all services from Dashboard → Services,
 * then the page's own content (e.g. "Who we serve").
 */

get_header();

while ( have_posts() ) :
	the_post();
	aakam_the_page_hero( '<a class="btn btn-gold" href="' . esc_url( aakam_page_url( 'contact' ) ) . '">' . esc_html__( 'Discuss your requirement', 'aakam' ) . '</a>' );
	?>
<section class="container section-sm">
<div class="grid grid-3 services-grid">
	<?php foreach ( aakam_get_services() as $s ) { aakam_service_card( $s, true ); } ?>
</div>
</section>
	<?php if ( trim( get_the_content() ) ) : ?>
<section class="container section entry-content">
		<?php the_content(); ?>
</section>
	<?php endif; ?>
	<?php
	if ( ! get_post_meta( get_the_ID(), '_aakam_hide_cta', true ) ) {
		aakam_cta_band();
	}
endwhile;

get_footer();
