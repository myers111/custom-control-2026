<?php
/**
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package custom-control-2026
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'CC_THEME_DIR', trailingslashit( get_template_directory() ) );
define( 'CC_THEME_URI', trailingslashit( esc_url( get_template_directory_uri() ) ) );

// THEME ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

require_once CC_THEME_DIR . 'includes/functions/action.php';
require_once CC_THEME_DIR . 'includes/functions/helper.php';

// PAGES ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

require_once CC_THEME_DIR . 'includes/functions/page-meta.php';

require_once CC_THEME_DIR . 'includes/functions/page-section.php';
require_once CC_THEME_DIR . 'includes/functions/page-section-meta.php';
require_once CC_THEME_DIR . 'includes/functions/page-section-table.php';

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
