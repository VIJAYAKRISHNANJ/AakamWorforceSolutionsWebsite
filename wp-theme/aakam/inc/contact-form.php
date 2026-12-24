<?php
/**
 * Contact form: saves every message under Dashboard → Enquiries and emails it to the site email.
 * Install WP Mail SMTP so the email is delivered reliably.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_ajax_aakam_contact', 'aakam_handle_contact' );
add_action( 'wp_ajax_nopriv_aakam_contact', 'aakam_handle_contact' );

function aakam_handle_contact() {
	if ( ! check_ajax_referer( 'aakam_contact', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => __( 'Please reload the page and try again.', 'aakam' ) ), 400 );
	}

	// Honeypot: real visitors never fill this.
	if ( ! empty( $_POST['_honey'] ) ) {
		wp_send_json_success();
	}

	// Simple rate limit: 5 messages per visitor IP per 10 minutes.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'aakam_cf_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		wp_send_json_error( array( 'message' => __( 'Too many messages. Please try again later or call us.', 'aakam' ) ), 429 );
	}
	set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );

	$name     = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone    = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$interest = sanitize_text_field( wp_unslash( $_POST['interest'] ?? '' ) );
	$message  = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in your name, a valid email and your message.', 'aakam' ) ), 400 );
	}
	if ( strlen( $message ) > 5000 || strlen( $name ) > 200 ) {
		wp_send_json_error( array( 'message' => __( 'Your message is too long.', 'aakam' ) ), 400 );
	}

	$id = wp_insert_post( array(
		'post_type'    => 'aakam_enquiry',
		'post_status'  => 'private',
		'post_title'   => $name,
		'post_content' => $message,
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_aakam_email', $email );
		update_post_meta( $id, '_aakam_phone', $phone );
		update_post_meta( $id, '_aakam_interest', $interest );
	}

	$to      = aakam_opt( 'email' ) ? aakam_opt( 'email' ) : get_option( 'admin_email' );
	$subject = sprintf( 'New enquiry from %s — %s', $name, get_bloginfo( 'name' ) );
	$body    = "Name: {$name}\nEmail: {$email}\nPhone: " . ( $phone ? $phone : 'Not provided' ) . "\nInterested in: {$interest}\n\nMessage:\n{$message}\n\n— Sent from the website contact form. All enquiries are also saved under Dashboard → Enquiries.";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	wp_mail( $to, $subject, $body, $headers );

	// The enquiry is saved even if the email fails, so the visitor still sees success.
	wp_send_json_success( array( 'message' => sprintf( __( 'Thank you, %s. We have received your message and will contact you shortly.', 'aakam' ), $name ) ) );
}

// Show contact details on the enquiry edit screen.
add_action( 'add_meta_boxes_aakam_enquiry', function () {
	add_meta_box( 'aakam_enquiry_info', __( 'Contact details', 'aakam' ), function ( $post ) {
		$email = get_post_meta( $post->ID, '_aakam_email', true );
		$phone = get_post_meta( $post->ID, '_aakam_phone', true );
		echo '<p><strong>Email:</strong> <a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></p>';
		echo '<p><strong>Phone:</strong> ' . ( $phone ? '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>' : '—' ) . '</p>';
		echo '<p><strong>Interested in:</strong> ' . esc_html( get_post_meta( $post->ID, '_aakam_interest', true ) ) . '</p>';
	}, 'aakam_enquiry', 'side', 'high' );
} );
