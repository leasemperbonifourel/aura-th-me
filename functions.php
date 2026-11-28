<?php
/**
 * Thème Léa FOURELS & CO — site du groupe
 */
defined('ABSPATH') || exit;

if ((($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' || ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '') === 'on') && empty($_SERVER['HTTPS'])) {
	$_SERVER['HTTPS'] = 'on';
}

define('LFS_V', '1.0.0');
define('LFS_EMAIL', 'contact@leafourelsandco.fr');
define('LFS_RECRUT', 'recrutement@leafourelsandco.fr');
define('LFS_ASSO', 'livebelieve@leafourelsandco.fr');
define('LFS_ARDEWEB', 'ardeweb@leafourelsandco.fr');
define('LFS_TEL', '06 85 19 07 62');
define('LFS_TEL_LIEN', '+33685190762');
define('LFS_WA', '33685190762');
define('LFS_RDV', 'https://calendly.com/contact-leafourelsandco/prise-de-rendez-vous');
define('LFS_DOMAINE', 'leafourelsandco.fr');
define('LFS_ADRESSE', '11 rue du Vigneau, 07300 Saint-Jean-de-Muzols');
define('LFS_RESEAUX', [
	'Instagram du groupe' => 'https://www.instagram.com/lfsco_groupe/',
	'Instagram d\'Aura' => 'https://www.instagram.com/aura.livebelieve/',
]);

/* Ce thème sur mesure ne doit jamais être remplacé par un thème public du même nom */
add_filter('site_transient_update_themes', function ($t) {
	if (is_object($t) && isset($t->response[get_stylesheet()])) unset($t->response[get_stylesheet()]);
	return $t;
});

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
	add_theme_support('responsive-embeds');
	add_image_size('lfs-carte', 900, 600, true);
});

