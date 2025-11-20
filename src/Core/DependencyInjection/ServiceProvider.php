<?php

declare(strict_types=1);

namespace PostPDFDownload\Core\DependencyInjection;

use Psr\Container\ContainerInterface;

interface ServiceProvider {

	public function register( ServiceRegistrar $registrar ): void;

	public function boot( ContainerInterface $container ): void;
}
