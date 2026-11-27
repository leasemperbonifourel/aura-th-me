<?php get_header();
$formules = [
	['Site vitrine', 'Pour présenter votre activité', ['Les pages essentielles de votre activité','Formulaire de contact', 'Lisible sur mobile', 'Bases du référencement'], false],
	['Boutique en ligne', 'Pour vendre sur internet', ['Catalogue produits', 'Paiement sécurisé', 'Espace client', 'Gestion des commandes'], true],
	['Identité visuelle', 'Pour une image cohérente', ['Logo et déclinaisons', 'Charte graphique', 'Cartes de visite', 'Fichiers prêts à imprimer'], false],
	['Objets publicitaires', 'Pour marquer les esprits', ['Conseil et sélection', 'Préparation du marquage', 'Bon à tirer', 'Suivi de fabrication'], false],
	['Accompagnement', 'Pour un site toujours à jour', ['Hébergement & domaine', 'Mises à jour et sauvegardes', 'Petites modifications', 'Assistance'], false],
	['Sur mesure', 'Pour les projets particuliers', ['Fonctions spécifiques', 'Plusieurs prestations combinées', 'Planning dédié', 'Un seul interlocuteur'], false],
]; ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">Formules</p>
	<h1>Chaque projet est unique, <em>chaque devis aussi.</em></h1>
	<p class="intro">Nous établissons un devis détaillé, gratuit et sans engagement, adapté à votre projet et à votre budget.</p>
</div></section>

<section><div class="wrap">
	<div class="formules">
		<?php foreach ($formules as $f) : ?>
			<div class="formule<?php echo $f[3] ? ' phare' : ''; ?>">
				<?php if ($f[3]) echo '<span class="etiquette">Le plus demandé</span>'; ?>
				<h3><?php echo esc_html($f[0]); ?></h3>
				<p class="sous"><?php echo esc_html($f[1]); ?></p>
				<p class="prix">Sur devis</p>
				<ul class="liste"><?php foreach ($f[2] as $l) echo '<li>' . esc_html($l) . '</li>'; ?></ul>
				<a class="btn<?php echo $f[3] ? '' : ' lign'; ?>" href="<?php echo esc_url(add_query_arg('besoin', rawurlencode($f[0]), aw_url('devis'))); ?>#formulaire">Demander un devis</a>
			</div>
		<?php endforeach; ?>
	</div>
	<p class="petit centre note">TVA non applicable, article 293 B du CGI.</p>
</div></section>

<?php get_footer();
