<?php
/**
 * Ardéweb — CGV, politique de confidentialité (RGPD), mention de la Région
 * Textes créés une fois (version 1), puis modifiables dans WordPress → Pages.
 */
defined('ABSPATH') || exit;

define('AW_REGION', 'Avec le soutien de la Région Auvergne-Rhône-Alpes');
define('AW_PAIEMENTS', ['Carte bancaire', 'Virement bancaire', 'Prélèvement SEPA', '3× sans frais avec Alma']);

function aw_bloc($html) { return "<!-- wp:html -->\n" . $html . "\n<!-- /wp:html -->\n"; }
function aw_h($t) { return '<!-- wp:heading --><h2>' . $t . '</h2><!-- /wp:heading -->' . "\n"; }
function aw_p($t) { return '<!-- wp:paragraph --><p>' . $t . '</p><!-- /wp:paragraph -->' . "\n"; }
function aw_l($items) { return '<!-- wp:list --><ul>' . implode('', array_map(fn($i) => '<!-- wp:list-item --><li>' . $i . '</li><!-- /wp:list-item -->', $items)) . '</ul><!-- /wp:list -->' . "\n"; }

function aw_cgv() {
	$e = AW_EMAIL;
	return aw_p('<em>Version du 28 novembre 2026.</em>')
	. aw_h('1. Qui sommes-nous')
	. aw_p('Ardéweb est une marque de Léa FOURELS &amp; CO, entreprise individuelle de Léa SEMPERBONI FOUREL (Léa S.FOUREL EI), 11 rue du Vigneau, 07300 Saint-Jean-de-Muzols, immatriculée au RCS d\'Aubenas, SIRET 995 067 261 00025. Contact : ' . $e . ' · ' . AW_TEL . '.')
	. aw_p('Les présentes conditions générales de vente (CGV) s\'appliquent à toutes les prestations d\'Ardéweb : création et refonte de sites internet, identité visuelle et supports graphiques, objets publicitaires, hébergement, maintenance et accompagnement. Elles prévalent sur tout autre document, sauf accord écrit contraire figurant dans le devis.')
	. aw_h('2. Devis et commande')
	. aw_p('Chaque projet fait l\'objet d\'un devis gratuit, détaillé et personnalisé, valable 30 jours. L\'estimation affichée par le devis en ligne est indicative et n\'engage ni le client ni Ardéweb.')
	. aw_p('La commande est ferme dès la signature du devis (ou son acceptation écrite, y compris par e-mail) <strong>et le versement de l\'acompte</strong>. La signature du devis vaut acceptation des présentes CGV.')
	. aw_h('3. Prix')
	. aw_p('Les prix sont indiqués en euros, toutes taxes comprises (TVA non applicable, article 293 B du CGI). Les tarifs publiés sont valables jusqu\'au 31 décembre 2026. Le prix applicable est celui du devis accepté. Toute prestation non prévue au devis (page, aller-retour ou modification supplémentaire) fait l\'objet d\'un devis complémentaire ou est facturée au tarif horaire en vigueur (60 € TTC de l\'heure).')
	. aw_h('4. Acompte et paiement')
	. aw_p('<strong>Après validation du devis, un acompte de 30 % du montant est demandé.</strong> Les travaux commencent à réception de cet acompte. Le solde est réglé à la livraison, avant la mise en ligne définitive du site ou la remise des fichiers finaux.')
	. aw_p('Moyens de paiement acceptés : carte bancaire (paiement en ligne sécurisé ou lien de paiement), virement bancaire, prélèvement SEPA et paiement en 3 fois sans frais avec Alma (sous réserve d\'acceptation par Alma). Les factures sont consultables dans l\'espace client.')
	. aw_p('Pour les clients professionnels, tout retard de paiement entraîne de plein droit des pénalités égales à trois fois le taux d\'intérêt légal, ainsi qu\'une indemnité forfaitaire pour frais de recouvrement de 40 € (article L441-10 du Code de commerce). Aucun escompte n\'est accordé en cas de paiement anticipé.')
	. aw_h('5. Déroulement et engagement du client')
	. aw_p('Le client fournit les contenus nécessaires (textes, photos, logos, accès) dans les délais convenus et garantit en détenir les droits. Les délais de réalisation indiqués courent à compter de la réception de l\'acompte et de l\'ensemble des contenus ; un retard dans leur transmission décale d\'autant la livraison.')
	. aw_p('Le nombre d\'allers-retours compris est précisé dans le devis (par exemple : logo, 3 pistes et 2 allers-retours). La validation d\'une maquette ou d\'un bon à tirer par le client vaut accord définitif sur l\'étape concernée.')
	. aw_h('6. Objets publicitaires')
	. aw_p('Les prix sont unitaires, marquage du logo inclus, dans la limite des quantités minimales indiquées. La préparation du fichier et du bon à tirer est facturée 45 € TTC par visuel. La fabrication est lancée après validation écrite du bon à tirer et versement de l\'acompte ; la livraison intervient en 10 à 15 jours ouvrés après validation. Les objets personnalisés ne sont ni repris ni échangés, sauf défaut de fabrication. De légères variations de teinte entre l\'écran et l\'objet fini sont inhérentes aux techniques de marquage.')
	. aw_h('7. Hébergement, maintenance et suivi')
	. aw_p('Les formules de suivi (Essentiel, Sérénité) sont souscrites pour 12 mois, puis renouvelées tacitement ; elles sont résiliables à l\'issue de cette période avec un préavis d\'un mois, par écrit à ' . $e . '. Ardéweb met tout en œuvre pour assurer la disponibilité et la sécurité du site, dans le cadre d\'une obligation de moyens.')
	. aw_h('8. Propriété intellectuelle')
	. aw_p('Les droits d\'exploitation des créations (logo, charte, maquettes, visuels) sont cédés au client <strong>à compter du paiement intégral</strong> de la prestation, pour les usages prévus au devis. Jusqu\'au paiement complet, les créations restent la propriété d\'Ardéweb. Les pistes non retenues restent la propriété d\'Ardéweb. Sauf refus écrit du client, Ardéweb peut présenter la réalisation dans ses références et mentionner son nom en pied de site.')
	. aw_h('9. Droit de rétractation (clients particuliers)')
	. aw_p('Le client consommateur dispose d\'un délai de 14 jours à compter de la signature du devis pour se rétracter, sans motif, en écrivant à ' . $e . '. S\'il demande expressément que la prestation commence avant la fin de ce délai, il doit le prix correspondant au travail déjà réalisé ; ce droit ne s\'applique pas aux objets personnalisés ni aux prestations entièrement exécutées avec son accord (article L221-28 du Code de la consommation).')
	. aw_h('10. Responsabilité')
	. aw_p('Ardéweb est tenue d\'une obligation de moyens. Sa responsabilité ne peut être engagée en cas de contenu fourni par le client, de mauvaise utilisation du site, d\'intervention d\'un tiers ou de défaillance des services d\'hébergement, de paiement ou de fabrication indépendants de sa volonté. Pour les clients professionnels, la responsabilité d\'Ardéweb est limitée au montant de la prestation concernée.')
	. aw_h('11. Données personnelles')
	. aw_p('Les données collectées sont traitées conformément à notre politique de confidentialité (RGPD).')
	. aw_h('12. Litiges et médiation')
	. aw_p('En cas de difficulté, contactez-nous d\'abord à ' . $e . ' : nous chercherons une solution amiable. Le client consommateur peut recourir gratuitement au médiateur de la consommation : ANM Consommation, 25 allée Rose Dieng Kuntz, 75019 Paris — contact@anmconso.com — 01 58 64 00 05. Les présentes CGV sont soumises au droit français.');
}

