<?php get_header(); lfs_tete('Plan du site', 'Plan du site'); ?>
<section class="band"><div class="wrap plan">
	<div><h2>Pages</h2><ul><?php wp_list_pages(['title_li' => '', 'exclude' => (int) get_option('page_on_front')]); ?></ul></div>
	<div><h2>Offres d'emploi</h2><ul><?php foreach (lfs_offres() as $o) echo '<li><a href="' . esc_url(get_permalink($o)) . '">' . esc_html(get_the_title($o)) . '</a></li>'; ?></ul></div>
	<div><h2>Actualités</h2><ul><?php foreach (get_posts(['numberposts' => 20]) as $p) echo '<li><a href="' . esc_url(get_permalink($p)) . '">' . esc_html(get_the_title($p)) . '</a></li>'; ?></ul></div>
</div></section>
<?php get_footer();
