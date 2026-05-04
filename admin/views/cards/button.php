<?php
/**
 * View: Button & Links card fields.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lglow_btn_bg    = lglow_get_option( 'btn_bg_color', '#2271b1' );
$lglow_btn_text  = lglow_get_option( 'btn_text_color', '#ffffff' );
$lglow_btn_hover = lglow_get_option( 'btn_hover_color', '#135e96' );
$lglow_key     = LGLOW_OPTION_KEY;
?>
<div class="lglow-field-group">
	<div class="lglow-fields-inline lglow-fields-inline--thirds">
		<div class="lglow-field">
			<div class="lglow-field-meta">
				<label class="lglow-label"><?php esc_html_e( 'Background', 'loginglow' ); ?></label>
			</div>
			<div class="lglow-field-control">
				<input type="text" name="<?php echo esc_attr( $lglow_key ); ?>[btn_bg_color]"
					value="<?php echo esc_attr( $lglow_btn_bg ); ?>"
					class="lglow-color-picker" data-default-color="#2271b1">
			</div>
		</div>
		<div class="lglow-field">
			<div class="lglow-field-meta">
				<label class="lglow-label"><?php esc_html_e( 'Text', 'loginglow' ); ?></label>
			</div>
			<div class="lglow-field-control">
				<input type="text" name="<?php echo esc_attr( $lglow_key ); ?>[btn_text_color]"
					value="<?php echo esc_attr( $lglow_btn_text ); ?>"
					class="lglow-color-picker" data-default-color="#ffffff">
			</div>
		</div>
		<div class="lglow-field">
			<div class="lglow-field-meta">
				<label class="lglow-label"><?php esc_html_e( 'Hover Color', 'loginglow' ); ?></label>
			</div>
			<div class="lglow-field-control">
				<input type="text" name="<?php echo esc_attr( $lglow_key ); ?>[btn_hover_color]"
					value="<?php echo esc_attr( $lglow_btn_hover ); ?>"
					class="lglow-color-picker" data-default-color="#135e96">
			</div>
		</div>
	</div>

	<!-- Live button swatch -->
	<div class="lglow-btn-swatch-wrap">
		<span class="lglow-btn-swatch-label"><?php esc_html_e( 'Button preview', 'loginglow' ); ?></span>
		<div class="lglow-btn-live" id="lglow-btn-live"><?php esc_html_e( 'Log In', 'loginglow' ); ?></div>
	</div>
</div>
