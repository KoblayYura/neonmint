<?php
/**
 * Звичайна сторінка («Про нас», кошик, оформлення, «Мій акаунт»).
 */
get_header();

while ( have_posts() ) :
	the_post();

	// Кошик, оформлення і «Мій акаунт» потребують ширини (дві колонки), решта — вузька колонка тексту.
	$is_wc_page = function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() );

	get_template_part( 'template-parts/page-hero', null, [
		'lead' => has_excerpt() ? get_the_excerpt() : '',
	] );
	?>
	<section class="pb-16">
		<div class="container-x">
			<div class="<?php echo $is_wc_page ? 'woocommerce-shop-wrap glass rounded-[2rem] p-5 sm:p-8' : 'prose-nft mx-auto max-w-3xl'; ?>">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