function aw_rgpd() {
	$e = AW_EMAIL;
	return aw_p('<em>Version du 28 novembre 2026.</em> Ardéweb attache une grande importance à la protection de vos données. Cette page explique, simplement, ce que nous en faisons, conformément au Règlement général sur la protection des données (RGPD) et à la loi Informatique et Libertés.')
	. aw_h('Responsable du traitement')
	. aw_p('Léa SEMPERBONI FOUREL (Léa FOURELS &amp; CO — Ardéweb), 11 rue du Vigneau, 07300 Saint-Jean-de-Muzols — ' . $e . '.')
	. aw_h('Les données que nous recueillons')
	. aw_l([
		'<strong>Demande de devis</strong> : nom, structure, e-mail, téléphone, description du projet, options choisies et estimation.',
		'<strong>Espace client</strong> : identifiant, e-mail, mot de passe (chiffré), devis, factures et statut des paiements.',
		'<strong>Paiement en ligne</strong> : traité directement par Stripe ou SumUp ; Ardéweb n\'a jamais accès à vos numéros de carte.',
		'<strong>Prise de rendez-vous</strong> : les informations saisies sur Calendly.',
	])
	. aw_h('Pourquoi et sur quelle base')
	. aw_l([
		'Répondre à votre demande et établir un devis (mesures précontractuelles).',
		'Réaliser la prestation, facturer et gérer votre espace client (exécution du contrat).',
		'Tenir notre comptabilité (obligation légale).',
	])
	. aw_p('Nous n\'envoyons pas de publicité sans votre accord et nous ne vendons ni ne cédons jamais vos données.')
	. aw_h('Combien de temps')
	. aw_l([
		'Demandes de devis sans suite : 3 ans après le dernier contact.',
		'Compte client : tant qu\'il est actif, puis 3 ans sans activité.',
		'Factures et pièces comptables : 10 ans (obligation légale).',
	])
	. aw_h('Qui y a accès')
	. aw_p('Uniquement Ardéweb et ses prestataires techniques, dans la limite de leur mission : Hostinger (hébergement du site, serveurs dans l\'Union européenne), Stripe et SumUp (paiement), Calendly (rendez-vous), Google Fonts (affichage des polices du site). Certains de ces prestataires peuvent traiter des données hors de l\'Union européenne, avec les garanties prévues par le RGPD (clauses contractuelles types ou décision d\'adéquation).')
	. aw_h('Vos droits')
	. aw_p('Vous pouvez à tout moment demander l\'accès, la rectification, l\'effacement ou la portabilité de vos données, vous opposer à leur traitement ou en demander la limitation, en écrivant à ' . $e . '. Nous répondons sous un mois. Vous pouvez aussi introduire une réclamation auprès de la CNIL (www.cnil.fr).')
	. aw_h('Cookies')
	. aw_p('Le site n\'utilise que les cookies nécessaires à son fonctionnement (connexion à l\'espace client, sécurité des formulaires). Aucun cookie publicitaire ni de mesure d\'audience. Le module de rendez-vous Calendly et le paiement Stripe peuvent déposer leurs propres cookies lorsque vous les utilisez.')
	. aw_h('Sécurité')
	. aw_p('Le site est protégé par un certificat de sécurité (HTTPS). Vos devis et factures en PDF sont stockés dans un espace privé : seul votre compte peut les ouvrir.');
}

