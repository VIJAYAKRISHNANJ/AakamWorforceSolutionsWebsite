<?php
/**
 * First-time setup: when the theme is activated on a site that has not been set up yet,
 * create the pages, menus, services, FAQs, gallery images and starter blog posts.
 * Nothing is overwritten: existing pages, services or posts with the same slug are left alone.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require AAKAM_DIR . '/inc/seed-content.php';

add_action( 'after_switch_theme', 'aakam_maybe_seed' );
// Also run on the first dashboard visit, in case the theme was switched on without an admin logged in.
add_action( 'admin_init', 'aakam_maybe_seed' );

function aakam_maybe_seed() {
	if ( get_option( 'aakam_seeded' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	// Mark first so two dashboard tabs opening at once don't both run it.
	update_option( 'aakam_seeded', AAKAM_VERSION, false );
	aakam_seed();
	set_transient( 'aakam_seed_notice', 1, HOUR_IN_SECONDS );
}

add_action( 'admin_notices', function () {
	if ( ! get_transient( 'aakam_seed_notice' ) ) {
		return;
	}
	delete_transient( 'aakam_seed_notice' );
	echo '<div class="notice notice-success is-dismissible"><p><strong>Aakam theme is ready.</strong> Pages, menu, services, FAQs and starter blog posts were added. Edit contact details under <a href="' . esc_url( admin_url( 'customize.php?autofocus[panel]=aakam' ) ) . '">Appearance → Customize → Aakam settings</a>.</p></div>';
} );

/** Copy an image from the theme into the Media Library. Returns the attachment ID or 0. */
function aakam_seed_image( $file, $alt = '', $caption = '' ) {
	$existing = get_posts( array(
		'post_type'      => 'attachment',
		'meta_key'       => '_aakam_seed_file',
		'meta_value'     => $file,
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );
	if ( $existing ) {
		return (int) $existing[0];
	}
	$src = AAKAM_DIR . '/assets/images/' . $file;
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	$upload = wp_upload_bits( $file, null, file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment( array(
		'post_mime_type' => $type['type'],
		'post_title'     => $caption ? $caption : pathinfo( $file, PATHINFO_FILENAME ),
		'post_excerpt'   => $caption,
		'post_status'    => 'inherit',
	), $upload['file'] );
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_aakam_seed_file', $file );
	return (int) $id;
}

/** Gallery block with the starter photos. */
function aakam_seed_gallery_markup( $images ) {
	$items = array();
	foreach ( $images as $img ) {
		$id = aakam_seed_image( $img['file'], $img['alt'], $img['caption'] );
		if ( ! $id ) {
			continue;
		}
		$src     = wp_get_attachment_image_url( $id, 'large' );
		$items[] = '<!-- wp:image {"id":' . $id . ',"sizeSlug":"large","linkDestination":"none"} -->' . "\n"
			. '<figure class="wp-block-image size-large"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $img['alt'] ) . '" class="wp-image-' . $id . '"/><figcaption class="wp-element-caption">' . esc_html( $img['caption'] ) . '</figcaption></figure>' . "\n"
			. '<!-- /wp:image -->';
	}
	if ( ! $items ) {
		return '';
	}
	return '<!-- wp:gallery {"linkTo":"none","className":"is-style-bento"} -->' . "\n"
		. '<figure class="wp-block-gallery has-nested-images columns-default is-cropped is-style-bento">' . implode( "\n\n", $items ) . '</figure>' . "\n"
		. '<!-- /wp:gallery -->';
}

function aakam_seed() {
	$data = aakam_seed_content();
	$ids  = array();

	// Pages.
	foreach ( $data['pages'] as $p ) {
		$content = $p['content'];
		if ( '{{GALLERY}}' === $content ) {
			$content = aakam_seed_gallery_markup( $data['gallery'] );
		}
		$existing = aakam_find( $p['slug'], 'page' );
		if ( $existing && 'privacy-policy' === $p['slug'] && 'draft' === $existing->post_status ) {
			// WordPress makes a draft privacy page on install: replace it with ours.
			wp_update_post( array(
				'ID'           => $existing->ID,
				'post_title'   => $p['title'],
				'post_content' => $content,
				'post_excerpt' => $p['excerpt'],
				'post_status'  => 'publish',
			) );
			$id = $existing->ID;
		} elseif ( $existing ) {
			$ids[ $p['slug'] ] = $existing->ID;
			continue;
		} else {
			$id = wp_insert_post( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $p['slug'],
				'post_title'   => $p['title'],
				'post_content' => $content,
				'post_excerpt' => $p['excerpt'],
			) );
		}
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $p['slug'] ] = $id;
			if ( $p['badge'] ) {
				update_post_meta( $id, '_aakam_badge', $p['badge'] );
			}
			if ( ! empty( $p['heading'] ) ) {
				update_post_meta( $id, '_aakam_heading', $p['heading'] );
			}
			if ( ! empty( $p['hide_cta'] ) ) {
				update_post_meta( $id, '_aakam_hide_cta', '1' );
			}
		}
	}

	// Reading settings, privacy page, permalinks.
	if ( ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}
	if ( ! empty( $ids['blog'] ) ) {
		update_option( 'page_for_posts', $ids['blog'] );
	}
	if ( ! empty( $ids['privacy-policy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
	}
	// Short post addresses (/post-name/) unless the site already uses a custom structure.
	$structure = get_option( 'permalink_structure' );
	if ( ! $structure || '/%year%/%monthnum%/%day%/%postname%/' === $structure || '/index.php/%year%/%monthnum%/%day%/%postname%/' === $structure ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );
	if ( 'Just another WordPress site' === get_option( 'blogdescription' ) || '' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Recruitment, Staffing, Training & HR Consulting in Chennai' );
	}

	// Services.
	foreach ( $data['services'] as $order => $s ) {
		if ( aakam_find( $s['slug'], 'aakam_service' ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'   => 'aakam_service',
			'post_status' => 'publish',
			'post_title'  => $s['title'],
			'post_name'   => $s['slug'],
			'menu_order'  => $order + 1,
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_aakam_text', $s['text'] );
			update_post_meta( $id, '_aakam_items', $s['items'] );
			update_post_meta( $id, '_aakam_cta', $s['cta'] );
			update_post_meta( $id, '_aakam_icon', $s['icon'] );
			update_post_meta( $id, '_aakam_color', $s['color'] );
		}
	}

	// FAQs.
	if ( ! get_posts( array( 'post_type' => 'aakam_faq', 'posts_per_page' => 1, 'fields' => 'ids', 'post_status' => 'any' ) ) ) {
		foreach ( $data['faqs'] as $order => $f ) {
			$id = wp_insert_post( array(
				'post_type'    => 'aakam_faq',
				'post_status'  => 'publish',
				'post_title'   => $f['q'],
				'post_content' => $f['a'],
				'menu_order'   => $order + 1,
			) );
			if ( $id && ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_aakam_faq_cat', $f['cat'] );
			}
		}
	}

	// Starter blog posts.
	foreach ( $data['posts'] as $p ) {
		if ( aakam_find( $p['slug'], 'post' ) ) {
			continue;
		}
		$cat = get_term_by( 'name', $p['cat'], 'category' );
		if ( ! $cat ) {
			$made = wp_insert_term( $p['cat'], 'category' );
			$cat_id = is_wp_error( $made ) ? 0 : (int) $made['term_id'];
		} else {
			$cat_id = (int) $cat->term_id;
		}
		$id = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_name'     => $p['slug'],
			'post_title'    => $p['title'],
			'post_excerpt'  => $p['excerpt'],
			'post_content'  => $p['content'],
			'post_category' => $cat_id ? array( $cat_id ) : array(),
			'comment_status' => 'closed',
		) );
		if ( $id && ! is_wp_error( $id ) && $p['image'] ) {
			$img = aakam_seed_image( $p['image'], '', '' );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
		}
	}

	// Move WordPress's sample post and page to the Trash (they can be restored).
	foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
		$s = aakam_find( $sample[0], $sample[1] );
		if ( $s && 'publish' === $s->post_status ) {
			wp_trash_post( $s->ID );
		}
	}

	aakam_seed_menus( $ids );
	flush_rewrite_rules();
}

