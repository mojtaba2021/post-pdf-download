<?php

namespace PostPDFDownload\Pdf;

class AjaxDownload {




	public function __construct( private PdfGenerator $pdf_generator ) {}

	public function download() {

		$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;

		if ( ! $post_id ) {
			wp_send_json_error( __( 'Invalid post ID.', 'post-pdf-download' ), 400 );
		}

		$nonce = isset( $_GET['_wpnonce'] ) ? wp_unslash( $_GET['_wpnonce'] ) : '';

		if ( ! wp_verify_nonce( $nonce, 'post_pdf_download_' . $post_id ) ) {
			wp_send_json_error( 'Security check failed', 403 );
		}

		$pdf_binary = $this->pdf_generator->generate( $post_id );

		if ( ! $pdf_binary ) {
			wp_send_json_error( __( 'PDF generation failed.', 'post-pdf-download' ), 500 );
		}

		while ( ob_get_level() ) {
			ob_end_clean();
		}

		header( 'Content-Type: application/pdf' );
		header( 'Content-Disposition: attachment; filename="post-' . $post_id . '.pdf"' );

		echo $pdf_binary;
		wp_die();
	}
}
