<?php

namespace PostPDFDownload\Block;

use PostPDFDownload\Admin\SettingsManager;
use PostPDFDownload\Frontend\FrontendRenderer;

defined( 'ABSPATH' ) || exit;

/**
 * Class responsible for registering the block types (metadata or fallback)
 * and rendering the block server-side. This consolidates registrar + renderer
 * into a single DI-resolvable service.
 */
class BlockRegistrar {


	private string $block_dir;

	/**
	 * BlockRegistrar constructor.
	 *
	 * @param SettingsManager  $settings_manager Settings manager.
	 * @param FrontendRenderer $frontend_renderer Renderer instance.
	 * @param string|null      $block_dir Optional block directory.
	 */
	public function __construct( private SettingsManager $settings_manager, private FrontendRenderer $frontend_renderer, ?string $block_dir = null ) {
		$this->block_dir         = $block_dir ?? __DIR__ . '/Block/block';
	}

	/**
	 * Register block types during the WP `init` hook.
	 *
	 * @return void
	 */
	public function register(): void {
		add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_editor_assets' ] );

		register_block_type(
				'post-pdf-download/button',
				[
					'render_callback' => [ $this, 'render' ],
				]
			);
		if ( function_exists( 'register_block_type_from_metadata' ) ) {
			register_block_type_from_metadata( $this->block_dir );
		} else {
			register_block_type(
				'post-pdf-download/button',
				[
					'editor_script'   => 'post-pdf-download-block',
					'editor_style'    => 'post-pdf-download-block-editor',
					'render_callback' => [ $this, 'render' ],
				]
			);
		}
	}

	/**
	 * Server-side render callback for the block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string|null
	 */
	public function render( array $attributes = [] ): ?string {
		$settings = $this->settings_manager->get_settings();
		return $this->frontend_renderer->render( $settings );
	}

	public function enqueue_editor_assets(): void {
		$js_url  = plugins_url( '/Block/block/index.js', __DIR__ );
		$css_url = plugins_url( '/Block/block/editor.css', __DIR__ );

		wp_enqueue_script(
			'post-pdf-download-block',
			$js_url,
			[ 'wp-blocks', 'wp-element' ],
			file_exists( $this->block_dir . '/index.js' ) ? filemtime( $this->block_dir . '/index.js' ) : false,
			true
		);

		wp_enqueue_style(
			'post-pdf-download-block-editor',
			$css_url,
			[],
			file_exists( $this->block_dir . '/editor.css' ) ? filemtime( $this->block_dir . '/editor.css' ) : false
		);
	}
}
