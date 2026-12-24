<?php
/**
 * Grid of blog cards for the current query, with page numbers.
 */
?>
<section class="container section-sm">
<?php if ( have_posts() ) : ?>
<div class="grid grid-3">
	<?php
	while ( have_posts() ) {
		the_post();
		aakam_post_card();
	}
	?>
</div>
	<?php
	the_posts_pagination( array(
		'mid_size'  => 1,
		'prev_text' => __( '← Newer', 'aakam' ),
		'next_text' => __( 'Older →', 'aakam' ),
	) );
	?>
<?php else : ?>
<div class="tile tile-white"><p class="text"><?php esc_html_e( 'No articles yet. Please check back soon.', 'aakam' ); ?></p></div>
<?php endif; ?>
</section>
