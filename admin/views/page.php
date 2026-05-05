<?php
/**
 * View: Admin settings page layout.
 *
 * Available variable: $settings (LGLOW_Admin_Settings instance).
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="lglow-app">

	<!-- ── Top Header Bar ─────────────────────────────── -->
	<div class="lglow-header">
		<div class="lglow-header-brand">
			<div class="lglow-header-icon" aria-hidden="true">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" opacity=".4"/><circle cx="12" cy="12" r="4" fill="currentColor"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity=".6"/></svg>
			</div>
			<div>
				<h1 class="lglow-header-title"><?php esc_html_e( 'LoginGlow', 'loginglow' ); ?></h1>
				<span class="lglow-header-version">v<?php echo esc_html( LGLOW_VERSION ); ?></span>
			</div>
		</div>
		<div class="lglow-header-actions">
			<a href="<?php echo esc_url( wp_login_url() ); ?>" target="_blank" class="lglow-btn lglow-btn-ghost" rel="noopener noreferrer">
				<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
				<?php esc_html_e( 'View Login Page', 'loginglow' ); ?>
			</a>
		</div>
	</div>

	<!-- ── Settings saved notice (via WP) ────────────── -->
	<?php $settings->render_notices(); ?>

	<!-- ── Tab Navigation ────────────────────────────── -->
	<div class="lglow-tabs-nav" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'loginglow' ); ?>">
		<button type="button" class="lglow-tab-btn is-active" data-tab="general" role="tab" aria-selected="true">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
			<?php esc_html_e( 'General', 'loginglow' ); ?>
		</button>
		<button type="button" class="lglow-tab-btn" data-tab="design" role="tab" aria-selected="false">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="10.5" r="2.5"/><circle cx="8.5" cy="7.5" r="2.5"/><circle cx="6.5" cy="12.5" r="2.5"/><path d="M12 20c-4.4 0-8-3.6-8-8 0-.7.1-1.4.2-2"/></svg>
			<?php esc_html_e( 'Design', 'loginglow' ); ?>
		</button>
		<button type="button" class="lglow-tab-btn" data-tab="security" role="tab" aria-selected="false">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
			<?php esc_html_e( 'Security', 'loginglow' ); ?>
		</button>

	</div>

	<!-- ── Main Two-Column Layout ────────────────────── -->
	<div class="lglow-body">
		<form method="post" action="options.php" id="lglow-form" novalidate>
			<?php settings_fields( 'lglow_settings_group' ); ?>

			<div class="lglow-content-col">

				<!-- ════════════════════════════════════════ TAB: GENERAL ════ -->
				<div class="lglow-tab-panel is-active" id="lglow-tab-general" role="tabpanel">
					<?php
					$settings->render_card(
						'logo',
						__( 'Logo', 'loginglow' ),
						__( 'Replace the WordPress logo with your own brand mark.', 'loginglow' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
						array( $settings, 'render_logo_fields' )
					);
					$settings->render_card(
						'redirects',
						__( 'Redirects', 'loginglow' ),
						__( 'Control where users land after logging in or out.', 'loginglow' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 10 20 15 15 20"/><path d="M4 4v7a4 4 0 0 0 4 4h12"/></svg>',
						array( $settings, 'render_redirect_fields' )
					);
					?>
				</div>

				<!-- ════════════════════════════════════════ TAB: DESIGN ═════ -->
				<div class="lglow-tab-panel" id="lglow-tab-design" role="tabpanel">
					<?php
					$settings->render_card(
						'templates',
						__( 'Quick Templates', 'loginglow' ),
						__( 'Templates apply starter values only. You can edit every field below at any time.', 'loginglow' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
						array( $settings, 'render_template_fields' )
					);
					$settings->render_card(
						'background',
						__( 'Background', 'loginglow' ),
						__( 'Set the page background color, image, and optional overlay tint.', 'loginglow' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>',
						array( $settings, 'render_background_fields' )
					);
					$settings->render_card(
						'form',
						__( 'Form Card', 'loginglow' ),
						__( 'Style the login form container — background, corners, shadow.', 'loginglow' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="12" y2="15"/></svg>',
						array( $settings, 'render_form_fields' )
					);
					$settings->render_card(
						'button',
						__( 'Button & Links', 'loginglow' ),
						__( 'Customize login button colors and text link color.', 'loginglow' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="8" width="20" height="8" rx="4"/></svg>',
						array( $settings, 'render_button_fields' )
					);
					?>
				</div>

				<!-- ════════════════════════════════════════ TAB: SECURITY ════ -->
				<div class="lglow-tab-panel" id="lglow-tab-security" role="tabpanel">
					<?php
					$settings->render_card(
						'login-url',
						__( 'Login Protection', 'loginglow' ),
						__( 'Change the login URL and limit failed login attempts.', 'loginglow' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
						array( $settings, 'render_security_fields' )
					);
					$settings->render_card(
						'lockouts',
						__( 'Active Lockouts', 'loginglow' ),
						__( 'IPs currently blocked due to too many failed login attempts.', 'loginglow' ),
						'<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
						array( $settings, 'render_lockout_fields' )
					);
					?>
				</div>

			</div><!-- .lglow-content-col -->

			<!-- ── Right: Live Preview ──────────────────── -->
			<div class="lglow-preview-col">
				<?php include LGLOW_PLUGIN_DIR . 'admin/views/live-preview.php'; ?>
			</div>

		</form>
	</div><!-- .lglow-body -->

	<!-- ── Sticky Save Bar ───────────────────────────── -->
	<div class="lglow-save-bar" id="lglow-save-bar">
		<div class="lglow-save-bar-inner">
			<div class="lglow-save-bar-left">
				<span class="lglow-save-status" id="lglow-save-status" aria-live="polite"></span>
			</div>
			<div class="lglow-save-bar-actions">
				<button type="button" id="lglow-reset-btn" class="lglow-btn lglow-btn-ghost">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-4.95"/></svg>
					<?php esc_html_e( 'Reset', 'loginglow' ); ?>
				</button>
				<button type="submit" form="lglow-form" class="lglow-btn lglow-btn-primary" id="lglow-save-btn">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13"/><polyline points="7 3 7 8 15 8"/></svg>
					<?php esc_html_e( 'Save Settings', 'loginglow' ); ?>
				</button>
			</div>
		</div>
	</div>

	<!-- ── Reset Confirmation Modal ───────────────────── -->
	<div class="lglow-modal-overlay" id="lglow-reset-modal" hidden>
		<div class="lglow-modal" role="dialog" aria-modal="true" aria-labelledby="lglow-reset-modal-title" aria-describedby="lglow-reset-modal-message">
			<div class="lglow-modal-header">
				<h3 class="lglow-modal-title" id="lglow-reset-modal-title"><?php esc_html_e( 'Reset Settings', 'loginglow' ); ?></h3>
			</div>
			<div class="lglow-modal-body">
				<p id="lglow-reset-modal-message"><?php esc_html_e( 'Are you sure you want to reset all settings to defaults? This action cannot be undone.', 'loginglow' ); ?></p>
			</div>
			<div class="lglow-modal-actions">
				<button type="button" class="lglow-btn lglow-btn-outline" id="lglow-reset-cancel">
					<?php esc_html_e( 'Cancel', 'loginglow' ); ?>
				</button>
				<button type="button" class="lglow-btn lglow-btn-danger" id="lglow-reset-confirm">
					<?php esc_html_e( 'Reset', 'loginglow' ); ?>
				</button>
			</div>
		</div>
	</div>

	<!-- ── Lockout Confirmation Modal ────────────────── -->
	<div class="lglow-modal-overlay" id="lglow-lockout-modal" hidden>
		<div class="lglow-modal" role="dialog" aria-modal="true" aria-labelledby="lglow-lockout-modal-title" aria-describedby="lglow-lockout-modal-message">
			<div class="lglow-modal-header">
				<h3 class="lglow-modal-title" id="lglow-lockout-modal-title"></h3>
			</div>
			<div class="lglow-modal-body">
				<p id="lglow-lockout-modal-message"></p>
			</div>
			<div class="lglow-modal-actions">
				<button type="button" class="lglow-btn lglow-btn-outline" id="lglow-lockout-modal-cancel">
					<?php esc_html_e( 'Cancel', 'loginglow' ); ?>
				</button>
				<button type="button" class="lglow-btn lglow-btn-danger" id="lglow-lockout-modal-confirm">
					<?php esc_html_e( 'Confirm', 'loginglow' ); ?>
				</button>
			</div>
		</div>
	</div>

	<!-- ── Footer Branding ───────────────────────────── -->
	<div class="lglow-app-footer">
		<span class="lglow-app-footer-text">
			<strong><?php esc_html_e( 'LoginGlow', 'loginglow' ); ?></strong>
			<span class="lglow-app-footer-sep" aria-hidden="true">·</span>
			<?php esc_html_e( 'Made by', 'loginglow' ); ?>
			<a href="https://mmehedi.com" target="_blank" rel="noopener noreferrer" class="lglow-app-footer-author">Mehedi Hasan</a>
		</span>
	</div>

</div><!-- .lglow-app -->
