<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define class 'CBL_Plugin' if not Exists
if ( ! class_exists( 'CBL_Plugin' ) ) {

	/**
	 * Define CBL_Plugin class
	 */
	class CBL_Plugin {

		/**
		 * Member Variable
		 *
		 * @var object instance
		 */
		private static $instance = null;

		/**
		 * Content Addons Settings Page Slug
		 *
		 * @var page_slug
		 */
		protected $page_slug = 'cbl_panel';

		/**
		 * Constructor for the class
		 */
		public function __construct() {
			 // Enqueue the required files
			$this->cbl_setup();
			add_filter( 'plugin_action_links_' . CONTENT_BLOCKS_BASENAME, array( $this, 'add_action_links' ), 10, 2 );
			add_action( 'plugins_loaded', array( $this, 'load_plugin' ) );
			 add_filter('wp_img_tag_add_loading_attr', array( $this, 'gscbl_skip_lazy_load' ) , 10, 3);

			if ( ! $this->is_gutenberg_active() ) {
				return;
			}
		}

		/*
		 * Triggers initial functions
		 *
		 * @since 1.0.0
		 * @access public
		 *
		 * @return void
		 */
		public function cbl_setup() {
			$this->load_domain();

			$this->init_files();
		}

		public function add_action_links( $links ) {
			$new_links[] = sprintf( '<a href="%1$s">%2$s</a>', admin_url( 'admin.php?page=' . $this->page_slug . '&path=welcome' ), __( 'Settings', 'content-blocks' ) );

			return $new_links + $links;
		}

		function gscbl_skip_lazy_load($value, $image, $context)
		{
			if (strpos($image, 'no-lazyload') !== false) $value = 'eager';
			return $value;
		}

		/*
		 * Load Content Block for Gutenberg text domain
		 *
		 * @since 1.0.0
		 * @access public
		 *
		 * @return void
		 */
		public function load_domain() {
			 load_plugin_textdomain( 'content-blocks', false, dirname( CONTENT_BLOCKS_BASENAME ) . '/languages/' );
		}

		/*
		 * Load necessary files
		 *
		 * @since 1.0.0
		 * @access public
		 *
		 * @return void
		 */
		public function load_plugin() {
			 require_once CONTENT_BLOCKS_PATH . 'includes/content-blocks-css.php';
			 require_once CONTENT_BLOCKS_PATH . 'classes/class-rest-api.php';
			 require_once CONTENT_BLOCKS_PATH . 'blocks-config/post.php';
		}

		/**
		 * Setup the post select API endpoint.
		 *
		 * @return void
		 */
		public function is_gutenberg_active() {
			 return function_exists( 'register_block_type' );
		}

		/**
		 * Init files
		 *
		 * @return void
		 */
		public function init_files() {
			require_once CONTENT_BLOCKS_PATH . 'classes/class-cbl-assets-generator.php';

			if ( is_admin() ) {
				require_once CONTENT_BLOCKS_PATH . 'admin/includes/rollback.php';
			}
			require_once CONTENT_BLOCKS_PATH . 'admin/includes/cbl-panel/class-cbl-panel.php';

			require_once CONTENT_BLOCKS_PATH . 'classes/class-cbl-blocks-helper.php';

			require_once CONTENT_BLOCKS_PATH . 'classes/class-cbl-blocks-integrations.php';

			require_once CONTENT_BLOCKS_PATH . 'includes/googe-fonts/class-cbl-webfont-loader.php';

			require_once CONTENT_BLOCKS_PATH . 'includes/googe-fonts/class-cbl-fonts.php';

			$settings = apply_filters( 'cbl_settings', get_option( 'cbl_blocks_settings', array() ) );

			if ( isset( $settings['enable-post-editor-sidebar'] ) && $settings['enable-post-editor-sidebar'] ) {
				require_once CONTENT_BLOCKS_PATH . 'global-settings/class-cbl-global-settings.php';
			}
		}

		/**
		 * Creates and returns an instance of the class
		 *
		 * @since 1.0.0
		 * @access public
		 * return object
		 */
		public static function get_instance() {
			if ( self::$instance == null ) {
				self::$instance = new self();
			}

			return self::$instance;
		}
	}
}

if ( ! function_exists( 'cbl_plugin' ) ) {

	/**
	 * Returns an instance of the plugin class.
	 *
	 * @since  1.0.0
	 * @return object
	 */
	function cbl_plugin() {
		 return CBL_Plugin::get_instance();
	}
}

cbl_plugin();
