<?php
/**
 * Команди WP-CLI:
 *   wp crm sync-orders   — перенести в CRM усі наявні замовлення WooCommerce
 *   wp crm stats         — коротка статистика
 */

namespace CrmCore;

defined( 'ABSPATH' ) || exit;

\WP_CLI::add_command( 'crm sync-orders', function () {
	if ( ! function_exists( 'wc_get_orders' ) ) {
		\WP_CLI::error( 'WooCommerce не активний.' );
	}
	$ids = wc_get_orders( [ 'limit' => -1, 'return' => 'ids', 'status' => array_keys( wc_get_order_statuses() ) ] );
	foreach ( $ids as $id ) {
		$deal = Woo\sync_order( $id );
		\WP_CLI::log( sprintf( 'Замовлення #%d → угода #%d', $id, $deal ) );
	}
	\WP_CLI::success( sprintf( 'Оброблено замовлень: %d', count( $ids ) ) );
} );

\WP_CLI::add_command( 'crm stats', function () {
	$rows = [];
	foreach ( stages() as $slug => $label ) {
		$ids    = get_posts( [ 'post_type' => DEAL, 'fields' => 'ids', 'numberposts' => -1, 'meta_key' => '_crm_stage', 'meta_value' => $slug ] );
		$sum    = array_sum( array_map( fn( $id ) => (float) get_post_meta( $id, '_crm_amount', true ), $ids ) );
		$rows[] = [ 'Етап' => $label, 'Угод' => count( $ids ), 'Сума' => money( $sum ) ];
	}
	\WP_CLI::log( 'Клієнтів: ' . wp_count_posts( CLIENT )->publish );
	\WP_CLI\Utils\format_items( 'table', $rows, [ 'Етап', 'Угод', 'Сума' ] );
} );
