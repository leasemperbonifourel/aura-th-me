<?php
/* Mon parcours — frise personnelle, scolaire et professionnelle.
   Pour ajouter une photo à une étape : déposer le fichier dans assets/photos/ et indiquer son nom dans 'photo'. */
defined('ABSPATH') || exit;
function lf_etapes() {
	return [
		['1999', 'perso', 'Naissance en Ardèche', 'Je vois le jour en septembre 1999 en Ardèche. Je grandis dans une famille modeste, élevée en grande partie par ma grand-mère.', 'maison', 'bebe-1999.jpg', true],
		['Enfance', 'perso', 'L\'art, la musique, le cinéma, les livres', 'Mes premières passions, celles qui ne m\'ont jamais quittée.', 'musique', 'enfance.jpg', false],
		['2005', 'perso', 'Je deviens grande sœur', 'Naissance de mon petit frère Théo, que je vois grandir avec beaucoup de tendresse.', 'engagements', '', false],
		['À 16 ans', 'engagement', 'Bénévole à l\'Association Grégory Lemarchal', 'J\'y apprends la valeur du temps donné aux autres, sans rien attendre en retour.', 'engagements', '', true],
		['2017 – 2019', 'scolaire', 'Le lycée', 'L\'école n\'a pas été un long fleuve tranquille : je termine ma scolarité à la maison.', 'livre', '', false],
		['2020', 'scolaire', 'Formation de webdesigner-graphiste', 'Formation qualifiante avec OpenClassrooms : je fais de ma passion pour l\'image et le web un vrai métier.', 'livre', '', true],
		['Mes premières années pro', 'pro', 'Salariée et intérimaire', 'Plusieurs années d\'expériences en entreprise, qui m\'ont beaucoup appris sur ce que je voulais… et ne voulais plus.', 'entreprendre', '', false],
		['Plus tard', 'engagement', 'Je rejoins ENDOFRANCE', 'Après mon diagnostic d\'endométriose, je m\'engage pour soutenir celles qui vivent avec cette maladie.', 'engagements', '', false],
		['1er janvier 2026', 'perso', 'Le déclic', 'Un drame personnel me rappelle une promesse faite en voiture : me lancer à mon compte.', 'cocon', '', true],
		['Février 2026', 'pro', 'Naissance d\'Ardéweb', 'Mon atelier de graphisme et de webdesign voit le jour.', 'entreprendre', '', true],
		['2026', 'pro', 'Aura, puis LFS & CO', 'Ma marque de parfums et de concept store rejoint Ardéweb au sein de mon groupe, LFS & CO. Théo me rejoint dans l\'aventure.', 'entreprendre', '', false],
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
	$h .= '<ol class="frise' . ($n ? ' frise-courte' : '') . '">';
	foreach ($e as $x) {
		$photo = $x[5] && file_exists(get_template_directory() . '/assets/photos/' . $x[5]) ? '<img class="frise-photo" src="' . esc_url(get_template_directory_uri() . '/assets/photos/' . $x[5]) . '" alt="" loading="lazy">' : '';
		$h .= '<li data-type="' . esc_attr($x[1]) . '">' . lf_illu($x[4], 'frise-illu') . '<div class="frise-carte"><p class="meta"><span class="puce-type t-' . esc_attr($x[1]) . '">' . esc_html($types[$x[1]]) . '</span><span>' . esc_html($x[0]) . '</span></p><h3>' . esc_html($x[2]) . '</h3><p>' . esc_html($x[3]) . '</p>' . $photo . '</div></li>';
	}
	return $h . '</ol>';
}
