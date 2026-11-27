<?php
defined('ABSPATH') || exit;
function lf_txt_p($t) { return '<!-- wp:paragraph --><p>' . $t . '</p><!-- /wp:paragraph -->' . "\n"; }
function lf_txt_h($t) { return '<!-- wp:heading --><h2>' . $t . '</h2><!-- /wp:heading -->' . "\n"; }
function lf_texte($q) {
	if ($q === 'apropos') return
		lf_txt_h('Qui est Léa ?')
		. lf_txt_p('Je suis née en septembre 1999 en Ardèche. J\'ai grandi dans une famille modeste, élevée en grande partie par ma grand-mère, entre l\'art, la musique, le cinéma et la lecture.')
		. lf_txt_p('En 2005, mon petit frère Théo est né, et je suis devenue une grande sœur très présente.')
		. lf_txt_p('L\'école n\'a pas toujours été simple pour moi : j\'ai terminé ma scolarité à la maison. J\'ai ensuite travaillé plusieurs années comme salariée et intérimaire.')
		. lf_txt_p('En janvier 2026, un événement a tout changé. Aujourd\'hui, je dirige ma propre entreprise et ses marques, Ardéweb et Aura, et Théo me rejoint dans l\'aventure.')
		. lf_txt_h('Mes engagements')
		. lf_txt_p('À 16 ans, je suis devenue bénévole à l\'<a href="https://www.association-gregorylemarchal.org/" target="_blank" rel="noopener">Association Grégory Lemarchal</a> : j\'y ai appris la valeur du temps donné aux autres, sans rien attendre en retour.')
		. lf_txt_p('Après mon diagnostic d\'endométriose, j\'ai rejoint <a href="https://www.endofrance.org/" target="_blank" rel="noopener">ENDOFRANCE</a> pour soutenir celles qui vivent avec cette maladie.');
	if ($q === 'article') return
		lf_txt_p('Dans ma famille, l\'envie d\'entreprendre ne date pas d\'hier. Mon père, pizzaiolo, rêvait d\'être son propre patron depuis tout jeune. Il a monté son affaire à une vingtaine d\'années puis, à ma naissance, il est retourné au salariat pour assurer la sécurité de notre famille.')
		. lf_txt_p('Du côté de ma mère, mes arrière-grands-parents et mes grands-oncles étaient agriculteurs, à la tête de leur exploitation. Du côté de mon père, mes grands-parents étaient commerçants.')
		. lf_txt_p('Moi, j\'étais fatiguée du salariat et d\'un patron difficile. Le 1er janvier 2026, un drame personnel m\'a rappelé une promesse faite lors d\'un trajet en voiture :')
		. '<!-- wp:quote --><blockquote class="wp-block-quote"><p>« Si tu en as marre du salariat, tu prends tes affaires et tu te lances à ton compte, tu n\'as rien à perdre. »</p></blockquote><!-- /wp:quote -->' . "\n"
		. lf_txt_p('Quelques jours plus tard, le 7 janvier 2026, je créais Ardéweb, puis Aura. Aujourd\'hui, je dirige ma propre entreprise, et j\'en suis fière.');
	if ($q === 'mentions') return
		lf_txt_h('Éditrice du site')
		. lf_txt_p('Léa SEMPERBONI FOUREL — ' . LF_EMAIL . '<br>Directrice de la publication : Léa S. FOUREL')
		. lf_txt_h('Hébergement')
		. lf_txt_p('Hostinger International Ltd — 61 Lordou Vironos Street, 6023 Larnaca, Chypre — www.hostinger.fr')
		. lf_txt_h('Propriété intellectuelle')
		. lf_txt_p('Les textes et photos de ce site sont la propriété de Léa Fourels, sauf mention contraire. Merci de ne pas les reproduire sans autorisation.');
	return lf_txt_p('Ce site respecte ta vie privée. Voici, simplement, ce que deviennent tes données.')
		. lf_txt_h('Newsletter')
		. lf_txt_p('Si tu t\'inscris, je conserve ton e-mail et ton prénom pour t\'envoyer la newsletter, via l\'outil Hostinger Reach. Tu peux te désinscrire à tout moment grâce au lien présent dans chaque e-mail.')
		. lf_txt_h('Formulaire de contact')
		. lf_txt_p('Les informations envoyées servent uniquement à te répondre. Elles ne sont ni cédées ni vendues, et sont supprimées au bout de 3 ans.')
		. lf_txt_h('Cookies')
		. lf_txt_p('Ce site n\'utilise aucun cookie publicitaire ni de suivi.')
		. lf_txt_h('Tes droits')
		. lf_txt_p('Tu peux demander l\'accès, la rectification ou la suppression de tes données en écrivant à ' . LF_EMAIL . ', et saisir la CNIL (www.cnil.fr).');
}

