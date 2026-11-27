<?php get_header(); while (have_posts()) : the_post(); ?>
<section class="page-tete"><div class="wrap etroit"><h1><?php the_title(); ?></h1></div></section>
<section class="page-corps"><div class="wrap etroit contenu"><?php the_content(); ?></div></section>
<?php endwhile; get_footer();
