<?php

/**
 * PDF generator for posts using mPDF.
 *
 * @package PostPDFDownload\Pdf
 * @since 1.0.0
 */

namespace PostPDFDownload\Pdf;

use Dompdf\Dompdf;

defined( 'ABSPATH' ) || exit;

/**
 * Class PdfGenerator
 *
 * Generate PDF files for posts using Dompdf.
 *
 * @package PostPDFDownload\Pdf
 */
class PdfGenerator {

	/**
	 * Generate and output PDF for a post.
	 *
	 * @param int $post_id Post ID.
	 * @since 1.0.0
	 * @return bool False on failure, true on success (streamed and exit).
	 */
	public function generate( int $post_id ): bool {
		$post = get_post( $post_id );
		if ( ! $post ) {
			return false;
		}

		$title_html = '<h1>' . esc_html( $post->post_title ) . '</h1>';

		$image_html = '';
		if ( has_post_thumbnail( $post_id ) ) {
			$image_url  = get_the_post_thumbnail_url( $post_id, 'full' );
			$image_html = '<img src="' . esc_url( $image_url ) . '" style="max-width:100%; height:auto; margin-bottom:20px;">';
		}

		$content = apply_filters( 'the_content', $post->post_content );
		$content = wp_kses_post( $content );

		$html = '<!DOCTYPE html>
					<html dir="rtl" lang="fa">
					<head>
						<meta charset="UTF-8">
						<style>
							@font-face {
								font-family: "DejaVuSans";
								src: url("data:font/truetype;charset=utf-8;base64,");
							}
							body {
								font-family: "DejaVuSans", sans-serif;
								direction: rtl;
								text-align: right;
								unicode-bidi: embed;
							}
							h1, p {
								font-family: "DejaVuSans", sans-serif;
							}
						</style>
					</head>
					<body>
						' . $title_html . '
						' . $image_html . '
						' . $content . '
					</body>
					</html>';

		$this->convert_html_to_pdf( $html, $post_id );
		return true;
	}

	/**
	 * Convert HTML to PDF and force download.
	 *
	 * @param string $html HTML content.
	 * @param int    $post_id Post ID.
	 * @since 1.0.0
	 * @return void
	 */
	private function convert_html_to_pdf( string $html, int $post_id ): void {
		while ( ob_get_level() ) {
			@ob_end_clean();
		}

		$dompdf  = new Dompdf();
		$options = $dompdf->getOptions();
		$options->set( 'isHtml5ParserEnabled', true );
		$options->set( 'isRemoteEnabled', true ); // If images are from URLs
		$options->set( 'defaultFont', 'DejaVuSans' ); // Set default font
		$dompdf->setOptions( $options );

		$dompdf->loadHtml( $html, 'UTF-8' );
		$dompdf->setPaper( 'A4', 'portrait' );
		$dompdf->render();

		$filename = sprintf( 'post-%d.pdf', $post_id );

		$dompdf->stream( $filename, [ 'Attachment' => true ] );
		exit;
	}
}
