<?php
/**
 * View: Security card fields.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lglow_login_slug = lglow_get_option( 'login_slug', '' );
$lglow_key        = LGLOW_OPTION_KEY;
?>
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