function aakam_seed_menus( $ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	if ( empty( $locations['primary'] ) && ! wp_get_nav_menu_object( 'Main menu' ) ) {
		$menu = wp_create_nav_menu( 'Main menu' );
		if ( ! is_wp_error( $menu ) ) {
			$items = array(
				array( 'home', 'Home' ),
				array( 'services', 'Services' ),
				array( 'gallery', 'Gallery' ),
				array( 'about', 'About Us' ),
				array( 'blog', 'Blog' ),
				array( 'contact', 'Contact' ),
			);
			foreach ( $items as $pos => $it ) {
				if ( empty( $ids[ $it[0] ] ) ) {
					continue;
				}
				wp_update_nav_menu_item( $menu, 0, array(
					'menu-item-title'     => $it[1],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $ids[ $it[0] ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $pos + 1,
				) );
			}
			$locations['primary'] = $menu;
		}
	}

	if ( empty( $locations['footer'] ) && ! wp_get_nav_menu_object( 'Footer menu' ) ) {
		$menu = wp_create_nav_menu( 'Footer menu' );
		if ( ! is_wp_error( $menu ) ) {
			$pos = 1;
			foreach ( array( array( 'services', 'Services' ), array( 'gallery', 'Gallery' ), array( 'about', 'About Us' ), array( 'blog', 'Blog' ), array( 'contact', 'Contact' ) ) as $it ) {
				if ( empty( $ids[ $it[0] ] ) ) {
					continue;
				}
				wp_update_nav_menu_item( $menu, 0, array(
					'menu-item-title'     => $it[1],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $ids[ $it[0] ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $pos++,
				) );
			}
			wp_update_nav_menu_item( $menu, 0, array(
				'menu-item-title'    => 'FAQ',
				'menu-item-url'      => home_url( '/#faq' ),
				'menu-item-type'     => 'custom',
				'menu-item-status'   => 'publish',
				'menu-item-position' => $pos,
			) );
			$locations['footer'] = $menu;
		}
	}

	set_theme_mod( 'nav_menu_locations', $locations );
}
