<?php

/**
 * Frontend renderer that outputs the PDF download button.
 *
 * @package PostPDFDownload\Frontend
 * @since 1.0.0
 */

namespace PostPDFDownload\Frontend;

defined( 'ABSPATH' ) || exit;

class FrontendRenderer {


	/**
	 * Render the download button HTML.
	 *
	 * @param array $settings Plugin settings.
	 * @since 1.0.0
	 * @return string|null HTML anchor or null.
	 */
	public function render( array $settings ): ?string {

		if ( ! is_single() ) {
			return null;
		}

		if ( empty( $settings['enable_button'] ) ) {
			return null;
		}

		if ( ! in_array( get_post_type(), $settings['post_types'] ?? [] ) ) {
			return null;
		}

		global $post;
		if ( empty( $post ) || ! isset( $post->ID ) ) {
			return null;
		}

		$post_id    = $post->ID;
		$button_text = $settings['button_text'] ?? 'Download PDF';

		$pdf_url = wp_nonce_url(
			admin_url( 'admin-ajax.php?action=post_pdf_download&post_id=' . $post_id ),
			'post_pdf_download_' . $post_id
		);

		return sprintf(
			'<a href="%s" class="%s">%s</a>',
			esc_url( $pdf_url ),
			esc_attr( 'download-pdf-button' ),
			esc_html( $button_text )
		);
	}
}
