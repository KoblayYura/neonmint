<?php
/**
 * Тема NEONMINT (NFT-магазин) — функції теми.
 * Стилі: Tailwind CSS v4 (assets/css/input.css → assets/css/tailwind.css, збірка tailwind-build.bat).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CRM_VERSION', '2.0.0' );

/* -------------------------------------------------------------------------
 * Налаштування теми
 * ---------------------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );

	// WooCommerce: тема сама відповідає за обгортку сторінок магазину (woocommerce.php).
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( [
		'primary' => 'Меню в хедері',
		'footer'  => 'Меню у футері',
	] );
} );

/* -------------------------------------------------------------------------
 * Стилі та скрипти
 * ---------------------------------------------------------------------- */
add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	// Наші стилі мають підключатися ПІСЛЯ стилів WooCommerce, щоб перебивати їх.
	$after = array_values( array_filter( [ 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen' ], 'wp_style_is' ) );
	wp_enqueue_style( 'crm-tailwind', $uri . '/assets/css/tailwind.css', $after, filemtime( $dir . '/assets/css/tailwind.css' ) );
	wp_enqueue_script( 'crm-main', $uri . '/assets/js/main.js', [], filemtime( $dir . '/assets/js/main.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );

	if ( function_exists( 'WC' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' ); // лічильник кошика на всіх сторінках
		wp_enqueue_script( 'wc-add-to-cart' );    // AJAX «Купити» на головній
	}
}, 20 );

/* Шум поверх сайту. */
add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'noise';
	return $classes;
} );

/* Заголовок каталогу вже виводить woocommerce.php — прибираємо дубль від WooCommerce. */
add_filter( 'woocommerce_show_page_title', '__return_false' );

/*
 * Запобіжник для LiqPay: поки в налаштуваннях немає ключів для поточного режиму (тест/бойовий),
 * покупці не бачать цей спосіб оплати — інакше LiqPay показав би помилку. Адміністратор бачить завжди.
 */
add_filter( 'woocommerce_available_payment_gateways', function ( $gateways ) {
	if ( is_admin() || ! isset( $gateways['morkva-liqpay'] ) || current_user_can( 'manage_woocommerce' ) ) {
		return $gateways;
	}
	$s      = get_option( 'woocommerce_morkva-liqpay_settings', [] );
	$test   = 'yes' === ( $s['test_enabled'] ?? 'no' );
	$public = $test ? ( $s['test_public_key'] ?? '' ) : ( $s['public_key'] ?? '' );
	$secret = $test ? ( $s['test_private_key'] ?? '' ) : ( $s['private_key'] ?? '' );
	if ( '' === trim( $public ) || '' === trim( $secret ) ) {
		unset( $gateways['morkva-liqpay'] );
	}
	return $gateways;
} );

/* 4 товари в рядку каталогу. */
add_filter( 'loop_shop_columns', fn() => 4 );

/* Ховаємо адмін-панель зверху для звичайних користувачів. */
add_filter( 'show_admin_bar', function ( $show ) {
	return current_user_can( 'edit_posts' ) ? $show : false;
} );

/* -------------------------------------------------------------------------
 * Допоміжні функції
 * ---------------------------------------------------------------------- */

/** URL сторінки за її slug (cabinet, profile, about). */
function crm_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/** Рівні доступу (тарифи). Один масив — і для лендингу, і для кабінету. */
function crm_get_plans(): array {
	return [
		'start'    => [
			'name'     => 'Explorer',
			'price'    => 0,
			'period'   => 'назавжди',
			'desc'     => 'Дивитися, збирати й купувати перші NFT',
			'features' => [ 'Купівля NFT за гривні', '1 підключений гаманець', 'Обране та списки бажань', 'Комісія 2,5%' ],
			'featured' => false,
			'accent'   => 'ion',
		],
		'business' => [
			'name'     => 'Collector',
			'price'    => 499,
			'period'   => '₴ / міс',
			'desc'     => 'Для тих, хто полює на рідкісні дропи',
			'features' => [ 'Ранній доступ до дропів', 'До 5 гаманців', 'Комісія 1%', 'Приватний Discord-клуб', 'Сповіщення про ціни' ],
			'featured' => true,
			'accent'   => 'acid',
		],
		'pro'      => [
			'name'     => 'Creator',
			'price'    => 1299,
			'period'   => '₴ / міс',
			'desc'     => 'Мінтіть і продавайте власні колекції',
			'features' => [ 'Мінт власних колекцій', '0% комісії на перші 10 продажів', 'Роялті до 15%', 'Аналітика продажів', 'Значок верифікації' ],
			'featured' => false,
			'accent'   => 'plasma',
		],
	];
}

/** Поточний рівень користувача (за замовчуванням — Explorer). */
function crm_get_user_plan( int $user_id ): string {
	$plan = get_user_meta( $user_id, 'crm_plan', true );
	return array_key_exists( $plan, crm_get_plans() ) ? $plan : 'start';
}

/** Посилання кнопки тарифу. */
function crm_plan_link( string $slug ): string {
	$url = add_query_arg( 'plan', $slug, crm_page_url( 'cabinet' ) );
	return is_user_logged_in() ? $url : wp_login_url( $url );
}

function crm_price( int $price ): string {
	return number_format_i18n( $price );
}

/** Дані NFT-товару: автор і тираж (мета-поля товару). */
function crm_nft_meta( int $product_id ): array {
	return [
		'creator' => get_post_meta( $product_id, '_nft_creator', true ) ?: 'anonymous',
		'edition' => get_post_meta( $product_id, '_nft_edition', true ) ?: '1/1',
	];
}

/* -------------------------------------------------------------------------
 * Хедер: користувач і кошик
 * ---------------------------------------------------------------------- */

/** Кнопка «Увійти» або аватар з випадним меню (відкривається наведенням). */
function crm_user_block(): void {
	if ( ! is_user_logged_in() ) {
		printf(
			'<a class="btn-neon !px-5 !py-2.5" href="%s">Увійти</a>',
			esc_url( wp_login_url( crm_page_url( 'cabinet' ) ) )
		);
		return;
	}

	$user = wp_get_current_user();
	?>
	<div class="user-menu relative">
		<button class="user-menu__toggle flex w-full items-center gap-3 rounded-full border border-white/10 bg-white/5 py-1 pr-4 pl-1 text-sm font-medium text-white transition hover:border-acid/50" type="button" aria-haspopup="true" aria-expanded="false" aria-controls="user-menu-list">
			<span class="relative block size-9 shrink-0 rounded-full bg-gradient-to-br from-acid via-ion to-plasma p-[2px]">
				<?php echo get_avatar( $user->ID, 72, 'identicon', '', [ 'class' => 'size-full rounded-full bg-void object-cover' ] ); ?>
			</span>
			<span class="max-w-36 truncate"><?php echo esc_html( $user->display_name ); ?></span>
			<svg class="user-menu__chevron ml-auto size-3 text-white/50 transition-transform" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
		</button>
		<div class="user-menu__dropdown invisible absolute top-[calc(100%+12px)] right-0 z-50 w-64 translate-y-2 rounded-2xl border border-white/10 bg-ink/95 p-2 opacity-0 shadow-2xl shadow-ultra/20 backdrop-blur-xl transition duration-200 max-lg:static max-lg:mt-2 max-lg:hidden max-lg:w-full max-lg:translate-y-0 max-lg:opacity-100 max-lg:visible" id="user-menu-list">
			<div class="border-b border-white/10 px-3 pt-2 pb-3 max-lg:hidden">
				<p class="text-sm font-semibold text-white"><?php echo esc_html( $user->display_name ); ?></p>
				<p class="truncate font-mono text-xs text-white/45"><?php echo esc_html( $user->user_email ); ?></p>
			</div>
			<ul class="mt-1 space-y-0.5">
				<li><a class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-white/80 hover:bg-white/5 hover:text-acid" href="<?php echo esc_url( crm_page_url( 'cabinet' ) ); ?>"><?php crm_icon( 'grid' ); ?>Кабінет</a></li>
				<li><a class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-white/80 hover:bg-white/5 hover:text-acid" href="<?php echo esc_url( crm_page_url( 'profile' ) ); ?>"><?php crm_icon( 'user' ); ?>Профіль</a></li>
				<li class="mt-1 border-t border-white/10 pt-1"><a class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-white/60 hover:bg-plasma/10 hover:text-plasma" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php crm_icon( 'logout' ); ?>Вийти</a></li>
			</ul>
		</div>
	</div>
	<?php
}

/** HTML кнопки кошика. Повертає рядок, щоб WooCommerce міг підмінити його через AJAX. */
function crm_cart_link_html(): string {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return '';
	}
	$count = WC()->cart->get_cart_contents_count();
	$label = $count ? sprintf( 'Кошик: товарів — %d', $count ) : 'Кошик порожній';

	return sprintf(
		'<a class="header-cart group relative flex items-center gap-3 rounded-full px-3 py-2 text-white/70 hover:bg-white/5 hover:text-acid" href="%1$s" aria-label="%2$s" title="%2$s">
			<svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 7h14l-1.2 11.1a2 2 0 0 1-2 1.9H8.2a2 2 0 0 1-2-1.9L5 7Z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></svg>
			<span class="text-[15px] font-medium lg:hidden">Кошик</span>
			<span class="%3$s grid h-5 min-w-5 place-items-center rounded-full bg-plasma px-1.5 font-mono text-[11px] font-bold text-white shadow-[0_0_14px_-2px_var(--color-plasma)] lg:absolute lg:-top-0.5 lg:-right-0.5">%4$d</span>
		</a>',
		esc_url( wc_get_cart_url() ),
		esc_attr( $label ),
		$count ? '' : 'hidden',
		$count
	);
}

/** Після «Додати в кошик» (AJAX) WooCommerce замінює цей фрагмент без перезавантаження сторінки. */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$fragments['a.header-cart'] = crm_cart_link_html();
	return $fragments;
} );