add_action('wp_enqueue_scripts', function () {
	$css = get_template_directory() . '/style.css';
	wp_enqueue_style('lfsco', get_stylesheet_uri(), [], LFS_V . '.' . filemtime($css));
	wp_enqueue_script('lfsco', get_template_directory_uri() . '/assets/lfsco.js', [], LFS_V . '.' . filemtime(get_template_directory() . '/assets/lfsco.js'), true);
});
add_action('wp_head', function () {
	$f = get_template_directory_uri() . '/assets/fonts/';
	foreach (['cormorant-garamond-latin-500-normal', 'jost-latin-400-normal'] as $p) echo '<link rel="preload" href="' . esc_url($f . $p . '.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="icon" href="' . esc_url(lfs_img('favicon.svg')) . '" type="image/svg+xml">' . "\n";
	echo '<meta name="theme-color" content="#1f2d2a">' . "\n";
}, 1);

/* ---------- Petits outils ---------- */
function lfs_img($f) { return get_template_directory_uri() . '/assets/img/' . $f; }
function lfs_url($path) {
	$p = get_page_by_path($path);
	return $p ? get_permalink($p) : home_url('/' . trim($path, '/') . '/');
}
function lfs_courant($path) {
	if (!is_page()) return '';
	$uri = get_page_uri(get_queried_object());
	return ($uri === $path || strpos($uri, $path . '/') === 0) ? ' aria-current="page"' : '';
}
function lfs_wa($msg = 'Bonjour LFS & CO, j\'aimerais vous contacter.') {
	return 'https://wa.me/' . LFS_WA . '?text=' . rawurlencode($msg);
}
function lfs_icone($n) {
	$i = [
		'wa' => '<path d="M4.5 19.5l1.1-3.6A8 8 0 1 1 8.4 18.6z"/><path d="M9.2 8.6c.3-.6.6-.6.9-.6h.5c.2 0 .4.1.5.4l.6 1.5c.1.2 0 .5-.1.6l-.5.6c-.1.1-.1.3 0 .5.5.9 1.3 1.7 2.3 2.2.2.1.4.1.5-.1l.6-.6c.2-.2.4-.2.6-.1l1.4.7c.2.1.3.3.3.5 0 .9-.7 1.7-1.7 1.7-2.9-.1-6.3-3.3-6.3-6.3 0-.4.1-.7.4-1z" fill="currentColor" stroke="none"/>',
		'tel' => '<path d="M5 4h3l1.5 4-2 1.2a11 11 0 0 0 5.3 5.3l1.2-2 4 1.5v3a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'mail' => '<rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/>',
		'lieu' => '<path d="M12 21s-7-6.1-7-11.5A7 7 0 0 1 19 9.5C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'rdv' => '<rect x="3.5" y="5" width="17" height="15" rx="1"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'insta' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/>',
		'fleche' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'externe' => '<path d="M14 5h5v5M19 5l-8 8M18 14v5H5V6h5"/>',
		'dl' => '<path d="M12 4v11M7 10l5 5 5-5M5 20h14"/>',
	];
	return '<svg class="ic" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . ($i[$n] ?? '') . '</svg>';
}
function lfs_tete($etiquette, $titre, $intro = '', $boutons = '', $cote = '') {
	echo '<section class="page-tete"><div class="wrap' . ($cote ? ' page-tete-duo' : '') . '"><div>';
	echo '<p class="etiquette">' . esc_html($etiquette) . '</p><h1>' . wp_kses_post($titre) . '</h1>';
	if ($intro) echo '<p class="accroche">' . wp_kses_post($intro) . '</p>';
	if ($boutons) echo '<div class="actions">' . $boutons . '</div>';
	echo '</div>';
	if ($cote) echo '<div class="page-tete-cote">' . $cote . '</div>';
	echo '</div></section>';
}
function lfs_titre_section($etiquette, $titre, $lead = '', $classe = '') {
	echo '<div class="tete ' . esc_attr($classe) . '"><div><p class="etiquette">' . esc_html($etiquette) . '</p><div class="souligne"></div><h2>' . wp_kses_post($titre) . '</h2></div>';
	if ($lead) echo '<p class="lead">' . wp_kses_post($lead) . '</p>';
	echo '</div>';
}
function lfs_bouton($texte, $url, $style = 'plein', $externe = false) {
	return '<a class="bouton ' . esc_attr($style) . '" href="' . esc_url($url) . '"' . ($externe ? ' target="_blank" rel="noopener"' : '') . '>' . esc_html($texte) . ($externe ? lfs_icone('externe') : '') . '</a>';
}
function lfs_nb_offres() {
	$q = new WP_Query(['post_type' => 'offre', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_query' => [['key' => '_statut', 'value' => 'pourvue', 'compare' => '!=']]]);
	$n = 0;
	foreach ($q->posts as $id) $n += max(1, (int) get_post_meta($id, '_nb', true));
	return $n;
}

/* ---------- Référencement : description, Open Graph, données structurées ---------- */
function lfs_description() {
	if (is_singular()) {
		$d = get_post_meta(get_queried_object_id(), '_lfs_description', true);
		if ($d) return $d;
		if (has_excerpt()) return wp_strip_all_tags(get_the_excerpt());
		if (is_singular('post')) return wp_trim_words(wp_strip_all_tags(get_post_field('post_content', get_queried_object_id())), 28, '…');
	}
	return 'Léa FOURELS & CO, groupe ardéchois : Ardéweb (création web et objets publicitaires), Aura (parfums et concept store) et l\'association solidaire Live & Believe.';
}
add_action('wp_head', function () {
	$d = lfs_description();
	$t = wp_get_document_title();
	$u = is_singular() ? get_permalink() : home_url(add_query_arg([]));
	$img = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'large') : lfs_img('partage.png');
	echo '<meta name="description" content="' . esc_attr($d) . '">' . "\n";
	echo '<meta property="og:type" content="' . (is_singular('post') ? 'article' : 'website') . '"><meta property="og:site_name" content="Léa FOURELS &amp; CO">';
	echo '<meta property="og:title" content="' . esc_attr($t) . '"><meta property="og:description" content="' . esc_attr($d) . '"><meta property="og:url" content="' . esc_url($u) . '"><meta property="og:image" content="' . esc_url($img) . '"><meta property="og:locale" content="fr_FR"><meta name="twitter:card" content="summary_large_image">' . "\n";
	if (is_front_page()) {
		$org = [
			'@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'Léa FOURELS & CO', 'alternateName' => 'LFS & CO',
			'url' => home_url('/'), 'logo' => lfs_img('lfs-logo-compact.svg'), 'email' => LFS_EMAIL, 'telephone' => '+33 6 85 19 07 62',
			'foundingDate' => '2026-03-28', 'founder' => ['@type' => 'Person', 'name' => 'Léa SEMPERBONI FOUREL'],
			'address' => ['@type' => 'PostalAddress', 'streetAddress' => '11 rue du Vigneau', 'postalCode' => '07300', 'addressLocality' => 'Saint-Jean-de-Muzols', 'addressCountry' => 'FR'],
			'sameAs' => array_values(LFS_RESEAUX),
			'subOrganization' => [
				['@type' => 'Organization', 'name' => 'Ardéweb', 'url' => 'https://ardeweb.fr'],
				['@type' => 'Organization', 'name' => 'Aura', 'url' => 'https://women-liberty.fr'],
				['@type' => 'NGO', 'name' => 'Association Live & Believe'],
			],
		];
		echo '<script type="application/ld+json">' . wp_json_encode($org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
	}
}, 2);
add_filter('document_title_separator', fn() => '·');

/* Description éditable dans l'administration */
add_action('add_meta_boxes', function () {
	foreach (['page', 'post', 'offre'] as $t) add_meta_box('lfs_seo', 'Référencement', function ($p) {
		wp_nonce_field('lfs_seo', 'lfs_seo_n');
		echo '<p><label for="lfs_desc">Description pour Google et le partage (150 caractères environ)</label><textarea id="lfs_desc" name="lfs_desc" rows="3" style="width:100%">' . esc_textarea(get_post_meta($p->ID, '_lfs_description', true)) . '</textarea></p>';
	}, $t, 'side', 'low');
});
add_action('save_post', function ($id) {
	if (!isset($_POST['lfs_seo_n']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['lfs_seo_n'])), 'lfs_seo') || !current_user_can('edit_post', $id)) return;
	update_post_meta($id, '_lfs_description', sanitize_textarea_field(wp_unslash($_POST['lfs_desc'] ?? '')));
});

/* Passage au domaine leafourelsandco.fr dès la première visite réussie en HTTPS sur ce domaine */
add_action('init', function () {
	$hote = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
	if (($hote !== LFS_DOMAINE && $hote !== 'www.' . LFS_DOMAINE) || !is_ssl()) return;
	$cible = 'https://' . LFS_DOMAINE;
	if (untrailingslashit(get_option('home')) === $cible) return;
	update_option('home', $cible);
	update_option('siteurl', $cible);
	flush_rewrite_rules();
	wp_safe_redirect($cible . (strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/'), 301);
	exit;
}, 1);

/* Adresses propres : le point médian (·) devient un tiret */
add_filter('sanitize_title', fn($t) => str_replace(['·', '&#183;'], '-', $t), 1);

/* Extraits plus courts, sans « [...] » */
add_filter('excerpt_length', fn() => 26);
add_filter('excerpt_more', fn() => '…');

/* Carte d'article */
function lfs_carte_article($p) {
	$cat = get_the_category($p->ID);
	$h = '<article class="carte-article"><a href="' . esc_url(get_permalink($p)) . '">';
	$h .= '<div class="carte-visuel">' . (has_post_thumbnail($p) ? get_the_post_thumbnail($p, 'lfs-carte', ['loading' => 'lazy', 'alt' => '']) : '<img src="' . esc_url(lfs_img('lfs-embleme.svg')) . '" alt="" class="embleme" loading="lazy">') . '</div>';
	$h .= '<div class="carte-texte"><p class="meta">' . ($cat ? esc_html($cat[0]->name) . ' · ' : '') . esc_html(get_the_date('j F Y', $p)) . '</p>';
	$h .= '<h3>' . esc_html(get_the_title($p)) . '</h3><p>' . esc_html(wp_trim_words(get_the_excerpt($p), 22, '…')) . '</p><span class="lien">Lire la suite' . lfs_icone('fleche') . '</span></div></a></article>';
	return $h;
}

require get_template_directory() . '/inc/offres.php';
require get_template_directory() . '/inc/formulaires.php';
require get_template_directory() . '/inc/contenus.php';
