<?php
/**
 * Services, FAQs and contact-form Enquiries, each with a simple editor screen.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	register_post_type( 'aakam_service', array(
		'labels'       => array(
			'name'          => __( 'Services', 'aakam' ),
			'singular_name' => __( 'Service', 'aakam' ),
			'add_new_item'  => __( 'Add new service', 'aakam' ),
			'edit_item'     => __( 'Edit service', 'aakam' ),
			'all_items'     => __( 'All services', 'aakam' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => false,
		'menu_icon'    => 'dashicons-portfolio',
		'menu_position' => 21,
		'supports'     => array( 'title', 'page-attributes' ),
	) );

	register_post_type( 'aakam_faq', array(
		'labels'       => array(
			'name'          => __( 'FAQs', 'aakam' ),
			'singular_name' => __( 'FAQ', 'aakam' ),
			'add_new_item'  => __( 'Add new question', 'aakam' ),
			'edit_item'     => __( 'Edit question', 'aakam' ),
			'all_items'     => __( 'All questions', 'aakam' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => false,
		'menu_icon'    => 'dashicons-editor-help',
		'menu_position' => 22,
		'supports'     => array( 'title', 'editor', 'page-attributes' ),
	) );

	register_post_type( 'aakam_enquiry', array(
		'labels'       => array(
			'name'          => __( 'Enquiries', 'aakam' ),
			'singular_name' => __( 'Enquiry', 'aakam' ),
			'edit_item'     => __( 'View enquiry', 'aakam' ),
			'all_items'     => __( 'All enquiries', 'aakam' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => false,
		'menu_icon'    => 'dashicons-email-alt',
		'menu_position' => 23,
		'supports'     => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
	) );
} );

/* ── Service fields ── */

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'aakam_service_fields', __( 'Service details', 'aakam' ), 'aakam_service_box', 'aakam_service', 'normal', 'high' );
	add_meta_box( 'aakam_faq_fields', __( 'Question group', 'aakam' ), 'aakam_faq_box', 'aakam_faq', 'side' );
	add_meta_box( 'aakam_page_fields', __( 'Page banner', 'aakam' ), 'aakam_page_box', 'page', 'side' );
} );

function aakam_service_box( $post ) {
	wp_nonce_field( 'aakam_save_meta', 'aakam_meta_nonce' );
	$text  = get_post_meta( $post->ID, '_aakam_text', true );
	$items = get_post_meta( $post->ID, '_aakam_items', true );
	$cta   = get_post_meta( $post->ID, '_aakam_cta', true );
	$icon  = get_post_meta( $post->ID, '_aakam_icon', true );
	$color = get_post_meta( $post->ID, '_aakam_color', true );
	?>
	<p><label for="aakam_text"><strong><?php esc_html_e( 'Short description', 'aakam' ); ?></strong></label><br>
	<textarea id="aakam_text" name="aakam_text" rows="3" style="width:100%"><?php echo esc_textarea( $text ); ?></textarea></p>
	<p><label for="aakam_items"><strong><?php esc_html_e( 'What is included (one per line)', 'aakam' ); ?></strong></label><br>
	<textarea id="aakam_items" name="aakam_items" rows="6" style="width:100%"><?php echo esc_textarea( $items ); ?></textarea></p>
	<p><label for="aakam_cta"><strong><?php esc_html_e( 'Button text', 'aakam' ); ?></strong></label><br>
	<input id="aakam_cta" name="aakam_cta" type="text" value="<?php echo esc_attr( $cta ); ?>" style="width:100%" placeholder="Talk to us"></p>
	<p style="display:flex;gap:16px;flex-wrap:wrap">
		<label><strong><?php esc_html_e( 'Icon', 'aakam' ); ?></strong><br>
		<select name="aakam_icon"><?php foreach ( aakam_icon_choices() as $k => $label ) : ?>
			<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $icon, $k ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?></select></label>
		<label><strong><?php esc_html_e( 'Icon colour', 'aakam' ); ?></strong><br>
		<select name="aakam_color"><?php foreach ( aakam_color_choices() as $k => $c ) : ?>
			<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $color, $k ); ?>><?php echo esc_html( $c[0] ); ?></option>
		<?php endforeach; ?></select></label>
	</p>
	<p class="description"><?php esc_html_e( 'Use "Order" in the Page Attributes box to change the order services appear in (lowest first).', 'aakam' ); ?></p>
	<?php
}

function aakam_faq_groups() {
	return array(
		'general' => __( 'General', 'aakam' ),
		'jobs'    => __( 'Job seekers', 'aakam' ),
		'contact' => __( 'Contact & support', 'aakam' ),
	);
}