/** Меню за замовчуванням, якщо в адмінці ще не призначено меню. */
function crm_menu_fallback(): void {
	printf(
		'<ul class="nav-menu"><li><a href="%s">Головна</a></li><li><a href="%s">Про нас</a></li></ul>',
		esc_url( home_url( '/' ) ),
		esc_url( crm_page_url( 'about' ) )
	);
}

/* -------------------------------------------------------------------------
 * Іконки (inline SVG)
 * ---------------------------------------------------------------------- */
function crm_icon( string $name, string $class = 'size-5' ): void {
	$icons = [
		'grid'    => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
		'logout'  => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 17l-5-5 5-5"/><path d="M5 12h11"/>',
		'check'   => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'wallet'  => '<path d="M3 7a2 2 0 0 1 2-2h13v4"/><path d="M3 7v11a2 2 0 0 0 2 2h15V9H5a2 2 0 0 1-2-2Z"/><circle cx="16" cy="14.5" r="1.3"/>',
		'sparkle' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15z"/>',
		'bolt'    => '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8z"/>',
		'shield'  => '<path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
		'arrow'   => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
		'fire'    => '<path d="M12 22c4 0 7-2.7 7-6.8 0-4.6-3.6-6.8-4.6-11.2-2 1.6-3.4 3.8-3.2 6.6-1.5-1-2.4-2.4-2.6-4C6.2 8.9 5 11.6 5 15.2 5 19.3 8 22 12 22Z"/>',
		'cube'    => '<path d="M12 2 3 7v10l9 5 9-5V7l-9-5Z"/><path d="M3 7l9 5 9-5"/><path d="M12 12v10"/>',
		'heart'   => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/>',
	];
	if ( ! isset( $icons[ $name ] ) ) {
		return;
	}
	printf(
		'<svg class="%s shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
		esc_attr( $class ),
		$icons[ $name ] // phpcs:ignore — статичний SVG з цього файлу.
	);
}

