<?php get_header();
lfs_tete('Une marque LFS &amp; CO · Beauté et parfums', 'Aura', 'Parfums d\'inspiration et concept store.', lfs_bouton('Aller sur la boutique', 'https://women-liberty.fr', 'clair', true) . lfs_bouton('Réserver une Mallette', 'https://women-liberty.fr/parfums/mallette-voyageuse/#reserver', 'ligne-clair', true), '<div class="logo-cadre"><img src="' . esc_url(lfs_img('aura-monogramme.png')) . '" alt="Logo Aura" width="120" height="92"></div>'); ?>
<section class="band"><div class="wrap duo">
	<div><p class="etiquette">Le concept</p><div class="souligne"></div><h2>Rare, choisi, authentique</h2>
	<p class="lead">Aura est une marque unique, que l'on voit peu. Chaque produit est rigoureusement sélectionné, pour sa qualité comme pour son histoire.</p>
	<p>Léa S.FOUREL, fondatrice d'Aura, vous conseille et vous accompagne dans le choix de votre parfum.</p></div>
	<ul class="filets">
		<li><strong>Dès 32 €</strong><span>Des parfums d'inspiration à prix accessibles, TTC.</span></li>
		<li><strong>Fabriqués en France et en Europe</strong><span>Aucun test sur les animaux.</span></li>
		<li><strong>Livraison offerte</strong><span>Partout, en Ardèche comme ailleurs.</span></li>
		<li><strong>Paiement sécurisé</strong><span>Carte bancaire, Wero, lien de paiement, espèces, virement, et en 3 fois sans frais avec Alma.</span></li>
	</ul>
</div></section>
<section class="band ivoire"><div class="wrap">
	<?php lfs_titre_section('Deux univers', 'Les deux univers d\'Aura'); ?>
	<div class="grille-marques">
		<a class="carte-marque" href="https://women-liberty.fr/parfums/" target="_blank" rel="noopener"><p class="etiquette">Univers 01</p><h3>Les Parfums</h3><p>249 parfums d'inspiration, la Mallette Voyageuse et le questionnaire « Trouver mon parfum ».</p><span class="lien">Entrer dans l'univers Parfums<?php echo lfs_icone('externe'); ?></span></a>
		<a class="carte-marque" href="https://women-liberty.fr/concept-store/" target="_blank" rel="noopener"><p class="etiquette">Univers 02</p><h3>Le Concept Store</h3><p>Petits créateurs, éditions limitées et produits de l'Ardèche, à commander en ligne.</p><span class="lien">Entrer dans le Concept Store<?php echo lfs_icone('externe'); ?></span></a>
	</div>
</div></section>
<section class="band"><div class="wrap duo">
	<div><p class="etiquette">La Mallette Voyageuse</p><div class="souligne"></div><h2>249 parfums à faire découvrir autour de vous</h2>
	<p class="lead">Une mallette d'échantillons prêtée de 2 jours à 2 semaines. Vos proches sentent, choisissent, commandent : nous nous occupons du reste.</p>
	<div class="actions"><?php echo lfs_bouton('Réserver en ligne', 'https://women-liberty.fr/parfums/mallette-voyageuse/#reserver', 'plein', true); ?></div></div>
	<ol class="etapes compact">
		<li><h3>Vous la réservez</h3><p>Dans le calendrier en ligne, confirmation immédiate.</p></li>
		<li><h3>Vous la faites découvrir</h3><p>Famille, collègues, amis.</p></li>
		<li><h3>Vos proches commandent</h3><p>Avec les bons de commande de la mallette.</p></li>
		<li><h3>Nous préparons tout</h3><p>Livraison offerte.</p></li>
	</ol>
</div></section>
<section class="band sombre"><div class="wrap duo">
	<div><p class="etiquette">Nos créations</p><div class="souligne"></div><h2>Sky et Dreamers</h2><p class="lead">Les deux premiers parfums signés Aura, fruits d'environ un an et demi de création. 90 ml, 47 € TTC.</p></div>
	<ul class="filets clair">
		<li><strong>Précommandes</strong><span>À partir du 25 décembre 2026 à 17 h</span></li>
		<li><strong>Sortie</strong><span>Le 7 mars 2027 à 12 h</span></li>
	</ul>
</div></section>
<section class="band sauge"><div class="wrap duo">
	<div><p class="etiquette">Financer vos projets</p><div class="souligne"></div><h2>Vos ventes de parfums financent vos projets</h2><p class="lead">Sortie, voyage scolaire, équipement : nous reversons un pourcentage des ventes à votre structure et travaillons en étroite collaboration avec vous.</p>
	<div class="actions"><?php echo lfs_bouton('Monter un projet avec nous', add_query_arg('sujet', 'financement', lfs_url('contact')) . '#formulaire'); ?></div></div>
	<ul class="filets">
		<li><strong>Établissements scolaires</strong><span>De l'école primaire à l'enseignement supérieur.</span></li>
		<li><strong>Entreprises et CSE</strong></li>
		<li><strong>Clubs sportifs</strong></li>
		<li><strong>Santé et médico-social</strong><span>Maisons de retraite, IME, DITEP, CMPP, CAMSP.</span></li>
		<li><strong>Associations caritatives</strong></li>
	</ul>
</div></section>
<?php get_footer();
