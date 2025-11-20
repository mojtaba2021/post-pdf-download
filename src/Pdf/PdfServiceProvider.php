<?php


namespace PostPDFDownload\Pdf;

use PostPDFDownload\Core\DependencyInjection\AbstractServiceProvider;
use Psr\Container\ContainerInterface;

class PdfServiceProvider extends AbstractServiceProvider {

	public function boot( ContainerInterface $container ): void {
		add_action( 'wp_ajax_post_pdf_download', [ $container->get( AjaxDownload::class ), 'download' ] );
		add_action( 'wp_ajax_nopriv_post_pdf_download', [ $container->get( AjaxDownload::class ), 'download' ] );
	}
}
