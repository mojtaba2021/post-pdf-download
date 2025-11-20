<?php

/**
 * Main plugin bootstrapper.
 *
 * @package PostPDFDownload\Core
 * @since 1.0.0
 */

namespace PostPDFDownload\Core;

use PostPDFDownload\Admin\AdminServiceProvider;
use PostPDFDownload\Block\BlockServiceProvider;
use PostPDFDownload\Core\DependencyInjection\DependencyInjection;
use PostPDFDownload\Frontend\FrontendServiceProvider;
use PostPDFDownload\Pdf\PdfServiceProvider;

class Plugin {

	/**
	 * Plugin bootstrapper class.
	 *
	 * Registers service providers and bootstraps the plugin.
	 */
	public function __construct( private DependencyInjection $di ) {
		$this->di->addServiceProvider( new AdminServiceProvider() )
			->addServiceProvider( new FrontendServiceProvider() )
			->addServiceProvider( new PdfServiceProvider() )
			->addServiceProvider( new BlockServiceProvider() )
			->bootstrap();
	}
}
