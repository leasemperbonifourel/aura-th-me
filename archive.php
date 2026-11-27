<?php get_header(); ?>
<section class="page-tete"><div class="wrap">
	<h1><?php echo is_category() ? esc_html(single_cat_title('', false)) : 'Le blog'; ?></h1>
	<?php if (is_category() && category_description()) echo '<div class="intro">' . wp_kses_post(category_description()) . '</div>'; elseif (!is_category()) echo '<p class="intro">Entrepreneuriat, musique, engagements et douceur du quotidien.</p>'; ?>
	<?php echo lf_rubriques_nav(); ?>
</div></section>
<section class="liste-art"><div class="wrap">
	<?php if (have_posts()) : $i = 0; ?>
		<div class="grille-art">
		<?php while (have_posts()) : the_post(); $une = ($i === 0 && !is_paged()); echo lf_carte(null, $une ? 'une' : ''); $i++; endwhile; ?>
		</div>
		<?php the_posts_pagination(['prev_text' => '←<span class="sr"> Articles plus récents</span>', 'next_text' => '<span class="sr">Articles plus anciens </span>→']); ?>
	<?php else : ?>
		<p class="vide">Aucun article ici pour le moment. Reviens vite, ou inscris-toi à la newsletter !</p>
	<?php endif; ?>
</div></section>
<?php get_footer();
