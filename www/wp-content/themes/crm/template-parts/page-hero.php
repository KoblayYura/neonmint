<?php
/**
 * Шапка внутрішніх сторінок.
 * Параметри ($args): title, lead, eyebrow, avatar_id
 */
$title     = $args['title'] ?? get_the_title();
$lead      = $args['lead'] ?? '';
$eyebrow   = $args['eyebrow'] ?? '';
$avatar_id = $args['avatar_id'] ?? 0;
?>
<section class="relative overflow-hidden pt-14 pb-16">
	<div class="bg-grid pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
	<svg class="animate-twinkle pointer-events-none absolute top-10 right-[12%] size-6 text-acid" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0c.6 6.6 5.4 11.4 12 12-6.6.6-11.4 5.4-12 12-.6-6.6-5.4-11.4-12-12C6.6 11.4 11.4 6.6 12 0Z"/></svg>
	<div class="animate-float-slow pointer-events-none absolute right-[5%] bottom-4 -z-10 hidden size-16 rounded-2xl bg-gradient-to-br from-plasma/40 to-ultra/40 blur-[1px] md:block [--tw-rotate-base:18deg]" aria-hidden="true"></div>

	<div class="container-x flex items-center gap-6">
		<?php if ( $avatar_id ) : ?>
			<span class="block size-20 shrink-0 rounded-full bg-gradient-to-br from-acid via-ion to-plasma p-[3px] shadow-[0_0_40px_-8px_var(--color-ion)] sm:size-24">
				<?php echo get_avatar( $avatar_id, 192, 'identicon', '', [ 'class' => 'size-full rounded-full bg-void object-cover' ] ); ?>
			</span>
		<?php endif; ?>
		<div data-reveal>
			<?php if ( $eyebrow ) : ?>
				<span class="chip"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>
			<h1 class="mt-3 text-4xl font-black sm:text-6xl"><?php echo esc_html( $title ); ?></h1>
			<?php if ( $lead ) : ?>
				<p class="mt-4 max-w-2xl text-lg text-white/60"><?php echo esc_html( $lead ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
