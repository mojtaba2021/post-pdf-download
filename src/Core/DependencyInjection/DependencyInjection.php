<?php

declare(strict_types=1);

namespace PostPDFDownload\Core\DependencyInjection;

use DI\ContainerBuilder;
use Psr\Container\ContainerInterface;
use Exception;

class DependencyInjection {

	private ContainerBuilder $containerBuilder;
	private ServiceRegistrar $serviceRegistrar;

	/** @var array<ServiceProvider> */
	private array $serviceProviders = [];

	private static ?ContainerInterface $container = null;

	private static bool $booted = false;

	public function __construct(
		?ContainerBuilder $containerBuilder = null,
		?ServiceRegistrar $serviceRegistrar = null,
	) {
		$this->containerBuilder = $containerBuilder ?? new ContainerBuilder();
		$this->serviceRegistrar = $serviceRegistrar ?? new ServiceRegistrar( $this->containerBuilder );

		$this->containerBuilder->useAutowiring( true );
		$this->containerBuilder->useAttributes( true );
	}

	public function bootstrap(): void {
		if ( self::$booted ) {
			throw new Exception( 'The DI container was already booted.' );
		}

		foreach ( $this->serviceProviders as $serviceProvider ) {
			$serviceProvider->register( $this->serviceRegistrar );
		}

		$this->containerBuilder->build();

		foreach ( $this->serviceProviders as $serviceProvider ) {
			$serviceProvider->boot( $this->container() );
		}

		self::$booted = true;
	}

	public function addServiceProvider( ServiceProvider $serviceProvider ): self {
		$this->serviceProviders[] = $serviceProvider;

		return $this;
	}

	/**
	 * @throws Exception
	 */
	public function container(): ContainerInterface {
		if ( self::$container === null ) {
			self::$container = $this->containerBuilder->build();
		}

		return self::$container;
	}

	public function registrar(): ServiceRegistrar {
		return $this->serviceRegistrar;
	}
}
