<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * Global Settings
 */
if ( ! class_exists( 'Cbl_Global_Settings' ) ) {

	/**
	 * Global Settings
	 */
	class Cbl_Global_Settings {

		/**
		 * Instance
		 *
		 * @access private
		 * @var object
		 */
		private static $instance;

		/**
		 * Blocks Helpers
		 *
		 * @var CBL_Blocks_Helper|null
		 */
		public $block_helpers;

		/**
		 * Initiator
		 */
		public static function get_instance() {
			if ( ! isset( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Constructor
		 */
		public function __construct() {
			$this->block_helpers = cbl_blocks_helper();
			add_action( 'enqueue_block_editor_assets', array( $this, 'script_enqueue' ) );
			add_action( 'init', array( $this, 'register_cbl_global_settings' ) );
			add_action( 'enqueue_block_assets', array( $this, 'cbl_fronend_global_styles' ), 999 );
			add_filter( 'render_block', array( $this, 'add_data_attr_to_native_blocks' ), 10, 2 );
			add_filter( 'body_class', array( $this, 'add_body_class' ) );
		}

		/**
		 * add_body_class
		 *
		 * @param  mixed $classes
		 * @return void
		 */
		public function add_body_class( $classes ) {
			$apply_color_to_default      = get_option( 'cbl_global_colors_to_default', false );
			$apply_typography_to_default = get_option( 'cbl_global_typography_to_default', false );

			$classes[] = 'cbl-body';
			if ( $apply_color_to_default ) {
				$classes[] = 'cbl-global-colors-to-default';
			}

			if ( $apply_typography_to_default ) {
				$classes[] = 'cbl-global-typography-to-default';
			}

			return $classes;
		}

		/**
		 * add_data_attr_to_native_blocks
		 *
		 * @param  string $block_content
		 * @param  string $block
		 * @return string
		 */
		public function add_data_attr_to_native_blocks( $block_content, $block ) {
			$apply_color_to_default      = get_option( 'cbl_global_colors_to_default', false );
			$apply_typography_to_default = get_option( 'cbl_global_typography_to_default', false );

			if ( ! $apply_color_to_default && ! $apply_typography_to_default ) {
				return $block_content;
			}

			if ( stripos( $block['blockName'], 'core/' ) !== 0 ) {
				return $block_content;
			}

			if ( in_array( $block['blockName'], array( 'core/html', 'core/embed' ) ) ) {
				return $block_content;
			}

			if ( stripos( $block_content, '>' ) !== false ) {
				$new_block_content = $this->str_replace_first( '>', ' data-type="core">', $block_content );
				if ( stripos( $new_block_content, '-- data-type="core">' ) === false ) {
					return $new_block_content;
				}
			}

			return $block_content;
		}

		/**
		 * str_replace_first
		 *
		 * @param  string $search
		 * @param  string $replace
		 * @param  string $subject
		 * @return string
		 */
		function str_replace_first( $search, $replace, $subject ) {
			$pos = strpos( $subject, $search );
			if ( $pos !== false ) {
				return substr_replace( $subject, $replace, $pos, strlen( $search ) );
			}
			return $subject;
		}

		/**
		 * cbl_fronend_global_styles
		 *
		 * @return void
		 */
		function cbl_fronend_global_styles() {
			$this->add_global_color_to_editor();
			$this->add_global_typography_to_editor();
			$this->add_global_block_spacing();
		}

		/**
		 * add_global_block_spacing
		 *
		 * @return string
		 */
		public function add_global_block_spacing() {
			$global_block_spacing = get_option( 'cbl_global_layout' );
			$css                  = new ContentBlocks_css();
			if ( isset( $global_block_spacing['block_spacing'] ) ) {
				$block_global_spacing = $global_block_spacing['block_spacing'];
				$css->set_selector( 'body .entry-content > div:not(:first-child) ' );
				$css->add_property( 'margin-block-start', ( $block_global_spacing . 'px' ) );
				$css->add_property( 'margin-top', ( $block_global_spacing . 'px' ) );
			}

			$this->block_helpers->add_custom_block_css( $css->css_output() );
		}

		/**
		 * add_global_typography_to_editor
		 *
		 * @return string
		 */
		public function add_global_typography_to_editor() {
			$global_typography = get_option( 'cbl_global_typography', array() );
			$apply_to_default  = get_option( 'cbl_global_typography_to_default', false );
			$css               = new ContentBlocks_css();

			if ( isset( $global_typography['heading1'] ) ) {
				$h1_typography = $global_typography['heading1'];

				$css->set_selector( 'h1[class*="content"]' );
				$css->render_typography( $h1_typography, 'Desktop' );
			}

			if ( isset( $global_typography['heading2'] ) ) {
				$h2_typography = $global_typography['heading2'];

				$css->set_selector( 'h2[class*="content"]' );
				$css->render_typography( $h2_typography, 'Desktop' );
			}

			if ( isset( $global_typography['heading3'] ) ) {
				$h3_typography = $global_typography['heading3'];

				$css->set_selector( 'h3[class*="content"]' );
				$css->render_typography( $h3_typography, 'Desktop' );
			}

			if ( isset( $global_typography['heading4'] ) ) {
				$h4_typography = $global_typography['heading4'];

				$css->set_selector( 'h4[class*="content"]' );
				$css->render_typography( $h4_typography, 'Desktop' );
			}

			if ( isset( $global_typography['heading5'] ) ) {
				$h5_typography = $global_typography['heading5'];

				$css->set_selector( 'h5[class*="content"]' );
				$css->render_typography( $h5_typography, 'Desktop' );
			}

			if ( isset( $global_typography['heading6'] ) ) {
				$h6_typography = $global_typography['heading6'];

				$css->set_selector( 'h6[class*="content"]' );
				$css->render_typography( $h6_typography, 'Desktop' );
			}

			if ( isset( $global_typography['button'] ) ) {
				$button_typography = $global_typography['button'];

				$css->set_selector( '[class*="wp-block-content"] .content-button,.content-button a, [class*="wp-block-content"] .content-modal-box-modal-lower-close' );
				$css->render_typography( $button_typography, 'Desktop' );
			}

			if ( isset( $global_typography['paragraph'] ) ) {
				$p_typography = $global_typography['paragraph'];

				$css->set_selector( '.cbl-body, p' );
				$css->render_typography( $p_typography, 'Desktop' );
			}

			// Core blocks styles.
			if ( $apply_to_default ) {
				if ( isset( $global_typography['heading1'] ) ) {
					$h1_typography = $global_typography['heading1'];

					$css->set_selector( '[data-type="core"] h1, h1[data-type="core"]' );
					$css->render_typography( $h1_typography, 'Desktop' );
				}

				if ( isset( $global_typography['heading2'] ) ) {
					$h2_typography = $global_typography['heading2'];

					$css->set_selector( '[data-type="core"] h2, h2[data-type="core"]' );
					$css->render_typography( $h2_typography, 'Desktop' );
				}

				if ( isset( $global_typography['heading3'] ) ) {
					$h3_typography = $global_typography['heading3'];

					$css->set_selector( '[data-type="core"] h3, h3[data-type="core"]' );
					$css->render_typography( $h3_typography, 'Desktop' );
				}

				if ( isset( $global_typography['heading4'] ) ) {
					$h4_typography = $global_typography['heading4'];

					$css->set_selector( '[data-type="core"] h4, h4[data-type="core"]' );
					$css->render_typography( $h4_typography, 'Desktop' );
				}

				if ( isset( $global_typography['heading5'] ) ) {
					$h5_typography = $global_typography['heading5'];

					$css->set_selector( '[data-type="core"] h5, h5[data-type="core"]' );
					$css->render_typography( $h5_typography, 'Desktop' );
				}

				if ( isset( $global_typography['heading6'] ) ) {
					$h6_typography = $global_typography['heading6'];

					$css->set_selector( '[data-type="core"] h6, h6[data-type="core"]' );
					$css->render_typography( $h6_typography, 'Desktop' );
				}

				if ( isset( $global_typography['button'] ) ) {
					$button_typography = $global_typography['button'];

					$css->set_selector( '[data-type="core"] .wp-block-button .wp-block-button__link, .wp-block-button[data-type="core"] .wp-block-button__link' );
					$css->render_typography( $button_typography, 'Desktop' );
				}
			}

			$css->start_media_query( 'tablet' );

			if ( isset( $global_typography['heading1'] ) ) {
				$h1_typography = $global_typography['heading1'];

				$css->set_selector( 'h1[class*="content"]' );
				$css->render_typography( $h1_typography, 'Tablet' );
			}

			if ( isset( $global_typography['heading2'] ) ) {
				$h2_typography = $global_typography['heading2'];

				$css->set_selector( 'h2[class*="content"]' );
				$css->render_typography( $h2_typography, 'Tablet' );
			}

			if ( isset( $global_typography['heading3'] ) ) {
				$h3_typography = $global_typography['heading3'];

				$css->set_selector( 'h3[class*="content"]' );
				$css->render_typography( $h3_typography, 'Tablet' );
			}

			if ( isset( $global_typography['heading4'] ) ) {
				$h4_typography = $global_typography['heading4'];

				$css->set_selector( 'h4[class*="content"]' );
				$css->render_typography( $h4_typography, 'Tablet' );
			}

			if ( isset( $global_typography['heading5'] ) ) {
				$h5_typography = $global_typography['heading5'];

				$css->set_selector( 'h5[class*="content"]' );
				$css->render_typography( $h5_typography, 'Tablet' );
			}

			if ( isset( $global_typography['heading6'] ) ) {
				$h6_typography = $global_typography['heading6'];

				$css->set_selector( 'h6[class*="content"]' );
				$css->render_typography( $h6_typography, 'Tablet' );
			}

			if ( isset( $global_typography['button'] ) ) {
				$button_typography = $global_typography['button'];

				$css->set_selector( '[class*="wp-block-content"] .content-button, [class*="wp-block-content"] .content-modal-box-modal-lower-close' );
				$css->render_typography( $button_typography, 'Tablet' );
			}

			if ( isset( $global_typography['paragraph'] ) ) {
				$p_typography = $global_typography['paragraph'];

				$css->set_selector( '.cbl-body, p' );
				$css->render_typography( $p_typography, 'Tablet' );
			}

			// Core blocks styles.
			if ( $apply_to_default ) {
				if ( isset( $global_typography['heading1'] ) ) {
					$h1_typography = $global_typography['heading1'];

					$css->set_selector( '[data-type="core"] h1, h1[data-type="core"]' );
					$css->render_typography( $h1_typography, 'Tablet' );
				}

				if ( isset( $global_typography['heading2'] ) ) {
					$h2_typography = $global_typography['heading2'];

					$css->set_selector( '[data-type="core"] h2, h2[data-type="core"]' );
					$css->render_typography( $h2_typography, 'Tablet' );
				}

				if ( isset( $global_typography['heading3'] ) ) {
					$h3_typography = $global_typography['heading3'];

					$css->set_selector( '[data-type="core"] h3, h3[data-type="core"]' );
					$css->render_typography( $h3_typography, 'Tablet' );
				}

				if ( isset( $global_typography['heading4'] ) ) {
					$h4_typography = $global_typography['heading4'];

					$css->set_selector( '[data-type="core"] h4, h4[data-type="core"]' );
					$css->render_typography( $h4_typography, 'Tablet' );
				}

				if ( isset( $global_typography['heading5'] ) ) {
					$h5_typography = $global_typography['heading5'];

					$css->set_selector( '[data-type="core"] h5, h5[data-type="core"]' );
					$css->render_typography( $h5_typography, 'Tablet' );
				}

				if ( isset( $global_typography['heading6'] ) ) {
					$h6_typography = $global_typography['heading6'];

					$css->set_selector( '[data-type="core"] h6, h6[data-type="core"]' );
					$css->render_typography( $h6_typography, 'Tablet' );
				}

				if ( isset( $global_typography['button'] ) ) {
					$button_typography = $global_typography['button'];

					$css->set_selector( '[data-type="core"] .wp-block-button .wp-block-button__link, .wp-block-button[data-type="core"] .wp-block-button__link' );
					$css->render_typography( $button_typography, 'Tablet' );
				}
			}

			$css->stop_media_query();
			$css->start_media_query( 'mobile' );

			if ( isset( $global_typography['heading1'] ) ) {
				$h1_typography = $global_typography['heading1'];

				$css->set_selector( 'h1[class*="content"]' );
				$css->render_typography( $h1_typography, 'Mobile' );
			}

			if ( isset( $global_typography['heading2'] ) ) {
				$h2_typography = $global_typography['heading2'];

				$css->set_selector( 'h2[class*="content"]' );
				$css->render_typography( $h2_typography, 'Mobile' );
			}

			if ( isset( $global_typography['heading3'] ) ) {
				$h3_typography = $global_typography['heading3'];

				$css->set_selector( 'h3[class*="content"]' );
				$css->render_typography( $h3_typography, 'Mobile' );
			}

			if ( isset( $global_typography['heading4'] ) ) {
				$h4_typography = $global_typography['heading4'];

				$css->set_selector( 'h4[class*="content"]' );
				$css->render_typography( $h4_typography, 'Mobile' );
			}

			if ( isset( $global_typography['heading5'] ) ) {
				$h5_typography = $global_typography['heading5'];

				$css->set_selector( 'h5[class*="content"]' );
				$css->render_typography( $h5_typography, 'Mobile' );
			}

			if ( isset( $global_typography['heading6'] ) ) {
				$h6_typography = $global_typography['heading6'];

				$css->set_selector( 'h6[class*="content"]' );
				$css->render_typography( $h6_typography, 'Mobile' );
			}

			if ( isset( $global_typography['button'] ) ) {
				$button_typography = $global_typography['button'];

				$css->set_selector( '[class*="wp-block-content"] .content-button, [class*="wp-block-content"] .content-modal-box-modal-lower-close' );
				$css->render_typography( $button_typography, 'Mobile' );
			}

			if ( isset( $global_typography['paragraph'] ) ) {
				$p_typography = $global_typography['paragraph'];

				$css->set_selector( '.cbl-body, p' );
				$css->render_typography( $p_typography, 'Mobile' );
			}

			// Core blocks styles.
			if ( $apply_to_default ) {
				if ( isset( $global_typography['heading1'] ) ) {
					$h1_typography = $global_typography['heading1'];

					$css->set_selector( '[data-type="core"] h1, h1[data-type="core"]' );
					$css->render_typography( $h1_typography, 'Mobile' );
				}

				if ( isset( $global_typography['heading2'] ) ) {
					$h2_typography = $global_typography['heading2'];

					$css->set_selector( '[data-type="core"] h2, h2[data-type="core"]' );
					$css->render_typography( $h2_typography, 'Mobile' );
				}

				if ( isset( $global_typography['heading3'] ) ) {
					$h3_typography = $global_typography['heading3'];

					$css->set_selector( '[data-type="core"] h3, h3[data-type="core"]' );
					$css->render_typography( $h3_typography, 'Mobile' );
				}

				if ( isset( $global_typography['heading4'] ) ) {
					$h4_typography = $global_typography['heading4'];

					$css->set_selector( '[data-type="core"] h4, h4[data-type="core"]' );
					$css->render_typography( $h4_typography, 'Mobile' );
				}

				if ( isset( $global_typography['heading5'] ) ) {
					$h5_typography = $global_typography['heading5'];

					$css->set_selector( '[data-type="core"] h5, h5[data-type="core"]' );
					$css->render_typography( $h5_typography, 'Mobile' );
				}

				if ( isset( $global_typography['heading6'] ) ) {
					$h6_typography = $global_typography['heading6'];

					$css->set_selector( '[data-type="core"] h6, h6[data-type="core"]' );
					$css->render_typography( $h6_typography, 'Mobile' );
				}

				if ( isset( $global_typography['button'] ) ) {
					$button_typography = $global_typography['button'];

					$css->set_selector( '[data-type="core"] .wp-block-button .wp-block-button__link, .wp-block-button[data-type="core"] .wp-block-button__link' );
					$css->render_typography( $button_typography, 'Mobile' );
				}
			}

			$css->stop_media_query();

			$this->block_helpers->add_custom_block_css( $css->css_output() );
		}

		/**
		 * add_global_color_to_editor
		 *
		 * @return string
		 */
		public function add_global_color_to_editor() {
			$global_color_palette = get_option( 'cbl_global_color_palette', 'theme' );
			$apply_to_default     = get_option( 'cbl_global_colors_to_default', false );
			if ( $global_color_palette === 'theme' ) {
				return '';
			}
			$default_value = array(
				'colors'          => array(
					array(
						'slug'  => 'color1',
						'color' => '#0085ba',
					),
					array(
						'slug'  => 'color2',
						'color' => '#333333',
					),
					array(
						'slug'  => 'color3',
						'color' => '#444140',
					),
					array(
						'slug'  => 'color4',
						'color' => '#eaeaea',
					),
					array(
						'slug'  => 'color5',
						'color' => '#ffffff',
					),
				),
				'current_palette' => 'palette-1',
				'custom_colors'   => array(),
			);
			$global_colors = get_option( 'cbl_global_colors', $default_value );
			$css           = new ContentBlocks_css();
			$css->set_selector( ':root' );
			$css->add_property( '--cbl-global-color1', $css->render_color( $global_colors['colors'][0]['color'] ) );
			$css->add_property( '--cbl-global-color2', $css->render_color( $global_colors['colors'][1]['color'] ) );
			$css->add_property( '--cbl-global-color3', $css->render_color( $global_colors['colors'][2]['color'] ) );
			$css->add_property( '--cbl-global-color4', $css->render_color( $global_colors['colors'][3]['color'] ) );
			$css->add_property( '--cbl-global-color5', $css->render_color( $global_colors['colors'][4]['color'] ) );
			$css->set_selector( '[class*="wp-block-content"]' );
			$css->add_property( 'color', $css->render_color( 'var(--cbl-global-color3)' ) );
			$css->set_selector( '[class*="wp-block-content"] h1, [class*="wp-block-content"] h2, [class*="wp-block-content"] h3,[class*="wp-block-content"] h4,[class*="wp-block-content"] h5,[class*="wp-block-content"] h6, a:where(:not([class*="button"]))' );
			$css->add_property( 'color', $css->render_color( 'var(--cbl-global-color2)' ) );
			$css->set_selector( 'a:hover:where(:not([class*="button"]))' );
			$css->add_property( 'color', $css->render_color( 'var(--cbl-global-color1)' ) );
			$css->set_selector( '[class*="wp-block-content"] .content-button, [class*="wp-block-content"] .content-modal-box-modal-lower-close' );
			$css->add_property( 'color', $css->render_color( '#ffffff' ) );
			$css->add_property( 'background-color', $css->render_color( 'var(--cbl-global-color1)' ) );
			$css->add_property( 'border-color', $css->render_color( 'var(--cbl-global-color4)' ) );
			// Core blocks styles.
			if ( $apply_to_default ) {
				$css->set_selector( '[data-type="core"]' );
				$css->add_property( 'color', $css->render_color( 'var(--cbl-global-color3)' ) );
				$css->set_selector( '[data-type="core"] h1, h1[data-type="core"], [data-type="core"] h2, h2[data-type="core"], [data-type="core"] h3, h3[data-type="core"],[data-type="core"] h4, h4[data-type="core"],[data-type="core"] h5, h5[data-type="core"],[data-type="core"] h6, h6[data-type="core"]' );
				$css->add_property( 'color', $css->render_color( 'var(--cbl-global-color2)' ) );
				$css->set_selector( '[data-type="core"] .wp-block-button .wp-block-button__link, .wp-block-button[data-type="core"] .wp-block-button__link' );
				$css->add_property( 'color', $css->render_color( '#ffffff' ) );
				$css->add_property( 'background-color', $css->render_color( 'var(--cbl-global-color1)' ) );
				$css->add_property( 'border-color', $css->render_color( 'var(--cbl-global-color4)' ) );
			}

			$this->block_helpers->add_custom_block_css( $css->css_output() );
		}

		/**
		 * Register Global Settings.
		 *
		 * @return void
		 */
		public function register_cbl_global_settings() {
			// Global Typography Schema.
			$responsive_schema = array(
				'type'       => 'object',
				'properties' => array(
					'Desktop' => array(
						'type' => 'string',
					),
					'Tablet'  => array(
						'type' => 'string',
					),
					'Mobile'  => array(
						'type' => 'string',
					),
					'unit'    => array(
						'type' => 'string',
					),
				),
			);

			$typography_schema = array(
				'type'       => 'object',
				'properties' => array(
					'fontWeight'     => array(
						'type' => 'string',
					),
					'fontStyle'      => array(
						'type' => 'string',
					),
					'textTransform'  => array(
						'type' => 'string',
					),
					'fontFamily'     => array(
						'type' => 'string',
					),
					'textDecoration' => array(
						'type' => 'string',
					),
					'fontSize'       => array(
						'type'       => 'object',
						'properties' => array(
							'Desktop' => array(
								'type' => 'string',
							),
							'Tablet'  => array(
								'type' => 'string',
							),
							'Mobile'  => array(
								'type' => 'string',
							),
							'unit'    => array(
								'type'       => 'object',
								'properties' => array(
									'Desktop' => array(
										'type' => 'string',
									),
									'Tablet'  => array(
										'type' => 'string',
									),
									'Mobile'  => array(
										'type' => 'string',
									),
								),
							),
						),
					),
					'lineHeight'     => $responsive_schema,
					'letterSpacing'  => $responsive_schema,
				),
			);
			// Global Typography Setting register.
			register_setting(
				'cbl_global_settings',
				'cbl_global_typography',
				array(
					'type'         => 'object',
					'description'  => __( 'Config Content Blocks For Gutenberg Global Typography Settings', 'content-blocks' ),
					'show_in_rest' => array(
						'schema' => array(
							'properties' => array(
								'heading1'  => $typography_schema,
								'heading2'  => $typography_schema,
								'heading3'  => $typography_schema,
								'heading4'  => $typography_schema,
								'heading5'  => $typography_schema,
								'heading6'  => $typography_schema,
								'button'    => $typography_schema,
								'paragraph' => $typography_schema,
							),
						),
					),
					'default'      => array(),
				)
			);
			// Global Colors Setting register.
			register_setting(
				'cbl_global_settings',
				'cbl_global_colors',
				array(
					'type'         => 'object',
					'description'  => __( 'Config Content Blocks For Gutenberg Global Colors Settings', 'content-blocks' ),
					'show_in_rest' => array(
						'schema' => array(
							'properties' => array(
								'colors'          => array(
									'type'  => 'array',
									'items' => array(
										'type'       => 'object',
										'properties' => array(
											'slug'  => array(
												'type' => 'string',
											),
											'color' => array(
												'type' => 'string',
											),
										),
									),
								),
								'current_palette' => array(
									'type' => 'string',
								),
								'custom_colors'   => array(
									'type'  => 'array',
									'items' => array(
										'type'       => 'object',
										'properties' => array(
											'slug'  => array(
												'type' => 'string',
											),
											'color' => array(
												'type' => 'string',
											),
											'name'  => array(
												'type' => 'string',
											),
										),
									),
								),
							),
						),
					),
					'default'      => array(
						'colors'          => array(
							array(
								'slug'  => 'color1',
								'color' => '#0085ba',
							),
							array(
								'slug'  => 'color2',
								'color' => '#333333',
							),
							array(
								'slug'  => 'color3',
								'color' => '#444140',
							),
							array(
								'slug'  => 'color4',
								'color' => '#eaeaea',
							),
							array(
								'slug'  => 'color5',
								'color' => '#ffffff',
							),
						),
						'current_palette' => 'palette-1',
					),
				)
			);

			register_setting(
				'cbl_global_settings',
				'cbl_custom_colors',
				array(
					'type'         => 'array',
					'description'  => __( 'Config Content Blocks For Gutenberg Global Colors Settings', 'content-blocks' ),
					'show_in_rest' => array(
						'schema' => array(
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'name'  => array(
										'type' => 'string',
									),
									'slug'  => array(
										'type' => 'string',
									),
									'color' => array(
										'type' => 'string',
									),
								),
							),
						),
					),
					'default'      => array(),
				)
			);

			// Default Color Palette.
			register_setting(
				'cbl_global_settings',
				'cbl_global_color_palette',
				array(
					'type'              => 'string',
					'description'       => __( 'Config Content Blocks For Gutenberg Global Color Palette Settings', 'content-blocks' ),
					'sanitize_callback' => 'sanitize_text_field',
					'show_in_rest'      => true,
					'default'           => 'theme',
				)
			);

			// Global Colors Setting register.
			register_setting(
				'cbl_global_settings',
				'cbl_global_color_palettes',
				array(
					'type'         => 'array',
					'description'  => __( 'Config Content Blocks For Gutenberg Global Colors Settings', 'content-blocks' ),
					'show_in_rest' => array(
						'schema' => array(
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'id'     => array(
										'type' => 'string',
									),
									'name'   => array(
										'type' => 'string',
									),
									'active' => array(
										'type' => 'boolean',
									),
									'colors' => array(
										'type'  => 'array',
										'items' => array(
											'type'       => 'object',
											'properties' => array(
												'slug'  => array(
													'type' => 'string',
												),
												'color' => array(
													'type' => 'string',
												),
											),
										),
									),
									'type'   => array(
										'type' => 'string',
									),
									'skin'   => array(
										'type' => 'string',
									),
								),
							),
						),
					),
					'default'      => array(),
				)
			);

			register_setting(
				'cbl_global_settings',
				'cbl_global_layout',
				array(
					'type'         => 'object',
					'description'  => __( 'Config Content Blocks For Gutenberg Global Layout Settings', 'content-blocks' ),
					'show_in_rest' => array(
						'schema' => array(
							'properties' => array(
								'block_spacing'     => array(
									'type' => 'number',
								),
								'container_width'   => array(
									'type' => 'number',
								),
								'tablet_breakpoint' => array(
									'type' => 'number',
								),
								'mobile_breakpoint' => array(
									'type' => 'number',
								),
							),
						),
					),
					'default'      => array(
						'block_spacing'     => 20,
						'container_width'   => 1200,
						'tablet_breakpoint' => 1024,
						'mobile_breakpoint' => 767,
					),
				)
			);

			// Apply colors to default blocks.
			register_setting(
				'cbl_global_settings',
				'cbl_global_colors_to_default',
				array(
					'type'         => 'boolean',
					'description'  => __( 'Config Content Blocks For Gutenberg Global Colors Settings', 'content-blocks' ),
					'show_in_rest' => true,
					'default'      => false,
				)
			);

			// Apply typography to default blocks.
			register_setting(
				'cbl_global_settings',
				'cbl_global_typography_to_default',
				array(
					'type'         => 'boolean',
					'description'  => __( 'Config Content Blocks For Gutenberg Global Typography Settings', 'content-blocks' ),
					'show_in_rest' => true,
					'default'      => false,
				)
			);
		}

		/**
		 * Enqueue Script for Meta options
		 */
		public function script_enqueue() {
			$current_sidebar = 'post-editor-sidebar';
			if ( isset( $GLOBALS['pagenow'] ) && 'site-editor.php' === $GLOBALS['pagenow'] ) {
				$current_sidebar = 'site-editor-sidebar';
			}
			$asset_file   = CONTENT_BLOCKS_PATH . "global-settings/build/{$current_sidebar}/index.asset.php";
			$dependencies = file_exists( $asset_file ) ? include $asset_file : array();
			$dependencies = $dependencies['dependencies'] ?? array();
			array_push( $dependencies, 'cbl-settings-js' );

			wp_enqueue_script(
				"cbl-global-settings-{$current_sidebar}-js",
				CONTENT_BLOCKS_URL . "global-settings/build/{$current_sidebar}/index.js",
				$dependencies,
				CONTENT_BLOCKS_VERSION,
				true
			);
			wp_enqueue_style(
				'cbl-global-settings-css',
				CONTENT_BLOCKS_URL . "global-settings/build/{$current_sidebar}/index.css",
				array(),
				CONTENT_BLOCKS_VERSION,
				'all'
			);
			wp_localize_script(
				"cbl-global-settings-{$current_sidebar}-js",
				'cblGlobalSettings',
				array(
					'palettes'     => get_option( 'cbl_global_color_palettes', array() ),
					'apiData'      => apply_filters( 'cbl_settings', get_option( 'cbl_blocks_settings', array() ) ),
					'isBlockTheme' => wp_is_block_theme(),
				)
			);
		}
	}
}

/**
 *  Kicking this off by calling 'get_instance()' method
 */
Cbl_Global_Settings::get_instance();
