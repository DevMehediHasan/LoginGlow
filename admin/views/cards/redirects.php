<?php
/**
 * View: Redirects card fields.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lglow_after_login  = lglow_get_option( 'redirect_after_login', '' );
$lglow_after_logout = lglow_get_option( 'redirect_after_logout', '' );
$lglow_key        = LGLOW_OPTION_KEY;
?>
<div class="lglow-field-group">
	<div class="lglow-field">
		<div class="lglow-field-meta">
			<label class="lglow-label" for="lglow_redirect_login"><?php esc_html_e( 'After Login', 'loginglow' ); ?></label>
			<span class="lglow-hint"><?php esc_html_e( 'Leave blank for WordPress default behavior.', 'loginglow' ); ?></span>
		</div>
		<div class="lglow-field-control">
			<div class="lglow-input-icon">
				<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="lglow-input-icon-svg"><polyline points="15 10 20 15 15 20"/><path d="M4 4v7a4 4 0 0 0 4 4h12"/></svg>
				<input type="url" id="lglow_redirect_login"
					name="<?php echo esc_attr( $lglow_key ); ?>[redirect_after_login]"
					value="<?php echo esc_attr( $lglow_after_login ); ?>"
					class="lglow-input lglow-input-has-icon"
					placeholder="https://yoursite.com/dashboard">
			</div>
		</div>
	</div>
	<div class="lglow-field">
		<div class="lglow-field-meta">
			<label class="lglow-label" for="lglow_redirect_logout"><?php esc_html_e( 'After Logout', 'loginglow' ); ?></label>
			<span class="lglow-hint"><?php esc_html_e( 'Leave blank to redirect back to the login page.', 'loginglow' ); ?></span>
		</div>
		<div class="lglow-field-control">
			<div class="lglow-input-icon">
				<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="lglow-input-icon-svg"><polyline points="9 10 4 15 9 20"/><path d="M20 4v7a4 4 0 0 1-4 4H4"/></svg>
				<input type="url" id="lglow_redirect_logout"
					name="<?php echo esc_attr( $lglow_key ); ?>[redirect_after_logout]"
					value="<?php echo esc_attr( $lglow_after_logout ); ?>"
					class="lglow-input lglow-input-has-icon"
					placeholder="https://yoursite.com">
			</div>
		</div>
	</div>
</div>
