<?php

namespace PostPDFDownload\Frontend;

use PostPDFDownload\Admin\SettingsManager;
use PostPDFDownload\Core\DependencyInjection\AbstractServiceProvider;
use PostPDFDownload\Frontend\FrontendRenderer;
use Psr\Container\ContainerInterface;

class FrontendServiceProvider extends AbstractServiceProvider {


	public function boot( ContainerInterface $container ): void {
		add_action( 'the_content', [ $container->get( ContentModifier::class ), 'modify' ] );
	}
}
