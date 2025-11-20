<?php
/**
 * Handles retrieving and saving plugin settings.
 *
 * @package PostPDFDownload\Admin
 * @since 1.0.0
 */

namespace PostPDFDownload\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Class SettingsManager
 *
 * Handles retrieval and persistence of plugin settings.
 *
 * @package PostPDFDownload\Admin
 */
class SettingsManager {

	/**
	 * Option name where settings are stored.
	 *
	 * @var string
	 */
	private $option_name = 'post_pdf_download_settings';

	/**
	 * Get plugin settings merged with defaults.
	 *
	 * @since 1.0.0
	 * @return array Settings array.
	 */
	public function get_settings() {
		$default_setting = [
			'enable_button' => true,
			'post_types'    => [ 'post' ],
		];
		$settings        = get_option( $this->option_name, [] );
		return array_merge( $default_setting, $settings );
	}

	/**
	 * Save admin settings.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public function save_settings() {
		// Capability check.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to perform this action.', 'post-pdf-download' ), '', [ 'response' => 403 ] );
		}

		// Verify nonce. This will die on failure.
		check_admin_referer( 'post_pdf_save_settings', 'post_pdf_nonce' );

		// Prepare and sanitize inputs.
		$enable_button = isset( $_POST['enable_button'] ) ? 1 : 0;

		// Extract raw post_types from POST safely and sanitize the string input.
		$post_types_raw = '';
		if ( isset( $_POST['post_types'] ) ) {
			$post_types_raw = sanitize_text_field( wp_unslash( $_POST['post_types'] ) );
		}
		$post_types_arr = [];
		if ( '' !== $post_types_raw ) {
			// Expecting a comma-separated list from the settings input.
			$post_types_arr = array_filter( array_map( 'trim', explode( ',', $post_types_raw ) ) );
			$post_types_arr = array_map( 'sanitize_text_field', $post_types_arr );
			// Restrict to registered post types to avoid invalid values.
			$registered = get_post_types( [], 'names' );
			$post_types_arr = array_values( array_intersect( $post_types_arr, $registered ) );
		}

		$data = [
			'enable_button' => (int) $enable_button,
			'post_types'    => $post_types_arr,
		];

		update_option( $this->option_name, $data );

		wp_safe_redirect( admin_url( 'admin.php?page=post-pdf-download' ) );
		exit;
	}
}
