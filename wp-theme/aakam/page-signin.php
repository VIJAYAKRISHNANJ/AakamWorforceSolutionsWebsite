<?php
/**
 * Sign In page (slug "signin"): portal coming soon, with ways to reach the team.
 */

get_header();
$email = aakam_opt( 'email' );
?>
<section class="container section-sm" style="padding-top:24px">
<div style="display:flex;flex-wrap:wrap;gap:16px;align-items:stretch">
<div class="tile tile-wine on-dark" style="flex:1 1 420px;display:flex;flex-direction:column;justify-content:space-between;gap:32px;min-height:520px;padding:44px">
<span class="pill pill-dark" style="align-self:flex-start"><?php esc_html_e( 'Aakam portal', 'aakam' ); ?></span>
<div><h1 style="font-size:clamp(30px,3.6vw,48px);line-height:1.125;font-weight:700"><?php echo esc_html( aakam_heading( get_queried_object_id() ) ); ?></h1>
<?php if ( has_excerpt() ) : ?><p class="lead" style="margin-top:16px"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?></div>
<div class="grid grid-2" style="gap:12px">
<div style="background:#5A1626;border-radius:20px;padding:18px"><span style="display:block;font-size:13px;font-weight:700;color:#F5C518"><?php esc_html_e( 'Job seekers', 'aakam' ); ?></span><span style="display:block;margin-top:6px;font-size:15px;line-height:1.5;color:#FFFFFF"><?php esc_html_e( 'Applications, interview dates, resume', 'aakam' ); ?></span></div>
<div style="background:#F5C518;border-radius:20px;padding:18px"><span style="display:block;font-size:13px;font-weight:700;color:#1A0509"><?php esc_html_e( 'Employers', 'aakam' ); ?></span><span style="display:block;margin-top:6px;font-size:15px;line-height:1.5;color:#1A0509"><?php esc_html_e( 'Open roles, shortlists, updates', 'aakam' ); ?></span></div>
</div>
</div>
<div class="tile tile-white" style="flex:1 1 420px;display:flex;flex-direction:column;gap:20px;padding:44px">
<div class="segmented" role="group" aria-label="<?php esc_attr_e( 'I am a', 'aakam' ); ?>"><button type="button" data-audience="job" aria-pressed="true"><?php esc_html_e( 'Job seeker', 'aakam' ); ?></button><button type="button" data-audience="emp" aria-pressed="false"><?php esc_html_e( 'Employer', 'aakam' ); ?></button></div>
<div data-for="job" style="display:flex;flex-direction:column;gap:16px">
<h2 style="font-size:22px;font-weight:700;color:#FFFFFF"><?php esc_html_e( 'Looking for a job?', 'aakam' ); ?></h2>
<p class="text"><?php esc_html_e( 'Until the portal opens, send us your resume and we\'ll match you with suitable openings.', 'aakam' ); ?></p>
<a class="btn btn-wine" href="mailto:<?php echo esc_attr( $email ); ?>?subject=Resume%20submission"><?php esc_html_e( 'Email your resume', 'aakam' ); ?></a>
<a class="btn btn-whatsapp" href="<?php echo esc_url( aakam_wa() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Send it on WhatsApp', 'aakam' ); ?></a>
<?php aakam_social_row( true ); ?>
</div>
<div data-for="emp" hidden style="display:flex;flex-direction:column;gap:16px">
<h2 style="font-size:22px;font-weight:700;color:#FFFFFF"><?php esc_html_e( 'Hiring or need HR support?', 'aakam' ); ?></h2>
<p class="text"><?php esc_html_e( 'Your dedicated account manager can share updates on your requirements directly.', 'aakam' ); ?></p>
<a class="btn btn-wine" href="<?php echo esc_url( aakam_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Send a requirement', 'aakam' ); ?></a>
<a class="btn btn-gold" href="tel:<?php echo esc_attr( aakam_tel() ); ?>"><?php echo esc_html( sprintf( __( 'Call %s', 'aakam' ), aakam_opt( 'phone' ) ) ); ?></a>
</div>
<p style="font-size:14px;color:#E3C9CF;margin-top:auto"><?php esc_html_e( 'Already working with us? Contact your account manager or email', 'aakam' ); ?> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>.</p>
</div>
</div>
</section>
<?php
get_footer();
