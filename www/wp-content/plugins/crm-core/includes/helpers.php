<?php
/**
 * Допоміжні функції: етапи угод, пошук і створення клієнтів, суми.
 *
 * Власні хуки плагіна (на них можуть підписатися інші плагіни чи тема):
 *   do_action( 'crm_client_created', $client_id, $data )
 *   do_action( 'crm_deal_created', $deal_id, $data )
 *   do_action( 'crm_deal_stage_changed', $deal_id, $new_stage, $old_stage )
 *   apply_filters( 'crm_deal_stages', $stages )
 */

namespace CrmCore;

defined( 'ABSPATH' ) || exit;

/** Етапи угоди: slug => назва. Фільтр дозволяє іншим плагінам додати свої етапи. */
function stages(): array {
	return apply_filters( 'crm_deal_stages', [
		'new'         => 'Нова',
		'in_progress' => 'У роботі',
		'won'         => 'Успішна',
		'lost'        => 'Втрачена',
	] );
}

function stage_label( string $stage ): string {
	return stages()[ $stage ] ?? $stage;
}

function get_deal_stage( int $deal_id ): string {
	$stage = (string) get_post_meta( $deal_id, '_crm_stage', true );
	return array_key_exists( $stage, stages() ) ? $stage : 'new';
}

/** Змінити етап угоди і повідомити про це всіх, хто слухає хук crm_deal_stage_changed. */
function set_deal_stage( int $deal_id, string $stage ): void {
	if ( ! array_key_exists( $stage, stages() ) ) {
		return;
	}
	$old = (string) get_post_meta( $deal_id, '_crm_stage', true );
	if ( $old === $stage ) {
		return;
	}
	update_post_meta( $deal_id, '_crm_stage', $stage );
	do_action( 'crm_deal_stage_changed', $deal_id, $stage, $old );
}

function find_client_by_email( string $email ): int {
	$email = strtolower( trim( $email ) );
	if ( '' === $email ) {
		return 0;
	}
	$ids = get_posts( [
		'post_type'   => CLIENT,
		'post_status' => 'any',
		'meta_key'    => '_crm_email',
		'meta_value'  => $email,
		'fields'      => 'ids',
		'numberposts' => 1,
	] );
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Створити клієнта.
 *
 * @param array $data name, email, phone, company, source, user_id
 */
function create_client( array $data ): int {
	$id = wp_insert_post( [
		'post_type'   => CLIENT,
		'post_status' => 'publish',
		'post_title'  => $data['name'] ?: ( $data['email'] ?? 'Без імені' ),
	], true );

	if ( is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_crm_email', strtolower( $data['email'] ?? '' ) );
	update_post_meta( $id, '_crm_phone', $data['phone'] ?? '' );
	update_post_meta( $id, '_crm_company', $data['company'] ?? '' );
	update_post_meta( $id, '_crm_source', $data['source'] ?? '' );
	if ( ! empty( $data['user_id'] ) ) {
		update_post_meta( $id, '_crm_user_id', (int) $data['user_id'] );
	}

	do_action( 'crm_client_created', $id, $data );
	return $id;
}

/**
 * Створити угоду.
 *
 * @param array $data title, client_id, amount, stage, source, order_id
 */
function create_deal( array $data ): int {
	$id = wp_insert_post( [
		'post_type'   => DEAL,
		'post_status' => 'publish',
		'post_title'  => $data['title'] ?? 'Угода',
	], true );

	if ( is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_crm_client_id', (int) ( $data['client_id'] ?? 0 ) );
	update_post_meta( $id, '_crm_amount', (float) ( $data['amount'] ?? 0 ) );
	update_post_meta( $id, '_crm_source', $data['source'] ?? '' );
	if ( ! empty( $data['order_id'] ) ) {
		update_post_meta( $id, '_crm_order_id', (int) $data['order_id'] );
	}
	set_deal_stage( $id, $data['stage'] ?? 'new' );

	do_action( 'crm_deal_created', $id, $data );
	return $id;
}

/** ID угод клієнта. */
function client_deal_ids( int $client_id ): array {
	return get_posts( [
		'post_type'   => DEAL,
		'post_status' => 'any',
		'meta_key'    => '_crm_client_id',
		'meta_value'  => $client_id,
		'fields'      => 'ids',
		'numberposts' => -1,
	] );
}

/** Сума угод клієнта без втрачених. */
function client_total( int $client_id ): float {
	$sum = 0.0;
	foreach ( client_deal_ids( $client_id ) as $deal_id ) {
		if ( 'lost' !== get_deal_stage( $deal_id ) ) {
			$sum += (float) get_post_meta( $deal_id, '_crm_amount', true );
		}
	}
	return $sum;
}

/** Вік клієнта за датою народження (null, якщо дата не вказана). */
function client_age( int $client_id ): ?int {
	$birthday = get_post_meta( $client_id, '_crm_birthday', true );
	if ( ! $birthday ) {
		return null;
	}
	try {
		return ( new \DateTime( $birthday, wp_timezone() ) )->diff( new \DateTime( 'now', wp_timezone() ) )->y;
	} catch ( \Exception $e ) {
		return null;
	}
}

function money( float $amount ): string {
	return number_format_i18n( $amount, 0 ) . ' ₴';
}
