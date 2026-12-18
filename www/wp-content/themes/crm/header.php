<!doctype html>
<html <?php language_attributes(); ?> class="bg-void">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#07040f">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'min-h-screen overflow-x-clip' ); ?>>
<?php wp_body_open(); ?>
<a class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[200] focus:rounded-lg focus:bg-acid focus:px-4 focus:py-2 focus:text-void" href="#main">Перейти до вмісту</a>

<!-- Фонові «сфери», що повільно плавають за всім сайтом -->
<div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
	<div class="animate-blob absolute -top-40 -left-32 size-[34rem] bg-ultra/25 blur-[110px]"></div>
	<div class="animate-blob absolute top-1/3 -right-40 size-[30rem] bg-plasma/20 blur-[120px] [animation-delay:-5s]"></div>
	<div class="animate-blob absolute -bottom-40 left-1/4 size-[28rem] bg-ion/15 blur-[120px] [animation-delay:-10s]"></div>
</div>

<header class="site-header sticky top-0 z-50 border-b border-transparent transition-all duration-300 [.admin-bar_&]:top-8 max-md:[.admin-bar_&]:top-0 [&.is-scrolled]:border-white/10 [&.is-scrolled]:bg-void/70 [&.is-scrolled]:backdrop-blur-xl">
	<div class="container-x flex h-20 items-center justify-between gap-6">
		<a class="group flex items-center gap-3" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="relative grid size-10 place-items-center overflow-hidden rounded-xl bg-gradient-to-br from-acid via-ion to-ultra font-display text-lg font-black text-void transition duration-500 group-hover:rotate-12 group-hover:scale-110">
				N
				<span class="absolute inset-0 bg-[linear-gradient(120deg,transparent_30%,rgba(255,255,255,.7)_50%,transparent_70%)] bg-[length:250%_100%] bg-[position:150%_0] transition-[background-position] duration-700 group-hover:bg-[position:-50%_0]"></span>
			</span>
			<span class="font-display text-xl font-extrabold tracking-tight text-white"><?php bloginfo( 'name' ); ?></span>
		</a>

		<button class="nav-toggle grid size-11 place-items-center rounded-xl border border-white/10 bg-white/5 text-white lg:hidden" type="button" aria-expanded="false" aria-controls="site-nav">
			<svg class="nav-toggle__open size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
			<svg class="nav-toggle__close hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
			<span class="sr-only">Меню</span>
		</button>

		<nav id="site-nav" class="site-nav absolute inset-x-0 top-full hidden flex-col gap-4 border-b border-white/10 bg-void/95 p-5 backdrop-blur-xl lg:static lg:flex lg:flex-row lg:items-center lg:gap-3 lg:border-0 lg:bg-transparent lg:p-0 lg:backdrop-blur-none [&.is-open]:flex" aria-label="Головне меню">
			<?php
			wp_nav_menu( [
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-menu',
				'depth'          => 1,
				'fallback_cb'    => 'crm_menu_fallback',
			] );
			echo crm_cart_link_html(); // phpcs:ignore — HTML екрановано всередині функції.
			crm_user_block();
			?>
		</nav>
	</div>
</header>

<main id="main" class="site-main">
