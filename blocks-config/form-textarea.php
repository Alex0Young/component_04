<?php
/**
 * Server-side rendering of the `content/form-textarea` block.
 *
 * @package WordPress
 */

/**
 * Renders the `content/form-textarea` block on server.
 *
 * @param array    $attributes The block attributes.
 * @param string   $content    The saved content.
 * @param WP_Block $block      The parsed block.
 *
 * @return string Returns the post content with the legacy widget added.
 */
function render_block_cbl_form_textarea( $attributes, $content, $block ) {

	return $content;
}


/**
 * Register the form_textarea block.
 *
 * @uses render_block_cbl_form_textarea()
 * @throws WP_Error An WP_Error exception parsing the block definition.
 */
function register_block_cbl_form_textarea() {
	register_block_type(
		'content/form-textarea',
		array(
			'render_callback' => 'render_block_cbl_form_textarea',
			'editor_style'    => 'content-blocks-editor-css',
			'editor_script'   => 'cbl-blocks-js',
		)
	);
}

register_block_cbl_form_textarea();
