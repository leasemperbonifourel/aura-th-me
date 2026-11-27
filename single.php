<?php get_header(); while (have_posts()) : the_post(); $r = lf_rubrique(); ?>
<article class="article">
	<header class="art-tete"><div class="wrap etroit">
		<p class="meta"><?php if ($r) echo '<a class="puce-rub" href="' . esc_url(get_category_link($r)) . '">' . esc_html($r->name) . '</a>'; ?><span><?php echo esc_html(get_the_date()); ?> · <?php echo esc_html(lf_lecture()); ?></span></p>
		<h1><?php the_title(); ?></h1>
		<?php if (has_excerpt()) echo '<p class="intro">' . esc_html(get_the_excerpt()) . '</p>'; ?>
	</div></header>
	<?php if (has_post_thumbnail()) : ?><figure class="art-image wrap"><?php the_post_thumbnail('lf-une'); ?></figure><?php endif; ?>
	<div class="wrap etroit contenu"><?php the_content(); ?></div>
	<footer class="wrap etroit art-pied">
		<p class="signe"><?php echo lf_logo(); ?></p>
		<nav class="art-nav" aria-label="Articles"><?php previous_post_link('<span>%link</span>', '← %title'); next_post_link('<span>%link</span>', '%title →'); ?></nav>
	</footer>
</article>
<?php
$rel = $r ? get_posts(['category' => $r->term_id, 'post__not_in' => [get_the_ID()], 'numberposts' => 3]) : [];
if ($rel) { echo '<section class="derniers"><div class="wrap"><h2>À lire aussi</h2><div class="grille-art">'; foreach ($rel as $p) echo lf_carte($p); echo '</div></div></section>'; }
if (comments_open() || get_comments_number()) { echo '<div class="wrap etroit">'; comments_template(); echo '</div>'; }
endwhile; get_footer();
