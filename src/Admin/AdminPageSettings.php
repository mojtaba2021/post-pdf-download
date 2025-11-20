<?php

namespace PostPDFDownload\Admin;

use PostPDFDownload\Admin\SettingsManager;

class AdminPageSettings {


	public function __construct( private SettingsManager $setting_manager ) {}

	/**
	 * Add plugin admin menu page.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public function add_menu_page() {
			add_menu_page(
				'Post PDF Download',
				'Post PDF Download',
				'manage_options',
				'post-pdf-download',
				[ $this, 'render_admin_page' ]
			);
	}

	/**
	 * Render the admin settings page.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public function render_admin_page() {
		$settings = $this->setting_manager->get_settings();

		?>
		<div class="wrap">
			<h1>Post PDF Download Settings</h1>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'post_pdf_save_settings', 'post_pdf_nonce' ); ?>
				<input type="hidden" name="action" value="post_pdf_save_settings">
				<label>
					<input type="checkbox" name="enable_button" value="1" <?php checked( $settings['enable_button'], true ); ?>>
					Enable PDF Download Button
				</label>
				<br><br>
				<label>
					Post Types (comma-separated):
					<input type="text" name="post_types" value="<?php echo esc_attr( implode( ',', $settings['post_types'] ?? [] ) ); ?>">
				</label>
				<br><br>
				<button type="submit" class="button button-primary">Save Settings</button>
			</form>
		</div>
		<?php
	}
}
