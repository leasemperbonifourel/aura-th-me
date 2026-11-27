<?php
/**
 * Thème Ardéweb — création web, identité visuelle, objets publicitaires, accompagnement
 */
defined('ABSPATH') || exit;

if ((($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' || ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '') === 'on') && empty($_SERVER['HTTPS'])) {
	$_SERVER['HTTPS'] = 'on';
}

define('AW_V', '2.0.0');
define('AW_EMAIL', 'ardeweb@leafourelsandco.fr');
define('AW_TEL', '06 85 19 07 62');
define('AW_RDV', 'https://calendly.com/contact-leafourelsandco/prise-de-rendez-vous');
define('AW_DOMAINE', 'ardeweb.fr');

/* Ce thème sur mesure ne doit jamais être remplacé par un thème public du même nom */
add_filter('site_transient_update_themes', function ($t) {
	if (is_object($t) && isset($t->response['ardeweb'])) unset($t->response['ardeweb']);
	return $t;
});
add_filter('http_request_args', function ($args, $url) {
	if (strpos($url, 'api.wordpress.org/themes/update-check') !== false && !empty($args['body']['themes'])) {
		$th = json_decode($args['body']['themes'], true);
		if (is_array($th)) { unset($th['themes']['ardeweb']); $args['body']['themes'] = wp_json_encode($th); }
	}
	return $args;
}, 10, 2);

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
	add_theme_support('responsive-embeds');
	add_image_size('aw-carte', 900, 640, true);
});

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('aw-fonts', 'https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Manrope:wght@400;600&display=swap', [], null);
	wp_enqueue_style('ardeweb', get_stylesheet_uri(), ['aw-fonts'], AW_V . '.' . filemtime(get_stylesheet_directory() . '/style.css'));
	wp_enqueue_script('ardeweb', get_template_directory_uri() . '/assets/ardeweb.js', [], AW_V, true);
});
add_action('wp_head', function () {
	echo '<link rel="icon" href="' . esc_url(get_template_directory_uri() . '/assets/ardeweb-monogramme.svg') . '" type="image/svg+xml">' . "\n";
	echo '<meta name="theme-color" content="#F3EBE1">' . "\n";
}, 2);

function aw_url($path) {
	$p = get_page_by_path($path);
	return $p ? get_permalink($p) : home_url('/' . trim($path, '/') . '/');
}
function aw_courant($path) {
	if (!is_page()) return '';
	return get_page_uri(get_queried_object()) === $path ? ' aria-current="page"' : '';
}
function aw_logo($cls = 'logo') {
	$f = strpos($cls, 'clair') !== false ? 'ardeweb-monogramme-clair.svg' : 'ardeweb-monogramme.svg';
	return '<span class="' . esc_attr($cls) . '"><img src="' . esc_url(get_template_directory_uri() . '/assets/' . $f) . '" alt="" width="64" height="37"><span class="mot">Ardéweb</span></span>';
}
function aw_diagonale($cls = 'diagonale') {
	return '<svg class="' . esc_attr($cls) . '" viewBox="0 0 400 400" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><g transform="rotate(-25 200 200)"><rect x="-200" y="40" width="800" height="34" fill="#D4B190"/><rect x="-200" y="112" width="800" height="34" fill="#995510"/><rect x="-200" y="184" width="800" height="34" fill="#995510"/><rect x="-200" y="256" width="800" height="34" fill="#D4B190"/><rect x="-200" y="328" width="800" height="34" fill="#995510"/></g></svg>';
}

