<?php get_header();
if (!is_product()) : ?>
<section class="page-tete petite"><div class="wrap">
	<p class="sur">Le Concept Store</p>
	<h1><?php echo is_shop() ? 'La boutique' : wp_kses_post(woocommerce_page_title(false)); ?></h1>
	<?php if (is_product_category() && term_description()) : ?><div class="intro"><?php echo wp_kses_post(term_description()); ?></div><?php endif; ?>
</div></section>
<?php endif; ?>
<section class="boutique"><div class="wrap">
	<?php woocommerce_content(); ?>
</div></section>
<?php get_footer();
