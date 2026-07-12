<?php
/**
 * Custom login URL handler.
 *
 * When a login_slug is set, serves wp-login.php at the custom URL
 * and blocks direct access to wp-login.php.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LGLOW_Login_URL {

	/** @var LGLOW_Login_URL|null */
	private static $instance = null;

	/** @var string */
	private $slug = '';

	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->slug = (string) lglow_get_option( 'login_slug', '' );
		if ( empty( $this->slug ) ) {
			return;
		}

		add_action( 'init',             array( $this, 'handle_request' ), 1 );
		add_filter( 'site_url',         array( $this, 'rewrite_login_url' ), 10, 2 );
		add_filter( 'network_site_url', array( $this, 'rewrite_login_url' ), 10, 2 );
		add_filter( 'wp_redirect',      array( $this, 'rewrite_redirect' ) );
	}

	/**
	 * Serve wp-login.php at the custom slug, block direct wp-login.php access.
	 */
	public function handle_request(): void {
		global $pagenow;

		// Normalize request path relative to site home.
		$request = isset( $_SERVER['REQUEST_URI'] )
			? trim( (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ), '/' )
			: '';

		$home_path = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
		if ( $home_path && 0 === strpos( $request, $home_path ) ) {
			$request = trim( substr( $request, strlen( $home_path ) ), '/' );
		}

		// Custom slug requested → serve login page.
		if ( $request === $this->slug ) {
			$pagenow    = 'wp-login.php';
			$user_login = '';
			$error      = '';
			require_once ABSPATH . 'wp-login.php';
			exit;
		}

		// Block direct wp-login.php access (skip AJAX calls).
		if ( 'wp-login.php' === $pagenow && ! ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
			wp_safe_redirect( home_url( '/' ), 302 );
			exit;
		}
	}

	/**
	 * Rewrite wp-login.php links to the custom slug URL.
	 *
	 * @param string $url  Full URL.
	 * @param string $path Original path (unused).
	 * @return string
	 */
	public function rewrite_login_url( string $url, string $path = '' ): string {
		if ( false !== strpos( $url, 'wp-login.php' ) ) {
			$query = (string) wp_parse_url( $url, PHP_URL_QUERY );
			$base  = trailingslashit( home_url() ) . $this->slug;
			return $query ? $base . '?' . $query : $base;
		}
		return $url;
	}

	/**
	 * Rewrite wp-login.php in redirect locations.
	 *
	 * @param string $location Redirect URL.
	 * @return string
	 */
	public function rewrite_redirect( string $location ): string {
		return $this->rewrite_login_url( $location );
	}
}
