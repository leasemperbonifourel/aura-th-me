<?php get_header(); while (have_posts()) : the_post(); ?>
<section class="hero apropos"><div class="wrap hero-grille">
	<figure class="arche"><?php if (has_post_thumbnail()) the_post_thumbnail('lf-arche', ['alt' => 'Léa Fourels']); else { $a = get_page_by_path('accueil'); echo ($a && has_post_thumbnail($a)) ? get_the_post_thumbnail($a, 'lf-arche', ['alt' => 'Léa Fourels']) : '<span class="arche-vide">' . lf_logo() . '</span>'; } ?></figure>
	<div class="hero-txt"><p class="signature">À propos</p><h1>Moi, c'est Léa</h1><p class="intro">Entrepreneuse ardéchoise, graphiste et webdesigner, amoureuse de musique, de cinéma et de jolies choses.</p><?php echo lf_reseaux(); ?></div>
</div></section>
<section class="page-corps"><div class="wrap etroit contenu"><?php the_content(); ?></div></section>
<?php endwhile; get_footer();
