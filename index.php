<?php get_header(); ?>
<section class="page-tete petite"><div class="wrap">
	<p class="sur">Aura</p>
	<h1><?php echo is_search() ? 'Recherche' : (is_404() ? 'Page introuvable' : wp_kses_post(get_the_archive_title() ?: 'Actualités')); ?></h1>
</div></section>
<section class="page"><div class="wrap etroit contenu">
	<?php if (have_posts() && !is_404()) : while (have_posts()) : the_post(); ?>
		<article class="extrait"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article>
	<?php endwhile; the_posts_pagination(); else : ?>
		<p>Cette page n'existe pas ou a changé d'adresse.</p>
		<div class="boutons"><a class="btn" href="<?php echo esc_url(home_url('/')); ?>">Retour à l'accueil</a></div>
	<?php endif; ?>
</div></section>
<?php get_footer();
