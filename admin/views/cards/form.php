<?php
/**
 * View: Form Card fields.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lglow_form_bg            = lglow_get_option( 'form_bg_color', '#ffffff' );
$lglow_radius             = lglow_get_option( 'form_border_radius', '4' );
$lglow_box_shadow         = lglow_get_option( 'form_box_shadow', '1' );
$lglow_link_color         = lglow_get_option( 'link_color', '#2271b1' );
$lglow_field_bg_color     = lglow_get_option( 'field_bg_color', '#fbfbfb' );
$lglow_field_border_color = lglow_get_option( 'field_border_color', '#dcdcde' );
$lglow_field_label_color  = lglow_get_option( 'field_label_color', '#3c434a' );
$lglow_key              = LGLOW_OPTION_KEY;
?>
<div class="lglow-field-group">

	<!-- Form card colors -->
	<div class="lglow-fields-inline">
		<div class="lglow-field">
			<div class="lglow-field-meta">
				<label class="lglow-label"><?php esc_html_e( 'Form Background', 'loginglow' ); ?></label>
				<span class="lglow-hint"><?php esc_html_e( 'The login card itself.', 'loginglow' ); ?></span>
			</div>
			<div class="lglow-field-control">
				<input type="text" name="<?php echo esc_attr( $lglow_key ); ?>[form_bg_color]"
					value="<?php echo esc_attr( $lglow_form_bg ); ?>"
					class="lglow-color-picker" data-default-color="#ffffff">
			</div>
		</div>
		<div class="lglow-field">
			<div class="lglow-field-meta">
				<label class="lglow-label"><?php esc_html_e( 'Link Color', 'loginglow' ); ?></label>
				<span class="lglow-hint"><?php esc_html_e( '"Lost your password?" link.', 'loginglow' ); ?></span>
			</div>
			<div class="lglow-field-control">
				<input type="text" name="<?php echo esc_attr( $lglow_key ); ?>[link_color]"
					value="<?php echo esc_attr( $lglow_link_color ); ?>"
					class="lglow-color-picker" data-default-color="#2271b1">
			</div>
		</div>
	</div>

	<div class="lglow-divider"></div>

	<!-- Input field styling sub-group -->
	<div class="lglow-subgroup-header">
		<span class="lglow-subgroup-title">
			<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="8" width="18" height="8" rx="2"/><path d="M7 8V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/></svg>
			<?php esc_html_e( 'Input Fields', 'loginglow' ); ?>
		</span>
		<span class="lglow-subgroup-hint"><?php esc_html_e( 'Applies to username, password, and email fields.', 'loginglow' ); ?></span>
	</div>

	<div class="lglow-fields-inline lglow-fields-inline--thirds">
		<div class="lglow-field">
			<div class="lglow-field-meta">
				<label class="lglow-label"><?php esc_html_e( 'Field Background', 'loginglow' ); ?></label>
			</div>
			<div class="lglow-field-control">
				<input type="text" id="lglow_field_bg_color"
					name="<?php echo esc_attr( $lglow_key ); ?>[field_bg_color]"
					value="<?php echo esc_attr( $lglow_field_bg_color ); ?>"
					class="lglow-color-picker" data-default-color="#fbfbfb">
			</div>
		</div>
		<div class="lglow-field">
			<div class="lglow-field-meta">
				<label class="lglow-label"><?php esc_html_e( 'Field Border', 'loginglow' ); ?></label>
			</div>
			<div class="lglow-field-control">
				<input type="text" id="lglow_field_border_color"
					name="<?php echo esc_attr( $lglow_key ); ?>[field_border_color]"
					value="<?php echo esc_attr( $lglow_field_border_color ); ?>"
					class="lglow-color-picker" data-default-color="#dcdcde">
			</div>
		</div>
		<div class="lglow-field">
			<div class="lglow-field-meta">
				<label class="lglow-label"><?php esc_html_e( 'Label Color', 'loginglow' ); ?></label>
			</div>
			<div class="lglow-field-control">
				<input type="text" id="lglow_field_label_color"
					name="<?php echo esc_attr( $lglow_key ); ?>[field_label_color]"
					value="<?php echo esc_attr( $lglow_field_label_color ); ?>"
					class="lglow-color-picker" data-default-color="#3c434a">
			</div>
		</div>
	</div>

	<!-- Field preview swatch -->
	<div class="lglow-field-swatch-wrap" id="lglow-field-swatch">
		<div class="lglow-field-swatch-inner">
			<div class="lglow-field-swatch-label" id="lglow-swatch-label">Username or Email</div>
			<div class="lglow-field-swatch-input" id="lglow-swatch-input"></div>
		</div>
	</div>

	<div class="lglow-divider"></div>

	<!-- Corner radius slider -->
	<div class="lglow-field">
		<div class="lglow-field-meta">
			<label class="lglow-label" for="lglow_radius_slider"><?php esc_html_e( 'Card Corner Radius', 'loginglow' ); ?></label>
			<span class="lglow-hint"><?php esc_html_e( 'Applies only to the form card container — not buttons or fields.', 'loginglow' ); ?></span>
		</div>
		<div class="lglow-field-control">
			<div class="lglow-slider-row">
				<input type="range" id="lglow_radius_slider" min="0" max="40" step="1"
					value="<?php echo esc_attr( $lglow_radius ); ?>"
					class="lglow-slider" data-output="lglow_radius_display">
				<span class="lglow-slider-value" id="lglow_radius_display"><?php echo esc_html( $lglow_radius ); ?>px</span>
				<input type="hidden" name="<?php echo esc_attr( $lglow_key ); ?>[form_border_radius]"
					id="lglow_form_border_radius_val" value="<?php echo esc_attr( $lglow_radius ); ?>">
			</div>
		</div>
	</div>

	<!-- Drop shadow toggle -->
	<div class="lglow-field lglow-toggle-row">
		<div class="lglow-field-meta">
			<span class="lglow-label"><?php esc_html_e( 'Drop Shadow', 'loginglow' ); ?></span>
			<span class="lglow-hint"><?php esc_html_e( 'Soft shadow behind the form card.', 'loginglow' ); ?></span>
		</div>
		<div class="lglow-field-control">
			<label class="lglow-toggle-switch" for="lglow_form_box_shadow">
				<input type="checkbox" id="lglow_form_box_shadow"
					name="<?php echo esc_attr( $lglow_key ); ?>[form_box_shadow]"
					value="1" <?php checked( $lglow_box_shadow, '1' ); ?>>
				<span class="lglow-toggle-track"><span class="lglow-toggle-knob"></span></span>
				<span class="lglow-toggle-label"><?php esc_html_e( 'Enable shadow', 'loginglow' ); ?></span>
			</label>
		</div>
	</div>

</div><!-- .lglow-field-group -->
