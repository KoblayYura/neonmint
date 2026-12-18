<?php
/**
 * Головна сторінка NFT-магазину.
 */
get_header();

$plans    = crm_get_plans();
$products = function_exists( 'wc_get_products' ) ? wc_get_products( [ 'status' => 'publish', 'limit' => 8, 'orderby' => 'date', 'order' => 'DESC' ] ) : [];
$featured = $products[0] ?? null;
$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );

// Плаваючі картки в hero: кольори для CSS-«мистецтва».
$hero_cards = [
	[ 'name' => 'Плазмова медуза', 'creator' => '@void.sea', 'price' => '4 200', 'vars' => '--a:#ff2e93;--b:#2ef2ff;--c:#8b5cff;--d:#c8ff2e;--angle:40deg', 'pos' => 'top-0 left-4 sm:left-10 z-20 w-56 sm:w-64 [--tw-rotate-base:-8deg] animate-float', 'depth' => '30' ],
	[ 'name' => 'Кібер-лис #012', 'creator' => '@neonfox', 'price' => '2 750', 'vars' => '--a:#c8ff2e;--b:#ff2e93;--c:#07040f;--d:#ffb02e;--angle:200deg', 'pos' => 'top-24 right-0 sm:right-4 z-30 w-52 sm:w-60 [--tw-rotate-base:7deg] animate-float-slow [animation-delay:-3s]', 'depth' => '55' ],
	[ 'name' => 'Орбіта 2049', 'creator' => '@astro.ink', 'price' => '9 900', 'vars' => '--a:#2ef2ff;--b:#8b5cff;--c:#ff2e93;--d:#07040f;--angle:120deg', 'pos' => 'bottom-0 left-16 sm:left-28 z-10 w-48 sm:w-56 [--tw-rotate-base:4deg] animate-float-fast [animation-delay:-1.5s]', 'depth' => '18' ],
];
?>

