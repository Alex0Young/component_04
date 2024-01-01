<?php
/**
 * Server-side rendering of the `content/form-url` block.
 *
 * @package WordPress
 */

/**
 * Renders the `content/form-url` block on server.
 *
 * @param array    $attributes The block attributes.
 * @param string   $content    The saved content.
 * @param WP_Block $block      The parsed block.
 *
 * @return string Returns the post content with the legacy widget added.
 */
function render_block_cbl_form_url( $attributes, $content, $block ) {

	return $content;
}


/**
 * Register the form_url block.
 *
 * @uses render_block_cbl_form_url()
 * @throws WP_Error An WP_Error exception parsing the block definition.
 */
function register_block_cbl_form_url() {
	register_block_type(
		'content/form-url',
		array(
			'render_callback' => 'render_block_cbl_form_url',
			'editor_style'    => 'content-blocks-editor-css',
			'editor_script'   => 'cbl-blocks-js',
		)
	);
}

register_block_cbl_form_url();
