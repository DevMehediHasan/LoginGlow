<?php
/**
 * View: Active Lockouts card.
 *
 * @package LoginGlow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lglow_all_lockouts     = LGLOW_Login_Limiter::get_active_lockouts();
$lglow_total            = count( $lglow_all_lockouts );
$lglow_display_lockouts = array_slice( $lglow_all_lockouts, 0, LGLOW_Login_Limiter::MAX_DISPLAY, true );
$lglow_max_attempts     = (int) lglow_get_option( 'login_max_attempts', 5 );
?>

<?php if ( empty( $lglow_all_lockouts ) ) : ?>

	<div class="lglow-lockout-empty">
		<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
		<?php esc_html_e( 'No active lockouts', 'loginglow' ); ?>
	</div>

<?php else : ?>

	<div class="lglow-lockout-header">
		<span class="lglow-lockout-count">
			<?php
			echo esc_html(
				sprintf(
					/* translators: %d: number of lockouts */
					_n( '%d active lockout', '%d active lockouts', $lglow_total, 'loginglow' ),
					$lglow_total
				)
			);
			?>
		</span>
		<button type="button" class="lglow-btn lglow-btn-ghost-sm" id="lglow-clear-lockouts">
			<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
			<?php esc_html_e( 'Clear All', 'loginglow' ); ?>
		</button>
	</div>

	<div class="lglow-lockout-table">
		<div class="lglow-lockout-row lglow-lockout-head">
			<span><?php esc_html_e( 'IP Address', 'loginglow' ); ?></span>
			<span><?php esc_html_e( 'Username', 'loginglow' ); ?></span>
			<span><?php esc_html_e( 'Attempts', 'loginglow' ); ?></span>
			<span><?php esc_html_e( 'Locked', 'loginglow' ); ?></span>
			<span></span>
		</div>

		<?php foreach ( $lglow_display_lockouts as $lglow_key => $lglow_data ) : ?>
			<div class="lglow-lockout-row" data-key="<?php echo esc_attr( $lglow_key ); ?>">
				<span class="lglow-lockout-ip"><?php echo esc_html( $lglow_data['ip'] ); ?></span>
				<span class="lglow-lockout-username">
					<?php echo esc_html( ! empty( $lglow_data['username'] ) ? $lglow_data['username'] : '—' ); ?>
				</span>
				<span>
					<span class="lglow-lockout-badge"><?php echo esc_html( $lglow_data['attempts'] . '/' . $lglow_max_attempts ); ?></span>
				</span>
				<span class="lglow-lockout-time">
					<?php echo esc_html( human_time_diff( $lglow_data['locked_at'], time() ) . ' ' . __( 'ago', 'loginglow' ) ); ?>
				</span>
				<span>
					<button type="button" class="lglow-btn lglow-btn-ghost-sm lglow-unlock-btn" data-key="<?php echo esc_attr( $lglow_key ); ?>">
						<?php esc_html_e( 'Unlock', 'loginglow' ); ?>
					</button>
				</span>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( $lglow_total > LGLOW_Login_Limiter::MAX_DISPLAY ) : ?>
		<p class="lglow-lockout-limit-note">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: displayed count, 2: total count */
					__( 'Showing %1$d of %2$d active lockouts.', 'loginglow' ),
					LGLOW_Login_Limiter::MAX_DISPLAY,
					$lglow_total
				)
			);
			?>
		</p>
	<?php endif; ?>

<?php endif; ?>