/* Pôles d'activité (utilisés sur plusieurs pages) */
function aw_poles() {
	return [
		'creation-de-sites' => ['Création de sites', 'Sites vitrines, boutiques en ligne et refontes, pensés pour vos clients et faciles à faire vivre.', '01', 'À partir de 690 € TTC'],
		'identite-visuelle' => ['Identité visuelle', 'Logo, charte graphique et supports imprimés : une image cohérente, de la carte de visite au site.', '02', 'À partir de 290 € TTC'],
		'objets-publicitaires' => ['Objets publicitaires', 'Textile, goodies et supports personnalisés à vos couleurs, pour marquer les esprits.', '03', 'À partir de 0,60 € TTC l\'unité'],
		'accompagnement' => ['Accompagnement', 'Hébergement, maintenance, référencement et réseaux sociaux : on reste à vos côtés après la mise en ligne.', '04', 'À partir de 49 € TTC / mois'],
	];
}

/* Réalisations : contenu ajoutable depuis WordPress */
add_action('init', function () {
	register_post_type('realisation', [
		'labels' => ['name' => 'Réalisations', 'singular_name' => 'Réalisation', 'add_new' => 'Ajouter', 'add_new_item' => 'Ajouter une réalisation', 'edit_item' => 'Modifier la réalisation', 'all_items' => 'Toutes les réalisations', 'menu_name' => 'Réalisations'],
		'public' => true, 'has_archive' => false, 'rewrite' => ['slug' => 'realisation'], 'menu_icon' => 'dashicons-portfolio',
		'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'], 'show_in_rest' => true,
	]);
	register_post_meta('realisation', 'aw_lien', ['type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'esc_url_raw', 'auth_callback' => function () { return current_user_can('edit_posts'); }]);
	register_post_meta('realisation', 'aw_type', ['type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field', 'auth_callback' => function () { return current_user_can('edit_posts'); }]);
});
add_action('add_meta_boxes', function () {
	add_meta_box('aw_infos', 'Infos de la réalisation', function ($post) {
		wp_nonce_field('aw_meta', 'aw_meta_n');
		echo '<p><label>Type de projet (ex. : Site vitrine · Identité visuelle)<br><input type="text" name="aw_type" value="' . esc_attr(get_post_meta($post->ID, 'aw_type', true)) . '" style="width:100%"></label></p>';
		echo '<p><label>Lien vers le site (facultatif)<br><input type="url" name="aw_lien" value="' . esc_attr(get_post_meta($post->ID, 'aw_lien', true)) . '" style="width:100%" placeholder="https://"></label></p>';
		echo '<p class="description">Le résumé (extrait) s\'affiche sur la carte ; l\'image mise en avant sert de visuel.</p>';
	}, 'realisation', 'side');
});
add_action('save_post_realisation', function ($id) {
	if (!isset($_POST['aw_meta_n']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['aw_meta_n'])), 'aw_meta') || !current_user_can('edit_post', $id)) return;
	update_post_meta($id, 'aw_type', sanitize_text_field(wp_unslash($_POST['aw_type'] ?? '')));
	update_post_meta($id, 'aw_lien', esc_url_raw(wp_unslash($_POST['aw_lien'] ?? '')));
});
function aw_realisations($n = -1) {
	$q = new WP_Query(['post_type' => 'realisation', 'posts_per_page' => $n, 'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC']]);
	if (!$q->have_posts()) { echo '<p class="petit">Les réalisations arrivent bientôt.</p>'; return; }
	echo '<div class="reals">';
	$i = 0;
	while ($q->have_posts()) {
		$q->the_post(); $i++;
		$lien = get_post_meta(get_the_ID(), 'aw_lien', true);
		$type = get_post_meta(get_the_ID(), 'aw_type', true);
		echo '<article class="real">';
		echo '<div class="real-visuel v' . (($i - 1) % 4 + 1) . '">';
		if (has_post_thumbnail()) the_post_thumbnail('aw-carte');
		else echo '<span class="real-nom">' . esc_html(get_the_title()) . '</span>';
		echo '</div><div class="real-texte">';
		if ($type) echo '<p class="sur">' . esc_html($type) . '</p>';
		echo '<h3>' . esc_html(get_the_title()) . '</h3>';
		if (has_excerpt()) echo '<p>' . esc_html(get_the_excerpt()) . '</p>';
		if ($lien) echo '<a class="fleche" href="' . esc_url($lien) . '" target="_blank" rel="noopener">Voir le site <span aria-hidden="true">↗</span></a>';
		echo '</div></article>';
	}
	echo '</div>';
	wp_reset_postdata();
}

