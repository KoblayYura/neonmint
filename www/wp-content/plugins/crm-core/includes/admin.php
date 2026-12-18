<?php
/**
 * Адмінка CRM: пункт меню, сторінка «Огляд», картки клієнта й угоди, колонки списків, фільтр за етапом.
 */

namespace CrmCore;

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Меню «CRM» і сторінка «Огляд»
 * ---------------------------------------------------------------------- */
add_action( 'admin_menu', function () {
	add_menu_page( 'CRM', 'CRM', 'edit_crm_deals', 'crm', __NAMESPACE__ . '\render_overview', 'dashicons-groups', 3 );
	add_submenu_page( 'crm', 'Огляд CRM', 'Огляд', 'edit_crm_deals', 'crm', __NAMESPACE__ . '\render_overview', 0 );
} );

function render_overview(): void {
	$deal_ids = get_posts( [ 'post_type' => DEAL, 'post_status' => 'publish', 'fields' => 'ids', 'numberposts' => -1 ] );
	$clients  = (int) wp_count_posts( CLIENT )->publish;

	$by_stage = array_fill_keys( array_keys( stages() ), [ 'count' => 0, 'sum' => 0.0 ] );
	foreach ( $deal_ids as $id ) {
		$stage                         = get_deal_stage( $id );
		$by_stage[ $stage ]['count'] += 1;
		$by_stage[ $stage ]['sum']   += (float) get_post_meta( $id, '_crm_amount', true );
	}

	$latest = get_posts( [ 'post_type' => DEAL, 'post_status' => 'publish', 'numberposts' => 8 ] );
	?>
	<div class="wrap crm-wrap">
		<h1>CRM — огляд</h1>

		<div class="crm-stats">
			<div class="crm-stat">
				<span>Клієнти</span>
				<strong><?php echo esc_html( $clients ); ?></strong>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . CLIENT ) ); ?>">Усі клієнти →</a>
			</div>
			<?php foreach ( $by_stage as $stage => $row ) : ?>
				<div class="crm-stat crm-stat--<?php echo esc_attr( $stage ); ?>">
					<span><?php echo esc_html( stage_label( $stage ) ); ?></span>
					<strong><?php echo esc_html( $row['count'] ); ?></strong>
					<em><?php echo esc_html( money( $row['sum'] ) ); ?></em>
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . DEAL . '&crm_stage=' . $stage ) ); ?>">Переглянути →</a>
				</div>
			<?php endforeach; ?>
		</div>

		<h2>Останні угоди</h2>
		<table class="widefat striped">
			<thead><tr><th>Угода</th><th>Клієнт</th><th>Сума</th><th>Етап</th><th>Дата</th></tr></thead>
			<tbody>
			<?php if ( ! $latest ) : ?>
				<tr><td colspan="5">Угод поки немає. Оформіть замовлення в магазині — угода з'явиться тут автоматично.</td></tr>
			<?php endif; ?>
			<?php foreach ( $latest as $deal ) : ?>
				<?php $client_id = (int) get_post_meta( $deal->ID, '_crm_client_id', true ); ?>
				<tr>
					<td><a href="<?php echo esc_url( get_edit_post_link( $deal->ID ) ); ?>"><?php echo esc_html( $deal->post_title ); ?></a></td>
					<td><?php echo $client_id ? '<a href="' . esc_url( get_edit_post_link( $client_id ) ) . '">' . esc_html( get_the_title( $client_id ) ) . '</a>' : '—'; ?></td>
					<td><?php echo esc_html( money( (float) get_post_meta( $deal->ID, '_crm_amount', true ) ) ); ?></td>
					<td><?php echo stage_badge( get_deal_stage( $deal->ID ) ); // phpcs:ignore ?></td>
					<td><?php echo esc_html( get_the_date( '', $deal ) ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

function stage_badge( string $stage ): string {
	return sprintf( '<span class="crm-badge crm-badge--%s">%s</span>', esc_attr( $stage ), esc_html( stage_label( $stage ) ) );
}

/* Трохи стилів для адмінки. */
add_action( 'admin_head', function () {
	$screen = get_current_screen();
	if ( ! $screen || ( 'toplevel_page_crm' !== $screen->id && ! in_array( $screen->post_type, [ CLIENT, DEAL ], true ) && false === strpos( $screen->id, 'shop_order' ) && false === strpos( $screen->id, 'wc-orders' ) ) ) {
		return;
	}
	?>
	<style>
		.crm-badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #eef0ff; color: #4338ca; }
		.crm-badge--in_progress { background: #fef3c7; color: #92400e; }
		.crm-badge--won { background: #dcfce7; color: #166534; }
		.crm-badge--lost { background: #fee2e2; color: #991b1b; }
		.crm-stats { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 16px; margin: 20px 0 32px; }
		.crm-stat { background: #fff; border: 1px solid #dcdcde; border-radius: 10px; padding: 16px 18px; display: flex; flex-direction: column; gap: 2px; }
		.crm-stat span { color: #646970; }
		.crm-stat strong { font-size: 28px; line-height: 1.3; }
		.crm-stat em { font-style: normal; color: #1d2327; font-weight: 600; }
		.crm-stat a { margin-top: 8px; text-decoration: none; }
		.crm-stat--won { border-top: 3px solid #16a34a; }
		.crm-stat--lost { border-top: 3px solid #dc2626; }
		.crm-stat--in_progress { border-top: 3px solid #f59e0b; }
		.crm-stat--new { border-top: 3px solid #4f46e5; }
		.crm-fields th { width: 160px; }
		.crm-fields input[type=text], .crm-fields input[type=email], .crm-fields select { width: 100%; max-width: 420px; }
	</style>
	<?php
} );

/* -------------------------------------------------------------------------
 * Картка клієнта і угоди (метабокси)
 * ---------------------------------------------------------------------- */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'crm_client_details', 'Контакти', __NAMESPACE__ . '\client_box', CLIENT, 'normal', 'high' );
	add_meta_box( 'crm_client_deals', 'Угоди клієнта', __NAMESPACE__ . '\client_deals_box', CLIENT, 'side' );
	add_meta_box( 'crm_deal_details', 'Деталі угоди', __NAMESPACE__ . '\deal_box', DEAL, 'normal', 'high' );
} );

function client_box( \WP_Post $post ): void {
	wp_nonce_field( 'crm_save_client', 'crm_client_nonce' );
	$v       = fn( $k ) => get_post_meta( $post->ID, $k, true );
	$user_id = (int) $v( '_crm_user_id' );
	?>
	<table class="form-table crm-fields">
		<tr><th><label for="crm_email">Email</label></th><td><input type="email" id="crm_email" name="crm_email" value="<?php echo esc_attr( $v( '_crm_email' ) ); ?>"></td></tr>
		<tr><th><label for="crm_phone">Телефон</label></th><td><input type="text" id="crm_phone" name="crm_phone" value="<?php echo esc_attr( $v( '_crm_phone' ) ); ?>"></td></tr>
		<tr>
			<th><label for="crm_birthday">Дата народження</label></th>
			<td>
				<input type="date" id="crm_birthday" name="crm_birthday" value="<?php echo esc_attr( $v( '_crm_birthday' ) ); ?>" max="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>">
				<?php $age = client_age( $post->ID ); ?>
				<?php if ( null !== $age ) : ?>
					<span class="description"><?php echo esc_html( sprintf( 'Вік: %d', $age ) ); ?></span>
				<?php endif; ?>
			</td>
		</tr>
		<tr><th><label for="crm_company">Компанія</label></th><td><input type="text" id="crm_company" name="crm_company" value="<?php echo esc_attr( $v( '_crm_company' ) ); ?>"></td></tr>
		<tr><th><label for="crm_source">Джерело</label></th><td><input type="text" id="crm_source" name="crm_source" value="<?php echo esc_attr( $v( '_crm_source' ) ); ?>" placeholder="Сайт, Instagram, рекомендація…"></td></tr>
		<?php if ( $user_id && get_userdata( $user_id ) ) : ?>
			<tr><th>Акаунт на сайті</th><td><a href="<?php echo esc_url( get_edit_user_link( $user_id ) ); ?>"><?php echo esc_html( get_userdata( $user_id )->user_login ); ?></a></td></tr>
		<?php endif; ?>
	</table>
	<p class="description">Нотатки про клієнта пишіть у редакторі вище.</p>
	<?php
}

function client_deals_box( \WP_Post $post ): void {
	$ids = client_deal_ids( $post->ID );
	if ( ! $ids ) {
		echo '<p>Угод поки немає.</p>';
		return;
	}
	echo '<ul>';
	foreach ( $ids as $id ) {
		printf(
			'<li><a href="%s">%s</a> — %s %s</li>',
			esc_url( get_edit_post_link( $id ) ),
			esc_html( get_the_title( $id ) ),
			esc_html( money( (float) get_post_meta( $id, '_crm_amount', true ) ) ),
			stage_badge( get_deal_stage( $id ) ) // phpcs:ignore
		);
	}
	echo '</ul>';
	printf( '<p><strong>Разом (без втрачених): %s</strong></p>', esc_html( money( client_total( $post->ID ) ) ) );
}

function deal_box( \WP_Post $post ): void {
	wp_nonce_field( 'crm_save_deal', 'crm_deal_nonce' );
	$client_id = (int) get_post_meta( $post->ID, '_crm_client_id', true );
	$order_id  = (int) get_post_meta( $post->ID, '_crm_order_id', true );
	$clients   = get_posts( [ 'post_type' => CLIENT, 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ] );
	?>
	<table class="form-table crm-fields">
		<tr>
			<th><label for="crm_client_id">Клієнт</label></th>
			<td>
				<select id="crm_client_id" name="crm_client_id">
					<option value="0">— не обрано —</option>
					<?php foreach ( $clients as $c ) : ?>
						<option value="<?php echo esc_attr( $c->ID ); ?>" <?php selected( $client_id, $c->ID ); ?>><?php echo esc_html( $c->post_title ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php if ( $client_id ) : ?>
					<a href="<?php echo esc_url( get_edit_post_link( $client_id ) ); ?>">відкрити картку</a>
				<?php endif; ?>
			</td>
		</tr>
		<tr><th><label for="crm_amount">Сума, ₴</label></th><td><input type="text" id="crm_amount" name="crm_amount" value="<?php echo esc_attr( (float) get_post_meta( $post->ID, '_crm_amount', true ) ); ?>"></td></tr>
		<tr>
			<th><label for="crm_stage">Етап</label></th>
			<td>
				<select id="crm_stage" name="crm_stage">
					<?php foreach ( stages() as $slug => $label ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( get_deal_stage( $post->ID ), $slug ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php if ( $order_id ) : ?>
					<p class="description">Етап цієї угоди автоматично оновлюється, коли змінюється статус замовлення.</p>
				<?php endif; ?>
			</td>
		</tr>
		<?php if ( $order_id && function_exists( 'wc_get_order' ) && ( $order = wc_get_order( $order_id ) ) ) : ?>
			<tr><th>Замовлення</th><td><a href="<?php echo esc_url( $order->get_edit_order_url() ); ?>">#<?php echo esc_html( $order->get_order_number() ); ?></a> — <?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></td></tr>
		<?php endif; ?>
	</table>
	<?php
}

/* Збереження полів клієнта. */
add_action( 'save_post_' . CLIENT, function ( int $post_id ) {
	if ( ! isset( $_POST['crm_client_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['crm_client_nonce'] ), 'crm_save_client' ) ) {
		return; // збереження не з нашої форми (наприклад, програмне створення)
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_crm_email', strtolower( sanitize_email( wp_unslash( $_POST['crm_email'] ?? '' ) ) ) );
	foreach ( [ 'phone', 'company', 'source' ] as $f ) {
		update_post_meta( $post_id, '_crm_' . $f, sanitize_text_field( wp_unslash( $_POST[ 'crm_' . $f ] ?? '' ) ) );
	}

	// Дата народження: зберігаємо лише коректну дату у форматі РРРР-ММ-ДД, не з майбутнього.
	$birthday = sanitize_text_field( wp_unslash( $_POST['crm_birthday'] ?? '' ) );
	$date     = \DateTime::createFromFormat( '!Y-m-d', $birthday );
	if ( $date && $date->format( 'Y-m-d' ) === $birthday && $birthday <= wp_date( 'Y-m-d' ) ) {
		update_post_meta( $post_id, '_crm_birthday', $birthday );
	} else {
		delete_post_meta( $post_id, '_crm_birthday' );
	}
} );

/* Збереження полів угоди. */
add_action( 'save_post_' . DEAL, function ( int $post_id ) {
	if ( ! isset( $_POST['crm_deal_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['crm_deal_nonce'] ), 'crm_save_deal' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$client_id = absint( $_POST['crm_client_id'] ?? 0 );
	if ( $client_id && CLIENT !== get_post_type( $client_id ) ) {
		$client_id = 0;
	}
	update_post_meta( $post_id, '_crm_client_id', $client_id );

	$amount = str_replace( [ ' ', ',' ], [ '', '.' ], wp_unslash( $_POST['crm_amount'] ?? '0' ) );
	update_post_meta( $post_id, '_crm_amount', (float) $amount );

	set_deal_stage( $post_id, sanitize_key( $_POST['crm_stage'] ?? 'new' ) );
} );

/* -------------------------------------------------------------------------
 * Колонки у списках
 * ---------------------------------------------------------------------- */
add_filter( 'manage_' . CLIENT . '_posts_columns', function ( $cols ) {
	return [
		'cb'          => $cols['cb'],
		'title'       => 'Ім’я',
		'crm_email'   => 'Email',
		'crm_phone'   => 'Телефон',
		'crm_source'  => 'Джерело',
		'crm_birthday' => 'Дата народження',
		'crm_deals'   => 'Угод',
		'crm_total'   => 'Сума',
		'date'        => 'Додано',
	];
} );

add_action( 'manage_' . CLIENT . '_posts_custom_column', function ( $col, $id ) {
	switch ( $col ) {
		case 'crm_email':
		case 'crm_phone':
		case 'crm_source':
			echo esc_html( get_post_meta( $id, '_' . $col, true ) ?: '—' );
			break;
		case 'crm_birthday':
			$birthday = get_post_meta( $id, '_crm_birthday', true );
			echo $birthday ? esc_html( wp_date( 'd.m.Y', strtotime( $birthday . ' 12:00' ) ) . ' (' . client_age( $id ) . ')' ) : '—';
			break;
		case 'crm_deals':
			echo esc_html( count( client_deal_ids( $id ) ) );
			break;
		case 'crm_total':
			echo esc_html( money( client_total( $id ) ) );
			break;
	}
}, 10, 2 );

add_filter( 'manage_' . DEAL . '_posts_columns', function ( $cols ) {
	return [
		'cb'         => $cols['cb'],
		'title'      => 'Угода',
		'crm_client' => 'Клієнт',
		'crm_amount' => 'Сума',
		'crm_stage'  => 'Етап',
		'crm_order'  => 'Замовлення',
		'date'       => 'Створено',
	];
} );

add_action( 'manage_' . DEAL . '_posts_custom_column', function ( $col, $id ) {
	switch ( $col ) {
		case 'crm_client':
			$client_id = (int) get_post_meta( $id, '_crm_client_id', true );
			echo $client_id ? '<a href="' . esc_url( get_edit_post_link( $client_id ) ) . '">' . esc_html( get_the_title( $client_id ) ) . '</a>' : '—';
			break;
		case 'crm_amount':
			echo esc_html( money( (float) get_post_meta( $id, '_crm_amount', true ) ) );
			break;
		case 'crm_stage':
			echo stage_badge( get_deal_stage( $id ) ); // phpcs:ignore
			break;
		case 'crm_order':
			$order_id = (int) get_post_meta( $id, '_crm_order_id', true );
			$order    = $order_id && function_exists( 'wc_get_order' ) ? wc_get_order( $order_id ) : null;
			echo $order ? '<a href="' . esc_url( $order->get_edit_order_url() ) . '">#' . esc_html( $order->get_order_number() ) . '</a>' : '—';
			break;
	}
}, 10, 2 );

/* Фільтр угод за етапом над списком. */
add_action( 'restrict_manage_posts', function ( $post_type ) {
	if ( DEAL !== $post_type ) {
		return;
	}
	$current = sanitize_key( $_GET['crm_stage'] ?? '' );
	echo '<select name="crm_stage"><option value="">Усі етапи</option>';
	foreach ( stages() as $slug => $label ) {
		printf( '<option value="%s" %s>%s</option>', esc_attr( $slug ), selected( $current, $slug, false ), esc_html( $label ) );
	}
	echo '</select>';
} );

add_action( 'pre_get_posts', function ( \WP_Query $q ) {
	if ( ! is_admin() || ! $q->is_main_query() || DEAL !== $q->get( 'post_type' ) || empty( $_GET['crm_stage'] ) ) {
		return;
	}
	$q->set( 'meta_query', [ [ 'key' => '_crm_stage', 'value' => sanitize_key( $_GET['crm_stage'] ) ] ] );
} );
