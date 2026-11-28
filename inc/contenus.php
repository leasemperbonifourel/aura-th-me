<?php
/**
 * Mise en place : pages, réglages, offres d'emploi et premières actualités
 */
defined('ABSPATH') || exit;

function lfs_page($slug, $titre, $contenu = '', $parent = 0, $ordre = 0) {
	$chemin = $parent ? get_page_uri($parent) . '/' . $slug : $slug;
	$p = get_page_by_path($chemin);
	if ($p) return $p->ID;
	return wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $titre, 'post_content' => $contenu, 'post_parent' => $parent, 'menu_order' => $ordre]);
}
function lfs_p($t) { return '<!-- wp:paragraph --><p>' . $t . '</p><!-- /wp:paragraph -->'; }
function lfs_h($t) { return '<!-- wp:heading --><h2>' . $t . '</h2><!-- /wp:heading -->'; }

add_action('init', function () {
	if (get_option('lfs_setup') === LFS_V) return;
	$accueil = lfs_page('accueil', 'Accueil');
	lfs_page('le-groupe', 'Le groupe', '', 0, 1);
	$marques = lfs_page('nos-marques', 'Nos marques', '', 0, 2);
	lfs_page('ardeweb', 'Ardéweb', '', $marques, 1);
	lfs_page('aura', 'Aura', '', $marques, 2);
	lfs_page('association-live-believe', 'L\'association Live & Believe', '', 0, 3);
	lfs_page('engagements', 'Nos engagements', '', 0, 4);
	$actus = lfs_page('actualites', 'Actualités', '', 0, 5);
	lfs_page('espace-presse', 'Espace presse', '', 0, 6);
	lfs_page('recrutement', 'Recrutement', '', 0, 7);
	lfs_page('contact', 'Contact', '', 0, 8);
	lfs_page('mentions-legales', 'Mentions légales', lfs_texte('mentions'), 0, 20);
	$conf = (int) get_option('wp_page_for_privacy_policy');
	if ($conf && get_post($conf)) wp_update_post(['ID' => $conf, 'post_title' => 'Politique de confidentialité', 'post_name' => 'politique-de-confidentialite', 'post_status' => 'publish', 'post_content' => lfs_texte('confidentialite')]);
	else { $conf = lfs_page('politique-de-confidentialite', 'Politique de confidentialité', lfs_texte('confidentialite'), 0, 21); update_option('wp_page_for_privacy_policy', $conf); }
	lfs_page('plan-du-site', 'Plan du site', '', 0, 22);

	update_option('show_on_front', 'page');
	update_option('page_on_front', $accueil);
	update_option('page_for_posts', $actus);
	update_option('blogname', 'Léa FOURELS & CO');
	update_option('blogdescription', 'Groupe ardéchois · création web, beauté et solidarité');
	update_option('timezone_string', 'Europe/Paris');
	update_option('date_format', 'j F Y');
	update_option('permalink_structure', '/%postname%/');
	update_option('default_comment_status', 'closed');
	update_option('default_ping_status', 'closed');
	update_option('posts_per_page', 9);

	foreach (['hello-world', 'bonjour-tout-le-monde'] as $s) { $x = get_page_by_path($s, OBJECT, 'post'); if ($x) wp_delete_post($x->ID, true); }
	foreach (['sample-page', 'page-d-exemple'] as $s) { $x = get_page_by_path($s); if ($x) wp_delete_post($x->ID, true); }

	// Rubriques d'actualités
	$cats = [];
	foreach (['Actualités du groupe', 'Ardéweb', 'Aura', 'Association', 'Communiqués de presse'] as $c) {
		$t = term_exists($c, 'category');
		$cats[$c] = $t ? (int) $t['term_id'] : (int) (wp_insert_term($c, 'category')['term_id'] ?? 0);
	}
	$nc = get_category_by_slug('non-classe') ?: get_category_by_slug('uncategorized');
	if ($nc && $cats['Actualités du groupe']) { update_option('default_category', $cats['Actualités du groupe']); if ((int) $nc->term_id !== $cats['Actualités du groupe']) wp_delete_term($nc->term_id, 'category'); }

	// Premières actualités
	$actus_depart = [
		['recrutement-2027-13-postes', 'Recrutement 2027 : 13 postes en CDI', 'Actualités du groupe', '-6 days', lfs_p('Léa FOURELS &amp; CO recrute 13 personnes en CDI pour accompagner la croissance du groupe : direction et ressources humaines, commercial, concept store Aura et association Live &amp; Believe.') . lfs_p('Les postes sont basés à Tain-l\'Hermitage (26), avec une prise de poste le 3 mars 2027. Les candidatures sont ouvertes jusqu\'au 15 janvier 2027, directement en ligne depuis la page Recrutement.') . lfs_p('Tous nos postes sont ouverts aux personnes en situation de handicap.')],
		['box-de-noel-aura', 'La box de Noël Aura est disponible', 'Aura', '-3 days', lfs_p('Plus de quinze produits réunis dans des coffrets pour tous les budgets, à offrir ou à s\'offrir.') . lfs_p('Les commandes sont ouvertes jusqu\'au 12 décembre 2026 pour une livraison avant les fêtes. Livraison offerte partout.')],
		['sky-et-dreamers-precommandes', 'Sky et Dreamers : les précommandes ouvrent le 25 décembre', 'Aura', '-1 day', lfs_p('Sky et Dreamers sont les deux premiers parfums signés Aura, fruits d\'environ un an et demi de création.') . lfs_p('Les précommandes ouvrent le 25 décembre 2026 à 17 h, pour une sortie le 7 mars 2027 à 12 h. Flacon de 90 ml, 47 € TTC.')],
	];
	foreach ($actus_depart as $a) {
		if (get_page_by_path($a[0], OBJECT, 'post')) continue;
		wp_insert_post(['post_type' => 'post', 'post_status' => 'publish', 'post_name' => $a[0], 'post_title' => $a[1], 'post_content' => $a[4], 'post_category' => [$cats[$a[2]]], 'post_date' => wp_date('Y-m-d H:i:s', strtotime($a[3]))]);
	}

	// Offres d'emploi
	if (!get_posts(['post_type' => 'offre', 'numberposts' => 1, 'post_status' => 'any'])) {
		$commun = ['_contrat' => 'CDI', '_lieu' => 'Tain-l\'Hermitage (26)', '_debut' => '3 mars 2027', '_limite' => '15 janvier 2027'];
		$offres = [
			['Directeur·rice des ressources humaines', 'direction', 'RH-2027', 'Cadre · 39 h + RTT', '4 500 € brut par mois', 1, 'Structurer et piloter la fonction RH du groupe : recrutement, paie, compétences et dialogue social.', 'Expérience confirmée en ressources humaines.'],
			['Assistant·e RH à temps partiel', 'direction', 'AR-2027', '24 h par semaine', '1 646 € brut par mois', 1, 'Administration du personnel, éléments de paie et suivi des recrutements.', 'Ouvert aux débutant·es.'],
			['Assistant·e de direction', 'direction', 'AD-2027', '35 h par semaine', '2 400 € brut par mois', 1, 'Secrétariat de direction et gestion administrative du groupe.', 'Ouvert aux débutant·es.'],
			['Assistant·e administratif·ve', 'direction', 'AA-2027', '35 h par semaine', '2 200 € brut par mois', 2, 'Accueil, gestion administrative et appui aux équipes d\'Ardéweb, d\'Aura et de l\'association.', 'Ouvert aux débutant·es.'],
			['Responsable de développement commercial', 'commercial', 'DC-2027', 'Cadre · 39 h + RTT', '3 600 € brut par mois + prime', 1, 'Développer Ardéweb et Aura et encadrer l\'équipe commerciale. Véhicule et téléphone professionnels.', 'Expérience exigée.'],
			['Vendeur·se au concept store Aura', 'commercial', 'VD-2027', '35 h du lundi au vendredi', '2 000 € brut par mois', 2, 'Accueil, conseil et vente dans notre concept store de produits fabriqués en France et en Europe.', 'Ouvert aux débutant·es.'],
			['Responsable adjoint·e de l\'association Live & Believe', 'association', 'LB-2027', 'Cadre · 39 h + RTT', '3 600 € brut par mois', 1, 'Seconder la présidente et le co-président dans le pilotage de l\'action solidaire : accompagnement des familles, encadrement de l\'équipe sociale, partenariats et financements.', 'Expérience dans le secteur social ou associatif.'],
			['Travailleur·se social·e', 'association', 'TS-2027', '35 h par semaine', '2 600 € brut par mois', 2, 'Accompagner les familles accueillies, de l\'urgence à la stabilisation.', 'Diplôme d\'État exigé (DEASS, DEES ou DECESF).'],
			['Psychologue à temps plein', 'association', 'PS-2027', '35 h par semaine', '3 200 € brut par mois', 1, 'Soutien psychologique des personnes accueillies, dont 10 % du temps consacré à la formation et à la recherche.', 'Titre de psychologue exigé.'],
			['Psychologue à temps partiel', 'association', 'PT-2027', '13 h par semaine', '1 189 € brut par mois', 1, 'En binôme avec le ou la psychologue à temps plein, soutien psychologique des personnes accueillies.', 'Titre de psychologue exigé.'],
		];
		foreach ($offres as $i => $o) {
			$contenu = lfs_h('Vos missions') . lfs_p($o[6]) . lfs_h('Votre profil') . lfs_p($o[7] . ' Le poste est ouvert aux personnes en situation de handicap.') . lfs_h('Ce que nous offrons') . lfs_p('Un CDI dans un groupe familial en pleine croissance, une mutuelle prise en charge à 80 % et une carte Swile (titres-restaurant, mobilité, cadeaux).');
			$id = wp_insert_post(['post_type' => 'offre', 'post_status' => 'publish', 'post_title' => $o[0], 'post_excerpt' => $o[6], 'post_content' => $contenu, 'menu_order' => $i]);
			foreach ($commun + ['_pole' => $o[1], '_ref' => $o[2], '_temps' => $o[3], '_salaire' => $o[4], '_nb' => $o[5], '_profil' => $o[7], '_statut' => 'ouverte'] as $k => $v) update_post_meta($id, $k, $v);
		}
	}
	flush_rewrite_rules();
	update_option('lfs_setup', LFS_V);
}, 30);