function lf_rgpd() {
	$e = LF_EMAIL;
	return lf_txt_p('<em>Mise à jour : 28 novembre 2026.</em> Ce site respecte ta vie privée et le Règlement général sur la protection des données (RGPD). Voici, simplement, ce que deviennent tes données.')
	. lf_txt_h('Qui est responsable de tes données ?')
	. lf_txt_p('Léa SEMPERBONI FOUREL, éditrice du site leasfourel.fr — ' . $e . '.')
	. lf_txt_h('Quelles données, et pourquoi ?')
	. '<!-- wp:list --><ul><!-- wp:list-item --><li><strong>Newsletter</strong> : ton e-mail et ton prénom, pour t\'envoyer la newsletter. Base légale : ton consentement, que tu donnes en cochant la case d\'inscription.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Formulaire de contact</strong> : ton prénom, ton e-mail et ton message, uniquement pour te répondre. Base légale : ta demande.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Mesures techniques</strong> : les journaux de l\'hébergeur, nécessaires à la sécurité du site.</li><!-- /wp:list-item --></ul><!-- /wp:list -->' . "\n"
	. lf_txt_h('Combien de temps ?')
	. '<!-- wp:list --><ul><!-- wp:list-item --><li>Newsletter : jusqu\'à ta désinscription, puis 3 ans sans ouverture au maximum.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Messages de contact : 3 ans au plus après notre dernier échange.</li><!-- /wp:list-item --></ul><!-- /wp:list -->' . "\n"
	. lf_txt_h('Qui y a accès ?')
	. lf_txt_p('Uniquement moi, et les prestataires techniques nécessaires : Hostinger (hébergement du site et envoi de la newsletter avec Hostinger Reach) et Google Fonts (affichage des polices). Tes données ne sont jamais vendues ni cédées. Si un prestataire traite des données hors de l\'Union européenne, c\'est avec les garanties prévues par le RGPD.')
	. lf_txt_h('Tes droits')
	. lf_txt_p('Tu peux à tout moment accéder à tes données, les corriger, les supprimer, en demander la portabilité, t\'opposer à leur traitement ou retirer ton consentement. Pour la newsletter, un lien de désinscription figure dans chaque e-mail. Pour tout le reste, écris-moi à ' . $e . ' : je réponds sous un mois. Tu peux aussi saisir la CNIL (www.cnil.fr).')
	. lf_txt_h('Cookies')
	. lf_txt_p('Ce site n\'utilise aucun cookie publicitaire ni de mesure d\'audience, donc aucun bandeau à accepter. Seuls des cookies techniques peuvent être déposés si tu te connectes à l\'administration.');
}
add_action('init', function () {
	if (get_option('lf_rgpd') === '1') return;
	$priv = (int) get_option('wp_page_for_privacy_policy');
	if (!$priv || !get_post($priv)) { $priv = lf_page('politique-de-confidentialite', 'Politique de confidentialité (RGPD)'); update_option('wp_page_for_privacy_policy', $priv); }
	wp_update_post(['ID' => $priv, 'post_title' => 'Politique de confidentialité (RGPD)', 'post_name' => 'politique-de-confidentialite', 'post_status' => 'publish', 'post_content' => lf_rgpd()]);
	$m = get_page_by_path('mentions-legales');
	if ($m && strpos($m->post_content, 'RGPD') === false) wp_update_post(['ID' => $m->ID, 'post_content' => $m->post_content . lf_txt_h('Données personnelles') . lf_txt_p('Voir la <a href="' . esc_url(get_permalink($priv)) . '">politique de confidentialité (RGPD)</a>.')]);
	flush_rewrite_rules();
	update_option('lf_rgpd', '1');
}, 40);

/* Correctif : date de création d'Ardéweb dans l'article déjà créé */
add_action('init', function () {
	if (get_option('lf_fix_ardeweb') === '1') return;
	$p = get_page_by_path('lentreprenariat-et-moi', OBJECT, 'post');
	if ($p && strpos($p->post_content, 'Un mois plus tard, je créais Ardéweb') !== false) {
		wp_update_post(['ID' => $p->ID, 'post_content' => str_replace('Un mois plus tard, je créais Ardéweb', 'Quelques jours plus tard, le 7 janvier 2026, je créais Ardéweb', $p->post_content)]);
	}
	update_option('lf_fix_ardeweb', '1');
}, 41);
