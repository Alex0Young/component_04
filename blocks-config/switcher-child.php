<?php
/**
 * Server-side rendering of the `cbl/content-switcher` block.
 *
 * @package WordPress
 */
function get_content_switcher_child_css( $attr, $unique_id ) {
	$block_helpers          = cbl_blocks_helper();
	$css                    = new ContentBlocks_css();
	$media_query            = array();
	$media_query['mobile']  = apply_filters( 'Content_BLocks_mobile_media_query', '(max-width: 767px)' );
	$media_query['tablet']  = apply_filters( 'Content_BLocks_tablet_media_query', '(max-width: 1024px)' );
	$media_query['desktop'] = apply_filters( 'Content_BLocks_tablet_media_query', '(min-width: 1025px)' );

	// icon Size
	if ( isset( $attr['margin'] ) ) {
        $swircherMargin = $attr['margin'];
        $css->set_selector( '.' . $unique_id  );
        $css->add_property( 'margin', $css->render_string( $css->render_spacing( $swircherMargin['Desktop'], isset($swircherMargin['unit']['Desktop'])?$swircherMargin['unit']['Desktop']:$swircherMargin['unit']  ) ));
    }

	if ( isset( $attr['padding'] ) ) {
		$switchPadding = $attr['padding'];
        $css->set_selector( '.' . $unique_id  );
		$css->add_property( 'padding', $css->render_string($css->render_spacing( $switchPadding['Desktop'], isset($switchPadding['unit']['Desktop'])?$switchPadding['unit']['Desktop']:$switchPadding['unit']  ) ));
	}

	$css->start_media_query( 'tablet' );
	// // Tablet Styles.

	if ( isset( $attr['margin'] ) ) {
        $swircherMargin = $attr['margin'];
        $css->set_selector( '.' . $unique_id  );
        $css->add_property( 'margin', $css->render_string( $css->render_spacing( $swircherMargin['Tablet'], isset($swircherMargin['unit']['Tablet'])?$swircherMargin['unit']['Tablet']:$swircherMargin['unit']  ) ));
    }

	if ( isset( $attr['padding'] ) ) {
		$switchPadding = $attr['padding'];
        $css->set_selector( '.' . $unique_id  );
		$css->add_property( 'padding', $css->render_string($css->render_spacing( $switchPadding['Tablet'], isset($switchPadding['unit']['Tablet'])?$switchPadding['unit']['Tablet']:$switchPadding['unit']  ) ));
	}
	$css->stop_media_query();
	$css->start_media_query( 'mobile' );
	// // Mobile Styles.



	if ( isset( $attr['margin'] ) ) {
        $swircherMargin = $attr['margin'];
        $css->set_selector( '.' . $unique_id  );
        $css->add_property( 'margin', $css->render_string( $css->render_spacing( $swircherMargin['Mobile'], isset($swircherMargin['unit']['Mobile'])?$swircherMargin['unit']['Mobile']:$swircherMargin['unit']  ) ));
    }

	if ( isset( $attr['padding'] ) ) {
		$switchPadding = $attr['padding'];
        $css->set_selector( '.' . $unique_id  );
		$css->add_property( 'padding', $css->render_string($css->render_spacing( $switchPadding['Mobile'], isset($switchPadding['unit']['Mobile'])?$switchPadding['unit']['Mobile']:$switchPadding['unit']  ) ));
	}


	$css->stop_media_query();

	return $css->css_output();
}/**
 * Registers the `cbl/content-switcher` block on the server.
 */
function register_block_cbl_switcher_child() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}
	register_block_type(
		'content/switcher-child',
		array(

			'editor_style'  => 'content-blocks-editor-css',
			'editor_script' => 'cbl-blocks-js',
		)
	);

}

register_block_cbl_switcher_child();
