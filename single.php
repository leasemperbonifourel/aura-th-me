<?php get_header(); the_post(); $cat = get_the_category(); ?>
<article>
	<section class="page-tete article-tete"><div class="wrap etroit">
		<p class="etiquette"><?php echo $cat ? esc_html($cat[0]->name) : 'Actualités'; ?> · <?php echo esc_html(get_the_date()); ?></p>
		<h1><?php the_title(); ?></h1>
	</div></section>
	<?php if (has_post_thumbnail()) : ?><div class="wrap etroit article-visuel"><?php the_post_thumbnail('large'); ?></div><?php endif; ?>
	<section class="band"><div class="wrap etroit contenu"><?php the_content(); ?>
		<div class="partage"><span>Partager :</span><a href="<?php echo esc_url('https://wa.me/?text=' . rawurlencode(get_the_title() . ' ' . get_permalink())); ?>" target="_blank" rel="noopener"><?php echo lfs_icone('wa'); ?>WhatsApp</a><a href="<?php echo esc_url('https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode(get_permalink())); ?>" target="_blank" rel="noopener">LinkedIn</a><a href="<?php echo esc_url('https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode(get_permalink())); ?>" target="_blank" rel="noopener">Facebook</a><a href="mailto:?subject=<?php echo rawurlencode(get_the_title()); ?>&amp;body=<?php echo rawurlencode(get_permalink()); ?>">E-mail</a></div>
	</div></section>
</article>
<?php $autres = get_posts(['numberposts' => 3, 'post__not_in' => [get_the_ID()]]); if ($autres) : ?>
<section class="band ivoire"><div class="wrap"><?php lfs_titre_section('À lire aussi', 'Autres actualités'); ?><div class="grille-articles"><?php foreach ($autres as $p) echo lfs_carte_article($p); ?></div></div></section>
<?php endif; get_footer();
