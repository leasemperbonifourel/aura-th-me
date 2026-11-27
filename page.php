<?php get_header(); while (have_posts()) : the_post(); ?>
<section class="page-tete petite"><div class="wrap"><p class="sur">Ardéweb</p><h1><?php the_title(); ?></h1></div></section>
<section><div class="wrap etroit contenu"><?php the_content(); ?></div></section>
<?php endwhile; get_footer();
