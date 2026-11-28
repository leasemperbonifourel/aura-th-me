<?php get_header();
$devis = function ($besoin) { return esc_url(add_query_arg('besoin', rawurlencode($besoin), aw_url('devis'))) . '#formulaire'; };
$sites = [
	['Page unique', '690 € TTC', 'Livrée en 1 à 2 semaines', ['Une page de présentation', 'Adaptée au mobile', 'Formulaire de contact', 'Mise en ligne incluse'], false, 'Site vitrine'],
	['Site vitrine', '1 490 € TTC', 'Jusqu\'à 5 pages', ['Design à vos couleurs', 'Référencement de base', 'Mentions légales et RGPD', 'Prise en main expliquée'], true, 'Site vitrine'],
	['Site pro', '2 790 € TTC', 'Jusqu\'à 10 pages', ['Tout le site vitrine', 'Blog ou actualités', 'Référencement approfondi', 'Statistiques de visites'], false, 'Site vitrine'],
];
$sites_plus = [
	['Boutique en ligne', 'Shopify ou WooCommerce, jusqu\'à 50 produits', 'à partir de 3 990 € TTC'],
	['Refonte d\'un site existant', 'Nouveau design, contenus repris', 'à partir de 990 € TTC'],
	['Page supplémentaire', '', '150 € TTC'],
	['Rédaction des textes', 'Par page', '90 € TTC'],
];
$identite = [
	['Logo', '590 € TTC', '3 pistes, 2 allers-retours, fichiers HD et vectoriels', false],
	['Logo + charte', '1 490 € TTC', 'Logo, couleurs, typographies, règles d\'usage', true],
	['Kit réseaux', '290 € TTC', 'Bannières, photo de profil, 6 modèles de publication', false],
];
$suivi = [
	['Essentiel', '49 € TTC', '/ mois', ['Hébergement et nom de domaine', 'Mises à jour de sécurité', 'Sauvegardes chaque semaine'], false],
	['Sérénité', '129 € TTC', '/ mois', ['Tout l\'Essentiel, sauvegardes quotidiennes', '1 h de modifications par mois', 'Rapport de visites mensuel'], true],
];
$objets = [
	['Stylo plastique', 'Impression 1 couleur', '250 ex.', '0,60 € TTC'],
	['Stylo métal', 'Gravure laser', '100 ex.', '2,40 € TTC'],
	['Tote bag coton', 'Impression 1 couleur', '100 ex.', '3,50 € TTC'],
	['Mug céramique', 'Impression couleur', '50 ex.', '4,90 € TTC'],
	['Clé USB 8 Go', 'Gravure laser', '50 ex.', '5,90 € TTC'],
	['T-shirt coton', 'Impression cœur ou dos', '25 ex.', '8,90 € TTC'],
	['Gourde inox', 'Gravure laser', '50 ex.', '9,90 € TTC'],
	['Polo', 'Broderie cœur', '20 ex.', '17,90 € TTC'],
]; ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">Tarifs 2026</p>
	<h1>Nos tarifs, <em>cartes sur table.</em></h1>
	<p class="intro">Pas de mauvaise surprise : voici nos prix de départ. Chaque projet commence ensuite par un devis gratuit, fait sur mesure pour vous.</p>
	<div class="sommaire"><a href="#sites">Sites internet</a><a href="#identite">Identité visuelle</a><a href="#suivi">Suivi &amp; maintenance</a><a href="#objets">Objets publicitaires</a><a href="#conditions">Conditions</a></div>
</div></section>

<section id="sites"><div class="wrap">
	<p class="sur">Création web</p><h2>Sites internet</h2>
	<div class="formules">
		<?php foreach ($sites as $f) : ?>
			<div class="formule<?php echo $f[4] ? ' phare' : ''; ?>">
				<?php if ($f[4]) echo '<span class="etiquette">Le plus demandé</span>'; ?>
				<h3><?php echo esc_html($f[0]); ?></h3>
				<p class="prix"><small class="apd">À partir de</small><?php echo esc_html($f[1]); ?></p>
				<p class="sous"><?php echo esc_html($f[2]); ?></p>
				<ul class="liste"><?php foreach ($f[3] as $l) echo '<li>' . esc_html($l) . '</li>'; ?></ul>
				<a class="btn<?php echo $f[4] ? '' : ' lign'; ?>" href="<?php echo $devis($f[5]); ?>">Demander un devis</a>
			</div>
		<?php endforeach; ?>
	</div>
	<div class="grille-prix">
		<?php foreach ($sites_plus as $l) : ?>
			<div class="ligne-prix"><div><strong><?php echo esc_html($l[0]); ?></strong><?php if ($l[1]) echo '<span>' . esc_html($l[1]) . '</span>'; ?></div><span class="montant"><?php echo esc_html($l[2]); ?></span></div>
		<?php endforeach; ?>
	</div>
