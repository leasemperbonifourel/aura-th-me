<?php get_header(); ?>

<section class="hero"><div class="wrap hero-grille">
	<div>
		<p class="sur">Atelier de création · Ardèche</p>
		<h1>Du premier croquis <em>à votre image en ligne.</em></h1>
		<p class="intro">Ardéweb, c'est un atelier de graphisme et de webdesign en Ardèche. On dessine votre logo, on conçoit votre site, on prépare vos fichiers d'impression et vos objets à votre nom, avec le soin du détail et la simplicité des gens d'ici.</p>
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
	<p class="citation">Un bon design, ça ne se remarque pas : ça se ressent. <em>Chaque couleur, chaque typographie, chaque espace est choisi pour qu'on vous comprenne au premier regard.</em></p>
</div></section>

<section><div class="wrap">
	<p class="sur">Ce qu'on fait pour vous</p>
	<h2>Le web, le graphisme et l'impression, <em>pensés ensemble</em></h2>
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
	<h2>De la première idée <em>aux fichiers finaux</em></h2>
	<ol class="chemin">
		<li><span class="n">1</span><strong>Le brief</strong>On échange sur votre activité, vos clients, vos goûts et vos contraintes : c'est la base de tout le travail graphique.</li>
		<li><span class="n">2</span><strong>Le devis et les pistes</strong>Un devis détaillé. Après validation du devis, un acompte de 30 % du montant est demandé, puis on lance les premières pistes : planches d'inspiration, croquis, palettes de couleurs.</li>
		<li><span class="n">3</span><strong>Les maquettes</strong>On affine ensemble, aller-retour après aller-retour, jusqu'à la version qui vous ressemble vraiment.</li>
		<li><span class="n">4</span><strong>La livraison</strong>Site en ligne, fichiers HD et vectoriels, bons à tirer validés : vous repartez avec tout, et on reste joignable.</li>
	</ol>
</div></section>

<section><div class="wrap">
	<div class="titre-ligne"><div><p class="sur">De l'atelier</p><h2>Quelques projets <em>de l'atelier</em></h2></div><a class="fleche" href="<?php echo esc_url(aw_url('realisations')); ?>">Tous les projets <span aria-hidden="true">→</span></a></div>
	<?php aw_realisations(4); ?>
</div></section>

<section class="dici"><div class="wrap deux">
	<div>
		<p class="sur">L'atelier</p>
		<h2>Un atelier ardéchois, <em>proche de vous</em></h2>
	</div>
	<div>
		<p>Ardéweb est installé à Saint-Jean-de-Muzols. On travaille surtout avec des entreprises, des commerces, des artisans et des associations d'Ardèche et de Drôme, et à distance avec tous les autres.</p>
		<p>Ici, on se parle simplement : on répond au téléphone, on explique chaque choix graphique, et on vous rend des fichiers que vous pourrez vraiment utiliser, sur écran comme à l'impression.</p>
		<p class="petit">Ardéweb fait partie du groupe LFS &amp; CO, qui consacre une part de son énergie aux actions solidaires de l'association Live &amp; Believe.</p>
	</div>
</div></section>

<?php get_footer();
