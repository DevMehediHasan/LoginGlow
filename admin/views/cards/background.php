<?php
/**
 * View: Background card fields.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lglow_bg_color         = lglow_get_option( 'bg_color', '#f0f0f1' );
$lglow_bg_image         = lglow_get_option( 'bg_image_url', '' );
$lglow_bg_size          = lglow_get_option( 'bg_size', 'cover' );
$lglow_bg_repeat        = lglow_get_option( 'bg_repeat', 'no-repeat' );
$lglow_gradient_enabled = lglow_get_option( 'gradient_enabled', '0' );
$lglow_gradient_color_1 = lglow_get_option( 'gradient_color_1', '#7c3aed' );
$lglow_gradient_color_2 = lglow_get_option( 'gradient_color_2', '#db2777' );
$lglow_gradient_dir     = lglow_get_option( 'gradient_direction', '135deg' );
$lglow_overlay_enabled  = lglow_get_option( 'overlay_enabled', '0' );
$lglow_overlay_color    = lglow_get_option( 'overlay_color', '#000000' );
$lglow_overlay_opacity  = lglow_get_option( 'overlay_opacity', '0.4' );
$lglow_key            = LGLOW_OPTION_KEY;

$lglow_gradient_directions = array(
	'45deg'           => __( '45° — Diagonal ↘', 'loginglow' ),
	'90deg'           => __( '90° — Horizontal →', 'loginglow' ),
	'135deg'          => __( '135° — Diagonal ↗', 'loginglow' ),
	'180deg'          => __( '180° — Vertical ↓', 'loginglow' ),
	'225deg'          => __( '225° — Diagonal ↙', 'loginglow' ),
	'270deg'          => __( '270° — Horizontal ←', 'loginglow' ),
	'to right'        => __( 'Left → Right', 'loginglow' ),
	'to bottom'       => __( 'Top → Bottom', 'loginglow' ),
	'to bottom right' => __( 'Top-left → Bottom-right', 'loginglow' ),
	'to bottom left'  => __( 'Top-right → Bottom-left', 'loginglow' ),
);
?>
<div class="lglow-field-group">

	<!-- ── Solid background color ─────────────────────── -->
	<div class="lglow-field">
		<div class="lglow-field-meta">
			<label class="lglow-label"><?php esc_html_e( 'Background Color', 'loginglow' ); ?></label>
			<span class="lglow-hint"><?php esc_html_e( 'Fallback when no image or gradient is set.', 'loginglow' ); ?></span>
		</div>
		<div class="lglow-field-control">
			<input type="text" name="<?php echo esc_attr( $lglow_key ); ?>[bg_color]"
				value="<?php echo esc_attr( $lglow_bg_color ); ?>"
				class="lglow-color-picker" data-default-color="#f0f0f1">
		</div>
	</div>

	<div class="lglow-divider"></div>

	<!-- ── Gradient background toggle ────────────────── -->
	<div class="lglow-field lglow-toggle-row">
		<div class="lglow-field-meta">
			<span class="lglow-label"><?php esc_html_e( 'Gradient Background', 'loginglow' ); ?></span>
			<span class="lglow-hint"><?php esc_html_e( 'Overrides solid color. Image still takes highest priority.', 'loginglow' ); ?></span>
		</div>
		<div class="lglow-field-control">
			<label class="lglow-toggle-switch" for="lglow_gradient_enabled">
				<input type="checkbox" id="lglow_gradient_enabled"
					name="<?php echo esc_attr( $lglow_key ); ?>[gradient_enabled]"
					value="1" <?php checked( $lglow_gradient_enabled, '1' ); ?>
					data-controls="lglow-gradient-opts">
				<span class="lglow-toggle-track"><span class="lglow-toggle-knob"></span></span>
				<span class="lglow-toggle-label"><?php esc_html_e( 'Enable gradient', 'loginglow' ); ?></span>
			</label>
		</div>
	</div>

	<!-- Gradient options — conditional -->
	<div class="lglow-conditional" id="lglow-gradient-opts" <?php echo ( '1' === $lglow_gradient_enabled ) ? '' : 'hidden'; ?>>
		<div class="lglow-gradient-preview-bar" id="lglow-gradient-preview-bar"
			style="background: linear-gradient(<?php echo esc_attr( $lglow_gradient_dir ); ?>, <?php echo esc_attr( $lglow_gradient_color_1 ); ?>, <?php echo esc_attr( $lglow_gradient_color_2 ); ?>);">
		</div>
		<div class="lglow-fields-inline lglow-fields-inline--thirds">
			<div class="lglow-field">
				<div class="lglow-field-meta">
					<label class="lglow-label"><?php esc_html_e( 'Color 1', 'loginglow' ); ?></label>
					<span class="lglow-hint"><?php esc_html_e( 'Start color', 'loginglow' ); ?></span>
				</div>
				<div class="lglow-field-control">
					<input type="text" id="lglow_gradient_color_1"
						name="<?php echo esc_attr( $lglow_key ); ?>[gradient_color_1]"
						value="<?php echo esc_attr( $lglow_gradient_color_1 ); ?>"
						class="lglow-color-picker" data-default-color="#7c3aed">
				</div>
			</div>
			<div class="lglow-field">
				<div class="lglow-field-meta">
					<label class="lglow-label"><?php esc_html_e( 'Color 2', 'loginglow' ); ?></label>
					<span class="lglow-hint"><?php esc_html_e( 'End color', 'loginglow' ); ?></span>
				</div>
				<div class="lglow-field-control">
					<input type="text" id="lglow_gradient_color_2"
						name="<?php echo esc_attr( $lglow_key ); ?>[gradient_color_2]"
						value="<?php echo esc_attr( $lglow_gradient_color_2 ); ?>"
						class="lglow-color-picker" data-default-color="#db2777">
				</div>
			</div>
			<div class="lglow-field">
				<div class="lglow-field-meta">
					<label class="lglow-label" for="lglow_gradient_direction"><?php esc_html_e( 'Direction', 'loginglow' ); ?></label>
				</div>
				<div class="lglow-field-control">
					<select id="lglow_gradient_direction"
						name="<?php echo esc_attr( $lglow_key ); ?>[gradient_direction]"
						class="lglow-select">
						<?php foreach ( $lglow_gradient_directions as $lglow_val => $lglow_label ) : ?>
							<option value="<?php echo esc_attr( $lglow_val ); ?>" <?php selected( $lglow_gradient_dir, $lglow_val ); ?>>
								<?php echo esc_html( $lglow_label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
		</div>
	</div><!-- #lglow-gradient-opts -->

	<div class="lglow-divider"></div>

	<!-- ── Background image uploader ─────────────────── -->
	<div class="lglow-field">
		<div class="lglow-field-meta">
			<label class="lglow-label"><?php esc_html_e( 'Background Image', 'loginglow' ); ?></label>
			<span class="lglow-hint"><?php esc_html_e( 'Highest priority — overrides color and gradient. Best at 1920×1080px.', 'loginglow' ); ?></span>
		</div>
		<div class="lglow-field-control">
			<div class="lglow-bg-uploader" id="lglow-bg-uploader">
				<div class="lglow-bg-uploader-thumb" id="lglow-bg-preview" style="<?php echo $lglow_bg_image ? 'background-image:url(' . esc_url( $lglow_bg_image ) . ');background-size:cover;background-position:center;' : ''; ?>">
					<?php if ( ! $lglow_bg_image ) : ?>
						<div class="lglow-bg-thumb-empty">
							<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".35"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
							<span><?php esc_html_e( 'No image selected', 'loginglow' ); ?></span>
						</div>
					<?php else : ?>
						<button type="button" class="lglow-bg-remove lglow-media-remove"
							data-target="lglow_bg_image_url" data-preview="lglow-bg-preview"
							aria-label="<?php esc_attr_e( 'Remove image', 'loginglow' ); ?>">
							<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
							<?php esc_html_e( 'Remove', 'loginglow' ); ?>
						</button>
					<?php endif; ?>
				</div>
				<input type="hidden" id="lglow_bg_image_url" name="<?php echo esc_attr( $lglow_key ); ?>[bg_image_url]" value="<?php echo esc_attr( $lglow_bg_image ); ?>">
				<button type="button" class="lglow-btn lglow-btn-outline lglow-upload-btn"
					data-target="lglow_bg_image_url" data-preview="lglow-bg-preview" data-type="bg">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
					<?php esc_html_e( 'Upload Image', 'loginglow' ); ?>
				</button>
			</div>
		</div>
	</div>

	<!-- Image options — conditional -->
	<div class="lglow-conditional" id="lglow-bg-image-opts" <?php echo $lglow_bg_image ? '' : 'hidden'; ?>>
		<div class="lglow-fields-inline lglow-fields-inline--gap">
			<div class="lglow-field lglow-field--sm">
				<div class="lglow-field-meta">
					<label class="lglow-label" for="lglow_bg_size"><?php esc_html_e( 'Image Size', 'loginglow' ); ?></label>
				</div>
				<div class="lglow-field-control">
					<select id="lglow_bg_size" name="<?php echo esc_attr( $lglow_key ); ?>[bg_size]" class="lglow-select">
						<option value="cover"   <?php selected( $lglow_bg_size, 'cover' ); ?>><?php esc_html_e( 'Cover', 'loginglow' ); ?></option>
						<option value="contain" <?php selected( $lglow_bg_size, 'contain' ); ?>><?php esc_html_e( 'Contain', 'loginglow' ); ?></option>
						<option value="auto"    <?php selected( $lglow_bg_size, 'auto' ); ?>><?php esc_html_e( 'Auto', 'loginglow' ); ?></option>
					</select>
				</div>
			</div>
			<div class="lglow-field lglow-field--sm">
				<div class="lglow-field-meta">
					<label class="lglow-label" for="lglow_bg_repeat"><?php esc_html_e( 'Repeat', 'loginglow' ); ?></label>
				</div>
				<div class="lglow-field-control">
					<select id="lglow_bg_repeat" name="<?php echo esc_attr( $lglow_key ); ?>[bg_repeat]" class="lglow-select">
						<option value="no-repeat" <?php selected( $lglow_bg_repeat, 'no-repeat' ); ?>><?php esc_html_e( 'No Repeat', 'loginglow' ); ?></option>
						<option value="repeat"    <?php selected( $lglow_bg_repeat, 'repeat' ); ?>><?php esc_html_e( 'Tile All', 'loginglow' ); ?></option>
						<option value="repeat-x"  <?php selected( $lglow_bg_repeat, 'repeat-x' ); ?>><?php esc_html_e( 'Tile X', 'loginglow' ); ?></option>
						<option value="repeat-y"  <?php selected( $lglow_bg_repeat, 'repeat-y' ); ?>><?php esc_html_e( 'Tile Y', 'loginglow' ); ?></option>
					</select>
				</div>
			</div>
		</div>
	</div>

	<div class="lglow-divider"></div>

	<!-- ── Overlay toggle ────────────────────────────── -->
	<div class="lglow-field lglow-toggle-row">
		<div class="lglow-field-meta">
			<span class="lglow-label"><?php esc_html_e( 'Background Overlay', 'loginglow' ); ?></span>
			<span class="lglow-hint"><?php esc_html_e( 'Tints the background to improve form readability.', 'loginglow' ); ?></span>
		</div>
		<div class="lglow-field-control">
			<label class="lglow-toggle-switch" for="lglow_overlay_enabled">
				<input type="checkbox" id="lglow_overlay_enabled"
					name="<?php echo esc_attr( $lglow_key ); ?>[overlay_enabled]"
					value="1" <?php checked( $lglow_overlay_enabled, '1' ); ?>
					data-controls="lglow-overlay-opts">
				<span class="lglow-toggle-track"><span class="lglow-toggle-knob"></span></span>
				<span class="lglow-toggle-label"><?php esc_html_e( 'Enable overlay', 'loginglow' ); ?></span>
			</label>
		</div>
	</div>

	<!-- Overlay options — conditional -->
	<div class="lglow-conditional" id="lglow-overlay-opts" <?php echo ( '1' === $lglow_overlay_enabled ) ? '' : 'hidden'; ?>>
		<div class="lglow-fields-inline">
			<div class="lglow-field">
				<div class="lglow-field-meta">
					<label class="lglow-label"><?php esc_html_e( 'Overlay Color', 'loginglow' ); ?></label>
				</div>
				<div class="lglow-field-control">
					<input type="text" name="<?php echo esc_attr( $lglow_key ); ?>[overlay_color]"
						value="<?php echo esc_attr( $lglow_overlay_color ); ?>"
						class="lglow-color-picker" data-default-color="#000000">
				</div>
			</div>
			<div class="lglow-field lglow-field--grow">
				<div class="lglow-field-meta">
					<label class="lglow-label"><?php esc_html_e( 'Opacity', 'loginglow' ); ?></label>
					<span class="lglow-hint"><?php esc_html_e( '0 = clear → 1 = solid', 'loginglow' ); ?></span>
				</div>
				<div class="lglow-field-control">
					<div class="lglow-slider-row">
						<input type="range" id="lglow_overlay_range" min="0" max="1" step="0.05"
							value="<?php echo esc_attr( $lglow_overlay_opacity ); ?>"
							class="lglow-slider" data-output="lglow_overlay_opacity_display">
						<span class="lglow-slider-value" id="lglow_overlay_opacity_display">
							<?php echo esc_html( $lglow_overlay_opacity ); ?>
						</span>
						<input type="hidden" name="<?php echo esc_attr( $lglow_key ); ?>[overlay_opacity]"
							id="lglow_overlay_opacity_val" value="<?php echo esc_attr( $lglow_overlay_opacity ); ?>">
					</div>
				</div>
			</div>
		</div>
	</div>

</div><!-- .lglow-field-group -->
