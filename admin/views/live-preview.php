<?php
/**
 * View: Live preview panel.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="lglow-preview-panel">
	<div class="lglow-preview-topbar">
		<div class="lglow-preview-topbar-left">
			<span class="lglow-preview-title">
				<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
				<?php esc_html_e( 'Preview', 'loginglow' ); ?>
			</span>
		</div>
		<div class="lglow-live-badge">
			<span class="lglow-live-dot" aria-hidden="true"></span>
			<?php esc_html_e( 'Live', 'loginglow' ); ?>
		</div>
	</div>

	<!-- Browser chrome -->
	<div class="lglow-browser">
		<div class="lglow-browser-dots" aria-hidden="true"><i></i><i></i><i></i></div>
		<div class="lglow-browser-url">
			<svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
			<span>yoursite.com/wp-login.php</span>
		</div>
	</div>

	<!-- Preview viewport -->
	<div class="lglow-preview-viewport" id="lglow-preview-screen">
		<div class="lglow-preview-overlay-layer" id="lglow-preview-overlay"></div>
		<div class="lglow-preview-stage">
			<div class="lglow-prev-logo" id="lglow-prev-logo">
				<img src="" alt="" id="lglow-prev-logo-img" style="display:none; max-height:48px; max-width:120px; object-fit:contain;">
				<div id="lglow-prev-logo-placeholder" class="lglow-prev-logo-ph">
					<img src="<?php echo esc_url( get_site_icon_url( 84, includes_url( 'images/w-logo-blue.png' ) ) ); ?>" alt="" width="28" height="28" style="object-fit:contain;">
				</div>
			</div>
			<div class="lglow-prev-form" id="lglow-prev-form">
				<div class="lglow-prev-field-row">
					<div class="lglow-prev-lbl" id="lglow-prev-lbl-u"><?php esc_html_e( 'Username', 'loginglow' ); ?></div>
					<div class="lglow-prev-inp"></div>
				</div>
				<div class="lglow-prev-field-row">
					<div class="lglow-prev-lbl" id="lglow-prev-lbl-p"><?php esc_html_e( 'Password', 'loginglow' ); ?></div>
					<div class="lglow-prev-inp"></div>
				</div>
				<div class="lglow-prev-cta" id="lglow-prev-btn"><?php esc_html_e( 'Log In', 'loginglow' ); ?></div>
				<div class="lglow-prev-navlink" id="lglow-prev-link"><?php esc_html_e( 'Lost your password?', 'loginglow' ); ?></div>
			</div>
		</div>
	</div>

	<div class="lglow-preview-foot">
		<a href="<?php echo esc_url( wp_login_url() ); ?>" target="_blank" rel="noopener noreferrer" class="lglow-preview-open">
			<?php esc_html_e( 'Open full size', 'loginglow' ); ?>
			<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
		</a>
	</div>
</div>
