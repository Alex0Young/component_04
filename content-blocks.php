<?php
/*
 * Plugin Name: Content Blocks
 * Author: Example Author
 * Version: 1.0.0
 * Text Domain: content-blocks
 * License: GNU General Public License v3.0
 * @package gutenberg_content_blocks
 */

/**
 * Exit if accessed directly
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants
define( 'CONTENT_BLOCKS_VERSION', '1.0.0' );
define( 'CONTENT_BLOCKS_URL', plugins_url( '/', __FILE__ ) );
define( 'CONTENT_BLOCKS_PATH', plugin_dir_path( __FILE__ ) );
define( 'CONTENT_BLOCKS_FILE', __FILE__ );
define( 'CONTENT_BLOCKS_BASENAME', plugin_basename( __FILE__ ) );
define( 'CONTENT_BLOCKS_STABLE_VERSION', '1.0.0' );
define( 'CBL_TABLET_BREAKPOINT', '976' );
define( 'CBL_MOBILE_BREAKPOINT', '767' );

require_once CONTENT_BLOCKS_PATH . 'includes/plugin.php';