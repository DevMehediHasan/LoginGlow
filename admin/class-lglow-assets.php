<?php
/**
 * Admin asset enqueueing.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class LGLOW_Admin_Assets {

	public static function enqueue( string $hook ): void {
		if ( 'settings_page_lglow-settings' !== $hook ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );

		wp_enqueue_style(
			'lglow-admin-style',
			LGLOW_PLUGIN_URL . 'assets/admin.css',
			array(),
			LGLOW_VERSION
		);

		wp_enqueue_script(
			'lglow-admin-script',
			LGLOW_PLUGIN_URL . 'assets/admin.js',
			array( 'jquery', 'wp-color-picker' ),
			LGLOW_VERSION,
			true
		);

		wp_localize_script(
			'lglow-admin-script',
			'lglowAdmin',
			array(
				'ajax_url'      => admin_url( 'admin-ajax.php' ),
				'reset_nonce'   => wp_create_nonce( 'lglow_reset_nonce' ),
				'login_url'     => wp_login_url(),
				'upload_title'  => esc_html__( 'Select or Upload Image', 'loginglow' ),
				'upload_btn'    => esc_html__( 'Use this image', 'loginglow' ),
				'confirm_reset' => esc_html__( 'Reset all settings to defaults? This cannot be undone.', 'loginglow' ),
				'reset_success' => esc_html__( 'Settings reset successfully.', 'loginglow' ),
				'reset_error'   => esc_html__( 'Reset failed. Please try again.', 'loginglow' ),
				'saved_msg'     => esc_html__( 'Settings saved.', 'loginglow' ),
				// Current values for live preview init.
				'gradient_color_1'   => lglow_get_option( 'gradient_color_1', '#7c3aed' ),
				'gradient_color_2'   => lglow_get_option( 'gradient_color_2', '#db2777' ),
				'gradient_direction' => lglow_get_option( 'gradient_direction', '135deg' ),
				'home_url'           => trailingslashit( home_url() ),
				'unlock_nonce'       => wp_create_nonce( 'lglow_unlock_nonce' ),
				'unlock_title'       => esc_html__( 'Unlock IP', 'loginglow' ),
				'unlock_confirm'     => esc_html__( 'Unlock this IP address?', 'loginglow' ),
				'unlock_error'       => esc_html__( 'Failed to unlock. Please try again.', 'loginglow' ),
				'clear_title'        => esc_html__( 'Clear All Lockouts', 'loginglow' ),
				'clear_confirm'      => esc_html__( 'Remove all active lockouts? Blocked IPs will regain access immediately.', 'loginglow' ),
				'clear_error'        => esc_html__( 'Failed to clear lockouts. Please try again.', 'loginglow' ),
				'no_lockouts'        => esc_html__( 'No active lockouts', 'loginglow' ),
			)
		);
	}
}
