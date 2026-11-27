<?php get_header(); ?>

<section class="hero"><div class="wrap hero-grille">
	<div>
		<p class="sur">Web · Print · Objets</p>
		<h1>Votre marque, <em>en ligne et en main.</em></h1>
		<p class="intro">Ardéweb conçoit des sites, des identités visuelles et des objets publicitaires pour les marques qui veulent être vues, à l'écran comme dans la main.</p>
		<div class="boutons">
			<a class="btn" href="<?php echo esc_url(aw_url('devis')); ?>">Demander un devis</a>
			<a class="btn lign" href="<?php echo esc_url(aw_url('realisations')); ?>">Voir nos réalisations</a>
		</div>
	</div>
	<div class="hero-visuel">
		<?php echo aw_diagonale(); ?>
		<img class="hero-mono" src="<?php echo esc_url(get_template_directory_uri() . '/assets/ardeweb-monogramme.svg'); ?>" alt="">
	</div>
</div></section>

<section><div class="wrap">
	<p class="sur">Ce que nous faisons</p>
	<h2>Quatre savoir-faire, <em>un seul interlocuteur</em></h2>
	<div class="poles">
		<?php foreach (aw_poles() as $slug => $p) : ?>
			<a class="pole" href="<?php echo esc_url(aw_url($slug)); ?>">
				<span class="n"><?php echo $p[2]; ?></span>
				<h3><?php echo esc_html($p[0]); ?></h3>
				<p><?php echo esc_html($p[1]); ?></p>
				<p class="pole-prix"><?php echo esc_html($p[3]); ?></p>
				<span class="fleche">Découvrir <span aria-hidden="true">→</span></span>
			</a>
		<?php endforeach; ?>
	</div>
</div></section>

<section class="fond"><div class="wrap deux">
	<div><p class="sur">Notre méthode</p><h2>Simple, clair, <em>sans jargon</em></h2><p>Vous savez à chaque étape où en est votre projet, ce qu'il coûte et ce qui vient ensuite.</p></div>
	<ol class="etapes">
		<li><strong>On se rencontre</strong>Un échange pour comprendre votre activité, vos clients et vos envies.</li>
		<li><strong>On vous propose</strong>Un devis détaillé et une première direction visuelle.</li>
		<li><strong>On crée ensemble</strong>Des maquettes, vos retours, des ajustements jusqu'à ce que ce soit juste.</li>
		<li><strong>On lance et on reste là</strong>Mise en ligne, prise en main, puis accompagnement si vous le souhaitez.</li>
	</ol>
</div></section>

<section><div class="wrap">
	<div class="titre-ligne"><div><p class="sur">Réalisations</p><h2>Quelques projets récents</h2></div><a class="fleche" href="<?php echo esc_url(aw_url('realisations')); ?>">Toutes les réalisations <span aria-hidden="true">→</span></a></div>
	<?php aw_realisations(4); ?>
</div></section>

<section><div class="wrap trois">
	<div class="atout"><h3>Local</h3><p>Basés en Ardèche, nous travaillons avec les entreprises, artisans, associations et collectivités du territoire, et bien au-delà.</p></div>
	<div class="atout"><h3>Tout-en-un</h3><p>Le site, le logo, les cartes de visite et les goodies parlent enfin le même langage.</p></div>
	<div class="atout"><h3>Engagé</h3><p>Ardéweb fait partie du groupe LFS &amp; CO, qui soutient des actions solidaires en Ardèche.</p></div>
</div></section>

<?php get_footer();
