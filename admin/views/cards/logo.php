<?php
/**
 * View: Logo card fields.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lglow_logo_url   = lglow_get_option( 'logo_url', '' );
$lglow_logo_width = lglow_get_option( 'logo_width', '150' );
$lglow_logo_link  = lglow_get_option( 'logo_link_url', '' );
$lglow_key      = LGLOW_OPTION_KEY;
?>
<div class="lglow-field-group">
	<!-- Upload control -->
	<div class="lglow-field">
		<div class="lglow-field-meta">
			<label class="lglow-label"><?php esc_html_e( 'Logo Image', 'loginglow' ); ?></label>
			<span class="lglow-hint"><?php esc_html_e( 'Recommended: transparent PNG or SVG.', 'loginglow' ); ?></span>
		</div>
		<div class="lglow-field-control">
			<div class="lglow-uploader-widget">
				<div class="lglow-uploader-thumb" id="lglow-logo-preview">
					<?php if ( $lglow_logo_url ) : ?>
						<img src="<?php echo esc_url( $lglow_logo_url ); ?>" alt="">
						<button type="button" class="lglow-thumb-remove lglow-media-remove"
							data-target="lglow_logo_url" data-preview="lglow-logo-preview"
							aria-label="<?php esc_attr_e( 'Remove logo', 'loginglow' ); ?>">
							<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
						</button>
					<?php else : ?>
						<div class="lglow-thumb-empty">
							<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".35"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
						</div>
					<?php endif; ?>
				</div>
				<div class="lglow-uploader-actions">
					<input type="hidden" id="lglow_logo_url" name="<?php echo esc_attr( $lglow_key ); ?>[logo_url]" value="<?php echo esc_attr( $lglow_logo_url ); ?>">
					<button type="button" class="lglow-btn lglow-btn-outline lglow-upload-btn"
						data-target="lglow_logo_url" data-preview="lglow-logo-preview">
						<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
						<?php esc_html_e( 'Upload Logo', 'loginglow' ); ?>
					</button>
					<?php if ( $lglow_logo_url ) : ?>
						<button type="button" class="lglow-btn lglow-btn-ghost-sm lglow-media-remove"
							data-target="lglow_logo_url" data-preview="lglow-logo-preview">
							<?php esc_html_e( 'Remove', 'loginglow' ); ?>
						</button>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<div class="lglow-fields-inline">
		<!-- Width -->
		<div class="lglow-field lglow-field--sm">
			<div class="lglow-field-meta">
				<label class="lglow-label" for="lglow_logo_width"><?php esc_html_e( 'Width', 'loginglow' ); ?></label>
				<span class="lglow-hint"><?php esc_html_e( 'Max width: 200px.', 'loginglow' ); ?></span>
			</div>
			<div class="lglow-field-control">
				<div class="lglow-input-unit">
					<input type="number" id="lglow_logo_width"
						name="<?php echo esc_attr( $lglow_key ); ?>[logo_width]"
						value="<?php echo esc_attr( $lglow_logo_width ); ?>"
						min="50" max="500" step="1" class="lglow-input">
					<span class="lglow-unit">px</span>
				</div>
			</div>
		</div>
		<!-- Logo link -->
		<div class="lglow-field lglow-field--grow">
			<div class="lglow-field-meta">
				<label class="lglow-label" for="lglow_logo_link_url"><?php esc_html_e( 'Logo Link URL', 'loginglow' ); ?></label>
				<span class="lglow-hint"><?php esc_html_e( 'Leave blank to link to the homepage.', 'loginglow' ); ?></span>
			</div>
			<div class="lglow-field-control">
				<div class="lglow-input-icon">
					<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="lglow-input-icon-svg"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
					<input type="url" id="lglow_logo_link_url"
						name="<?php echo esc_attr( $lglow_key ); ?>[logo_link_url]"
						value="<?php echo esc_attr( $lglow_logo_link ); ?>"
						class="lglow-input lglow-input-has-icon"
						placeholder="https://yoursite.com">
				</div>
			</div>
		</div>
	</div>
</div>
