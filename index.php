<?php get_header(); lfs_tete('Léa FOURELS &amp; CO', esc_html(get_the_archive_title() ?: get_bloginfo('name'))); ?>
<section class="band"><div class="wrap"><?php if (have_posts()) : ?><div class="grille-articles"><?php while (have_posts()) { the_post(); echo lfs_carte_article(get_post()); } ?></div><?php else : ?><p class="vide">Rien à afficher ici.</p><?php endif; ?></div></section>
<?php get_footer();
