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
<form id="contact-form" class="tile tile-white form-grid" style="flex:999 1 560px;min-width:0;padding:36px" novalidate>
<label class="field"><?php esc_html_e( 'Your name', 'aakam' ); ?><input type="text" name="name" autocomplete="name" required maxlength="200"></label>
<label class="field"><?php esc_html_e( 'Phone', 'aakam' ); ?><input type="tel" name="phone" autocomplete="tel" maxlength="40"></label>
<label class="field"><?php esc_html_e( 'Email', 'aakam' ); ?><input type="email" name="email" autocomplete="email" required maxlength="200"></label>
<label class="field"><?php esc_html_e( 'I\'m interested in', 'aakam' ); ?><select name="interest"><?php foreach ( $interests as $opt ) : ?><option><?php echo esc_html( $opt ); ?></option><?php endforeach; ?></select></label>
<label class="field field-full"><?php esc_html_e( 'Message', 'aakam' ); ?><textarea name="message" required maxlength="5000"></textarea></label>
<label class="hp" aria-hidden="true"><?php esc_html_e( 'Leave this empty', 'aakam' ); ?><input type="text" name="_honey" tabindex="-1" autocomplete="off"></label>
<div id="form-msg" class="form-msg field-full" role="status" aria-live="polite"></div>
<button class="btn btn-wine field-full" type="submit" style="min-height:54px"><?php esc_html_e( 'Send message', 'aakam' ); ?></button>
<?php $privacy = get_privacy_policy_url(); if ( $privacy ) : ?>
<p class="field-full" style="font-size:13px;color:#E3C9CF"><?php printf( wp_kses_post( __( 'By sending this form you agree to our <a href="%s">Privacy Policy</a>.', 'aakam' ) ), esc_url( $privacy ) ); ?></p>
<?php endif; ?>
</form>
<div class="grid" style="flex:1 1 300px;grid-template-columns:repeat(2,minmax(0,1fr));align-content:start">
<a class="tile tile-gold" href="tel:<?php echo esc_attr( aakam_tel() ); ?>" style="text-decoration:none;color:#1A0509;padding:24px;display:flex;flex-direction:column;gap:10px"><span style="font-size:13px;font-weight:700"><?php esc_html_e( 'Call', 'aakam' ); ?></span><span style="font-size:17px;font-weight:800"><?php echo esc_html( aakam_opt( 'phone' ) ); ?></span></a>
<a class="tile" href="<?php echo esc_url( aakam_wa() ); ?>" target="_blank" rel="noopener" style="background:#25D366;text-decoration:none;color:#08321A;padding:24px;display:flex;flex-direction:column;gap:10px"><span style="font-size:13px;font-weight:700">WhatsApp</span><span style="font-size:17px;font-weight:800"><?php esc_html_e( 'Chat now', 'aakam' ); ?></span></a>
<a class="tile tile-deep" href="mailto:<?php echo esc_attr( aakam_opt( 'email' ) ); ?>" style="text-decoration:none;padding:24px;display:flex;flex-direction:column;gap:8px;grid-column:span 2"><span style="font-size:13px;font-weight:700;color:#F5C518"><?php esc_html_e( 'Email', 'aakam' ); ?></span><span style="font-size:16px;font-weight:700;color:#FFFFFF;word-break:break-word"><?php echo esc_html( aakam_opt( 'email' ) ); ?></span></a>
<div class="tile tile-white" style="padding:24px;display:flex;flex-direction:column;gap:8px;grid-column:span 2"><span class="eyebrow"><?php esc_html_e( 'Office', 'aakam' ); ?></span><span style="font-size:16px;font-weight:700"><?php echo esc_html( aakam_opt( 'office' ) ); ?></span><span style="font-size:14px;color:#E3C9CF"><?php echo esc_html( aakam_opt( 'office_note' ) ); ?></span></div>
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
