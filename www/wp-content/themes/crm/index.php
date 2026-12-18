<?php
/**
 * Запасний шаблон: список записів (блог, архіви).
 */
get_header();

get_template_part( 'template-parts/page-hero', null, [
	'title'   => is_home() ? 'Блог' : wp_strip_all_tags( get_the_archive_title() ),
	'eyebrow' => 'Новини',
] );
?>
<section class="pb-16">
	<div class="container-x mx-auto max-w-3xl">
		<?php if ( have_posts() ) : ?>
			<div class="space-y-6">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'glass rounded-3xl p-8' ); ?> data-reveal>
						<p class="font-mono text-xs text-ion"><?php echo esc_html( get_the_date() ); ?></p>
						<h2 class="mt-2 text-2xl font-bold"><a class="hover:text-acid" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="prose-nft mt-4 !text-base"><?php is_singular() ? the_content() : the_excerpt(); ?></div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="mt-10"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p class="glass rounded-3xl p-10 text-center text-white/60">Тут поки нічого немає.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
