<?php
/**
 * Admin provider: registers admin services and menu pages and handles settings saving.
 *
 * @package PostPDFDownload\Admin
 * @since 1.0.0
 */

namespace PostPDFDownload\Admin;

use PostPDFDownload\Core\DependencyInjection\AbstractServiceProvider;
use Psr\Container\ContainerInterface;

defined( 'ABSPATH' ) || exit;

class AdminServiceProvider extends AbstractServiceProvider {

	public function boot( ContainerInterface $container ): void {
		add_action( 'admin_menu', [ $container->get( AdminPageSettings::class ), 'add_menu_page' ] );
		add_action( 'admin_post_post_pdf_save_settings', [ $container->get( SettingsManager::class ), 'save_settings' ] );
	}
}
