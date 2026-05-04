<?php
/**
 * View: Quick Templates card fields.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lglow_current = lglow_get_option( 'template', 'none' );
$lglow_key   = LGLOW_OPTION_KEY;

$lglow_templates = array(
	'none'     => array(
		'label' => __( 'Custom', 'loginglow' ),
		'sub'   => __( 'Your own settings', 'loginglow' ),
		'grad'  => 'linear-gradient(150deg,#f4f4f5 0%,#e4e4e7 100%)',
		'card'  => '#fff',
		'btn'   => '#2271b1',
	),
	'minimal'  => array(
		'label' => __( 'Minimal', 'loginglow' ),
		'sub'   => __( 'Clean & light', 'loginglow' ),
		'grad'  => 'linear-gradient(150deg,#fafafa 0%,#e9e9e9 100%)',
		'card'  => '#fff',
		'btn'   => '#222',
	),
	'dark'     => array(
		'label' => __( 'Dark', 'loginglow' ),
		'sub'   => __( 'Sleek & modern', 'loginglow' ),
		'grad'  => 'linear-gradient(150deg,#1a1a2e 0%,#16213e 100%)',
		'card'  => 'rgba(255,255,255,0.07)',
		'btn'   => '#e94560',
	),
	'gradient' => array(
		'label' => __( 'Gradient', 'loginglow' ),
		'sub'   => __( 'Vibrant & bold', 'loginglow' ),
		'grad'  => 'linear-gradient(150deg,#7c3aed 0%,#db2777 100%)',
		'card'  => 'rgba(255,255,255,0.14)',
		'btn'   => '#fff',
	),
);
?>
<div class="lglow-template-note" role="status">
	<?php esc_html_e( 'Templates act as a starting point. You can customize all settings below.', 'loginglow' ); ?>
	<span class="lglow-template-customized-indicator" id="lglow-template-customized-indicator" hidden>
		<?php esc_html_e( 'Customized', 'loginglow' ); ?>
	</span>
</div>
<div class="lglow-template-grid">
	<?php foreach ( $lglow_templates as $lglow_tpl_key => $lglow_tpl ) : ?>
		<label class="lglow-tpl <?php echo ( $lglow_current === $lglow_tpl_key ) ? 'is-active' : ''; ?>">
			<input type="radio" name="<?php echo esc_attr( $lglow_key ); ?>[template]"
				value="<?php echo esc_attr( $lglow_tpl_key ); ?>"
				<?php checked( $lglow_current, $lglow_tpl_key ); ?>>
			<div class="lglow-tpl-thumb" style="background:<?php echo esc_attr( $lglow_tpl['grad'] ); ?>;">
				<div class="lglow-tpl-mini-logo" style="background:<?php echo esc_attr( $lglow_tpl['btn'] ); ?>;opacity:.55;border-radius:50%;"></div>
				<div class="lglow-tpl-mini-form" style="background:<?php echo esc_attr( $lglow_tpl['card'] ); ?>;">
					<div class="lglow-tpl-mini-row"></div>
					<div class="lglow-tpl-mini-row lglow-tpl-mini-row--sm"></div>
					<div class="lglow-tpl-mini-cta" style="background:<?php echo esc_attr( $lglow_tpl['btn'] ); ?>;"></div>
				</div>
				<div class="lglow-tpl-checkmark">
					<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
				</div>
			</div>
			<div class="lglow-tpl-label">
				<span class="lglow-tpl-name"><?php echo esc_html( $lglow_tpl['label'] ); ?></span>
				<span class="lglow-tpl-sub"><?php echo esc_html( $lglow_tpl['sub'] ); ?></span>
			</div>
		</label>
	<?php endforeach; ?>
</div>
