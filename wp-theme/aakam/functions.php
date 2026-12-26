<?php
/**
 * Aakam Workforce Solution theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AAKAM_VERSION', '1.2.2' );
define( 'AAKAM_DIR', get_template_directory() );
define( 'AAKAM_URI', get_template_directory_uri() );

require AAKAM_DIR . '/inc/icons.php';
require AAKAM_DIR . '/inc/setup.php';
require AAKAM_DIR . '/inc/customizer.php';
require AAKAM_DIR . '/inc/post-types.php';
require AAKAM_DIR . '/inc/contact-form.php';
require AAKAM_DIR . '/inc/template-tags.php';
require AAKAM_DIR . '/inc/seed.php';