/* -------------------------------------------------------------------------
 * Соцмережі (адреси редагуються в «Вигляд → Налаштувати → Соцмережі»)
 * ---------------------------------------------------------------------- */
function crm_socials(): array {
	return [
		'telegram'  => [ 'label' => 'Telegram', 'svg' => '<path d="M21.2 4.1 2.9 11.2c-1.1.4-1 1.9.1 2.2l4.5 1.4 1.7 5.4c.2.7 1.1.9 1.6.4l2.5-2.4 4.6 3.4c.6.4 1.4.1 1.6-.6l3.2-15.3c.2-1-.8-1.9-1.5-1.6zM9.8 14.3l7.6-6.7-6 7.6-.4 3.1-1.2-4z" fill="currentColor"/>' ],
		'instagram' => [ 'label' => 'Instagram', 'svg' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.3" fill="currentColor"/>' ],
		'discord'   => [ 'label' => 'Discord', 'svg' => '<path d="M19 5.6A16 16 0 0 0 15 4.4l-.5 1a14.6 14.6 0 0 0-5 0l-.5-1A16 16 0 0 0 5 5.6C2.5 9.4 1.8 13 2.1 16.6A16.2 16.2 0 0 0 7 19l1-1.6a10 10 0 0 1-1.6-.8l.4-.3a11.4 11.4 0 0 0 10.4 0l.4.3a10 10 0 0 1-1.6.8l1 1.6a16.2 16.2 0 0 0 4.9-2.4c.4-4.2-.7-7.8-2.9-11ZM9 14.4c-1 0-1.8-.9-1.8-2s.8-2 1.8-2 1.8.9 1.8 2-.8 2-1.8 2Zm6 0c-1 0-1.8-.9-1.8-2s.8-2 1.8-2 1.8.9 1.8 2-.8 2-1.8 2Z" fill="currentColor"/>' ],
		'x'         => [ 'label' => 'X (Twitter)', 'svg' => '<path d="M17.8 3h3.1l-6.8 7.8L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.3-8.3L2 3h6.4l4.4 5.8L17.8 3Zm-1.1 16.2h1.7L7.4 4.7H5.6l11.1 14.5Z" fill="currentColor"/>' ],
		'youtube'   => [ 'label' => 'YouTube', 'svg' => '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8c1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8ZM10 15V9l5.2 3L10 15Z" fill="currentColor"/>' ],
	];
}

function crm_social_links(): void {
	echo '<ul class="flex flex-wrap gap-3">';
	foreach ( crm_socials() as $key => $social ) {
		$url = get_theme_mod( 'crm_social_' . $key, '#' );
		if ( '' === $url ) {
			continue;
		}
		printf(
			'<li><a class="grid size-11 place-items-center rounded-2xl border border-white/10 bg-white/5 text-white/70 transition duration-300 hover:-translate-y-1 hover:border-acid/60 hover:bg-acid hover:text-void hover:shadow-[0_8px_30px_-6px_var(--color-acid)]" href="%1$s" aria-label="%2$s" title="%2$s"%3$s><svg class="size-5" viewBox="0 0 24 24" aria-hidden="true">%4$s</svg></a></li>',
			esc_url( $url ),
			esc_attr( $social['label'] ),
			'#' === $url ? '' : ' target="_blank" rel="noopener noreferrer"',
			$social['svg'] // phpcs:ignore — статичний SVG з цього файлу.
		);
	}
	echo '</ul>';
}

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_section( 'crm_socials', [
		'title'       => 'Соцмережі',
		'description' => 'Посилання для іконок у футері. Порожнє поле — іконку буде приховано.',
		'priority'    => 120,
	] );
	foreach ( crm_socials() as $key => $social ) {
		$wp_customize->add_setting( 'crm_social_' . $key, [
			'default'           => '#',
			'sanitize_callback' => 'esc_url_raw',
		] );
		$wp_customize->add_control( 'crm_social_' . $key, [
			'label'   => $social['label'],
			'section' => 'crm_socials',
			'type'    => 'url',
		] );
	}

	$wp_customize->add_setting( 'crm_copyright', [
		'default'           => 'Усі права захищено.',
		'sanitize_callback' => 'sanitize_text_field',
	] );
	$wp_customize->add_control( 'crm_copyright', [
		'label'   => 'Текст копірайту',
		'section' => 'crm_socials',
		'type'    => 'text',
	] );
} );

