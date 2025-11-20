<?php

declare(strict_types=1);

namespace PostPDFDownload\Core\DependencyInjection;

use DI\ContainerBuilder;
use DI\Definition\Helper\AutowireDefinitionHelper;
use DI\Definition\Helper\CreateDefinitionHelper;
use DI\Definition\ValueDefinition;

class ServiceDefinition {

	private AutowireDefinitionHelper|CreateDefinitionHelper|ValueDefinition|null $definition = null;

	public function __construct(
		private readonly ContainerBuilder $containerBuilder,
		private readonly string $serviceId,
	) {
	}

	public function class( string $className ): self {
		$this->definition = \DI\create( $className );
		return $this;
	}

	public function value( mixed $value ): self {
		$this->definition = \DI\value( $value );
		return $this;
	}

	public function autowire( ?string $className = null ): self {
		$this->definition = $className
			? \DI\autowire( $className )
			: \DI\autowire();

		return $this;
	}

	/**
	 * @param array<array-key, mixed> $arguments
	 */
	public function arguments( array $arguments ): self {
		if ( $this->definition instanceof AutowireDefinitionHelper ) {
			foreach ( $arguments as $key => $val ) {
				$this->definition->constructorParameter( $key, $val );
			}

			return $this;
		}

		if ( $this->definition instanceof CreateDefinitionHelper ) {
			$this->definition->constructor( ...$arguments );
		}

		return $this;
	}

	public function lazy( bool $flag = true ): self {
		if ( ! $flag || ! is_object( $this->definition ) || ! method_exists( $this->definition, 'lazy' ) ) {
			return $this;
		}

		$this->definition->lazy();

		return $this;
	}

	public function register(): void {
		// If nothing was set, fallback to create() with same ID as class
		if ( ! $this->definition ) {
			$this->definition = \DI\create( $this->serviceId );
		}

		$this->containerBuilder->addDefinitions(
			[
				$this->serviceId => $this->definition,
			]
		);
	}

	public function done(): void {
		$this->register();
	}
}