<!-- ================= HERO ================= -->
<section class="relative overflow-hidden pt-10 pb-24 lg:pt-16" data-parallax-root>
	<div class="bg-grid pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

	<div class="container-x grid items-center gap-16 lg:grid-cols-[1.05fr_1fr]">
		<div>
			<span class="chip" data-reveal>
				<span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-acid opacity-75"></span><span class="relative inline-flex size-2 rounded-full bg-acid"></span></span>
				Дроп #07 «Кіберфауна» вже live
			</span>

			<h1 class="mt-7 text-5xl leading-[1.02] font-black sm:text-6xl xl:text-7xl" data-reveal style="--delay:100ms">
				Колекціонуй <span class="text-gradient">цифрове мистецтво</span> майбутнього
			</h1>

			<p class="mt-7 max-w-xl text-lg text-white/65 sm:text-xl" data-reveal style="--delay:200ms">
				Унікальні NFT від незалежних авторів. Купуй за гривні або криптою, зберігай у своєму гаманці й перепродавай, коли захочеш.
			</p>

			<div class="mt-10 flex flex-wrap gap-4" data-reveal style="--delay:300ms">
				<a class="btn-neon btn-lg" href="#drops">Дивитися дропи <?php crm_icon( 'arrow', 'size-5' ); ?></a>
				<a class="btn-ghost btn-lg" href="#tiers"><?php crm_icon( 'sparkle', 'size-5' ); ?>Стати автором</a>
			</div>

			<dl class="mt-14 grid max-w-lg grid-cols-3 gap-6" data-reveal style="--delay:400ms">
				<?php foreach ( [ [ '12K+', 'унікальних NFT' ], [ '3 400', 'авторів' ], [ '₴48M', 'обсяг торгів' ] ] as [ $num, $label ] ) : ?>
					<div class="border-l border-white/15 pl-4">
						<dt class="order-2 text-sm text-white/50"><?php echo esc_html( $label ); ?></dt>
						<dd class="font-display text-3xl font-extrabold text-white"><?php echo esc_html( $num ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>

		<!-- Плаваючі NFT-картки -->
		<div class="relative mx-auto h-[30rem] w-full max-w-md sm:h-[34rem]" aria-hidden="true">
			<!-- орбітальні кільця -->
			<div class="animate-spin-slow absolute inset-6 rounded-full border border-dashed border-white/10"></div>
			<div class="animate-spin-slow absolute inset-20 rounded-full border border-ion/20 [animation-direction:reverse]">
				<span class="absolute -top-1.5 left-1/2 size-3 rounded-full bg-ion shadow-[0_0_18px_var(--color-ion)]"></span>
			</div>

			<?php foreach ( $hero_cards as $card ) : ?>
				<div class="absolute <?php echo esc_attr( $card['pos'] ); ?>" data-depth="<?php echo esc_attr( $card['depth'] ); ?>">
					<div class="card-glow rounded-[1.75rem] bg-ink/90 p-3 shadow-2xl shadow-black/60 backdrop-blur">
						<div class="nft-art relative aspect-square overflow-hidden rounded-2xl" style="<?php echo esc_attr( $card['vars'] ); ?>">
							<span class="absolute inset-0 bg-[radial-gradient(circle_at_50%_120%,rgba(7,4,15,.8),transparent_60%)]"></span>
							<span class="absolute top-3 left-3 rounded-full bg-void/60 px-2.5 py-1 font-mono text-[10px] text-white backdrop-blur">1/1</span>
						</div>
						<div class="flex items-end justify-between px-1 pt-3 pb-1">
							<div>
								<p class="font-display text-sm font-bold text-white"><?php echo esc_html( $card['name'] ); ?></p>
								<p class="font-mono text-[11px] text-white/45"><?php echo esc_html( $card['creator'] ); ?></p>
							</div>
							<p class="font-mono text-sm font-bold text-acid"><?php echo esc_html( $card['price'] ); ?> ₴</p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>

			<!-- дрібні плаваючі елементи -->
			<div class="animate-float-slow absolute -top-4 right-12 z-40 grid size-14 place-items-center rounded-2xl border border-white/10 bg-ink/80 text-acid shadow-lg shadow-acid/20 backdrop-blur [--tw-rotate-base:12deg]" data-depth="70"><?php crm_icon( 'cube', 'size-7' ); ?></div>
			<div class="animate-float absolute bottom-16 -right-2 z-40 grid size-12 place-items-center rounded-full bg-gradient-to-br from-sun to-plasma font-display text-xl font-black text-void shadow-lg shadow-plasma/40 [animation-delay:-2s]" data-depth="80">Ξ</div>
			<div class="animate-float-fast absolute bottom-28 -left-6 z-40 flex items-center gap-2 rounded-full border border-white/10 bg-ink/85 py-2 pr-4 pl-2 shadow-xl backdrop-blur [animation-delay:-4s]" data-depth="45">
				<span class="grid size-7 place-items-center rounded-full bg-plasma/20 text-plasma"><?php crm_icon( 'heart', 'size-4' ); ?></span>
				<span class="font-mono text-xs text-white">+1 284 вподобань</span>
			</div>
			<?php foreach ( [ 'top-10 left-1/2', 'bottom-24 left-0', 'top-1/3 right-1/4', 'bottom-4 right-1/3' ] as $i => $pos ) : ?>
				<svg class="animate-twinkle absolute <?php echo esc_attr( $pos ); ?> size-5 text-acid" style="animation-delay:-<?php echo esc_attr( $i * 0.7 ); ?>s" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c.6 6.6 5.4 11.4 12 12-6.6.6-11.4 5.4-12 12-.6-6.6-5.4-11.4-12-12C6.6 11.4 11.4 6.6 12 0Z"/></svg>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ================= БІГУЧИЙ РЯДОК ================= -->
<div class="relative -rotate-1 border-y border-white/10 bg-gradient-to-r from-ultra via-plasma to-sun py-4 text-void" aria-hidden="true">
	<div class="flex overflow-hidden">
		<div class="animate-marquee flex shrink-0 gap-10 pr-10 font-display text-xl font-black tracking-tight whitespace-nowrap uppercase">
			<?php for ( $i = 0; $i < 2; $i++ ) : ?>
				<?php foreach ( [ 'Дроп #07 — Кіберфауна', '0% комісії для нових авторів', 'Оплата в гривнях', 'Роялті до 15%', 'Перевірені колекції', 'Live-аукціони щоп’ятниці' ] as $word ) : ?>
					<span class="flex items-center gap-10"><?php echo esc_html( $word ); ?><svg class="size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c.6 6.6 5.4 11.4 12 12-6.6.6-11.4 5.4-12 12-.6-6.6-5.4-11.4-12-12C6.6 11.4 11.4 6.6 12 0Z"/></svg></span>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>
</div>

<!-- ================= ТРЕНДОВІ NFT ================= -->
<section id="drops" class="py-28">
	<div class="container-x">
		<div class="mb-12 flex flex-wrap items-end justify-between gap-6">
			<div data-reveal>
				<span class="chip"><?php crm_icon( 'fire', 'size-3.5' ); ?> У тренді</span>
				<h2 class="mt-4 text-4xl font-black sm:text-5xl">Гарячі <span class="text-gradient">дропи</span> тижня</h2>
			</div>
			<a class="btn-ghost" href="<?php echo esc_url( $shop_url ); ?>" data-reveal>Уся колекція <?php crm_icon( 'arrow', 'size-4' ); ?></a>
		</div>

		<?php if ( $products ) : ?>
			<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $products as $i => $product ) : ?>
					<?php $meta = crm_nft_meta( $product->get_id() ); ?>
					<article class="card-glow group flex flex-col rounded-3xl bg-ink p-3 transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-ultra/25" data-reveal style="--delay:<?php echo esc_attr( ( $i % 4 ) * 90 ); ?>ms">
						<a class="relative block overflow-hidden rounded-2xl" href="<?php echo esc_url( $product->get_permalink() ); ?>">
							<?php echo $product->get_image( 'woocommerce_thumbnail', [ 'class' => 'aspect-square w-full object-cover transition duration-700 group-hover:scale-110 group-hover:rotate-1' ] ); // phpcs:ignore ?>
							<span class="absolute top-3 left-3 rounded-full bg-void/70 px-2.5 py-1 font-mono text-[10px] text-white backdrop-blur"><?php echo esc_html( $meta['edition'] ); ?></span>
							<?php if ( $product->is_on_sale() ) : ?>
								<span class="absolute top-3 right-3 rounded-full bg-plasma px-2.5 py-1 text-[11px] font-bold text-white">−<?php echo esc_html( round( 100 - (float) $product->get_sale_price() / max( 1, (float) $product->get_regular_price() ) * 100 ) ); ?>%</span>
							<?php endif; ?>
						</a>
						<div class="flex flex-1 flex-col px-2 pt-4 pb-2">
							<p class="font-mono text-xs text-ion">@<?php echo esc_html( ltrim( $meta['creator'], '@' ) ); ?></p>
							<h3 class="mt-1 text-lg font-bold"><a class="hover:text-acid" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
							<div class="mt-4 flex items-center justify-between gap-3 border-t border-white/10 pt-4">
								<div>
									<p class="text-[11px] tracking-wider text-white/40 uppercase">Ціна</p>
									<p class="font-mono font-bold whitespace-nowrap text-acid [&_del]:block [&_del]:text-xs [&_del]:font-normal [&_del]:text-white/40 [&_ins]:no-underline"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
								</div>
								<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
									data-quantity="1"
									data-product_id="<?php echo esc_attr( $product->get_id() ); ?>"
									class="add_to_cart_button ajax_add_to_cart btn-neon !px-4 !py-2 !text-xs"
									aria-label="<?php echo esc_attr( 'Купити «' . $product->get_name() . '»' ); ?>">Купити</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="glass rounded-3xl p-10 text-center text-white/60">Колекція готується. Додайте товари у WooCommerce — вони з'являться тут.</p>
		<?php endif; ?>
	</div>