/* Formulaire de devis */
add_action('admin_post_nopriv_aw_devis', 'aw_devis');
add_action('admin_post_aw_devis', 'aw_devis');
function aw_devis() {
	$retour = remove_query_arg('envoi', wp_get_referer() ?: home_url('/'));
	if (!isset($_POST['_aw']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_aw'])), 'aw_devis') || !empty($_POST['site_web_hp'])) {
		wp_safe_redirect(add_query_arg('envoi', 'erreur', $retour) . '#formulaire'); exit;
	}
	$nom = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
	$email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	$ok = false;
	if ($nom && is_email($email)) {
		$corps = "Demande de devis Ardéweb\n\nNom : $nom\nE-mail : $email\n";
		foreach (['structure' => 'Structure', 'telephone' => 'Téléphone', 'budget' => 'Budget', 'delai' => 'Délai souhaité', 'existant' => 'Site actuel'] as $k => $l) {
			$v = sanitize_text_field(wp_unslash($_POST[$k] ?? ''));
			if ($v !== '') $corps .= "$l : $v\n";
		}
		$besoins = array_map('sanitize_text_field', (array) wp_unslash($_POST['besoins'] ?? []));
		if ($besoins) $corps .= 'Besoins : ' . implode(', ', $besoins) . "\n";
		$msg = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
		if ($msg !== '') $corps .= "\nProjet :\n$msg\n";
		$ok = wp_mail(AW_EMAIL, "[Ardéweb] Demande de devis — $nom", $corps, ['Reply-To: ' . $nom . ' <' . $email . '>']);
	}
	wp_safe_redirect(add_query_arg('envoi', $ok ? 'ok' : 'erreur', $retour) . '#formulaire'); exit;
}

/* Mise en place automatique */
function aw_page($slug, $titre, $contenu = '') {
	$p = get_page_by_path($slug);
	if ($p) return $p->ID;
	return wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $titre, 'post_content' => $contenu]);
}
add_action('init', function () {
	if (get_option('aw_setup') === AW_V) return;
	$accueil = aw_page('accueil', 'Accueil');
	foreach (aw_poles() as $slug => $p) aw_page($slug, $p[0]);
	aw_page('realisations', 'Réalisations');
	aw_page('tarifs', 'Tarifs');
	aw_page('devis', 'Demander un devis');
	aw_page('a-propos', 'À propos');
	aw_page('mentions-legales', 'Mentions légales', aw_texte('mentions'));
	$priv = (int) get_option('wp_page_for_privacy_policy');
	if ($priv && get_post($priv)) wp_update_post(['ID' => $priv, 'post_title' => 'Politique de confidentialité', 'post_name' => 'politique-de-confidentialite', 'post_status' => 'publish', 'post_content' => aw_texte('confidentialite')]);
	update_option('show_on_front', 'page');
	update_option('page_on_front', $accueil);
	update_option('blogname', 'Ardéweb');
	update_option('blogdescription', 'Création web, identité visuelle et objets publicitaires en Ardèche');
	update_option('timezone_string', 'Europe/Paris');
	update_option('date_format', 'j F Y');
	update_option('default_comment_status', 'closed');
	update_option('permalink_structure', '/%postname%/');
	$p = get_post(1);
	if ($p && $p->post_type === 'post' && in_array($p->post_name, ['hello-world', 'bonjour-tout-le-monde'], true)) wp_delete_post(1, true);
	foreach (['sample-page', 'page-d-exemple'] as $s) { $x = get_page_by_path($s); if ($x) wp_delete_post($x->ID, true); }
	// Réalisations de départ
	$depart = [
		['Aura', 'Site vitrine & boutique en ligne', 'Un site à deux univers pour une marque de parfums d\'inspiration et un concept store : vitrine parfums, boutique WooCommerce, espace client et programme de fidélité.', 'https://women-liberty.fr'],
		['Léa FOURELS & CO', 'Site vitrine · Identité visuelle', 'Le site et la charte graphique d\'un groupe ardéchois réunissant création web, vente et engagement solidaire.', 'https://leafourelsandco.fr'],
	];
	foreach ($depart as $i => $r) {
		if (get_page_by_path(sanitize_title($r[0]), OBJECT, 'realisation')) continue;
		$id = wp_insert_post(['post_type' => 'realisation', 'post_status' => 'publish', 'post_title' => $r[0], 'post_excerpt' => $r[2], 'menu_order' => $i]);
		if ($id && !is_wp_error($id)) { update_post_meta($id, 'aw_type', $r[1]); update_post_meta($id, 'aw_lien', $r[3]); }
	}
	flush_rewrite_rules();
	update_option('aw_setup', AW_V);
}, 30);