function aakam_faq_box( $post ) {
	wp_nonce_field( 'aakam_save_meta', 'aakam_meta_nonce' );
	$cat = get_post_meta( $post->ID, '_aakam_faq_cat', true );
	echo '<select name="aakam_faq_cat" style="width:100%">';
	foreach ( aakam_faq_groups() as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $cat, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><p class="description">' . esc_html__( 'Which filter button shows this question.', 'aakam' ) . '</p>';
}

function aakam_page_box( $post ) {
	wp_nonce_field( 'aakam_save_meta', 'aakam_meta_nonce' );
	$badge   = get_post_meta( $post->ID, '_aakam_badge', true );
	$heading = get_post_meta( $post->ID, '_aakam_heading', true );
	$cta     = get_post_meta( $post->ID, '_aakam_hide_cta', true );
	?>
	<p><label for="aakam_heading"><strong><?php esc_html_e( 'Big heading in the banner', 'aakam' ); ?></strong></label>
	<textarea id="aakam_heading" name="aakam_heading" rows="2" style="width:100%"><?php echo esc_textarea( $heading ); ?></textarea>
	<span class="description"><?php esc_html_e( 'Leave empty to use the page title.', 'aakam' ); ?></span></p>
	<p><label for="aakam_badge"><strong><?php esc_html_e( 'Small label above the title', 'aakam' ); ?></strong></label>
	<input id="aakam_badge" name="aakam_badge" type="text" value="<?php echo esc_attr( $badge ); ?>" style="width:100%"></p>
	<p class="description"><?php esc_html_e( 'The text under the title comes from the "Excerpt" box.', 'aakam' ); ?></p>
	<p><label><input type="checkbox" name="aakam_hide_cta" value="1" <?php checked( $cta, '1' ); ?>> <?php esc_html_e( 'Hide the "contact us" banner at the bottom', 'aakam' ); ?></label></p>
	<?php
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( ! isset( $_POST['aakam_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['aakam_meta_nonce'] ) ), 'aakam_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( 'aakam_service' === $post->post_type ) {
		update_post_meta( $post_id, '_aakam_text', sanitize_textarea_field( wp_unslash( $_POST['aakam_text'] ?? '' ) ) );
		update_post_meta( $post_id, '_aakam_items', sanitize_textarea_field( wp_unslash( $_POST['aakam_items'] ?? '' ) ) );
		update_post_meta( $post_id, '_aakam_cta', sanitize_text_field( wp_unslash( $_POST['aakam_cta'] ?? '' ) ) );
		$icon  = sanitize_key( wp_unslash( $_POST['aakam_icon'] ?? '' ) );
		$color = sanitize_key( wp_unslash( $_POST['aakam_color'] ?? '' ) );
		update_post_meta( $post_id, '_aakam_icon', array_key_exists( $icon, aakam_icon_choices() ) ? $icon : 'briefcase' );
		update_post_meta( $post_id, '_aakam_color', array_key_exists( $color, aakam_color_choices() ) ? $color : 'wine' );
	} elseif ( 'aakam_faq' === $post->post_type ) {
		$cat = sanitize_key( wp_unslash( $_POST['aakam_faq_cat'] ?? '' ) );
		update_post_meta( $post_id, '_aakam_faq_cat', array_key_exists( $cat, aakam_faq_groups() ) ? $cat : 'general' );
	} elseif ( 'page' === $post->post_type ) {
		update_post_meta( $post_id, '_aakam_badge', sanitize_text_field( wp_unslash( $_POST['aakam_badge'] ?? '' ) ) );
		update_post_meta( $post_id, '_aakam_heading', sanitize_text_field( wp_unslash( $_POST['aakam_heading'] ?? '' ) ) );
		update_post_meta( $post_id, '_aakam_hide_cta', empty( $_POST['aakam_hide_cta'] ) ? '' : '1' );
	}
}, 10, 2 );

/* ── Admin list columns ── */

add_filter( 'manage_aakam_faq_posts_columns', function ( $cols ) {
	$cols['aakam_group'] = __( 'Group', 'aakam' );
	return $cols;
} );
add_action( 'manage_aakam_faq_posts_custom_column', function ( $col, $post_id ) {
	if ( 'aakam_group' === $col ) {
		$groups = aakam_faq_groups();
		$cat    = get_post_meta( $post_id, '_aakam_faq_cat', true );
		echo esc_html( $groups[ $cat ] ?? '' );
	}
}, 10, 2 );

add_filter( 'manage_aakam_enquiry_posts_columns', function ( $cols ) {
	return array(
		'cb'             => $cols['cb'],
		'title'          => __( 'Name', 'aakam' ),
		'aakam_email'    => __( 'Email', 'aakam' ),
		'aakam_phone'    => __( 'Phone', 'aakam' ),
		'aakam_interest' => __( 'Interested in', 'aakam' ),
		'date'           => $cols['date'],
	);
} );
add_action( 'manage_aakam_enquiry_posts_custom_column', function ( $col, $post_id ) {
	$map = array( 'aakam_email' => '_aakam_email', 'aakam_phone' => '_aakam_phone', 'aakam_interest' => '_aakam_interest' );
	if ( isset( $map[ $col ] ) ) {
		echo esc_html( get_post_meta( $post_id, $map[ $col ], true ) );
	}
}, 10, 2 );

// Show services and FAQs in their saved order in the admin list.
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && in_array( $q->get( 'post_type' ), array( 'aakam_service', 'aakam_faq' ), true ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
} );

/** Services in display order. */
function aakam_get_services() {
	return get_posts( array(
		'post_type'      => 'aakam_service',
		'posts_per_page' => 50,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	) );
}

/** FAQs in display order. */
function aakam_get_faqs() {
	return get_posts( array(
		'post_type'      => 'aakam_faq',
		'posts_per_page' => 100,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	) );
}