/* Mention du soutien de la Région (sites déjà installés) */
add_action('init', function () {
	if (get_option('lfs_soutien_region') === '1') return;
	$p = get_page_by_path('mentions-legales');
	if ($p && strpos($p->post_content, 'Auvergne-Rhône-Alpes') === false) {
		$c = str_replace(lfs_h('Crédits'), lfs_h('Soutien') . lfs_p('Léa FOURELS &amp; CO et sa marque Aura bénéficient du soutien de la Région Auvergne-Rhône-Alpes.') . lfs_h('Crédits'), $p->post_content);
		if ($c === $p->post_content) $c .= lfs_h('Soutien') . lfs_p('Léa FOURELS &amp; CO et sa marque Aura bénéficient du soutien de la Région Auvergne-Rhône-Alpes.');
		wp_update_post(['ID' => $p->ID, 'post_content' => $c]);
	}
	update_option('lfs_soutien_region', '1');
}, 31);

function lfs_texte($quoi) {
	if ($quoi === 'mentions') {
		return lfs_h('Éditeur du site') . lfs_p('Léa FOURELS &amp; CO (LFS &amp; CO), regroupant les marques Ardéweb et Aura<br>Léa SEMPERBONI FOUREL, entreprise individuelle<br>' . LFS_ADRESSE . '<br>SIREN 995 067 261 · SIRET 995 067 261 00025 · RCS Aubenas<br>TVA non applicable, article 293 B du CGI<br>Téléphone : ' . LFS_TEL . ' · E-mail : ' . LFS_EMAIL . '<br>Directrice de la publication : Léa S.FOUREL')
			. lfs_h('Hébergement') . lfs_p('Hostinger International Ltd, 61 Lordou Vironos Street, 6023 Larnaca, Chypre — www.hostinger.fr')
			. lfs_h('Propriété intellectuelle') . lfs_p('Les marques Léa FOURELS &amp; CO, LFS &amp; CO, Ardéweb et Aura sont déposées. L\'ensemble des contenus de ce site (textes, logos, images, mise en page) appartient à Léa FOURELS &amp; CO. Toute reproduction sans autorisation écrite est interdite. Les éléments du kit presse peuvent être utilisés pour parler du groupe, sans être modifiés.')
			. lfs_h('Données personnelles') . lfs_p('Le traitement des informations envoyées par les formulaires est détaillé dans notre politique de confidentialité.')
			. lfs_h('Soutien') . lfs_p('Léa FOURELS &amp; CO et sa marque Aura bénéficient du soutien de la Région Auvergne-Rhône-Alpes.')
			. lfs_h('Crédits') . lfs_p('Conception et réalisation du site : Ardéweb, marque du groupe.');
	}
	return lfs_p('Cette page explique quelles informations nous recueillons sur ce site, pourquoi, combien de temps nous les gardons et comment exercer vos droits.')
		. lfs_h('Responsable du traitement') . lfs_p('Léa SEMPERBONI FOUREL (Léa FOURELS &amp; CO), ' . LFS_ADRESSE . ' — ' . LFS_EMAIL . '.')
		. lfs_h('Formulaire de contact') . lfs_p('Nom, e-mail, téléphone (facultatif) et message, pour répondre à votre demande et la transmettre à la bonne marque ou à l\'association. Conservation : 3 ans au plus après notre dernier échange.')
		. lfs_h('Candidatures') . lfs_p('Nom, coordonnées, CV, lettre de motivation et message, pour étudier votre candidature et, avec votre accord, vous proposer d\'autres postes du groupe. Les fichiers sont stockés dans un espace protégé, accessible uniquement à l\'équipe de recrutement. Conservation : 2 ans au plus, puis suppression automatique.')
		. lfs_h('Lettre d\'information') . lfs_p('Votre e-mail, pour vous envoyer la lettre du groupe via l\'outil Hostinger Reach. Vous pouvez vous désinscrire à tout moment grâce au lien présent dans chaque e-mail.')
		. lfs_h('Destinataires') . lfs_p('Uniquement l\'équipe du groupe concernée par votre demande, et notre hébergeur Hostinger, dont les serveurs sont situés dans l\'Union européenne. Vos données ne sont jamais vendues ni cédées.')
		. lfs_h('Cookies') . lfs_p('Ce site ne dépose aucun cookie publicitaire ni de mesure d\'audience. Les polices de caractères sont hébergées sur notre propre serveur : aucune information n\'est transmise à un service tiers lors de votre visite. Les liens vers WhatsApp, Instagram ou notre outil de prise de rendez-vous ouvrent ces services, qui appliquent leurs propres règles.')
		. lfs_h('Vos droits') . lfs_p('Vous pouvez accéder à vos données, les rectifier, demander leur effacement, limiter leur traitement ou vous y opposer en écrivant à ' . LFS_EMAIL . '. Vous pouvez aussi adresser une réclamation à la CNIL (www.cnil.fr).');
}
