<?php
/**
 * Типи записів «Клієнт» і «Угода».
 * Вони лежать у звичайній таблиці wp_posts, а поля (email, сума, етап…) — у wp_postmeta.
 */

namespace CrmCore;

defined( 'ABSPATH' ) || exit;

add_action( 'init', __NAMESPACE__ . '\register_post_types' );

/* Картки CRM — це форми з полями, тому класичний редактор зручніший за блоковий (Gutenberg). */
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
	return in_array( $post_type, [ CLIENT, DEAL ], true ) ? false : $use;
}, 10, 2 );

function register_post_types(): void {
	register_post_type( CLIENT, [
		'labels'          => [
			'name'               => 'Клієнти',
			'singular_name'      => 'Клієнт',
			'menu_name'          => 'Клієнти',
			'add_new'            => 'Додати клієнта',
			'add_new_item'       => 'Новий клієнт',
			'edit_item'          => 'Картка клієнта',
			'search_items'       => 'Шукати клієнтів',
			'not_found'          => 'Клієнтів не знайдено',
			'not_found_in_trash' => 'У кошику клієнтів немає',
			'all_items'          => 'Клієнти',
		],
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => 'crm',          // підменю нашого пункту «CRM»
		'show_in_rest'    => true,
		'supports'        => [ 'title', 'editor' ], // editor = нотатки про клієнта
		'capability_type' => [ 'crm_client', 'crm_clients' ],
		'map_meta_cap'    => true,
	] );

	register_post_type( DEAL, [
		'labels'          => [
			'name'               => 'Угоди',
			'singular_name'      => 'Угода',
			'menu_name'          => 'Угоди',
			'add_new'            => 'Додати угоду',
			'add_new_item'       => 'Нова угода',
			'edit_item'          => 'Угода',
			'search_items'       => 'Шукати угоди',
			'not_found'          => 'Угод не знайдено',
			'not_found_in_trash' => 'У кошику угод немає',
			'all_items'          => 'Угоди',
		],
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => 'crm',
		'show_in_rest'    => true,
		'supports'        => [ 'title', 'editor' ],
		'capability_type' => [ 'crm_deal', 'crm_deals' ],
		'map_meta_cap'    => true,
	] );

	// Поля, доступні через REST API (знадобиться для канбан-дошки).
	$meta = [
		CLIENT => [ '_crm_email' => 'string', '_crm_phone' => 'string', '_crm_company' => 'string', '_crm_birthday' => 'string', '_crm_source' => 'string', '_crm_user_id' => 'integer' ],
		DEAL   => [ '_crm_client_id' => 'integer', '_crm_amount' => 'number', '_crm_stage' => 'string', '_crm_source' => 'string', '_crm_order_id' => 'integer' ],
	];
	foreach ( $meta as $type => $fields ) {
		foreach ( $fields as $key => $kind ) {
			register_post_meta( $type, $key, [
				'type'          => $kind,
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => fn() => current_user_can( 'edit_crm_deals' ),
			] );
		}
	}
}
