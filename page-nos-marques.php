<?php get_header();
lfs_tete('Nos marques', 'Deux marques, <em>un même lien</em>', 'Création web et beauté : deux métiers différents, une même façon de travailler.'); ?>
<section class="band"><div class="wrap">
	<div class="marque-ligne">
		<div class="marque-ligne-logo"><img src="<?php echo esc_url(lfs_img('ardeweb.png')); ?>" alt="Logo Ardéweb" width="160" height="92"></div>
		<div><p class="etiquette">Création web · Objets publicitaires</p><h2>Ardéweb</h2><p class="lead">L'atelier de graphisme et de webdesign du groupe : sites internet, identité visuelle, supports imprimés et objets publicitaires.</p>
		<div class="actions"><?php echo lfs_bouton('Découvrir Ardéweb', lfs_url('nos-marques/ardeweb')) . lfs_bouton('ardeweb.fr', 'https://ardeweb.fr', 'ligne', true); ?></div></div>
	</div>
	<div class="marque-ligne">
		<div class="marque-ligne-logo"><img src="<?php echo esc_url(lfs_img('aura-monogramme.png')); ?>" alt="Logo Aura" width="120" height="92"></div>
		<div><p class="etiquette">Beauté · Parfums</p><h2>Aura</h2><p class="lead">Des parfums d'inspiration à prix justes, la Mallette Voyageuse, nos propres créations et un concept store de pièces fabriquées en France et en Europe.</p>
		<div class="actions"><?php echo lfs_bouton('Découvrir Aura', lfs_url('nos-marques/aura')) . lfs_bouton('women-liberty.fr', 'https://women-liberty.fr', 'ligne', true); ?></div></div>
	</div>
	<div class="marque-ligne">
		<div class="marque-ligne-logo texte-logo"><span>Live<br>&amp; Believe</span></div>
		<div><p class="etiquette">L'association du groupe</p><h2>Association Live &amp; Believe</h2><p class="lead">Un toit, un repas, un nouveau départ : l'association vient en aide aux personnes et aux familles en grande difficulté.</p>
		<div class="actions"><?php echo lfs_bouton('Découvrir l\'association', lfs_url('association-live-believe')); ?></div></div>
	</div>
</div></section>
<?php get_footer();
