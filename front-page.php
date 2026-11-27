<?php get_header();
$accueil = get_queried_object(); ?>
<section class="hero"><div class="wrap hero-grille">
	<div class="hero-txt">
		<h1>Bienvenue</h1>
		<p class="signature">Prends un café ou une tisane ☕️</p>
		<p class="intro">Ici, je partage mon parcours d'entrepreneuse, mes coups de cœur musique et culture, mes engagements et mes petits moments de douceur.</p>
		<div class="boutons"><a class="btn bleu" href="<?php echo esc_url(lf_url('a-propos')); ?>">Me découvrir</a><a class="btn lign" href="<?php echo esc_url(lf_blog_url()); ?>">Lire le blog</a></div>
	</div>
	<figure class="arche">
		<?php if ($accueil && has_post_thumbnail($accueil)) echo get_the_post_thumbnail($accueil, 'lf-arche', ['alt' => 'Léa Fourels']); else echo '<span class="arche-vide">' . lf_logo() . '</span>'; ?>
	</figure>
</div></section>

<section class="derniers"><div class="wrap">
	<div class="titre-ligne"><h2>Derniers articles</h2><a class="fleche" href="<?php echo esc_url(lf_blog_url()); ?>">Tout le blog <span aria-hidden="true">→</span></a></div>
	<?php $q = new WP_Query(['posts_per_page' => 3, 'ignore_sticky_posts' => true]);
	if ($q->have_posts()) { echo '<div class="grille-art">'; while ($q->have_posts()) { $q->the_post(); echo lf_carte(); } echo '</div>'; wp_reset_postdata(); }
	else echo '<p class="vide">Les premiers articles arrivent très bientôt. Inscris-toi à la newsletter pour ne rien manquer !</p>'; ?>
</div></section>

<section class="rubriques-bloc"><div class="wrap">
	<h2>Explorer par rubrique</h2>
	<div class="tuiles-rub">
		<?php $icos = ['Entrepreneuriat' => '✦', 'Musique & culture' => '♪', 'Engagements' => '♡', 'Lifestyle & cocon' => '☾'];
		foreach (get_categories(['hide_empty' => false]) as $c) if (isset($icos[$c->name])) echo '<a class="tuile-rub" href="' . esc_url(get_category_link($c)) . '"><span aria-hidden="true">' . $icos[$c->name] . '</span>' . esc_html($c->name) . '</a>'; ?>
	</div>
</div></section>
<?php get_footer();
