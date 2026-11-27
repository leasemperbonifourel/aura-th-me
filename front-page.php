<?php get_header(); ?>

<section class="hero"><div class="wrap hero-grille">
	<div>
		<p class="sur">Atelier de création · Ardèche</p>
		<h1>On dessine votre image <em>comme on reçoit chez nous.</em></h1>
		<p class="intro">Avec le temps qu'il faut, un café sur la table et l'envie de bien faire. Sites internet, logos, objets publicitaires : Ardéweb crée pour les artisans, les commerçants, les associations et tous ceux qui font vivre nos vallées.</p>
		<div class="boutons">
			<a class="btn" href="<?php echo esc_url(aw_url('devis')); ?>">Raconter votre projet</a>
			<a class="btn lign" href="<?php echo esc_url(aw_url('realisations')); ?>">Voir nos réalisations</a>
		</div>
	</div>
	<figure class="paysage">
		<?php echo aw_paysage(); ?>
		<img class="tampon" src="<?php echo esc_url(get_template_directory_uri() . '/assets/ardeweb-monogramme.svg'); ?>" alt="">
	</figure>
</div></section>

<section class="atelier"><div class="wrap etroit">
	<p class="citation">Chez Ardéweb, on prend le temps. On vient voir votre boutique, on goûte votre miel, on écoute votre histoire. <em>Et ensuite seulement, on dessine.</em></p>
</div></section>

<section><div class="wrap">
	<p class="sur">Ce qu'on fait pour vous</p>
	<h2>Quatre savoir-faire, <em>une seule porte à pousser</em></h2>
	<ol class="savoirs">
		<?php foreach (aw_poles() as $slug => $p) : ?>
			<li><a href="<?php echo esc_url(aw_url($slug)); ?>">
				<span class="n"><?php echo $p[2]; ?></span>
				<span class="savoir-texte"><strong><?php echo esc_html($p[0]); ?></strong><span><?php echo esc_html($p[1]); ?></span></span>
				<span class="savoir-prix"><?php echo esc_html($p[3]); ?></span>
				<span class="fl" aria-hidden="true">→</span>
			</a></li>
		<?php endforeach; ?>
	</ol>
</div></section>

<section class="fond"><div class="wrap">
	<p class="sur">Comment ça se passe</p>
	<h2>Pas de jargon, <em>pas de mauvaise surprise</em></h2>
	<ol class="chemin">
		<li><span class="n">1</span><strong>On fait connaissance</strong>Autour d'un café, au téléphone ou chez vous. Vous nous racontez votre métier, vos clients, vos envies.</li>
		<li><span class="n">2</span><strong>On vous propose</strong>Un devis clair, ligne par ligne, et une première idée de ce que ça pourrait donner.</li>
		<li><span class="n">3</span><strong>On crée, ensemble</strong>Vous voyez les maquettes, vous dites ce qui vous plaît et ce qui vous chiffonne. On ajuste jusqu'à ce que ça sonne juste.</li>
		<li><span class="n">4</span><strong>On lance, et on reste là</strong>Mise en ligne, un petit temps pour vous rendre autonome, et un numéro à appeler quand une question vous trotte dans la tête.</li>
	</ol>
</div></section>

<section><div class="wrap">
	<div class="titre-ligne"><div><p class="sur">De l'atelier</p><h2>Quelques projets <em>qui nous tiennent à cœur</em></h2></div><a class="fleche" href="<?php echo esc_url(aw_url('realisations')); ?>">Tous les projets <span aria-hidden="true">→</span></a></div>
	<?php aw_realisations(4); ?>
</div></section>

<section class="dici"><div class="wrap deux">
	<div>
		<p class="sur">D'ici</p>
		<h2>Faits ici, pour les gens d'ici <em>(et d'ailleurs)</em></h2>
	</div>
	<div>
		<p>Ardéweb est née à Saint-Jean-de-Muzols, entre le Rhône et les coteaux. On connaît les marchés du samedi matin, les saisons qui rythment le travail, et ces petites entreprises qui font tenir debout tout un village.</p>
		<p>C'est pour elles qu'on aime travailler : simplement, honnêtement, et avec le sourire. Et si vous êtes plus loin, pas de souci, le téléphone et la visio marchent aussi très bien.</p>
		<p class="petit">Ardéweb fait partie du groupe LFS &amp; CO, qui consacre une part de son énergie aux actions solidaires de l'association Live &amp; Believe.</p>
	</div>
</div></section>

<?php get_footer();
