<?php
/**
 * Plugin Name:       CRM Core
 * Description:       Навчальна CRM: клієнти й угоди. Якщо активний WooCommerce — покупці автоматично стають клієнтами, а замовлення угодами.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Author:            CRM
 * Text Domain:       crm-core
 *
 * Увесь код плагіна живе в просторі імен CrmCore, тож назви функцій не конфліктують
 * ні з темою (там префікс crm_), ні з іншими плагінами.
 */

namespace CrmCore;

defined( 'ABSPATH' ) || exit;

const VERSION = '0.1.0';
const FILE    = __FILE__;
const CLIENT  = 'crm_client'; // тип запису «Клієнт»
const DEAL    = 'crm_deal';   // тип запису «Угода»

$dir = plugin_dir_path( __FILE__ );
require_once $dir . 'includes/helpers.php';
require_once $dir . 'includes/post-types.php';
require_once $dir . 'includes/roles.php';
require_once $dir . 'includes/admin.php';
require_once $dir . 'includes/woocommerce.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once $dir . 'includes/cli.php';
}

/* Активація: зареєструвати типи записів, видати права, оновити правила посилань. */
register_activation_hook( __FILE__, function () {
	register_post_types();
	add_roles_and_caps();
	flush_rewrite_rules();
	update_option( 'crm_core_version', VERSION );
} );

register_deactivation_hook( __FILE__, function () {
	flush_rewrite_rules();
} );

/* Якщо плагін оновили без повторної активації — оновити права. */
add_action( 'admin_init', function () {
	if ( get_option( 'crm_core_version' ) !== VERSION ) {
		add_roles_and_caps();
		update_option( 'crm_core_version', VERSION );
	}
} );

/* Кажемо WooCommerce, що плагін працює з новим сховищем замовлень (HPOS). */
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', FILE, true );
	}
} );