</div></section>

<section id="identite" class="fond"><div class="wrap">
	<p class="sur">Identité visuelle</p><h2>Votre image, de A à Z</h2>
	<div class="formules">
		<?php foreach ($identite as $f) : ?>
			<div class="formule<?php echo $f[3] ? ' phare' : ''; ?>">
				<h3><?php echo esc_html($f[0]); ?></h3>
				<p class="prix"><small class="apd">À partir de</small><?php echo esc_html($f[1]); ?></p>
				<p class="sous"><?php echo esc_html($f[2]); ?></p>
				<a class="btn<?php echo $f[3] ? '' : ' lign'; ?>" href="<?php echo $devis('Identité visuelle'); ?>">Demander un devis</a>
			</div>
		<?php endforeach; ?>
	</div>
</div></section>

<section id="suivi"><div class="wrap">
	<p class="sur">Suivi et maintenance</p><h2>Votre site, entre de bonnes mains</h2>
	<div class="formules deux-col">
		<?php foreach ($suivi as $f) : ?>
			<div class="formule<?php echo $f[4] ? ' phare' : ''; ?>">
				<h3><?php echo esc_html($f[0]); ?></h3>
				<p class="prix"><small class="apd">À partir de</small><?php echo esc_html($f[1]); ?> <small><?php echo esc_html($f[2]); ?></small></p>
				<ul class="liste"><?php foreach ($f[3] as $l) echo '<li>' . esc_html($l) . '</li>'; ?></ul>
				<a class="btn<?php echo $f[4] ? '' : ' lign'; ?>" href="<?php echo $devis('Accompagnement'); ?>">Choisir <?php echo esc_html($f[0]); ?></a>
			</div>
		<?php endforeach; ?>
	</div>
	<p class="petit note">Modifications hors forfait : 60 € TTC de l'heure · engagement 12 mois, résiliable avec 1 mois de préavis.</p>
</div></section>

<section id="objets" class="fond"><div class="wrap">
	<p class="sur">Objets publicitaires</p><h2>Votre marque, <em>en main</em></h2>
	<p class="intro">Prix unitaires TTC, marquage de votre logo inclus. Plus la quantité est grande, plus le prix baisse.</p>
	<div class="tableau tableau-objets"><table>
		<thead><tr><th>Objet</th><th>Marquage</th><th>Minimum</th><th>À partir de</th></tr></thead>
		<tbody><?php foreach ($objets as $o) echo '<tr><td><strong>' . esc_html($o[0]) . '</strong></td><td>' . esc_html($o[1]) . '</td><td>' . esc_html($o[2]) . '</td><td class="montant">' . esc_html($o[3]) . '</td></tr>'; ?></tbody>
	</table></div>
	<p class="petit note">Préparation du fichier et bon à tirer : 45 € TTC par visuel · livraison en 10 à 15 jours ouvrés après validation du bon à tirer.</p>
	<div class="boutons"><a class="btn" href="<?php echo $devis('Objets publicitaires'); ?>">Demander un devis objets</a></div>
</div></section>

<section id="conditions"><div class="wrap deux">
	<div><p class="sur">Conditions</p><h2>Simple, <em>et dit franchement</em></h2></div>
	<ul class="liste">
		<li>Devis gratuit et personnalisé</li>
		<li class="li-icones"><span>Moyens de paiement</span><?php echo aw_icones_paiement(); ?></li>
		<li><strong>Après validation du devis, un acompte de 30 % du montant est demandé</strong> ; le solde est réglé à la livraison</li>
		<li>Tarifs valables jusqu'au 31 décembre 2026 · voir nos <a href="<?php echo esc_url(aw_url('conditions-generales-de-vente')); ?>">conditions générales de vente</a></li>
		<li>Tous les prix sont indiqués TTC (TVA non applicable, article 293 B du CGI)</li>
	</ul>
</div></section>

<?php get_footer();
