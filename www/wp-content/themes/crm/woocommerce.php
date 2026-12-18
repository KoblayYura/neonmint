<?php
/**
 * Обгортка для сторінок WooCommerce (каталог, категорії, сторінка NFT).
 * Кошик, оформлення та «Мій акаунт» — звичайні сторінки, їх виводить page.php.
 */
get_header();

if ( ! is_product() ) { // на сторінці товару назву виводить сам WooCommerce
	get_template_part( 'template-parts/page-hero', null, [
		'title'   => woocommerce_page_title( false ),
		'eyebrow' => 'Маркетплейс',
		'lead'    => is_shop() ? 'Унікальні цифрові роботи від незалежних авторів. Оплата в гривнях, токен — у твоєму гаманці.' : '',
	] );
}
?>
<section class="<?php echo is_product() ? 'pt-12' : ''; ?> pb-16">
	<div class="container-x woocommerce-shop-wrap">
		<?php woocommerce_content(); ?>
	</div>
</section>
<?php
get_footer();
