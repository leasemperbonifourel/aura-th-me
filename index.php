<?php get_header(); ?>
<section class="page-tete petite"><div class="wrap"><p class="sur">Ardéweb</p><h1><?php echo is_404() ? 'Page introuvable' : (is_singular() ? esc_html(get_the_title()) : 'Actualités'); ?></h1></div></section>
<section><div class="wrap etroit contenu">
	<?php if (have_posts() && !is_404()) : while (have_posts()) : the_post();
		if (is_singular()) the_content(); else { ?><article><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article><?php }
	endwhile; else : ?>
		<p>Cette page n'existe pas ou a changé d'adresse.</p><div class="boutons"><a class="btn" href="<?php echo esc_url(home_url('/')); ?>">Retour à l'accueil</a></div>
	<?php endif; ?>
</div></section>
<?php get_footer();
