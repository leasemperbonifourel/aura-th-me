<?php
/* Contenu des pages prestations */
$services = [
	'creation-de-sites' => [
		'titre' => 'Un site qui vous ressemble, <em>et qui vous ramène du monde.</em>',
		'intro' => 'Votre site, c\'est votre vitrine ouverte jour et nuit. On le dessine à votre image, on le rend simple à lire sur un téléphone, et on vous laisse les clés pour le faire vivre.',
		'offres' => [
			['La page unique', 'Pour être trouvé sur internet, rassurer et donner envie de vous appeler. Idéal pour démarrer.'],
			['Le site vitrine', 'Quelques pages pour présenter votre activité, vos services, vos horaires, et un formulaire pour vous écrire.'],
			['La boutique en ligne', 'Pour vendre vos produits au-delà du marché du samedi : paiement sécurisé, commandes, livraisons.'],
			['La refonte', 'Votre site a pris quelques rides ? On lui redonne un coup de jeune, en gardant ce qui marchait bien.'],
		],
		'inclus' => ['Un design pensé pour vous, jamais un modèle tout fait', 'Un site agréable sur téléphone, tablette et ordinateur', 'Les bases pour être trouvé sur Google', 'Les mentions légales et pages obligatoires', 'Un moment ensemble pour vous apprendre à le modifier'],
	],
	'identite-visuelle' => [
		'titre' => 'Une image qu\'on reconnaît <em>du premier coup d\'œil.</em>',
		'intro' => 'Un logo, ce n\'est pas qu\'un dessin : c\'est la première chose qu\'on retient de vous. On le cherche ensemble, à partir de votre histoire, de votre métier et de votre coin de pays.',
		'offres' => [
			['Le logo', 'Trois pistes pour commencer, deux allers-retours pour peaufiner, et toutes les versions dont vous aurez besoin.'],
			['Le logo et la charte', 'Vos couleurs, vos typographies et les règles pour que tout reste cohérent, du flyer à l\'enseigne.'],
			['Le kit réseaux', 'Votre photo de profil, vos bannières et des modèles de publication, prêts à l\'emploi.'],
			['Les supports imprimés', 'Cartes de visite, flyers, affiches, roll-up : on prépare des fichiers prêts pour l\'imprimeur.'],
		],
		'inclus' => ['Plusieurs pistes pour choisir', 'Des allers-retours jusqu\'à ce que ça vous ressemble', 'Des fichiers prêts pour le web et pour l\'imprimeur', 'Votre charte remise en PDF'],
	],
	'objets-publicitaires' => [
		'titre' => 'De petites choses <em>qui voyagent loin.</em>',
		'intro' => 'Un stylo oublié sur un comptoir, un sac porté au marché, un tee-shirt d\'équipe : vos objets parlent de vous bien après votre passage. On vous aide à choisir les bons, et on s\'occupe du reste.',
		'offres' => [
			['Le textile', 'Tee-shirts, polos, tabliers, tote bags : pour votre équipe, vos clients ou vos événements.'],
			['Les goodies', 'Stylos, mugs, gourdes, clés USB : les objets du quotidien qui gardent votre nom en tête.'],
			['Les cadeaux d\'affaires', 'De jolies attentions pour dire merci à vos clients et à vos partenaires.'],
			['Les événements', 'Kakémonos, stands, signalétique : pour être bien visible sur les salons, les marchés et les fêtes de village.'],
		],
		'inclus' => ['Des conseils pour choisir les bons objets', 'La préparation de votre logo pour le marquage', 'Un bon à tirer à valider avant la fabrication', 'Le suivi de la commande jusqu\'à chez vous'],
	],
	'accompagnement' => [
		'titre' => 'Après la mise en ligne, <em>on reste dans les parages.</em>',
		'intro' => 'Un site, ça vit et ça demande un peu d\'attention, comme un jardin. On s\'occupe de la technique, vous vous occupez de votre métier.',
		'offres' => [
			['L\'hébergement et le nom de domaine', 'Votre adresse internet, votre site et vos e-mails au chaud, avec le cadenas de sécurité.'],
			['La maintenance', 'Les mises à jour, les sauvegardes et la surveillance, pour dormir sur vos deux oreilles.'],
			['Le référencement', 'Votre fiche Google et des textes bien pensés, pour que les gens du coin vous trouvent.'],
			['Les réseaux sociaux', 'Un coup de main pour créer vos comptes, préparer vos visuels et tenir le rythme.'],
		],
		'inclus' => ['Une personne qui connaît votre site et votre histoire', 'Une réponse rapide, par téléphone ou par e-mail', 'Une formule adaptée à ce dont vous avez vraiment besoin'],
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
	<div><p class="sur">Toujours compris</p><h2>Ce qu'on fait <em>à chaque fois</em></h2><p>Et toujours un devis détaillé, gratuit et sans engagement, avant de commencer.</p><div class="boutons"><a class="btn" href="<?php echo esc_url(aw_url('tarifs')); ?>">Voir les tarifs</a></div></div>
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
