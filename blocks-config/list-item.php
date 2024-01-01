<?php
/**
 * Renders the `content/list-item` block on server.
 *
 * @param array    $attributes The block attributes.
 * @param string   $content    The saved content.
 * @param WP_Block $block      The parsed block.
 *
 * @return string Returns the post content with the legacy widget added.
 */
function render_block_cbl_item( $attributes, $content, $block ) {
    $block_helpers = cbl_blocks_helper();

	if ( $block_helpers->it_is_not_amp() ) {
		if ( isset( $attributes['iconTypeSelect'] ) && $attributes['iconTypeSelect'] == 'lottie' ) {
			wp_enqueue_script(
				'cbl-lottie',
				CONTENT_BLOCKS_URL . 'assets/js/lib/lottie.min.js',
				array( 'jquery' ),
				CONTENT_BLOCKS_VERSION,
				true
			);
		}
	}

	return $content;
}


function register_block_cbl_item() {
	register_block_type(
		'content/list-item',
		array(
			'render_callback' => 'render_block_cbl_item',
			'editor_style'    => 'content-blocks-editor-css',
			'editor_script'   => 'cbl-blocks-js',
		)
	);
}

register_block_cbl_item();