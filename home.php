<?php get_header();
lfs_tete('Actualités', 'La vie <em>du groupe</em>', 'Nouveautés de nos marques, actions de l\'association, recrutements et communiqués.');
$cats = get_categories(['hide_empty' => true]); ?>
<section class="band"><div class="wrap">
	<?php if ($cats) : ?><nav class="filtres" aria-label="Rubriques"><a href="<?php echo esc_url(lfs_url('actualites')); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>>Toutes</a><?php foreach ($cats as $c) echo '<a href="' . esc_url(get_category_link($c)) . '"' . (is_category($c->term_id) ? ' aria-current="page"' : '') . '>' . esc_html($c->name) . '</a>'; ?></nav><?php endif; ?>
	<?php if (have_posts()) : ?>
		<div class="grille-articles"><?php while (have_posts()) { the_post(); echo lfs_carte_article(get_post()); } ?></div>
		<div class="pagination"><?php echo paginate_links(['prev_text' => '← Plus récents', 'next_text' => 'Plus anciens →']); ?></div>
	<?php else : ?><p class="vide">Aucune actualité pour le moment.</p><?php endif; ?>
</div></section>
<?php get_footer();
