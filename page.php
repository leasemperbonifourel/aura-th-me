<?php get_header();
$wc = function_exists('is_cart') && (is_cart() || is_checkout() || is_account_page());
while (have_posts()) : the_post(); ?>
<section class="page-tete petite"><div class="wrap">
	<p class="sur"><?php echo $wc ? 'Le Concept Store' : 'Aura'; ?></p>
	<h1><?php the_title(); ?></h1>
</div></section>
<section class="page<?php echo $wc ? ' page-wc' : ''; ?>"><div class="wrap<?php echo $wc ? '' : ' etroit'; ?> contenu">
	<?php the_content(); ?>
</div></section>
<?php endwhile;
get_footer();
