<?php
/**
 * Plugin Name:       LoginGlow
 * Plugin URI:        https://wordpress.org/plugins/loginglow/
 * Description:       Customize and secure your WordPress login page — logos, gradients, backgrounds, colors, pre-built templates, live preview, a custom login URL, and login attempt limiting. No coding required.
 * Version:           1.3.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Mehedi Hasan
 * Author URI:        https://mmehedi.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       loginglow
 * Domain Path:       /languages
 *
 * @package LoginGlow
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'LGLOW_VERSION',    '1.3.0' );
define( 'LGLOW_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'LGLOW_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'LGLOW_OPTION_KEY', 'lglow_settings' );

/**
 * Main plugin class — singleton pattern.
 */
final class LGLOW_Plugin {

	/** @var LGLOW_Plugin|null */
	private static $instance = null;

	/**
	 * Get or create the singleton instance.
	 *
	 * @return LGLOW_Plugin
	 */
	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor — load includes and hook up.
	 */
	private function __construct() {
		$this->load_includes();
		$this->init_hooks();
	}

	/**
	 * Load required files.
	 */
	private function load_includes(): void {
		require_once LGLOW_PLUGIN_DIR . 'admin/settings.php';
		require_once LGLOW_PLUGIN_DIR . 'frontend/enqueue.php';
		require_once LGLOW_PLUGIN_DIR . 'frontend/class-lglow-login-url.php';
		require_once LGLOW_PLUGIN_DIR . 'frontend/class-lglow-login-limiter.php';
	}

	/**
	 * Register hooks.
	 */
	private function init_hooks(): void {
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'add_action_links' ) );

		// Boot admin and frontend modules.
		LGLOW_Admin_Settings::get_instance();
		LGLOW_Frontend_Enqueue::get_instance();
		LGLOW_Login_URL::get_instance();
		LGLOW_Login_Limiter::get_instance();
	}

	/**
	 * Add a "Settings" link on the Plugins list page.
	 *
	 * @param array $links Existing action links.
	 * @return array
	 */
	public function add_action_links( array $links ): array {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'options-general.php?page=lglow-settings' ) ),
			esc_html__( 'Settings', 'loginglow' )
		);
		array_unshift( $links, $settings_link );
		return $links;
	}
}

/**
 * Helper: retrieve a single plugin setting with an optional default.
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function lglow_get_option( string $key, $default = '' ) {
	$options = get_option( LGLOW_OPTION_KEY, array() );
	return isset( $options[ $key ] ) ? $options[ $key ] : $default;
}

// Boot the plugin.
LGLOW_Plugin::get_instance();
