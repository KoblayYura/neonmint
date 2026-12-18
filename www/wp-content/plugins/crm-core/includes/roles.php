<?php
/**
 * Ролі та права.
 * Роль «Менеджер CRM» бачить у адмінці лише CRM. Адміністратор і менеджер магазину отримують ті самі права.
 */

namespace CrmCore;

defined( 'ABSPATH' ) || exit;

/** Усі «примітивні» права для одного типу запису (single/plural). */
function caps_for( string $single, string $plural ): array {
	return [
		"edit_{$single}", "read_{$single}", "delete_{$single}",
		"edit_{$plural}", "edit_others_{$plural}", "edit_published_{$plural}", "edit_private_{$plural}",
		"publish_{$plural}", "read_private_{$plural}", "create_{$plural}",
		"delete_{$plural}", "delete_others_{$plural}", "delete_published_{$plural}", "delete_private_{$plural}",
	];
}

function add_roles_and_caps(): void {
	$caps = array_merge( caps_for( 'crm_client', 'crm_clients' ), caps_for( 'crm_deal', 'crm_deals' ) );

	if ( ! get_role( 'crm_manager' ) ) {
		add_role( 'crm_manager', 'Менеджер CRM', [ 'read' => true ] );
	}

	foreach ( [ 'administrator', 'shop_manager', 'crm_manager' ] as $role_name ) {
		$role = get_role( $role_name );
		if ( ! $role ) {
			continue;
		}
		foreach ( $caps as $cap ) {
			$role->add_cap( $cap );
		}
	}
}
