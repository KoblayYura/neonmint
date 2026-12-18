</main>

<footer class="relative mt-24 overflow-hidden border-t border-white/10 bg-ink/60">
	<!-- велика напівпрозора назва на фоні -->
	<p class="pointer-events-none absolute -bottom-10 left-1/2 -translate-x-1/2 font-display text-[22vw] leading-none font-black whitespace-nowrap text-white/[.025] select-none" aria-hidden="true"><?php bloginfo( 'name' ); ?></p>

	<div class="container-x relative grid gap-12 py-16 md:grid-cols-[1.5fr_1fr_1fr]">
		<div>
			<a class="flex items-center gap-3" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="grid size-10 place-items-center rounded-xl bg-gradient-to-br from-acid via-ion to-ultra font-display text-lg font-black text-void">N</span>
				<span class="font-display text-xl font-extrabold text-white"><?php bloginfo( 'name' ); ?></span>
			</a>
			<p class="mt-5 max-w-sm text-white/55"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
			<form class="mt-6 flex max-w-sm gap-2 rounded-full border border-white/10 bg-white/5 p-1.5 focus-within:border-acid/50" onsubmit="event.preventDefault(); this.querySelector('button').textContent='Готово ✓';">
				<label class="sr-only" for="footer-email">Email для новин про дропи</label>
				<input id="footer-email" class="min-w-0 flex-1 bg-transparent px-4 text-sm text-white placeholder:text-white/35 focus:outline-none" type="email" placeholder="Email — новини про дропи" required>
				<button class="btn-neon !px-5 !py-2" type="submit">Підписатися</button>
			</form>
		</div>

		<nav aria-label="Меню у футері">
			<h2 class="mb-5 font-mono text-xs tracking-[.2em] text-acid uppercase">Навігація</h2>
			<?php
			wp_nav_menu( [
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'depth'          => 1,
				'fallback_cb'    => 'crm_menu_fallback',
			] );
			?>
		</nav>

		<div>
			<h2 class="mb-5 font-mono text-xs tracking-[.2em] text-acid uppercase">Спільнота</h2>
			<?php crm_social_links(); ?>
			<p class="mt-6 text-sm text-white/45">Нові дропи щоп'ятниці о 20:00 — анонси в Telegram і Discord.</p>
		</div>
	</div>

	<div class="container-x relative flex flex-col gap-3 border-t border-white/10 py-6 text-sm text-white/45 sm:flex-row sm:items-center sm:justify-between">
		<p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php echo esc_html( get_theme_mod( 'crm_copyright', 'Усі права захищено.' ) ); ?></p>
		<p class="flex items-center gap-2 font-mono text-xs"><span class="size-2 animate-pulse rounded-full bg-acid shadow-[0_0_10px_var(--color-acid)]"></span>Мережа працює · газ 12 gwei</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
