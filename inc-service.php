<?php
/* Contenu des pages prestations */
$services = [
	'creation-de-sites' => [
		'titre' => 'Des sites dessinés sur mesure, <em>pensés pour vos visiteurs.</em>',
		'intro' => 'On part d\'une page blanche, jamais d\'un modèle : arborescence, maquettes, choix typographiques, puis intégration et mise en ligne. Un site clair, rapide, agréable sur téléphone, et facile à modifier.',
		'offres' => [
			['La page unique', 'Une seule page bien construite pour présenter votre activité et donner envie de vous contacter.'],
			['Le site vitrine', 'Jusqu\'à 5 pages, une maquette à vos couleurs, un formulaire de contact et les bases du référencement.'],
			['La boutique en ligne', 'Fiches produits soignées, paiement sécurisé et gestion des commandes, sur Shopify ou WooCommerce.'],
			['La refonte', 'Un nouveau design pour un site existant : on reprend vos contenus et on modernise l\'ensemble.'],
		],
		'inclus' => ['Des maquettes à valider avant l\'intégration', 'Un design adapté au mobile, à la tablette et à l\'ordinateur', 'Les bases du référencement naturel', 'Les mentions légales et pages RGPD', 'Une prise en main expliquée à la livraison'],
	],
	'identite-visuelle' => [
		'titre' => 'Une identité visuelle <em>cohérente, du logo à l\'enseigne.</em>',
		'intro' => 'Votre logo, vos couleurs et vos typographies forment un tout. On les construit à partir de votre activité et de votre positionnement, puis on les décline sur tous vos supports.',
		'offres' => [
			['Le logo', 'Trois pistes créatives, deux allers-retours, et des fichiers HD et vectoriels dans toutes les versions utiles.'],
			['Le logo et la charte', 'Logo, palette, typographies et règles d\'usage réunis dans une charte graphique en PDF.'],
			['Le kit réseaux', 'Photo de profil, bannières et six modèles de publication aux couleurs de votre marque.'],
			['Les supports imprimés', 'Cartes de visite, flyers, affiches, roll-up : des fichiers prêts pour l\'imprimeur, aux bons formats.'],
		],
		'inclus' => ['Plusieurs pistes créatives au départ', 'Des allers-retours jusqu\'à validation', 'Fichiers HD et vectoriels, pour le web et l\'impression', 'Les règles d\'usage pour rester cohérent'],
	],
	'objets-publicitaires' => [
		'titre' => 'Votre logo bien imprimé, <em>sur le bon support.</em>',
		'intro' => 'Un marquage réussi, ça se prépare : fichier vectoriel propre, couleurs adaptées à la technique (impression, gravure, broderie), bon à tirer validé avant la fabrication.',
		'offres' => [
			['Le textile', 'Tee-shirts, polos, tote bags : impression ou broderie, côté cœur ou dos.'],
			['Les goodies', 'Stylos, mugs, gourdes, clés USB : impression couleur ou gravure laser.'],
			['Les cadeaux d\'affaires', 'Des objets plus haut de gamme pour vos clients et vos partenaires.'],
			['L\'événementiel', 'Kakémonos, stands et signalétique pour vos salons et vos événements.'],
		],
		'inclus' => ['Des conseils sur les objets et les techniques de marquage', 'La préparation de votre logo pour la fabrication', 'Un bon à tirer à valider avant production', 'Le suivi de commande jusqu\'à la livraison'],
	],
	'accompagnement' => [
		'titre' => 'Un site suivi, <em>à jour et en sécurité.</em>',
		'intro' => 'Après la mise en ligne, on s\'occupe de l\'hébergement, des mises à jour et des sauvegardes, et on reste disponibles pour les retouches de contenu ou de graphisme.',
		'offres' => [
			['Hébergement et nom de domaine', 'Votre site, votre adresse et vos e-mails hébergés, avec certificat de sécurité.'],
			['Maintenance', 'Mises à jour de sécurité, sauvegardes régulières et surveillance du site.'],
			['Référencement', 'Fiche Google, optimisation des textes et suivi des visites.'],
			['Réseaux sociaux', 'Création des comptes, visuels et modèles de publication.'],
		],
		'inclus' => ['Un interlocuteur qui connaît votre site', 'Une réponse rapide par téléphone ou par e-mail', 'Une formule mensuelle claire, Essentiel ou Sérénité'],
	],
];
$slug = get_post_field('post_name', get_queried_object_id());
$s = $services[$slug];
$poles = aw_poles();
get_header(); ?>

<section class="page-tete"><div class="wrap">
	<p class="sur"><?php echo $poles[$slug][2]; ?> · <?php echo esc_html($poles[$slug][0]); ?></p>
	<h1><?php echo $s['titre']; ?></h1>
	<p class="intro"><?php echo esc_html($s['intro']); ?></p>
	<p class="prix-tete"><?php echo esc_html($poles[$slug][3]); ?></p>
	<div class="boutons"><a class="btn" href="<?php echo esc_url(aw_url('devis')); ?>">Raconter votre projet</a><a class="btn lign" href="<?php echo esc_url(aw_url('tarifs')); ?>">Voir tous les tarifs</a></div>
</div></section>

<section><div class="wrap">
	<p class="sur">Ce qu'on vous propose</p><h2>À chacun <em>sa juste mesure</em></h2>
	<div class="offres">
		<?php foreach ($s['offres'] as $o) : ?><div class="carte"><h3><?php echo esc_html($o[0]); ?></h3><p><?php echo esc_html($o[1]); ?></p></div><?php endforeach; ?>
	</div>
</div></section>

<section class="fond"><div class="wrap deux">
	<div><p class="sur">Toujours compris</p><h2>Ce qu'on fait <em>à chaque fois</em></h2><p>Et toujours un devis détaillé, gratuit et sans engagement, avant de commencer.</p><p class="acompte">Après validation du devis, un acompte de 30 % du montant est demandé.</p><div class="boutons"><a class="btn" href="<?php echo esc_url(aw_url('tarifs')); ?>">Voir les tarifs</a></div></div>
	<ul class="liste"><?php foreach ($s['inclus'] as $i) echo '<li>' . esc_html($i) . '</li>'; ?></ul>
</div></section>

<section><div class="wrap">
	<p class="sur">Et aussi</p><h2>Ce qu'on fait <em>d'autre</em></h2>
	<div class="poles petits">
		<?php foreach ($poles as $k => $p) : if ($k === $slug) continue; ?>
			<a class="pole" href="<?php echo esc_url(aw_url($k)); ?>"><span class="n"><?php echo $p[2]; ?></span><h3><?php echo esc_html($p[0]); ?></h3><span class="fleche">Découvrir <span aria-hidden="true">→</span></span></a>
		<?php endforeach; ?>
	</div>
</div></section>

<?php get_footer();