</section>

<!-- ================= LIVE-АУКЦІОН ================= -->
<?php if ( $featured ) : ?>
	<?php $fmeta = crm_nft_meta( $featured->get_id() ); ?>
	<section class="pb-28">
		<div class="container-x">
			<div class="card-glow relative grid items-center gap-10 overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-ink-2 via-ink to-void p-6 sm:p-10 lg:grid-cols-2" data-reveal>
				<div class="animate-blob pointer-events-none absolute -top-24 -right-24 size-96 bg-plasma/25 blur-3xl" aria-hidden="true"></div>
				<a class="relative block" href="<?php echo esc_url( $featured->get_permalink() ); ?>">
					<?php echo $featured->get_image( 'woocommerce_single', [ 'class' => 'animate-float-slow aspect-square w-full rounded-3xl object-cover shadow-2xl shadow-ultra/40 [--tw-rotate-base:-2deg]' ] ); // phpcs:ignore ?>
				</a>
				<div class="relative">
					<span class="chip !border-plasma/40 !bg-plasma/10 !text-plasma"><span class="size-2 animate-pulse rounded-full bg-plasma"></span>Live-аукціон</span>
					<h2 class="mt-5 text-4xl font-black sm:text-5xl"><?php echo esc_html( $featured->get_name() ); ?></h2>
					<p class="mt-3 font-mono text-ion">@<?php echo esc_html( ltrim( $fmeta['creator'], '@' ) ); ?> · тираж <?php echo esc_html( $fmeta['edition'] ); ?></p>
					<p class="mt-5 max-w-md text-white/60"><?php echo esc_html( wp_strip_all_tags( $featured->get_short_description() ) ); ?></p>

					<div class="mt-8 grid max-w-md grid-cols-2 gap-4">
						<div class="glass rounded-2xl p-4">
							<p class="text-xs tracking-wider text-white/45 uppercase">Поточна ставка</p>
							<p class="mt-1 font-mono text-2xl font-bold text-acid"><?php echo wp_kses_post( wc_price( $featured->get_price() ) ); ?></p>
						</div>
						<div class="glass rounded-2xl p-4">
							<p class="text-xs tracking-wider text-white/45 uppercase">До кінця</p>
							<p class="mt-1 font-mono text-2xl font-bold text-white" data-countdown="<?php echo esc_attr( strtotime( 'next friday 20:00', current_time( 'timestamp' ) ) - (int) ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS ) ); ?>">--:--:--</p>
						</div>
					</div>

					<div class="mt-8 flex flex-wrap gap-4">
						<a class="btn-neon btn-lg animate-glow" href="<?php echo esc_url( $featured->get_permalink() ); ?>">Зробити ставку</a>
						<a class="btn-ghost btn-lg" href="<?php echo esc_url( $shop_url ); ?>">Схожі роботи</a>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- ================= ЯК ЦЕ ПРАЦЮЄ (опис) ================= -->
