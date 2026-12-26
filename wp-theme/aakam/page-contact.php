<?php
/**
 * Contact page (slug "contact"): banner, enquiry form and contact cards.
 * Messages are saved under Dashboard → Enquiries and emailed to the address in Customizer.
 */

get_header();

while ( have_posts() ) :
	the_post();
	aakam_the_page_hero();
	$interests = array_map( function ( $s ) {
		return get_the_title( $s );
	}, aakam_get_services() );
	$interests[] = __( 'I\'m looking for a job', 'aakam' );
	$interests[] = __( 'Other', 'aakam' );
	?>
<section class="container section-sm">
<div style="display:flex;flex-wrap:wrap;gap:16px;align-items:stretch">
<form id="contact-form" class="tile tile-white form-grid" style="flex:999 1 560px;min-width:0;padding:28px" novalidate>
<label class="field"><?php esc_html_e( 'Your name', 'aakam' ); ?><input type="text" name="name" autocomplete="name" required maxlength="200"></label>
<label class="field"><?php esc_html_e( 'Phone', 'aakam' ); ?><input type="tel" name="phone" autocomplete="tel" maxlength="40"></label>
<label class="field"><?php esc_html_e( 'Email', 'aakam' ); ?><input type="email" name="email" autocomplete="email" required maxlength="200"></label>
<label class="field"><?php esc_html_e( 'I\'m interested in', 'aakam' ); ?><select name="interest"><?php foreach ( $interests as $opt ) : ?><option><?php echo esc_html( $opt ); ?></option><?php endforeach; ?></select></label>
<label class="field field-full"><?php esc_html_e( 'Message', 'aakam' ); ?><textarea name="message" required maxlength="5000"></textarea></label>
<label class="hp" aria-hidden="true"><?php esc_html_e( 'Leave this empty', 'aakam' ); ?><input type="text" name="_honey" tabindex="-1" autocomplete="off"></label>
<div id="form-msg" class="form-msg field-full" role="status" aria-live="polite"></div>
<button class="btn btn-wine field-full" type="submit" style="min-height:46px"><?php esc_html_e( 'Send message', 'aakam' ); ?></button>
<?php $privacy = get_privacy_policy_url(); if ( $privacy ) : ?>
<p class="field-full" style="font-size:13px;color:#E3C9CF"><?php printf( wp_kses_post( __( 'By sending this form you agree to our <a href="%s">Privacy Policy</a>.', 'aakam' ) ), esc_url( $privacy ) ); ?></p>
<?php endif; ?>
</form>
<div class="contact-list" style="flex:1 1 340px">
<a class="contact-item" href="tel:<?php echo esc_attr( aakam_tel() ); ?>"><span class="contact-icon ci-yellow"><?php echo aakam_icon( 'phone' ); // phpcs:ignore ?></span><span><span class="contact-label"><?php esc_html_e( 'Call', 'aakam' ); ?></span><span class="contact-value"><?php echo esc_html( aakam_opt( 'phone' ) ); ?></span></span></a>
<a class="contact-item" href="<?php echo esc_url( aakam_wa() ); ?>" target="_blank" rel="noopener"><span class="contact-icon ci-green"><?php echo aakam_wa_icon(); // phpcs:ignore ?></span><span><span class="contact-label">WhatsApp</span><span class="contact-value"><?php esc_html_e( 'Chat now', 'aakam' ); ?></span></span></a>
<a class="contact-item" href="mailto:<?php echo esc_attr( aakam_opt( 'email' ) ); ?>"><span class="contact-icon ci-yellow"><?php echo aakam_icon( 'mail' ); // phpcs:ignore ?></span><span><span class="contact-label"><?php esc_html_e( 'Email', 'aakam' ); ?></span><span class="contact-value"><?php echo str_replace( '@', '@<wbr>', esc_html( aakam_opt( 'email' ) ) ); // phpcs:ignore ?></span></span></a>
<?php if ( aakam_opt( 'linkedin' ) ) : ?><a class="contact-item" href="<?php echo esc_url( aakam_opt( 'linkedin' ) ); ?>" target="_blank" rel="noopener"><span class="contact-icon ci-linkedin"><?php echo aakam_social_icon( 'linkedin' ); // phpcs:ignore ?></span><span><span class="contact-label">LinkedIn</span><span class="contact-value"><?php esc_html_e( 'Follow us', 'aakam' ); ?></span></span></a><?php endif; ?>
<?php if ( aakam_opt( 'instagram' ) ) : ?><a class="contact-item" href="<?php echo esc_url( aakam_opt( 'instagram' ) ); ?>" target="_blank" rel="noopener"><span class="contact-icon ci-instagram"><?php echo aakam_social_icon( 'instagram' ); // phpcs:ignore ?></span><span><span class="contact-label">Instagram</span><span class="contact-value"><?php esc_html_e( 'Follow us', 'aakam' ); ?></span></span></a><?php endif; ?>
<div class="contact-item"><span class="contact-icon ci-yellow"><?php echo aakam_icon( 'pin' ); // phpcs:ignore ?></span><span><span class="contact-label"><?php esc_html_e( 'Office', 'aakam' ); ?></span><span class="contact-value"><?php echo esc_html( aakam_opt( 'office' ) ); ?></span><?php if ( aakam_opt( 'office_note' ) ) : ?><span class="contact-note"><?php echo esc_html( aakam_opt( 'office_note' ) ); ?></span><?php endif; ?></span></div>
</div>
</div>
</section>
	<?php if ( trim( get_the_content() ) ) : ?>
<section class="container section entry-content">
		<?php the_content(); ?>
</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
