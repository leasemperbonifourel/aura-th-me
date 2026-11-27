<?php get_header(); ?>

<section class="hero"><div class="wrap hero-grille">
	<div>
		<p class="sur">Graphisme &amp; webdesign · Ardèche</p>
		<h1>Du premier croquis <em>à votre image en ligne.</em></h1>
		<p class="intro">Sites internet, logos et objets publicitaires, conçus avec soin dans notre atelier de Saint-Jean-de-Muzols.</p>
		<div class="boutons">
			<a class="btn" href="<?php echo esc_url(aw_url('devis')); ?>">Estimer mon projet</a>
			<a class="btn lign" href="<?php echo esc_url(aw_url('realisations')); ?>">Voir nos réalisations</a>
		</div>
	</div>
	<figure class="paysage" aria-hidden="true"><?php echo aw_paysage(); ?></figure>
</div></section>

<section class="fond"><div class="wrap">
	<h2>Ce qu'on fait pour vous</h2>
	<ol class="savoirs">
		<?php foreach (aw_poles() as $slug => $p) : ?>
			<li><a href="<?php echo esc_url(aw_url($slug)); ?>">
				<span class="n" aria-hidden="true"><?php echo $p[2]; ?></span>
				<span class="savoir-texte"><strong><?php echo esc_html($p[0]); ?></strong><span><?php echo esc_html($p[1]); ?></span></span>
				<span class="savoir-prix"><?php echo esc_html($p[3]); ?></span>
			</a></li>
		<?php endforeach; ?>
	</ol>
</div></section>

<section><div class="wrap">
	<h2>Comment ça se passe</h2>
	<ol class="chemin">
		<li><span class="n" aria-hidden="true">1</span><strong>Le brief</strong>On échange sur votre activité et vos envies.</li>
		<li><span class="n" aria-hidden="true">2</span><strong>Le devis</strong>Clair et détaillé. Acompte de 30 % à la validation.</li>
		<li><span class="n" aria-hidden="true">3</span><strong>Les maquettes</strong>On ajuste ensemble jusqu'à la bonne version.</li>
		<li><span class="n" aria-hidden="true">4</span><strong>La livraison</strong>Site en ligne, fichiers finaux, et on reste joignable.</li>
	</ol>
</div></section>

<section class="fond"><div class="wrap">
	<div class="titre-ligne"><h2>Réalisations</h2><a class="fleche" href="<?php echo esc_url(aw_url('realisations')); ?>">Tout voir <span aria-hidden="true">→</span></a></div>
	<?php aw_realisations(2); ?>
</div></section>

<?php get_footer();
