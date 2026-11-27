<?php
/* Contenu des pages prestations */
$services = [
	'creation-de-sites' => [
		'titre' => 'Des sites qui vous ressemblent <em>et qui travaillent pour vous.</em>',
		'intro' => 'Site vitrine, boutique en ligne ou refonte : un site clair, rapide, lisible sur téléphone, et que vous pouvez faire vivre vous-même.',
		'offres' => [
			['Site vitrine', 'Présenter votre activité, vos services et vos coordonnées, avec un formulaire de contact et une mise en page soignée.'],
			['Boutique en ligne', 'Vendre en ligne avec paiement sécurisé, gestion des stocks, espace client et livraison.'],
			['Refonte', 'Moderniser un site existant : nouveau design, contenus revus, meilleure lisibilité sur mobile.'],
			['Site sur mesure', 'Réservation, espace membre, outil interne : des fonctions pensées pour votre façon de travailler.'],
		],
		'inclus' => ['Design adapté à votre image', 'Lisible sur téléphone, tablette et ordinateur', 'Pages faciles à modifier vous-même', 'Bases du référencement naturel', 'Mentions légales et pages obligatoires', 'Prise en main à la livraison'],
	],
	'identite-visuelle' => [
		'titre' => 'Une image claire, <em>reconnaissable au premier regard.</em>',
		'intro' => 'Logo, couleurs, typographies et supports : on construit une identité cohérente que vous retrouverez partout, du site à la vitrine.',
		'offres' => [
			['Logo', 'Un logo qui raconte votre activité, décliné en plusieurs versions (couleur, monochrome, petit format).'],
			['Charte graphique', 'Les règles de votre image : couleurs, typographies, usages du logo, exemples d\'application.'],
			['Supports imprimés', 'Cartes de visite, flyers, affiches, roll-up, catalogues, prêts à imprimer en haute résolution.'],
			['Réseaux sociaux', 'Visuels de profil, bannières et modèles de publications à vos couleurs.'],
		],
		'inclus' => ['Plusieurs pistes créatives au départ', 'Allers-retours jusqu\'à validation', 'Fichiers prêts pour le web et l\'imprimeur', 'Charte remise en PDF'],
	],
	'objets-publicitaires' => [
		'titre' => 'Des objets à vos couleurs <em>qui font parler de vous.</em>',
		'intro' => 'Textile, goodies, cadeaux d\'affaires et supports d\'événement : on vous conseille, on prépare les visuels et on suit la fabrication.',
		'offres' => [
			['Textile personnalisé', 'Tee-shirts, sweats, tabliers, tote bags : pour vos équipes, vos clients ou vos événements.'],
			['Goodies', 'Stylos, carnets, mugs, gourdes, porte-clés : les objets du quotidien qui gardent votre nom en tête.'],
			['Cadeaux d\'affaires', 'Coffrets et objets plus haut de gamme pour remercier clients et partenaires.'],
			['Événementiel', 'Kakémonos, stands, signalétique et supports pour salons, marchés et inaugurations.'],
		],
		'inclus' => ['Conseil sur le choix des objets', 'Préparation des fichiers de marquage', 'Bon à tirer avant fabrication', 'Suivi de commande jusqu\'à la livraison'],
	],
	'accompagnement' => [
		'titre' => 'Après la mise en ligne, <em>on reste à vos côtés.</em>',
		'intro' => 'Un site vit, évolue et doit rester sûr. Nous nous occupons de la technique pour que vous puissiez vous concentrer sur votre activité.',
		'offres' => [
			['Hébergement & nom de domaine', 'Mise en place et gestion de l\'hébergement, du domaine, du certificat de sécurité et des adresses e-mail.'],
			['Maintenance', 'Mises à jour, sauvegardes, surveillance et petites modifications de contenu.'],
			['Référencement', 'Fiche Google, textes optimisés et suivi pour être trouvé par vos clients près de chez vous.'],
			['Réseaux sociaux', 'Création ou reprise de vos comptes, calendrier de publications et visuels.'],
		],
		'inclus' => ['Une interlocutrice ou un interlocuteur unique', 'Des réponses rapides par téléphone ou par e-mail', 'Des formules adaptées à vos besoins'],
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
	<div class="boutons"><a class="btn" href="<?php echo esc_url(aw_url('devis')); ?>">Demander un devis</a><a class="btn lign" href="<?php echo esc_url(aw_url('tarifs')); ?>">Voir tous les tarifs</a></div>
</div></section>

<section><div class="wrap">
	<p class="sur">Nos offres</p><h2>Ce que nous proposons</h2>
	<div class="offres">
		<?php foreach ($s['offres'] as $o) : ?><div class="carte"><h3><?php echo esc_html($o[0]); ?></h3><p><?php echo esc_html($o[1]); ?></p></div><?php endforeach; ?>
	</div>
</div></section>

<section class="fond"><div class="wrap deux">
	<div><p class="sur">Toujours compris</p><h2>Ce qui est inclus</h2><p>Chaque projet fait l'objet d'un devis détaillé, gratuit et sans engagement.</p><div class="boutons"><a class="btn" href="<?php echo esc_url(aw_url('tarifs')); ?>">Voir les formules</a></div></div>
	<ul class="liste"><?php foreach ($s['inclus'] as $i) echo '<li>' . esc_html($i) . '</li>'; ?></ul>
</div></section>

<section><div class="wrap">
	<p class="sur">Les autres savoir-faire</p><h2>Pour aller plus loin</h2>
	<div class="poles petits">
		<?php foreach ($poles as $k => $p) : if ($k === $slug) continue; ?>
			<a class="pole" href="<?php echo esc_url(aw_url($k)); ?>"><span class="n"><?php echo $p[2]; ?></span><h3><?php echo esc_html($p[0]); ?></h3><span class="fleche">Découvrir <span aria-hidden="true">→</span></span></a>
		<?php endforeach; ?>
	</div>
</div></section>

<?php get_footer();
