<?php
/**
 * Login attempt limiting.
 *
 * Tracks failed login attempts per IP via transients.
 * After exceeding the limit, blocks the IP for the configured duration.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LGLOW_Login_Limiter {

	/** @var LGLOW_Login_Limiter|null */
	private static $instance = null;

	/** WordPress option key for the lockout log. */
	const LOCKOUTS_OPTION = 'lglow_lockouts';

	/** Max entries shown in the admin panel (free version). */
	const MAX_DISPLAY = 5;

	/** @var int */
	private $max_attempts = 5;

	/** @var int Lockout duration in seconds. */
	private $lockout_secs = 1800;

	public static function get_instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		// AJAX handlers always registered so admin can manage lockouts even when feature is off.
		add_action( 'wp_ajax_lglow_unlock_ip',      array( $this, 'ajax_unlock_ip' ) );
		add_action( 'wp_ajax_lglow_clear_lockouts', array( $this, 'ajax_clear_lockouts' ) );

		if ( '1' !== lglow_get_option( 'login_limit_enabled', '0' ) ) {
			return;
		}

		$this->max_attempts = max( 1, (int) lglow_get_option( 'login_max_attempts', 5 ) );
		$this->lockout_secs = max( 60, (int) lglow_get_option( 'login_lockout_duration', 30 ) * 60 );

		add_filter( 'authenticate',    array( $this, 'check_lockout' ), 1, 3 );
		add_action( 'wp_login_failed', array( $this, 'record_failed_attempt' ) );
	}

	// =========================================================================
	// Public: lockout data for admin display
	// =========================================================================

	/**
	 * Returns all currently active (non-expired) lockouts, newest first.
	 *
	 * @return array<string, array{ip:string, attempts:int, locked_at:int, expires_at:int}>
	 */
	public static function get_active_lockouts(): array {
		$lockouts = get_option( self::LOCKOUTS_OPTION, array() );
		$now      = time();
		$active   = array();

		foreach ( $lockouts as $key => $data ) {
			if ( isset( $data['expires_at'] ) && $data['expires_at'] > $now ) {
				$active[ $key ] = $data;
			}
		}

		uasort(
			$active,
			static function ( array $a, array $b ): int {
				return $b['locked_at'] - $a['locked_at'];
			}
		);

		return $active;
	}

	// =========================================================================
	// Hooks
	// =========================================================================



	/**
	 * Block authentication if the IP is currently locked.
	 *
	 * @param WP_User|WP_Error|null $user     Passed-through user.
	 * @param string                $username Submitted username.
	 * @param string                $password Submitted password.
	 * @return WP_User|WP_Error|null
	 */
	public function check_lockout( $user, string $username, string $password ) {
		$ip = $this->get_ip();
		if ( ! $ip ) {
			return $user;
		}

		if ( get_transient( $this->lock_key( $ip ) ) ) {
			$expires_at = $this->get_lock_expiry( $ip );
			$remaining  = max( 1, (int) ceil( ( $expires_at - time() ) / 60 ) );

			return new WP_Error(
				'lglow_locked',
				sprintf(
					/* translators: %d: minutes remaining until unlock */
					__( '<strong>Too many failed attempts.</strong> Please try again in %d minute(s).', 'loginglow' ),
					$remaining
				)
			);
		}

		return $user;
	}

	/**
	 * Increment the failed-attempt counter for the current IP.
	 *
	 * @param string $username The username that failed.
	 */
	public function record_failed_attempt( string $username ): void {
		$ip = $this->get_ip();
		if ( ! $ip ) {
			return;
		}

		$att_key  = $this->attempt_key( $ip );
		$attempts = (int) get_transient( $att_key ) + 1;
		set_transient( $att_key, $attempts, $this->lockout_secs );

		if ( $attempts >= $this->max_attempts ) {
			set_transient( $this->lock_key( $ip ), 1, $this->lockout_secs );
			$this->log_lockout( $ip, $attempts, $username );
		}
	}

	// =========================================================================
	// AJAX handlers
	// =========================================================================

	public function ajax_unlock_ip(): void {
		check_ajax_referer( 'lglow_unlock_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$ip_key = isset( $_POST['ip_key'] ) ? sanitize_text_field( wp_unslash( $_POST['ip_key'] ) ) : '';
		if ( ! $ip_key ) {
			wp_send_json_error( 'Missing key' );
		}

		$lockouts = get_option( self::LOCKOUTS_OPTION, array() );

		if ( isset( $lockouts[ $ip_key ] ) ) {
			$ip = $lockouts[ $ip_key ]['ip'];
			delete_transient( $this->lock_key( $ip ) );
			delete_transient( $this->attempt_key( $ip ) );
			unset( $lockouts[ $ip_key ] );
			update_option( self::LOCKOUTS_OPTION, $lockouts, false );
		}

		wp_send_json_success();
	}

	public function ajax_clear_lockouts(): void {
		check_ajax_referer( 'lglow_unlock_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Unauthorized' );
		}

		$lockouts = get_option( self::LOCKOUTS_OPTION, array() );

		foreach ( $lockouts as $data ) {
			if ( ! empty( $data['ip'] ) ) {
				delete_transient( $this->lock_key( $data['ip'] ) );
				delete_transient( $this->attempt_key( $data['ip'] ) );
			}
		}

		update_option( self::LOCKOUTS_OPTION, array(), false );
		wp_send_json_success();
	}

	// =========================================================================
	// Helpers
	// =========================================================================

	private function get_ip(): string {
		return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	}

	private function ip_key( string $ip ): string {
		return substr( md5( $ip ), 0, 16 );
	}

	private function attempt_key( string $ip ): string {
		return 'lglow_att_' . $this->ip_key( $ip );
	}

	private function lock_key( string $ip ): string {
		return 'lglow_lock_' . $this->ip_key( $ip );
	}

	private function get_lock_expiry( string $ip ): int {
		$lockouts = get_option( self::LOCKOUTS_OPTION, array() );
		$key      = md5( $ip );
		return isset( $lockouts[ $key ]['expires_at'] ) ? (int) $lockouts[ $key ]['expires_at'] : time();
	}

	private function log_lockout( string $ip, int $attempts, string $username = '' ): void {
		$lockouts           = get_option( self::LOCKOUTS_OPTION, array() );
		$lockouts[ md5( $ip ) ] = array(
			'ip'         => $ip,
			'username'   => $username,
			'attempts'   => $attempts,
			'locked_at'  => time(),
			'expires_at' => time() + $this->lockout_secs,
		);
		update_option( self::LOCKOUTS_OPTION, $lockouts, false );
	}
}
