<?php
/**
 * Сторінка «Профіль» (slug: profile). Доступ лише для авторизованих — див. functions.php.
 */
get_header();

$user  = wp_get_current_user();
$plans = crm_get_plans();
$roles = array_map(
	fn( $role ) => translate_user_role( wp_roles()->roles[ $role ]['name'] ?? $role ),
	$user->roles
);
$rows  = [
	'Ім’я'            => $user->display_name,
	'Логін'           => $user->user_login,
	'Email'           => $user->user_email,
	'Роль'            => implode( ', ', $roles ),
	'Рівень доступу'  => $plans[ crm_get_user_plan( $user->ID ) ]['name'],
	'З нами з'        => date_i18n( get_option( 'date_format' ), strtotime( $user->user_registered ) ),
];

get_template_part( 'template-parts/page-hero', null, [
	'title'     => $user->display_name,
	'eyebrow'   => 'Профіль',
	'avatar_id' => $user->ID,
] );
?>
<section class="pb-16">
	<div class="container-x mx-auto max-w-3xl">
		<div class="card-glow rounded-[2rem] bg-ink p-6 sm:p-10" data-reveal>
			<dl class="divide-y divide-white/10">
				<?php foreach ( $rows as $label => $value ) : ?>
					<div class="grid gap-1 py-4 sm:grid-cols-[200px_1fr] sm:gap-6">
						<dt class="font-mono text-xs tracking-widest text-white/45 uppercase sm:pt-1"><?php echo esc_html( $label ); ?></dt>
						<dd class="font-medium break-words text-white"><?php echo esc_html( $value ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<div class="mt-8 flex flex-wrap gap-3">
				<a class="btn-neon" href="<?php echo esc_url( get_edit_profile_url( $user->ID ) ); ?>">Редагувати профіль</a>
				<a class="btn-ghost" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>">Вийти</a>
			</div>
			<p class="mt-6 text-sm text-white/40">Аватар береться з Gravatar за вашим email. Якщо його немає — показується згенерований візерунок.</p>
		</div>
	</div>
</section>
<?php
get_footer();
