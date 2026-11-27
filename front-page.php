<?php get_header();
$accueil = get_queried_object(); ?>

<section class="hero accueil-hero"><div class="wrap hero-grille">
	<div class="hero-txt">
		<h1>Bienvenue</h1>
		<p class="signature">Prends un café ou une tisane ☕️</p>
		<p class="intro">Installe-toi confortablement. Ici, c'est mon petit cocon : un endroit doux où je partage ce qui me fait vibrer, ce que je construis et ce qui me tient à cœur.</p>
		<div class="boutons"><a class="btn bleu" href="<?php echo esc_url(lf_url('a-propos')); ?>">Me découvrir</a></div>
	</div>
	<figure class="arche">
		<?php echo ($accueil && has_post_thumbnail($accueil)) ? get_the_post_thumbnail($accueil, 'lf-arche', ['alt' => 'Léa Fourels']) : lf_photo('lea-accueil.jpg', 'Léa Fourels'); ?>
	</figure>
</div></section>

<section class="mot"><div class="wrap mot-grille">
	<figure class="polaroid"><?php echo lf_photo('polaroid.jpg', 'Léa, un moment de tendresse'); ?></figure>
	<div>
	<?php echo lf_illu('tasse', 'illu illu-centre'); ?>
	<p class="sur">Un petit mot</p>
	<div class="lettre">
		<p>Je m'appelle Léa, j'ai grandi en Ardèche, entre la musique, le cinéma et les livres.</p>
		<p>Aujourd'hui, je suis graphiste, webdesigner et entrepreneuse. J'ai créé ce site pour garder une trace de mon chemin, partager mes coups de cœur et, peut-être, t'inspirer un peu.</p>
		<p>Prends ton temps, fais comme chez toi.</p>
	</div>
	<p class="signe"><?php echo lf_logo(); ?></p>
	</div>
</div></section>

<section class="univers"><div class="wrap">
	<h2>Mon petit monde</h2>
	<div class="univers-grille">
		<?php
		$u = [
			'Entrepreneuriat' => ['entreprendre', 'Entreprendre', 'Mon aventure de cheffe d\'entreprise, mes marques et les coulisses.'],
			'Musique & culture' => ['musique', 'Musique & culture', 'Les chansons, les films et les livres qui m\'accompagnent.'],
			'Engagements' => ['engagements', 'Engagements', 'Les associations et les causes qui me tiennent à cœur.'],
			'Lifestyle & cocon' => ['cocon', 'Douceur du quotidien', 'Les petits rituels et les moments qui font du bien.'],
		];
		foreach ($u as $cat => $d) { $c = get_term_by('name', $cat, 'category'); $lien = $c ? get_category_link($c) : lf_blog_url(); ?>
			<a class="carte-univers" href="<?php echo esc_url($lien); ?>"><?php echo lf_illu($d[0], 'ico-illu'); ?><h3><?php echo esc_html($d[1]); ?></h3><p><?php echo esc_html($d[2]); ?></p></a>
		<?php } ?>
	</div>
</div></section>

<section class="parcours-accueil"><div class="wrap">
	<h2>Mon parcours</h2>
	<?php echo lf_parcours(4); ?>
	<div class="boutons centre"><a class="btn lign" href="<?php echo esc_url(lf_url('a-propos')); ?>#parcours">Voir tout mon parcours</a></div>
</div></section>

<section class="citation-bande"><div class="wrap etroit">
	<blockquote>« Si tu en as marre du salariat, tu prends tes affaires et tu te lances à ton compte, tu n'as rien à perdre. »</blockquote>
	<p class="petit">La promesse qui a tout changé</p>
</div></section>

<section class="marques"><div class="wrap">
	<h2>Ce que je construis</h2>
	<div class="marques-grille">
		<a class="carte-marque" href="https://ardeweb.fr" target="_blank" rel="noopener"><span class="sur">Graphisme &amp; web</span><h3>Ardéweb</h3><p>Mon atelier de création : sites internet, identités visuelles et objets publicitaires.</p><span class="fleche">Découvrir ↗</span></a>
		<a class="carte-marque" href="https://women-liberty.fr" target="_blank" rel="noopener"><span class="sur">Parfums &amp; concept store</span><h3>Aura</h3><p>Des parfums d'inspiration à prix doux et une sélection de jolies pièces choisies avec soin.</p><span class="fleche">Découvrir ↗</span></a>
	</div>
</div></section>

<?php get_footer();