<section id="about" class="relative py-28">
	<div class="container-x">
		<div class="mx-auto max-w-2xl text-center" data-reveal>
			<span class="chip">Як це працює</span>
			<h2 class="mt-4 text-4xl font-black sm:text-5xl">Від першого кліку до <span class="text-gradient">власної колекції</span></h2>
			<p class="mt-5 text-lg text-white/60"><?php bloginfo( 'name' ); ?> — український маркетплейс NFT, де можна купувати цифрове мистецтво так само просто, як звичайні речі в інтернет-магазині.</p>
		</div>

		<div class="mt-16 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
			<?php
			$steps = [
				[ 'wallet', 'Підключи гаманець', 'MetaMask, Trust Wallet або створи гаманець прямо в нас за хвилину.', 'from-ion/30' ],
				[ 'sparkle', 'Обери NFT', 'Тисячі робіт від перевірених авторів: арт, аватари, музика, 3D.', 'from-ultra/30' ],
				[ 'bolt', 'Купи за гривні', 'Карткою, Apple Pay чи криптою — без бірж і складних комісій.', 'from-plasma/30' ],
				[ 'shield', 'Володій назавжди', 'Токен у твоєму гаманці. Перепродавай, даруй, збирай колекції.', 'from-acid/30' ],
			];
			foreach ( $steps as $i => [ $icon, $title, $text, $tint ] ) :
				?>
				<article class="group relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-b <?php echo esc_attr( $tint ); ?> to-ink to-60% p-7 transition duration-500 hover:-translate-y-1 hover:border-white/25" data-reveal style="--delay:<?php echo esc_attr( $i * 100 ); ?>ms">
					<span class="absolute top-5 right-6 font-display text-6xl font-black text-white/[.06] transition group-hover:text-white/10">0<?php echo esc_html( $i + 1 ); ?></span>
					<span class="grid size-14 place-items-center rounded-2xl bg-void/60 text-acid ring-1 ring-white/10 transition duration-500 group-hover:rotate-6 group-hover:scale-110"><?php crm_icon( $icon, 'size-7' ); ?></span>
					<h3 class="mt-6 text-xl font-bold"><?php echo esc_html( $title ); ?></h3>
					<p class="mt-2 text-white/60"><?php echo esc_html( $text ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ================= РІВНІ ДОСТУПУ (3 тарифи) ================= -->
<section id="tiers" class="relative py-28">
	<div class="container-x">
		<div class="mx-auto max-w-2xl text-center" data-reveal>
			<span class="chip">Рівні доступу</span>
			<h2 class="mt-4 text-4xl font-black sm:text-5xl">Обери свій <span class="text-gradient">рівень</span></h2>
			<p class="mt-5 text-lg text-white/60">Почни безкоштовно. Переходь вище, коли захочеш ранній доступ до дропів або власні колекції.</p>
		</div>

		<div class="mx-auto mt-16 grid max-w-6xl items-stretch gap-6 lg:grid-cols-3">
			<?php foreach ( $plans as $slug => $plan ) : ?>
				<?php $hot = $plan['featured']; ?>
				<article class="<?php echo $hot ? 'card-glow lg:-my-4 bg-gradient-to-b from-ink-2 to-ink shadow-2xl shadow-acid/10' : 'border border-white/10 bg-ink/70'; ?> relative flex flex-col rounded-[2rem] p-8 transition duration-500 hover:-translate-y-1" data-reveal style="--delay:<?php echo esc_attr( array_search( $slug, array_keys( $plans ), true ) * 120 ); ?>ms">
					<?php if ( $hot ) : ?>
						<span class="absolute -top-3.5 left-1/2 -translate-x-1/2 rounded-full bg-acid px-4 py-1 font-mono text-[11px] font-bold tracking-widest text-void uppercase shadow-[0_0_24px_-2px_var(--color-acid)]">Хіт</span>
					<?php endif; ?>
					<p class="font-mono text-sm tracking-widest uppercase text-<?php echo esc_attr( $plan['accent'] ); ?>"><?php echo esc_html( $plan['name'] ); ?></p>
					<p class="mt-3 min-h-12 text-white/60"><?php echo esc_html( $plan['desc'] ); ?></p>
					<p class="mt-6 flex items-baseline gap-2">
						<span class="font-display text-5xl font-black text-white"><?php echo esc_html( crm_price( $plan['price'] ) ); ?></span>
						<span class="text-white/50"><?php echo 0 === $plan['price'] ? '₴ · ' . esc_html( $plan['period'] ) : esc_html( $plan['period'] ); ?></span>
					</p>
					<ul class="mt-8 mb-10 flex-1 space-y-3.5 border-t border-white/10 pt-8">
						<?php foreach ( $plan['features'] as $feature ) : ?>
							<li class="flex items-start gap-3 text-white/80"><span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-<?php echo esc_attr( $plan['accent'] ); ?>/15 text-<?php echo esc_attr( $plan['accent'] ); ?>"><?php crm_icon( 'check', 'size-3.5' ); ?></span><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="<?php echo $hot ? 'btn-neon' : 'btn-ghost'; ?> btn-lg w-full" href="<?php echo esc_url( crm_plan_link( $slug ) ); ?>">
						<?php echo 0 === $plan['price'] ? 'Почати безкоштовно' : 'Обрати ' . esc_html( $plan['name'] ); ?>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ================= CTA ================= -->
<section class="pb-8">
	<div class="container-x">
		<div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-r from-ultra via-plasma to-sun bg-[length:200%_100%] px-8 py-16 text-center animate-gradient sm:px-16" data-reveal>
			<div class="bg-grid absolute inset-0 opacity-40" aria-hidden="true"></div>
			<div class="relative">
				<h2 class="mx-auto max-w-3xl text-4xl font-black !text-void sm:text-5xl">Наступний дроп — у п’ятницю о 20:00</h2>
				<p class="mx-auto mt-4 max-w-xl text-lg font-medium text-void/75">Зареєструйся зараз, щоб отримати ранній доступ і не пропустити рідкісні роботи.</p>
				<a class="btn mt-8 bg-void px-8 py-4 text-base text-white hover:-translate-y-0.5 hover:bg-ink hover:text-acid" href="<?php echo esc_url( is_user_logged_in() ? crm_page_url( 'cabinet' ) : wp_registration_url() ); ?>"><?php echo is_user_logged_in() ? 'Мій кабінет' : 'Створити акаунт'; ?></a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
