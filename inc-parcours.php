<?php
/* Mon parcours — frise chronologique complète.
   Champs : date, type, titre, texte, illustration, photo (assets/photos/), étape clé (accueil), lien */
defined('ABSPATH') || exit;
function lf_etapes() {
	return [
		['1999', 'perso', 'Naissance en Ardèche', 'Je vois le jour en septembre 1999 en Ardèche. Je grandis dans une famille modeste, élevée en grande partie par ma grand-mère.', 'maison', 'bebe-1999.jpg', true, ''],
		['Enfance', 'perso', 'L\'art, la musique, le cinéma, les livres', 'Mes premières passions, celles qui ne m\'ont jamais quittée.', 'musique', 'enfance.jpg', false, ''],
		['2005', 'perso', 'Je deviens grande sœur', 'Naissance de mon petit frère Théo, que je vois grandir avec beaucoup de tendresse. Il deviendra plus tard mon associé dans l\'aventure.', 'engagements', '', false, ''],
		['À 16 ans', 'engagement', 'Bénévole à l\'Association Grégory Lemarchal', 'J\'y apprends la valeur du temps donné aux autres, sans rien attendre en retour.', 'engagements', '', true, 'https://www.association-gregorylemarchal.org/'],
		['2017 – 2019', 'scolaire', 'Le lycée', 'L\'école n\'a pas été un long fleuve tranquille : je termine ma scolarité à la maison.', 'livre', '', false, ''],
		['2020', 'scolaire', 'Formation de webdesigner-graphiste', 'Formation qualifiante avec OpenClassrooms : je fais de ma passion pour l\'image et le web un vrai métier.', 'livre', '', true, ''],
		['2022 – 2025', 'pro', 'Salariée et intérimaire', 'Plusieurs années d\'expériences en entreprise, qui m\'ont beaucoup appris sur ce que je voulais… et ne voulais plus.', 'entreprendre', '', false, ''],
		['2024', 'engagement', 'Je rejoins ENDOFRANCE', 'Après mon diagnostic d\'endométriose, je m\'engage pour soutenir celles qui vivent avec cette maladie.', 'engagements', '', false, 'https://www.endofrance.org/'],
		['1er janvier 2026', 'perso', 'Le déclic', 'Un drame personnel me rappelle une promesse faite en voiture : « Si tu en as marre du salariat, tu prends tes affaires et tu te lances à ton compte, tu n\'as rien à perdre. »', 'cocon', '', true, ''],
		['7 janvier 2026', 'pro', 'Naissance d\'Ardéweb', 'Mon atelier de graphisme et de webdesign voit le jour : sites internet, identités visuelles et objets publicitaires.', 'entreprendre', '', true, 'https://ardeweb.fr'],
		['Février 2026', 'pro', 'Naissance d\'Aura', 'Ma marque de parfums d\'inspiration à prix doux, qui devient aussi un concept store de pièces choisies avec soin, fabriquées en France et en Europe.', 'cocon', '', false, 'https://women-liberty.fr'],
		['Mars 2026', 'pro', 'Léa FOURELS & CO', 'Je réunis mes marques, Ardéweb et Aura, au sein de mon groupe : LFS & CO. Théo me rejoint dans l\'aventure.', 'entreprendre', '', true, 'https://leafourelsandco.fr'],
		['Octobre 2026', 'engagement', 'L\'association Live & Believe', 'Avec Théo, co-président, je fonde Live & Believe, une association de LFS & CO que je préside. Elle apporte une aide d\'urgence aux personnes et aux familles en difficulté, pour l\'hébergement et l\'alimentation, avec un accompagnement social par des professionnels. Grâce à nos partenaires Carrefour et U, plus de 30 familles ont déjà été aidées.', 'engagements', '', true, ''],
		['À venir', 'pro', 'Sky & Dreamers, et une boutique', 'Mes deux premiers parfums signés Aura sortiront en mars 2027, et une boutique Aura ouvrira ses portes à Tain-l\'Hermitage. L\'histoire continue…', 'cocon', '', false, ''],
	];
}
function lf_parcours($n = 0) {
	$types = ['perso' => 'Personnel', 'scolaire' => 'Scolaire', 'pro' => 'Professionnel', 'engagement' => 'Engagement'];
	$e = lf_etapes();
	if ($n) $e = array_slice(array_values(array_filter($e, fn($x) => $x[6])), 0, $n);
	$h = '';
	if (!$n) {
		$h .= '<div class="filtres" role="group" aria-label="Filtrer le parcours"><button type="button" aria-pressed="true" data-f="tout">Tout</button>';
		foreach ($types as $k => $l) $h .= '<button type="button" aria-pressed="false" data-f="' . $k . '">' . $l . '</button>';
		$h .= '</div>';
	}
	$h .= '<ol class="frise' . ($n ? ' frise-courte' : ' frise-complete') . '">';
	foreach ($e as $i => $x) {
		$photo = $x[5] && file_exists(get_template_directory() . '/assets/photos/' . $x[5]) ? '<img class="frise-photo" src="' . esc_url(get_template_directory_uri() . '/assets/photos/' . $x[5]) . '" alt="" loading="lazy">' : '';
		$lien = $x[7] ? '<a class="fleche" href="' . esc_url($x[7]) . '" target="_blank" rel="noopener">En savoir plus ↗</a>' : '';
		$h .= '<li data-type="' . esc_attr($x[1]) . '"' . ($i % 2 ? ' class="pair"' : '') . '>' . lf_illu($x[4], 'frise-illu') . '<div class="frise-carte"><p class="frise-date">' . esc_html($x[0]) . '</p><p class="meta"><span class="puce-type t-' . esc_attr($x[1]) . '">' . esc_html($types[$x[1]]) . '</span></p><h3>' . esc_html($x[2]) . '</h3><p>' . esc_html($x[3]) . '</p>' . $lien . $photo . '</div></li>';
	}
	return $h . '</ol>';
}
