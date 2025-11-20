<?php

namespace PostPDFDownload\Frontend;

use PostPDFDownload\Admin\SettingsManager;
use PostPDFDownload\Frontend\FrontendRenderer;

class ContentModifier {


	public function __construct( private SettingsManager $setting_manager, private FrontendRenderer $frontend_render ) {}

	public function modify( $content ) {
		$settings            = $this->setting_manager->get_settings();
		$download_pdf_button = $this->frontend_render->render( $settings );
		return wp_kses_post( $content ) . wp_kses_post( $download_pdf_button );
	}
}
