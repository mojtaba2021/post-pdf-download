<?php

declare(strict_types=1);

namespace PostPDFDownload\Core\DependencyInjection;

use DI\ContainerBuilder;

class ServiceRegistrar {

	public function __construct(
		private readonly ContainerBuilder $containerBuilder
	) {
	}

	public function define( string $serviceId ): ServiceDefinition {
		return new ServiceDefinition( $this->containerBuilder, $serviceId );
	}

	public function autowire( string $serviceId ): void {
		$this->define( $serviceId )->autowire();
	}
}
