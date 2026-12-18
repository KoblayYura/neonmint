<?php
/**
 * Сторінка «Кабінет» (slug: cabinet). Доступ лише для авторизованих — див. functions.php.
 */
get_header();

$user      = wp_get_current_user();
$plans     = crm_get_plans();
$current   = crm_get_user_plan( $user->ID );
$plan      = $plans[ $current ];
$requested = isset( $_GET['plan'] ) ? sanitize_key( wp_unslash( $_GET['plan'] ) ) : '';
$requested = ( array_key_exists( $requested, $plans ) && $requested !== $current ) ? $requested : '';

// Покупки користувача у WooCommerce = його NFT-колекція.
$orders    = function_exists( 'wc_get_orders' ) ? wc_get_orders( [ 'customer_id' => $user->ID, 'limit' => 20, 'status' => [ 'wc-processing', 'wc-completed', 'wc-on-hold' ] ] ) : [];
$owned     = [];
$spent     = 0.0;
foreach ( $orders as $order ) {
	$spent += (float) $order->get_total();
	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();
		if ( $product ) {
			$owned[ $product->get_id() ] = $product;
		}
	}
}

get_template_part( 'template-parts/page-hero', null, [
	'title'     => 'Вітаємо, ' . $user->display_name . '!',
	'eyebrow'   => 'Кабінет',
	'avatar_id' => $user->ID,
] );
?>
<section class="pb-16">
	<div class="container-x">
		<?php if ( isset( $_GET['updated'] ) ) : ?>
			<div class="mb-6 rounded-2xl border border-acid/30 bg-acid/10 px-6 py-4 text-acid" data-reveal>Рівень змінено на «<?php echo esc_html( $plan['name'] ); ?>».</div>
		<?php endif; ?>

		<?php if ( $requested ) : ?>
			<form class="card-glow mb-8 flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-ink-2 p-6" method="post" action="<?php echo esc_url( crm_page_url( 'cabinet' ) ); ?>" data-reveal>
				<p class="text-lg text-white">Підключити рівень <strong class="text-acid"><?php echo esc_html( $plans[ $requested ]['name'] ); ?></strong> <?php echo esc_html( 0 === $plans[ $requested ]['price'] ? '(безкоштовно)' : 'за ' . crm_price( $plans[ $requested ]['price'] ) . ' ' . $plans[ $requested ]['period'] ); ?>?</p>
				<?php wp_nonce_field( 'crm_change_plan' ); ?>
				<input type="hidden" name="crm_plan" value="<?php echo esc_attr( $requested ); ?>">
				<div class="flex gap-3">
					<button class="btn-neon" type="submit">Підключити</button>
					<a class="btn-ghost" href="<?php echo esc_url( crm_page_url( 'cabinet' ) ); ?>">Скасувати</a>
				</div>
			</form>
		<?php endif; ?>

		<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
			<article class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-ultra via-plasma to-sun bg-[length:200%_200%] p-6 text-void animate-gradient" data-reveal>
				<p class="font-mono text-xs tracking-widest uppercase opacity-70">Ваш рівень</p>
				<p class="mt-2 font-display text-4xl font-black"><?php echo esc_html( $plan['name'] ); ?></p>
				<p class="mt-1 text-sm font-medium opacity-80"><?php echo esc_html( 0 === $plan['price'] ? 'Безкоштовно · ' . $plan['period'] : crm_price( $plan['price'] ) . ' ' . $plan['period'] ); ?></p>
				<a class="btn mt-5 bg-void/90 !px-4 !py-2 !text-xs text-white hover:bg-void hover:text-acid" href="<?php echo esc_url( home_url( '/#tiers' ) ); ?>">Змінити рівень</a>
			</article>
			<?php
			$stats = [
				[ 'NFT у колекції', count( $owned ), 'cube', 'text-ion' ],
				[ 'Замовлень', count( $orders ), 'bolt', 'text-acid' ],
				[ 'Витрачено', function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $spent ) ) : $spent, 'wallet', 'text-plasma' ],
			];
			foreach ( $stats as $i => [ $label, $value, $icon, $color ] ) :
				?>
				<article class="glass rounded-3xl p-6" data-reveal style="--delay:<?php echo esc_attr( ( $i + 1 ) * 90 ); ?>ms">
					<span class="grid size-11 place-items-center rounded-xl bg-white/5 <?php echo esc_attr( $color ); ?>"><?php crm_icon( $icon, 'size-6' ); ?></span>
					<p class="mt-5 text-sm text-white/50"><?php echo esc_html( $label ); ?></p>
					<p class="font-display text-3xl font-black text-white"><?php echo esc_html( $value ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>

		<h2 class="mt-16 mb-6 text-3xl font-black">Моя колекція</h2>
		<?php if ( $owned ) : ?>
			<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $owned as $product ) : ?>
					<a class="card-glow group block rounded-3xl bg-ink p-3 transition hover:-translate-y-1" href="<?php echo esc_url( $product->get_permalink() ); ?>">
						<?php echo $product->get_image( 'woocommerce_thumbnail', [ 'class' => 'aspect-square w-full rounded-2xl object-cover' ] ); // phpcs:ignore ?>
						<p class="px-2 pt-3 pb-1 font-bold text-white group-hover:text-acid"><?php echo esc_html( $product->get_name() ); ?></p>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="glass flex flex-col items-center rounded-3xl px-6 py-14 text-center">
				<span class="animate-float grid size-16 place-items-center rounded-2xl bg-gradient-to-br from-acid/20 to-ion/20 text-acid"><?php crm_icon( 'sparkle', 'size-8' ); ?></span>
				<p class="mt-5 text-lg text-white">Колекція поки порожня</p>
				<p class="mt-1 text-white/50">Обери перший NFT — він з’явиться тут одразу після оплати.</p>
				<a class="btn-neon mt-6" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>">До маркетплейсу</a>
			</div>
		<?php endif; ?>

		<h2 class="mt-16 mb-6 text-2xl font-black">Що дає ваш рівень</h2>
		<ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
			<?php foreach ( $plan['features'] as $feature ) : ?>
				<li class="glass flex items-center gap-3 rounded-2xl px-5 py-4"><span class="text-acid"><?php crm_icon( 'check', 'size-5' ); ?></span><?php echo esc_html( $feature ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php
get_footer();
