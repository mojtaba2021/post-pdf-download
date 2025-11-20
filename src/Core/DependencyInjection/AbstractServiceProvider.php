<?php

declare(strict_types=1);

namespace PostPDFDownload\Core\DependencyInjection;

use Psr\Container\ContainerInterface;

class AbstractServiceProvider implements ServiceProvider {

	public function register( ServiceRegistrar $registrar ): void {
		// Nothing by default.
	}

	public function boot( ContainerInterface $container ): void {
		// Nothing by default.
	}
}
