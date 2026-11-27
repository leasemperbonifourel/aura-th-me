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
		. lf_txt_p('Un mois plus tard, je créais Ardéweb, puis Aura. Aujourd\'hui, je dirige ma propre entreprise, et j\'en suis fière.');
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