/* Création / mise à jour une seule fois */
add_action('init', function () {
	if (get_option('aw_legal') === '1') return;
	$cgv = aw_page('conditions-generales-de-vente', 'Conditions générales de vente', aw_cgv());
	$priv = (int) get_option('wp_page_for_privacy_policy');
	if (!$priv || !get_post($priv)) { $priv = aw_page('politique-de-confidentialite', 'Politique de confidentialité (RGPD)'); update_option('wp_page_for_privacy_policy', $priv); }
	wp_update_post(['ID' => $priv, 'post_title' => 'Politique de confidentialité (RGPD)', 'post_name' => 'politique-de-confidentialite', 'post_status' => 'publish', 'post_content' => aw_rgpd()]);
	$m = get_page_by_path('mentions-legales');
	if ($m && strpos($m->post_content, 'Auvergne-Rhône-Alpes') === false) {
		wp_update_post(['ID' => $m->ID, 'post_content' => $m->post_content . "\n" . aw_h('Soutien') . aw_p('Ardéweb bénéficie du soutien de la Région Auvergne-Rhône-Alpes.') . aw_h('Conditions générales de vente') . aw_p('Les prestations d\'Ardéweb sont soumises à nos <a href="' . esc_url(get_permalink($cgv)) . '">conditions générales de vente</a>.')]);
	}
	flush_rewrite_rules();
	update_option('aw_legal', '1');
}, 35);

/* Mise à jour 2 : moyens de paiement dans les CGV déjà créées */
add_action('init', function () {
	if (get_option('aw_legal') !== '1') return;
	$p = get_page_by_path('conditions-generales-de-vente');
	if ($p) {
		$c = str_replace('Moyens de paiement acceptés : virement bancaire, carte bancaire (paiement en ligne sécurisé ou lien de paiement). Les factures sont consultables dans l\'espace client.', 'Moyens de paiement acceptés : carte bancaire (paiement en ligne sécurisé ou lien de paiement), virement bancaire, prélèvement SEPA et paiement en 3 fois sans frais avec Alma (sous réserve d\'acceptation par Alma). Les factures sont consultables dans l\'espace client.', $p->post_content);
		if ($c !== $p->post_content) wp_update_post(['ID' => $p->ID, 'post_content' => $c]);
	}
	update_option('aw_legal', '2');
}, 36);

/* Icônes des moyens de paiement */
function aw_icone_paiement($k) {
	$s = 'fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"';
	$i = [
		'cb' => '<svg viewBox="0 0 32 24" ' . $s . '><rect x="2" y="3" width="28" height="18" rx="3"/><path d="M2 9h28"/><path d="M6 16h6"/><rect x="22" y="13.5" width="4.5" height="4" rx="1"/></svg>',
		'virement' => '<svg viewBox="0 0 32 24" ' . $s . '><path d="M4 9 16 3l12 6"/><path d="M5 9h22"/><path d="M8 11v7M13 11v7M19 11v7M24 11v7"/><path d="M4 21h24"/></svg>',
		'sepa' => '<svg viewBox="0 0 32 24" ' . $s . '><path d="M9 6h16l-3-3"/><path d="M23 18H7l3 3"/><path d="M19 9.4a4 4 0 1 0 0 5.2"/><path d="M12.5 11h5M12.5 13h5"/></svg>',
	];
	return $i[$k] ?? '';
}
function aw_icones_paiement($cls = 'icones-paiement') {
	$h = '<ul class="' . esc_attr($cls) . '" aria-label="Moyens de paiement acceptés">';
	foreach (['cb' => 'Carte bancaire', 'virement' => 'Virement bancaire', 'sepa' => 'Prélèvement SEPA'] as $k => $l) {
		$h .= '<li title="' . esc_attr($l) . '">' . aw_icone_paiement($k) . '<span class="sr">' . esc_html($l) . '</span></li>';
	}
	$h .= '<li class="ic-alma" title="3× sans frais avec Alma"><span class="x3" aria-hidden="true">3×</span><img src="' . esc_url(get_template_directory_uri() . '/assets/alma.png') . '" alt="" width="44" height="12"><span class="sr">Paiement en 3 fois sans frais avec Alma</span></li>';
	return $h . '</ul>';
}
