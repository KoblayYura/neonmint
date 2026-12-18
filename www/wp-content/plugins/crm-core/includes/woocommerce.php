<?php
/**
 * Інтеграція з WooCommerce.
 *
 * Плагін НЕ змінює код WooCommerce — він лише підписується на його хуки:
 *   woocommerce_checkout_order_processed          — замовлення оформлено (класичне оформлення)
 *   woocommerce_store_api_checkout_order_processed — замовлення оформлено (блокове оформлення)
 *   woocommerce_order_status_changed              — змінився статус замовлення
 *
 * На кожну подію викликаємо sync_order(): знайти/створити клієнта, створити/оновити угоду.
 */

namespace CrmCore\Woo;

use function CrmCore\create_client;
use function CrmCore\create_deal;
use function CrmCore\find_client_by_email;
use function CrmCore\set_deal_stage;
use function CrmCore\get_deal_stage;
use function CrmCore\stage_badge;
use function CrmCore\money;
use const CrmCore\DEAL;

defined( 'ABSPATH' ) || exit;

/* Підключаємось, лише якщо WooCommerce активний. */
add_action( 'plugins_loaded', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	add_action( 'woocommerce_checkout_order_processed', __NAMESPACE__ . '\sync_order', 20 );
	add_action( 'woocommerce_store_api_checkout_order_processed', __NAMESPACE__ . '\sync_order', 20 );
	add_action( 'woocommerce_order_status_changed', function ( $order_id, $from, $to, $order ) {
		sync_order( $order );
	}, 20, 4 );

	add_action( 'add_meta_boxes', __NAMESPACE__ . '\add_order_box' );
} );

/** Статус замовлення → етап угоди. */
function status_to_stage( string $status ): string {
	$map = [
		'pending'    => 'new',
		'on-hold'    => 'new',
		'processing' => 'in_progress',
		'completed'  => 'won',
		'cancelled'  => 'lost',
		'refunded'   => 'lost',
		'failed'     => 'lost',
	];
	return apply_filters( 'crm_order_status_to_stage', $map[ $status ] ?? 'new', $status );
}

/**
 * Синхронізувати замовлення з CRM. Можна викликати скільки завгодно разів —
 * друга угода для того самого замовлення не створиться (зв'язок у мета-полі _crm_deal_id).
 *
 * @param int|\WC_Order $order
 * @return int ID угоди або 0
 */
function sync_order( $order ): int {
	$order = $order instanceof \WC_Order ? $order : wc_get_order( $order );
	if ( ! $order || 'checkout-draft' === $order->get_status() ) {
		return 0; // чернетка кошика в блоковому оформленні — ще не замовлення
	}

	$stage   = status_to_stage( $order->get_status() );
	$deal_id = (int) $order->get_meta( '_crm_deal_id' );

	// Угода вже є — оновлюємо суму й етап.
	if ( $deal_id && DEAL === get_post_type( $deal_id ) ) {
		update_post_meta( $deal_id, '_crm_amount', (float) $order->get_total() );
		set_deal_stage( $deal_id, $stage );
		return $deal_id;
	}

	// 1. Клієнт: шукаємо за email, інакше створюємо.
	$email     = $order->get_billing_email();
	$client_id = find_client_by_email( $email );
	if ( ! $client_id ) {
		$client_id = create_client( [
			'name'    => trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ),
			'email'   => $email,
			'phone'   => $order->get_billing_phone(),
			'company' => $order->get_billing_company(),
			'source'  => 'Інтернет-магазин',
			'user_id' => $order->get_customer_id(),
		] );
	}

	// 2. Угода.
	$deal_id = create_deal( [
		'title'     => 'Замовлення #' . $order->get_order_number(),
		'client_id' => $client_id,
		'amount'    => (float) $order->get_total(),
		'stage'     => $stage,
		'source'    => 'woocommerce',
		'order_id'  => $order->get_id(),
	] );

	if ( $deal_id ) {
		$order->update_meta_data( '_crm_deal_id', $deal_id );
		$order->save_meta_data();
		$order->add_order_note( sprintf( 'CRM: створено угоду #%d для клієнта «%s».', $deal_id, get_the_title( $client_id ) ) );
	}

	return $deal_id;
}

/* Блок «CRM» на сторінці замовлення в адмінці WooCommerce. */
function add_order_box(): void {
	$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
	add_meta_box( 'crm_order_deal', 'CRM', __NAMESPACE__ . '\render_order_box', $screen, 'side', 'high' );
}

function render_order_box( $post_or_order ): void {
	$order   = $post_or_order instanceof \WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
	$deal_id = $order ? (int) $order->get_meta( '_crm_deal_id' ) : 0;

	if ( ! $deal_id || DEAL !== get_post_type( $deal_id ) ) {
		echo '<p>Угоду ще не створено. Вона з\'явиться після оформлення або зміни статусу замовлення.</p>';
		return;
	}
	$client_id = (int) get_post_meta( $deal_id, '_crm_client_id', true );
	printf(
		'<p><a href="%s"><strong>%s</strong></a><br>%s %s</p>',
		esc_url( get_edit_post_link( $deal_id ) ),
		esc_html( get_the_title( $deal_id ) ),
		esc_html( money( (float) get_post_meta( $deal_id, '_crm_amount', true ) ) ),
		stage_badge( get_deal_stage( $deal_id ) ) // phpcs:ignore
	);
	if ( $client_id ) {
		printf( '<p>Клієнт: <a href="%s">%s</a></p>', esc_url( get_edit_post_link( $client_id ) ), esc_html( get_the_title( $client_id ) ) );
	}
}
