<?php

namespace PostPDFDownload\Block;

use PostPDFDownload\Core\DependencyInjection\AbstractServiceProvider;
use PostPDFDownload\Core\DependencyInjection\ServiceRegistrar;
use Psr\Container\ContainerInterface;

class BlockServiceProvider extends AbstractServiceProvider {


	public function boot( ContainerInterface $container ): void {
		add_action( 'init', [ $container->get( BlockRegistrar::class ), 'register' ] );
	}
}