/* Passage au domaine ardeweb.fr dès la première visite réussie en HTTPS */
add_action('init', function () {
	$hote = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
	if ($hote !== AW_DOMAINE && $hote !== 'www.' . AW_DOMAINE) return;
	if (!is_ssl()) return;
	$cible = 'https://' . AW_DOMAINE;
	if (untrailingslashit(get_option('home')) === $cible) return;
	update_option('home', $cible);
	update_option('siteurl', $cible);
	flush_rewrite_rules();
	wp_safe_redirect($cible . (strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/'), 301);
	exit;
}, 1);

function aw_texte($quoi) {
	if ($quoi === 'mentions') {
		return '<!-- wp:heading --><h2>Éditeur du site</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Ardéweb, marque de Léa FOURELS &amp; CO (LFS &amp; CO) — entreprise individuelle de Léa SEMPERBONI FOUREL<br>11 rue du Vigneau, 07300 Saint-Jean-de-Muzols<br>Immatriculée au RCS d\'Aubenas — SIRET 995 067 261 00025<br>TVA non applicable, article 293 B du CGI.<br>Contact : ' . AW_EMAIL . ' · ' . AW_TEL . '<br>Directrice de la publication : Léa S. FOUREL</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Hébergement</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Hostinger International Ltd — 61 Lordou Vironos Street, 6023 Larnaca, Chypre — www.hostinger.fr</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Propriété intellectuelle</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Les marques Ardéweb et LFS &amp; CO sont déposées. Les contenus de ce site (textes, visuels, logos) ne peuvent être reproduits sans autorisation. Les réalisations présentées appartiennent à leurs propriétaires respectifs.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Données personnelles</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Les informations envoyées par le formulaire de devis servent uniquement à répondre à votre demande. Voir notre politique de confidentialité.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Cookies</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Ce site ne dépose pas de cookie de suivi ou publicitaire. Le module de prise de rendez-vous (Calendly) peut déposer ses propres cookies lorsque vous l\'utilisez.</p><!-- /wp:paragraph -->';
	}
	return '<!-- wp:paragraph --><p>Le responsable du traitement est Léa SEMPERBONI FOUREL (Léa FOURELS &amp; CO), 11 rue du Vigneau, 07300 Saint-Jean-de-Muzols — ' . AW_EMAIL . '.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Les données recueillies</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Nom, coordonnées, structure et description de votre projet, transmis via le formulaire de devis ou lors d\'une prise de rendez-vous.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Pourquoi et combien de temps</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Pour répondre à votre demande, établir un devis et suivre votre projet. Les demandes sans suite sont conservées 3 ans au plus ; les documents commerciaux et comptables le temps exigé par la loi.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Vos droits</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Vous pouvez demander l\'accès, la rectification ou la suppression de vos données, ou vous opposer à leur traitement, en écrivant à ' . AW_EMAIL . '. Vous pouvez aussi saisir la CNIL (www.cnil.fr). Vos données ne sont ni cédées ni vendues.</p><!-- /wp:paragraph -->';
}