/* -------------------------------------------------------------------------
 * Кабінет і профіль: доступ лише для авторизованих, вибір рівня доступу
 * ---------------------------------------------------------------------- */
add_action( 'template_redirect', function () {
	if ( ! is_page( [ 'cabinet', 'profile' ] ) ) {
		return;
	}

	if ( ! is_user_logged_in() ) {
		wp_safe_redirect( wp_login_url( home_url( add_query_arg( [] ) ) ) );
		exit;
	}

	if ( is_page( 'cabinet' ) && 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['crm_plan'] ) ) {
		check_admin_referer( 'crm_change_plan' );
		$plan = sanitize_key( wp_unslash( $_POST['crm_plan'] ) );
		if ( array_key_exists( $plan, crm_get_plans() ) ) {
			update_user_meta( get_current_user_id(), 'crm_plan', $plan );
			wp_safe_redirect( add_query_arg( 'updated', '1', crm_page_url( 'cabinet' ) ) );
			exit;
		}
	}
} );

/* -------------------------------------------------------------------------
 * Сторінка входу / реєстрації / відновлення пароля (wp-login.php) у стилі NEONMINT
 * ---------------------------------------------------------------------- */
add_action( 'login_enqueue_scripts', function () {
	$file = get_template_directory() . '/assets/css/login.css';
	wp_enqueue_style( 'crm-login', get_template_directory_uri() . '/assets/css/login.css', [ 'login' ], filemtime( $file ) );
} );

