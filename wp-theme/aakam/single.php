<?php
/**
 * Single blog post.
 */

get_header();

while ( have_posts() ) :
	the_post();
	$cats  = get_the_category();
	$badge = $cats ? $cats[0]->name : __( 'Blog', 'aakam' );
	$meta  = '<span class="blog-meta" style="color:#E8CDD2"><time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time> · ' . esc_html( aakam_reading_time() ) . '</span>';
	aakam_page_hero( $badge, get_the_title(), has_excerpt() ? get_the_excerpt() : '', $meta );
	?>
<section class="container section-sm">
<article <?php post_class( 'tile tile-white prose entry-content post-article' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="post-cover"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></figure>
	<?php endif; ?>
	<?php the_content(); ?>
	<?php wp_link_pages(); ?>
	<?php
	$tags = get_the_tag_list( '<p class="post-tags">', ' ', '</p>' );
	if ( $tags ) {
		echo wp_kses_post( $tags );
	}
	?>
	<p class="post-back"><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( '← Back to all articles', 'aakam' ); ?></a></p>
</article>
</section>
	<?php
	$related = new WP_Query( array(
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	if ( $related->have_posts() ) :
		?>
<section class="container section">
<h2 class="h2" style="margin-bottom:20px"><?php esc_html_e( 'More articles', 'aakam' ); ?></h2>
<div class="grid grid-3">
		<?php
		while ( $related->have_posts() ) {
			$related->the_post();
			aakam_post_card();
		}
		wp_reset_postdata();
		?>
</div>
</section>
		<?php
	endif;
	aakam_cta_band( __( 'Need help with hiring, training or HR? Talk to us.', 'aakam' ) );
endwhile;

get_footer();
