<?php
/**
 * View: Security card fields.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lglow_login_slug        = lglow_get_option( 'login_slug', '' );
$lglow_limit_enabled     = lglow_get_option( 'login_limit_enabled', '0' );
$lglow_max_attempts      = lglow_get_option( 'login_max_attempts', '5' );
$lglow_lockout_duration  = lglow_get_option( 'login_lockout_duration', '30' );
$lglow_key               = LGLOW_OPTION_KEY;
?>

<!-- ── Login URL ─────────────────────────────────────── -->
<div class="lglow-field-group">
	<div class="lglow-field">
		<div class="lglow-field-meta">
			<label class="lglow-label" for="lglow_login_slug"><?php esc_html_e( 'Custom Login Slug', 'loginglow' ); ?></label>
			<span class="lglow-hint"><?php esc_html_e( 'Leave blank to keep the default wp-login.php URL. Use a unique slug that does not match any existing page.', 'loginglow' ); ?></span>
		</div>
		<div class="lglow-field-control">
			<div class="lglow-slug-wrap">
				<span class="lglow-slug-prefix"><?php echo esc_html( trailingslashit( home_url() ) ); ?></span>
				<input type="text" id="lglow_login_slug"
					name="<?php echo esc_attr( $lglow_key ); ?>[login_slug]"
					value="<?php echo esc_attr( $lglow_login_slug ); ?>"
					class="lglow-input lglow-slug-input"
					placeholder="my-login"
					autocomplete="off">
			</div>
		</div>
	</div>
</div>
<div class="lglow-warning-notice">
	<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
	<span><?php esc_html_e( 'Important: Note down your custom login URL before saving. If you forget it, deactivate the plugin via FTP or cPanel to restore default access.', 'loginglow' ); ?></span>
</div>

<div class="lglow-divider"></div>

<!-- ── Login Attempt Limiting ────────────────────────── -->
<div class="lglow-field lglow-toggle-row">
	<div class="lglow-field-meta">
		<span class="lglow-label"><?php esc_html_e( 'Login Attempt Limiting', 'loginglow' ); ?></span>
		<span class="lglow-hint"><?php esc_html_e( 'Block an IP address after too many failed login attempts.', 'loginglow' ); ?></span>
	</div>
	<div class="lglow-field-control">
		<label class="lglow-toggle-switch" for="lglow_login_limit_enabled">
			<input type="checkbox" id="lglow_login_limit_enabled"
				name="<?php echo esc_attr( $lglow_key ); ?>[login_limit_enabled]"
				value="1" <?php checked( $lglow_limit_enabled, '1' ); ?>
				data-controls="lglow-limit-opts">
			<span class="lglow-toggle-track"><span class="lglow-toggle-knob"></span></span>
			<span class="lglow-toggle-label"><?php esc_html_e( 'Enable limiting', 'loginglow' ); ?></span>
		</label>
	</div>
</div>

<div id="lglow-limit-opts" <?php echo '1' !== $lglow_limit_enabled ? 'hidden' : ''; ?>>
	<p class="lglow-limit-summary" id="lglow-limit-summary">
		<?php
		printf(
			/* translators: 1: max attempts, 2: lockout duration */
			esc_html__( 'After %1$s failed attempts, the IP will be blocked for %2$s minutes.', 'loginglow' ),
			'<strong id="lglow-summary-attempts">' . esc_html( $lglow_max_attempts ) . '</strong>',
			'<strong id="lglow-summary-duration">' . esc_html( $lglow_lockout_duration ) . '</strong>'
		);
		?>
	</p>
	<div class="lglow-fields-inline" style="margin-top:8px;">
		<div class="lglow-field lglow-field--sm">
			<div class="lglow-field-meta">
				<label class="lglow-label" for="lglow_login_max_attempts"><?php esc_html_e( 'Max Attempts', 'loginglow' ); ?></label>
				<span class="lglow-hint"><?php esc_html_e( 'Before lockout.', 'loginglow' ); ?></span>
			</div>
			<div class="lglow-field-control">
				<div class="lglow-input-unit">
					<input type="number" id="lglow_login_max_attempts"
						name="<?php echo esc_attr( $lglow_key ); ?>[login_max_attempts]"
						value="<?php echo esc_attr( $lglow_max_attempts ); ?>"
						min="1" max="100" step="1" class="lglow-input">
					<span class="lglow-unit"><?php esc_html_e( 'tries', 'loginglow' ); ?></span>
				</div>
			</div>
		</div>
		<div class="lglow-field lglow-field--sm">
			<div class="lglow-field-meta">
				<label class="lglow-label" for="lglow_login_lockout_duration"><?php esc_html_e( 'Lockout Duration', 'loginglow' ); ?></label>
				<span class="lglow-hint"><?php esc_html_e( 'Auto-unlocks after.', 'loginglow' ); ?></span>
			</div>
			<div class="lglow-field-control">
				<div class="lglow-input-unit">
					<input type="number" id="lglow_login_lockout_duration"
						name="<?php echo esc_attr( $lglow_key ); ?>[login_lockout_duration]"
						value="<?php echo esc_attr( $lglow_lockout_duration ); ?>"
						min="1" max="1440" step="1" class="lglow-input">
					<span class="lglow-unit"><?php esc_html_e( 'min', 'loginglow' ); ?></span>
				</div>
			</div>
		</div>
	</div>
</div>
