<?php
/**
 * Thème Ardéweb — création web, identité visuelle, objets publicitaires, accompagnement
 */
defined('ABSPATH') || exit;

if ((($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' || ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '') === 'on') && empty($_SERVER['HTTPS'])) {
	$_SERVER['HTTPS'] = 'on';
}

define('AW_V', '3.2.0');
define('AW_EMAIL', 'ardeweb@leafourelsandco.fr');
define('AW_TEL', '06 85 19 07 62');
define('AW_RDV', 'https://calendly.com/contact-leafourelsandco/prise-de-rendez-vous');
define('AW_DOMAINE', 'ardeweb.fr');
define('AW_WHATSAPP', '33685190762');

/* Lien WhatsApp avec message prérempli */
function aw_whatsapp($msg = 'Bonjour Ardéweb, j\'aimerais vous parler de mon projet.') {
	return 'https://wa.me/' . AW_WHATSAPP . '?text=' . rawurlencode($msg);
}
function aw_icone_whatsapp() {
	return '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 19.5l1.1-3.6A8 8 0 1 1 8.4 18.6z"/><path d="M9.2 8.6c.3-.6.6-.6.9-.6h.5c.2 0 .4.1.5.4l.6 1.5c.1.2 0 .5-.1.6l-.5.6c-.1.1-.1.3 0 .5.5.9 1.3 1.7 2.3 2.2.2.1.4.1.5-.1l.6-.6c.2-.2.4-.2.6-.1l1.4.7c.2.1.3.3.3.5 0 .9-.7 1.7-1.7 1.7-2.9-.1-6.3-3.3-6.3-6.3 0-.4.1-.7.4-1z" fill="currentColor" stroke="none"/></svg>';
}

/* Ce thème sur mesure ne doit jamais être remplacé par un thème public du même nom */
add_filter('site_transient_update_themes', function ($t) {
	if (is_object($t) && isset($t->response[get_stylesheet()])) unset($t->response[get_stylesheet()]);
	return $t;
});
add_filter('http_request_args', function ($args, $url) {
	if (strpos($url, 'api.wordpress.org/themes/update-check') !== false && !empty($args['body']['themes'])) {
		$th = json_decode($args['body']['themes'], true);
		if (is_array($th)) { unset($th['themes'][get_stylesheet()]); $args['body']['themes'] = wp_json_encode($th); }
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
		'creation-de-sites' => ['Votre site internet', 'Sur mesure, clair et lisible sur téléphone.', '01', 'dès 690 € TTC'],
		'identite-visuelle' => ['Votre identité visuelle', 'Logo, couleurs, typographies et charte.', '02', 'dès 290 € TTC'],
		'objets-publicitaires' => ['Vos objets publicitaires', 'Textile, goodies, votre logo bien imprimé.', '03', 'dès 0,60 € TTC l\'unité'],
		'accompagnement' => ['L\'accompagnement', 'Hébergement, maintenance et mises à jour.', '04', 'dès 49 € TTC / mois'],
	];
}

/* Illustration au trait : coteaux, faïsses, Rhône et soleil (brun et sable de la charte) */
function aw_paysage() {
	return '<svg class="trait-paysage" viewBox="0 0 480 560" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round">'
		. '<rect x="0" y="0" width="480" height="560" fill="#FBF8F3"/>'
		. '<circle cx="340" cy="150" r="58" fill="#D4B190" stroke="none"/>'
		. '<path d="M-10 330 C 60 250, 120 230, 190 270 S 320 330, 380 250 S 470 200, 490 230" stroke="#995510" stroke-width="3"/>'
		. '<path d="M-10 390 C 80 330, 160 320, 240 350 S 380 380, 490 310" stroke="#2A1D14" stroke-width="3"/>'
		. '<g stroke="#995510" stroke-width="2"><path d="M40 300 q 40 -14 80 0"/><path d="M30 318 q 50 -16 100 0"/><path d="M60 282 q 30 -10 60 0"/>'
		. '<path d="M300 288 q 34 -12 68 0"/><path d="M290 306 q 44 -14 88 0"/><path d="M315 270 q 24 -8 48 0"/></g>'
		. '<g stroke="#2A1D14" stroke-width="2.2"><path d="M150 312 v-34"/><path d="M150 284 c -18 -4 -24 -22 -10 -32 c 2 -16 26 -18 30 -2 c 16 6 10 30 -8 30 z" fill="#F3EBE1"/>'
		. '<path d="M420 300 v-28"/><path d="M420 278 c -14 -3 -18 -17 -8 -25 c 2 -12 20 -14 23 -2 c 12 5 8 23 -6 23 z" fill="#F3EBE1"/></g>'
		. '<path d="M-10 470 C 90 430, 170 470, 250 450 S 400 420, 490 460" stroke="#D4B190" stroke-width="10"/>'
		. '<path d="M-10 500 C 100 470, 190 505, 270 485 S 410 460, 490 495" stroke="#D4B190" stroke-width="4"/>'
		. '<g stroke="#2A1D14" stroke-width="2"><path d="M210 214 v-30 h24 v30"/><path d="M204 186 l18 -14 l18 14"/><path d="M219 214 v-12 h6 v12"/></g>'
		. '<path d="M95 120 q 10 -8 20 0 q 10 -8 20 0" stroke="#2A1D14" stroke-width="2"/><path d="M150 96 q 8 -6 16 0 q 8 -6 16 0" stroke="#2A1D14" stroke-width="2"/>'
		. '</svg>';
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

require get_template_directory() . '/inc-clients.php';
require get_template_directory() . '/inc-legal.php';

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
	aw_page('espace-client', 'Espace client');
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
