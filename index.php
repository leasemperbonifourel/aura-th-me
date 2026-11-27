<?php get_header(); ?>
<section class="page-tete"><div class="wrap etroit"><h1><?php echo is_404() ? 'Oups, page introuvable' : (is_search() ? 'Recherche' : 'Léa Fourels'); ?></h1>
<?php if (is_404()) : ?><p class="intro">Cette page s'est envolée. Et si tu allais faire un tour sur le blog ?</p><div class="boutons"><a class="btn" href="<?php echo esc_url(lf_blog_url()); ?>">Aller au blog</a></div><?php endif; ?></div></section>
<?php if (!is_404() && have_posts()) { echo '<section class="liste-art"><div class="wrap"><div class="grille-art">'; while (have_posts()) { the_post(); echo lf_carte(); } echo '</div></div></section>'; } ?>
<?php get_footer();
