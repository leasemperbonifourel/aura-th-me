<?php get_header(); while (have_posts()) : the_post(); lfs_tete('Léa FOURELS &amp; CO', esc_html(get_the_title())); ?>
<section class="band"><div class="wrap etroit contenu"><?php the_content(); ?></div></section>
<?php endwhile; get_footer();