/* Логотип веде на головну сайту (а не на wordpress.org) і підписаний назвою сайту. */
add_filter( 'login_headerurl', fn() => home_url( '/' ) );
add_filter( 'login_headertext', fn() => get_bloginfo( 'name' ) );

/* Декор: плаваючі сфери, сітка і NFT-картки на фоні. */
add_action( 'login_header', function () {
	?>
	<div class="nm-bg" aria-hidden="true">
		<span class="nm-orb nm-orb--1"></span>
		<span class="nm-orb nm-orb--2"></span>
		<span class="nm-orb nm-orb--3"></span>
		<span class="nm-grid"></span>
		<span class="nm-card nm-card--1"></span>
		<span class="nm-card nm-card--2"></span>
		<span class="nm-card nm-card--3"></span>
		<span class="nm-star nm-star--1"></span>
		<span class="nm-star nm-star--2"></span>
		<span class="nm-star nm-star--3"></span>
	</div>
	<?php
} );

/* Повідомлення над формою — під кожен екран свій текст. */
add_filter( 'login_message', function ( $message ) {
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( $_REQUEST['action'] ) : 'login'; // phpcs:ignore WordPress.Security.NonceVerification
	$texts  = [
		'login'        => [ 'З поверненням!', 'Увійдіть, щоб купувати NFT і бачити свою колекцію.' ],
		'register'     => [ 'Створіть акаунт', 'Реєстрація безкоштовна — рівень Explorer одразу ваш.' ],
		'lostpassword' => [ 'Забули пароль?', 'Введіть логін або email — надішлемо посилання для відновлення.' ],
	];
	if ( ! isset( $texts[ $action ] ) ) {
		return $message;
	}
	// Стандартні підказки WordPress («Зареєструватись на цьому сайті» тощо) замінюємо своїм текстом.
	return sprintf( '<div class="nm-intro"><h1>%s</h1><p>%s</p></div>', esc_html( $texts[ $action ][0] ), esc_html( $texts[ $action ][1] ) );
} );

/* Після входу звичайного користувача ведемо в кабінет, а не в адмінку. */
add_filter( 'login_redirect', function ( $redirect_to, $requested, $user ) {
	if ( $user instanceof WP_User && ! $user->has_cap( 'edit_posts' ) && ( '' === $requested || admin_url() === $requested ) ) {
		return crm_page_url( 'cabinet' );
	}
	return $redirect_to;
}, 10, 3 );
