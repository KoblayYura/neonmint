<?php
/**
 * Plugin Name: Local Mail Catcher
 * Description: Лише для локальної розробки. Замість відправки email зберігає листи у wp-content/mail-catcher і показує їх в адмінці: «Інструменти → Пошта (локально)».
 * Version:     1.0.0
 *
 * Чому це must-use плагін (папка mu-plugins): він вмикається автоматично і його не можна випадково вимкнути.
 * Чому лише локально: на справжньому хостингу листи мають іти реальним адресатам.
 */

namespace LocalMailCatcher;

defined( 'ABSPATH' ) || exit;

/* Працює лише на localhost — на реальному сайті плагін нічого не робить. */
$host = wp_parse_url( home_url(), PHP_URL_HOST );
if ( ! in_array( $host, [ 'localhost', '127.0.0.1' ], true ) && 'local' !== wp_get_environment_type() ) {
	return;
}

const DIR_NAME = 'mail-catcher';

function dir(): string {
	return trailingslashit( WP_CONTENT_DIR ) . DIR_NAME;
}

/** Папка з листами закрита від браузера: у листах бувають посилання для скидання пароля. */
function ensure_dir(): void {
	$d = dir();
	if ( ! is_dir( $d ) ) {
		wp_mkdir_p( $d );
	}
	if ( ! file_exists( $d . '/.htaccess' ) ) {
		file_put_contents( $d . '/.htaccess', "Require all denied\n" );
	}
	if ( ! file_exists( $d . '/index.php' ) ) {
		file_put_contents( $d . '/index.php', "<?php // Silence.\n" );
	}
}

/**
 * Перехоплення: фільтр pre_wp_mail викликається до відправки.
 * Повернувши true, кажемо WordPress «лист відправлено», і справжня відправка не відбувається.
 */
add_filter( 'pre_wp_mail', function ( $return, array $atts ) {
	ensure_dir();

	$to      = is_array( $atts['to'] ) ? implode( ', ', $atts['to'] ) : (string) $atts['to'];
	$headers = is_array( $atts['headers'] ) ? implode( "\n", $atts['headers'] ) : (string) $atts['headers'];
	$record  = [
		'time'    => time(),
		'to'      => $to,
		'subject' => (string) $atts['subject'],
		'headers' => $headers,
		'html'    => false !== stripos( $headers, 'text/html' ) || (bool) preg_match( '/<(html|body|table|p|div)\b/i', (string) $atts['message'] ),
		'message' => (string) $atts['message'],
	];

	$file = sprintf( '%s/%s-%s.json', dir(), gmdate( 'Ymd-His' ), wp_generate_password( 6, false ) );
	file_put_contents( $file, wp_json_encode( $record, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) );

	return true;
}, 10, 2 );

/* -------------------------------------------------------------------------
 * Сторінка в адмінці
 * ---------------------------------------------------------------------- */
add_action( 'admin_menu', function () {
	add_management_page( 'Пошта (локально)', 'Пошта (локально)', 'manage_options', 'local-mail', __NAMESPACE__ . '\render' );
} );

function files(): array {
	$list = glob( dir() . '/*.json' ) ?: [];
	rsort( $list );
	return $list;
}

function render(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Очистити всі листи.
	if ( isset( $_POST['lmc_clear'] ) && check_admin_referer( 'lmc_clear' ) ) {
		array_map( 'unlink', files() );
		echo '<div class="notice notice-success"><p>Усі листи видалено.</p></div>';
	}

	$files = files();
	$view  = isset( $_GET['mail'] ) ? basename( sanitize_file_name( wp_unslash( $_GET['mail'] ) ) ) : '';
	?>
	<div class="wrap">
		<h1>Пошта (локально)</h1>
		<p>Листи сайту не відправляються, а зберігаються тут. Відкрийте лист, щоб перейти за посиланням із нього (наприклад, «встановити пароль»).</p>

		<?php if ( $view && file_exists( dir() . '/' . $view ) ) : ?>
			<?php $m = json_decode( (string) file_get_contents( dir() . '/' . $view ), true ); ?>
			<p><a href="<?php echo esc_url( admin_url( 'tools.php?page=local-mail' ) ); ?>">← До списку</a></p>
			<table class="widefat" style="max-width:900px">
				<tr><th style="width:120px">Кому</th><td><?php echo esc_html( $m['to'] ); ?></td></tr>
				<tr><th>Тема</th><td><strong><?php echo esc_html( $m['subject'] ); ?></strong></td></tr>
				<tr><th>Час</th><td><?php echo esc_html( wp_date( 'd.m.Y H:i:s', $m['time'] ) ); ?></td></tr>
			</table>
			<h2>Вміст</h2>
			<?php if ( ! empty( $m['html'] ) ) : ?>
				<iframe sandbox="allow-popups allow-popups-to-escape-sandbox" style="width:100%;max-width:900px;height:70vh;background:#fff;border:1px solid #c3c4c7" srcdoc="<?php echo esc_attr( str_replace( '<head>', '<head><base target="_blank">', $m['message'] ) ); ?>"></iframe>
			<?php else : ?>
				<pre style="white-space:pre-wrap;max-width:900px;background:#fff;padding:16px;border:1px solid #c3c4c7"><?php echo make_clickable( esc_html( $m['message'] ) ); // phpcs:ignore ?></pre>
			<?php endif; ?>
		<?php else : ?>
			<table class="widefat striped" style="max-width:1100px">
				<thead><tr><th>Час</th><th>Кому</th><th>Тема</th></tr></thead>
				<tbody>
				<?php if ( ! $files ) : ?>
					<tr><td colspan="3">Листів поки немає.</td></tr>
				<?php endif; ?>
				<?php foreach ( array_slice( $files, 0, 100 ) as $f ) : ?>
					<?php $m = json_decode( (string) file_get_contents( $f ), true ); ?>
					<tr>
						<td><?php echo esc_html( wp_date( 'd.m.Y H:i:s', $m['time'] ?? 0 ) ); ?></td>
						<td><?php echo esc_html( $m['to'] ?? '' ); ?></td>
						<td><a href="<?php echo esc_url( add_query_arg( [ 'page' => 'local-mail', 'mail' => basename( $f ) ], admin_url( 'tools.php' ) ) ); ?>"><?php echo esc_html( $m['subject'] ?? '(без теми)' ); ?></a></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<?php if ( $files ) : ?>
				<form method="post" style="margin-top:16px">
					<?php wp_nonce_field( 'lmc_clear' ); ?>
					<button class="button" name="lmc_clear" value="1" onclick="return confirm('Видалити всі збережені листи?')">Очистити всі листи</button>
				</form>
			<?php endif; ?>
		<?php endif; ?>
	</div>
	<?php
}
