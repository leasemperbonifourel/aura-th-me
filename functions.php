<?php
/**
 * Thème Aura — deux univers : Parfums & Concept Store
 */
defined('ABSPATH') || exit;

// Derrière le CDN Hostinger, le HTTPS est signalé par un en-tête : on le transmet à WordPress (évite les boucles de redirection)
if ((($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' || ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '') === 'on') && empty($_SERVER['HTTPS'])) {
	$_SERVER['HTTPS'] = 'on';
}

define('AURA_V', '1.3.0');
define('AURA_EMAIL', 'contact@leafourelsandco.fr');
define('AURA_TEL', '06 85 19 07 62');
// Programme de fidélité : 1 point par euro dépensé ; chaque palier donne un bon d'achat
define('AURA_POINTS_PALIER', 100);
define('AURA_POINTS_REMISE', 5);

/* ---------- Protection : ce thème sur mesure ne doit jamais être « mis à jour » par un thème public du même nom ---------- */
add_filter('site_transient_update_themes', function ($t) {
	if (is_object($t) && isset($t->response['aura'])) unset($t->response['aura']);
	return $t;
});
add_filter('http_request_args', function ($args, $url) {
	if (strpos($url, 'api.wordpress.org/themes/update-check') !== false && !empty($args['body']['themes'])) {
		$th = json_decode($args['body']['themes'], true);
		if (is_array($th)) { unset($th['themes']['aura']); $args['body']['themes'] = wp_json_encode($th); }
	}
	return $args;
}, 10, 2);
add_filter('auto_update_theme', function ($u, $item) { return (isset($item->theme) && $item->theme === 'aura') ? false : $u; }, 10, 2);

/* ---------- Réglages du thème ---------- */
add_action('after_setup_theme', function () {
	load_theme_textdomain('aura');
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'style', 'script']);
	add_theme_support('woocommerce', ['product_grid' => ['default_columns' => 3]]);
	add_theme_support('wc-product-gallery-zoom');
	add_theme_support('wc-product-gallery-lightbox');
	add_theme_support('wc-product-gallery-slider');
	add_theme_support('responsive-embeds');
	add_theme_support('align-wide');
});

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('aura-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;1,9..144,400&family=Manrope:wght@400;500;600;700&display=swap', [], null);
	wp_enqueue_style('aura', get_stylesheet_uri(), ['aura-fonts'], AURA_V . '.' . filemtime(get_stylesheet_directory() . '/style.css'));
	wp_enqueue_script('aura', get_template_directory_uri() . '/assets/aura.js', [], AURA_V, true);
});

add_action('wp_head', function () {
	echo '<link rel="icon" href="' . esc_url(aura_asset('favicon.png')) . '" type="image/png">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url(aura_asset('apple-touch-icon.png')) . '">' . "\n";
	echo '<meta name="theme-color" content="#FBF8F3">' . "\n";
}, 2);

/* ---------- Aides ---------- */
function aura_asset($f) {
	$local = get_template_directory() . '/assets/' . $f;
	return file_exists($local) ? get_template_directory_uri() . '/assets/' . $f : home_url('/assets/' . $f);
}
function aura_url($path) {
	$p = get_page_by_path($path);
	return $p ? get_permalink($p) : home_url('/' . trim($path, '/') . '/');
}
function aura_wc_url($page) {
	if (function_exists('wc_get_page_permalink')) return wc_get_page_permalink($page);
	return home_url('/');
}
function aura_univers() {
	if (is_front_page()) return 'accueil';
	if (function_exists('is_woocommerce') && (is_woocommerce() || is_cart() || is_checkout() || is_account_page())) return 'shop';
	if (is_page()) {
		$p = get_queried_object();
		$anc = get_post_ancestors($p);
		$top = $anc ? get_post(end($anc)) : $p;
		if ($top->post_name === 'concept-store') return 'shop';
		if ($top->post_name === 'parfums') return 'parfums';
	}
	return 'neutre';
}
add_filter('body_class', function ($c) { $c[] = 'univers-' . aura_univers(); return $c; });

function aura_courant($path) {
	if (!is_page()) return '';
	$p = get_queried_object();
	return (get_page_uri($p) === $path) ? ' aria-current="page"' : '';
}
function aura_panier_nb() {
	if (function_exists('WC') && WC()->cart) return (int) WC()->cart->get_cart_contents_count();
	return 0;
}
add_filter('woocommerce_add_to_cart_fragments', function ($f) {
	$n = aura_panier_nb();
	$f['span.panier-nb'] = '<span class="panier-nb"' . ($n ? '' : ' hidden') . '>' . $n . '</span>';
	return $f;
});

/* Étoiles du logo */
function aura_etoiles($cls = 'etoiles') {
	return '<svg class="' . esc_attr($cls) . '" viewBox="0 0 64 40" aria-hidden="true"><path d="M20 4l2.6 9.4L32 16l-9.4 2.6L20 28l-2.6-9.4L8 16l9.4-2.6z"/><path d="M44 18l1.6 5.4L51 25l-5.4 1.6L44 32l-1.6-5.4L37 25l5.4-1.6z"/><path d="M50 2l1 3 3 1-3 1-1 3-1-3-3-1 3-1z"/></svg>';
}

/* ---------- Formulaires (Mallette Voyageuse, liste des parfums, contact shop) ---------- */
add_action('admin_post_nopriv_aura_form', 'aura_form');
add_action('admin_post_aura_form', 'aura_form');
function aura_form() {
	$retour = wp_get_referer() ?: home_url('/');
	$retour = remove_query_arg('envoi', $retour);
	if (!isset($_POST['_aura']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_aura'])), 'aura_form') || !empty($_POST['site'])) {
		wp_safe_redirect(add_query_arg('envoi', 'erreur', $retour) . '#formulaire'); exit;
	}
	$types = ['Réservation de la Mallette Voyageuse', 'Demande de la liste des parfums', 'Message depuis le Concept Store', 'Ma sélection « Trouver mon parfum »'];
	$types = apply_filters('aura_form_types', $types);
	$type = in_array(wp_unslash($_POST['type'] ?? ''), $types, true) ? wp_unslash($_POST['type']) : 'Message depuis le site';
	$nom = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
	$email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	$ok = false;
	if ($nom && is_email($email)) {
		$libelles = ['structure' => 'Structure', 'telephone' => 'Téléphone', 'commune' => 'Commune', 'duree' => 'Durée souhaitée', 'date' => 'Date souhaitée', 'option' => 'Option', 'envoi_par' => 'Recevoir la liste par', 'resultat' => 'Résultat du questionnaire', 'selection' => 'Sélection'];
		$corps = "$type\n\nNom : $nom\nE-mail : $email\n";
		foreach ($libelles as $k => $l) {
			$v = sanitize_text_field(wp_unslash($_POST[$k] ?? ''));
			if ($v !== '') $corps .= "$l : $v\n";
		}
		$msg = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
		if ($msg !== '') $corps .= "\nMessage :\n$msg\n";
		$ok = wp_mail(AURA_EMAIL, "[Aura] $type — $nom", $corps, ['Reply-To: ' . $nom . ' <' . $email . '>']);
	}
	wp_safe_redirect(add_query_arg('envoi', $ok ? 'ok' : 'erreur', $retour) . '#formulaire'); exit;
}
function aura_form_debut($type) {
	echo '<form id="formulaire" class="formulaire" action="' . esc_url(admin_url('admin-post.php')) . '" method="post">';
	echo '<input type="hidden" name="action" value="aura_form"><input type="hidden" name="type" value="' . esc_attr($type) . '">';
	wp_nonce_field('aura_form', '_aura', false);
	echo '<input class="hp" name="site" tabindex="-1" autocomplete="off" aria-hidden="true">';
	if (isset($_GET['envoi'])) {
		echo $_GET['envoi'] === 'ok'
			? '<p class="alerte ok">Merci, votre demande est bien partie. Nous revenons vers vous très vite.</p>'
			: '<p class="alerte ko">Votre demande n\'a pas pu être envoyée. Contactez-nous au ' . AURA_TEL . ' ou à ' . AURA_EMAIL . '.</p>';
	}
}

/* ---------- WooCommerce : présentation ---------- */
add_filter('woocommerce_show_page_title', '__return_false');
add_filter('loop_shop_columns', function () { return 3; });
add_filter('loop_shop_per_page', function () { return 12; });
add_filter('woocommerce_output_related_products_args', function ($a) { $a['posts_per_page'] = 3; $a['columns'] = 3; return $a; });
add_action('init', function () {
	remove_action('woocommerce_no_products_found', 'wc_no_products_found');
});
add_action('woocommerce_no_products_found', function () {
	echo '<div class="vide"><p class="sur">Bientôt</p><h2>Les premières pièces arrivent</h2><p>Notre sélection de petits créateurs, d\'éditions limitées et de produits de l\'Ardèche se prépare avec soin. Revenez très vite, ou suivez-nous sur Instagram <a href="https://www.instagram.com/aura.livebelieve/">@aura.livebelieve</a>.</p></div>';
});
add_filter('woocommerce_account_menu_items', function ($items) {
	$noms = ['dashboard' => 'Mon espace', 'orders' => 'Mes commandes', 'downloads' => 'Mes téléchargements', 'edit-address' => 'Mes adresses', 'edit-account' => 'Mes informations', 'customer-logout' => 'Se déconnecter'];
	foreach ($noms as $k => $v) if (isset($items[$k])) $items[$k] = $v;
	unset($items['downloads']);
	return $items;
});
add_filter('woocommerce_breadcrumb_defaults', function ($d) { $d['delimiter'] = '<span class="sep">·</span>'; $d['home'] = 'Accueil'; return $d; });

/* ---------- Programme de fidélité ---------- */
add_action('woocommerce_order_status_completed', function ($order_id) {
	$o = wc_get_order($order_id);
	if (!$o || $o->get_meta('_aura_points')) return;
	$uid = $o->get_customer_id();
	if (!$uid) return;
	$pts = (int) floor((float) $o->get_total());
	$o->update_meta_data('_aura_points', $pts);
	$o->save();
	$total = (int) get_user_meta($uid, 'aura_points', true) + $pts;
	while ($total >= AURA_POINTS_PALIER) { $total -= AURA_POINTS_PALIER; aura_bon($uid); }
	update_user_meta($uid, 'aura_points', $total);
});
function aura_bon($uid, $montant = AURA_POINTS_REMISE, $libelle = 'Bon fidélité Aura') {
	$u = get_userdata($uid);
	if (!$u) return;
	$c = new WC_Coupon();
	$c->set_code('AURA-' . strtoupper(wp_generate_password(6, false)));
	$c->set_discount_type('fixed_cart');
	$c->set_amount($montant);
	$c->set_usage_limit(1);
	$c->set_individual_use(true);
	$c->set_email_restrictions([$u->user_email]);
	$c->set_date_expires(strtotime('+12 months'));
	$c->set_description($libelle);
	$c->save();
	$bons = (array) get_user_meta($uid, 'aura_bons', true);
	$bons[] = $c->get_code();
	update_user_meta($uid, 'aura_bons', array_filter($bons));
	return $c->get_code();
}
/* Les styles par défaut de WooCommerce sont remplacés par ceux du thème */
add_filter('woocommerce_enqueue_styles', '__return_empty_array');
foreach (['orders' => 'Mes commandes', 'view-order' => 'Ma commande', 'edit-address' => 'Mes adresses', 'edit-account' => 'Mes informations', 'payment-methods' => 'Moyens de paiement', 'lost-password' => 'Mot de passe oublié'] as $ep => $titre) {
	add_filter('woocommerce_endpoint_' . $ep . '_title', fn() => $titre);
}
add_action('woocommerce_account_dashboard', function () {
	$uid = get_current_user_id();
	$pts = (int) get_user_meta($uid, 'aura_points', true);
	$pct = min(100, round($pts / AURA_POINTS_PALIER * 100));
	$dispo = [];
	foreach ((array) get_user_meta($uid, 'aura_bons', true) as $code) {
		if (!$code) continue;
		$c = new WC_Coupon($code);
		$exp = $c->get_date_expires();
		if ($c->get_id() && $c->get_usage_count() < $c->get_usage_limit() && (!$exp || $exp->getTimestamp() > time())) $dispo[] = $c;
	}
	echo '<div class="fidelite">' . aura_etoiles('etoiles') . '<p class="sur">Le Cercle Aura</p><h3>Votre fidélité</h3>';
	echo '<p class="points"><strong>' . $pts . '</strong> / ' . AURA_POINTS_PALIER . ' points</p>';
	echo '<div class="jauge"><span style="width:' . $pct . '%"></span></div>';
	echo '<p class="petit">1 € dépensé = 1 point. Tous les ' . AURA_POINTS_PALIER . ' points, un bon d\'achat de ' . AURA_POINTS_REMISE . ' € vous est offert, valable 12 mois.</p>';
	if ($dispo) {
		echo '<div class="bons"><p class="sur">Vos bons disponibles</p>';
		foreach ($dispo as $c) echo '<p class="bon"><code>' . esc_html(strtoupper($c->get_code())) . '</code> — ' . wc_price($c->get_amount()) . '</p>';
		echo '</div>';
	}
	echo '</div>';
});

/* ---------- Mise en place automatique (pages, réglages, boutique) ---------- */
function aura_page($slug, $titre, $parent = 0, $contenu = '') {
	$chemin = $parent ? get_page_uri($parent) . '/' . $slug : $slug;
	$p = get_page_by_path($chemin);
	if ($p) return $p->ID;
	return wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $titre, 'post_parent' => $parent, 'post_content' => $contenu]);
}
add_action('init', 'aura_mise_en_place', 30);
function aura_mise_en_place() {
	if (get_option('aura_setup_pages') !== AURA_V) {
		$accueil = aura_page('accueil', 'Accueil');
		aura_page('a-propos', 'À propos');
		$parfums = aura_page('parfums', 'Les Parfums');
		aura_page('histoire-du-parfum', 'L\'histoire du parfum', $parfums);
		aura_page('parfums-d-inspiration', 'Les parfums d\'inspiration', $parfums);
		aura_page('mallette-voyageuse', 'La Mallette Voyageuse', $parfums);
		aura_page('liste-des-parfums', 'Recevoir la liste des parfums', $parfums);
		aura_page('concept-store', 'Le Concept Store');
		aura_page('mentions-legales', 'Mentions légales', 0, aura_texte('mentions'));
		$cgv = aura_page('conditions-generales-de-vente', 'Conditions générales de vente', 0, aura_texte('cgv'));
		update_option('show_on_front', 'page');
		update_option('page_on_front', $accueil);
		update_option('blogdescription', 'Parfums d\'inspiration & concept store');
		update_option('timezone_string', 'Europe/Paris');
		update_option('date_format', 'j F Y');
		update_option('default_comment_status', 'closed');
		update_option('permalink_structure', '/%postname%/');
		update_option('aura_cgv', $cgv);
		// Contenus d'exemple de WordPress
		foreach (['hello-world', 'bonjour-tout-le-monde'] as $s) { $p = get_page_by_path($s, OBJECT, 'post'); if ($p) wp_delete_post($p->ID, true); }
		foreach (['sample-page', 'page-d-exemple'] as $s) { $p = get_page_by_path($s); if ($p) wp_delete_post($p->ID, true); }
		// Ancien site statique (remplacé par ce thème) — le dossier assets/ est conservé
		foreach (['index.html', 'a-propos.html', 'mallette-voyageuse.html', 'liste-des-parfums.html', 'mentions-legales.html', 'parfums.html', 'histoire-du-parfum.html', 'formulaire.php', 'default.php'] as $f) {
			if (file_exists(ABSPATH . $f)) @unlink(ABSPATH . $f);
		}
		flush_rewrite_rules();
		update_option('aura_setup_pages', AURA_V);
	}
	if (class_exists('WooCommerce') && get_option('aura_setup_wc') !== AURA_V && did_action('woocommerce_init')) {
		$o = [
			'woocommerce_currency' => 'EUR', 'woocommerce_currency_pos' => 'right_space',
			'woocommerce_price_thousand_sep' => ' ', 'woocommerce_price_decimal_sep' => ',', 'woocommerce_price_num_decimals' => 2,
			'woocommerce_default_country' => 'FR:07', 'woocommerce_store_address' => '11 rue du Vigneau', 'woocommerce_store_city' => 'Saint-Jean-de-Muzols', 'woocommerce_store_postcode' => '07300',
			'woocommerce_calc_taxes' => 'no', 'woocommerce_prices_include_tax' => 'yes',
			'woocommerce_enable_guest_checkout' => 'yes', 'woocommerce_enable_checkout_login_reminder' => 'yes',
			'woocommerce_enable_signup_and_login_from_checkout' => 'yes', 'woocommerce_enable_myaccount_registration' => 'yes',
			'woocommerce_registration_generate_password' => 'yes',
			'woocommerce_weight_unit' => 'kg', 'woocommerce_dimension_unit' => 'cm',
			'woocommerce_coming_soon' => 'no', 'woocommerce_store_pages_only' => 'no',
			'woocommerce_email_from_name' => 'Aura', 'woocommerce_email_from_address' => AURA_EMAIL,
			'woocommerce_email_base_color' => '#5A3E2E', 'woocommerce_email_background_color' => '#FBF8F3', 'woocommerce_email_body_background_color' => '#FFFFFF', 'woocommerce_email_text_color' => '#2B1D18',
			'woocommerce_allow_tracking' => 'no', 'woocommerce_show_marketplace_suggestions' => 'no',
		];
		foreach ($o as $k => $v) update_option($k, $v);
		if ($cgv = get_option('aura_cgv')) update_option('woocommerce_terms_page_id', $cgv);
		// Catégories du concept store
		foreach (['Petits créateurs', 'Éditions limitées', 'Made in Ardèche', 'Maison & art de vivre', 'Idées cadeaux'] as $cat) {
			if (!term_exists($cat, 'product_cat')) wp_insert_term($cat, 'product_cat');
		}
		// Livraison offerte partout
		if (class_exists('WC_Shipping_Zone')) {
			$zones = WC_Shipping_Zones::get_zones();
			$fr = null;
			foreach ($zones as $z) if ($z['zone_name'] === 'France') $fr = new WC_Shipping_Zone($z['id']);
			if (!$fr) { $fr = new WC_Shipping_Zone(); $fr->set_zone_name('France'); $fr->add_location('FR', 'country'); $fr->save(); }
			foreach ([$fr, new WC_Shipping_Zone(0)] as $zone) {
				$a = false;
				foreach ($zone->get_shipping_methods() as $m) if ($m->id === 'free_shipping') $a = true;
				if (!$a) $zone->add_shipping_method('free_shipping');
			}
		}
		// Virement bancaire (les coordonnées bancaires sont à saisir dans WooCommerce > Réglages > Paiements)
		if (!get_option('woocommerce_bacs_settings')) {
			update_option('woocommerce_bacs_settings', ['enabled' => 'yes', 'title' => 'Virement bancaire', 'description' => 'Votre commande est préparée dès réception du virement.', 'instructions' => 'Merci d\'indiquer votre numéro de commande en référence du virement.']);
		}
		update_option('aura_setup_wc', AURA_V);
	}
}

/* Correctifs 1.0.1 : pages WooCommerce en français, article d'exemple, traductions */
add_action('init', function () {
	if (!class_exists('WooCommerce') || get_option('aura_setup_fr') === '1.0.1') return;
	$pages = ['shop' => ['Boutique', 'boutique'], 'cart' => ['Panier', 'panier'], 'checkout' => ['Commande', 'commande'], 'myaccount' => ['Mon espace', 'mon-compte']];
	foreach ($pages as $k => $v) {
		$id = (int) wc_get_page_id($k);
		if ($id > 0) wp_update_post(['ID' => $id, 'post_title' => $v[0], 'post_name' => $v[1]]);
	}
	$p = get_post(1);
	if ($p && $p->post_type === 'post' && in_array($p->post_name, ['hello-world', 'bonjour-tout-le-monde'], true)) wp_delete_post(1, true);
	$priv = (int) get_option('wp_page_for_privacy_policy');
	if ($priv && ($pp = get_post($priv)) && $pp->post_status !== 'publish') wp_update_post(['ID' => $priv, 'post_status' => 'publish', 'post_title' => 'Politique de confidentialité']);
	// Traductions françaises de WordPress, WooCommerce et des extensions
	if (!defined('WP_INSTALLING')) {
		require_once ABSPATH . 'wp-admin/includes/admin.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		wp_clean_update_cache();
		wp_update_plugins();
		$maj = wp_get_translation_updates();
		if ($maj) {
			$up = new Language_Pack_Upgrader(new Automatic_Upgrader_Skin());
			$up->bulk_upgrade($maj);
		}
	}
	flush_rewrite_rules();
	update_option('aura_setup_fr', '1.0.1');
}, 40);

/* Correctif 1.0.2 : politique de confidentialité en français */
add_action('init', function () {
	if (get_option('aura_setup_priv') === '1.0.2') return;
	$priv = (int) get_option('wp_page_for_privacy_policy');
	if ($priv && get_post($priv)) {
		wp_update_post(['ID' => $priv, 'post_title' => 'Politique de confidentialité', 'post_name' => 'politique-de-confidentialite', 'post_status' => 'publish', 'post_content' => aura_texte('confidentialite')]);
	}
	flush_rewrite_rules();
	update_option('aura_setup_priv', '1.0.2');
}, 41);

/* Passage au domaine définitif : dès la première visite réussie en HTTPS sur women-liberty.fr,
   l'adresse du site bascule sur ce domaine (preuve que le domaine et le certificat fonctionnent). */
define('AURA_DOMAINE', 'women-liberty.fr');
add_action('init', function () {
	$hote = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
	if ($hote !== AURA_DOMAINE && $hote !== 'www.' . AURA_DOMAINE) return;
	$https = is_ssl() || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') || (($_SERVER['HTTP_CF_VISITOR'] ?? '') && strpos($_SERVER['HTTP_CF_VISITOR'], 'https') !== false);
	if (!$https) return;
	$cible = 'https://' . AURA_DOMAINE;
	if (untrailingslashit(get_option('home')) === $cible) return;
	update_option('home', $cible);
	update_option('siteurl', $cible);
	flush_rewrite_rules();
	wp_safe_redirect($cible . (strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/'), 301);
	exit;
}, 1);

/* Textes juridiques (modifiables ensuite dans l'éditeur de pages) */
function aura_texte($quoi) {
	$med = 'ANM Consommation, 25 allée Rose Dieng Kuntz, 75019 Paris — contact@anmconso.com — 01 58 64 00 05';
	if ($quoi === 'confidentialite') {
		return '<!-- wp:paragraph --><p>Le responsable du traitement est Léa SEMPERBONI FOUREL (Léa FOURELS &amp; CO), 11 rue du Vigneau, 07300 Saint-Jean-de-Muzols — ' . AURA_EMAIL . '.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Les données que nous recueillons</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Nom, coordonnées, adresse de livraison, historique de commandes et points de fidélité, ainsi que les informations que vous indiquez dans nos formulaires (Mallette Voyageuse, liste des parfums).</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Pourquoi</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Pour traiter vos demandes et vos commandes, gérer votre espace client et votre fidélité, et respecter nos obligations comptables. Les paiements en ligne sont traités directement par nos prestataires de paiement sécurisé : nous n\'avons jamais accès à vos coordonnées bancaires.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Combien de temps</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Les données de compte sont conservées tant que le compte est actif, puis 3 ans sans activité. Les factures sont conservées 10 ans, comme l\'impose la loi. Les demandes envoyées par formulaire sont conservées 3 ans au plus.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Vos droits</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Vous pouvez demander l\'accès, la rectification, la suppression ou la portabilité de vos données, ou vous opposer à leur traitement, en écrivant à ' . AURA_EMAIL . '. Vous pouvez aussi saisir la CNIL (www.cnil.fr). Vos données ne sont ni cédées ni vendues.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Cookies</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Seuls les cookies nécessaires au fonctionnement du site (panier, connexion à l\'espace client) sont utilisés. Aucun cookie de suivi ou publicitaire.</p><!-- /wp:paragraph -->';
	}
	if ($quoi === 'mentions') {
		return '<!-- wp:heading --><h2>Éditeur du site</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Aura, marque de Léa FOURELS &amp; CO (LFS &amp; CO) — entreprise individuelle de Léa SEMPERBONI FOUREL<br>11 rue du Vigneau, 07300 Saint-Jean-de-Muzols<br>Immatriculée au RCS d\'Aubenas — SIRET 995 067 261 00025<br>TVA non applicable, article 293 B du CGI. Tous les prix sont indiqués TTC.<br>Contact : ' . AURA_EMAIL . ' · ' . AURA_TEL . '<br>Directrice de la publication : Léa S. FOUREL</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Hébergement</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Hostinger International Ltd — 61 Lordou Vironos Street, 6023 Larnaca, Chypre — www.hostinger.fr</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Médiation de la consommation</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>En cas de litige, vous pouvez recourir gratuitement au médiateur de la consommation : ' . $med . '.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Propriété intellectuelle</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Les marques Aura et LFS &amp; CO sont déposées. Les noms des grandes marques éventuellement cités servent uniquement de repère olfactif ; ces marques appartiennent à leurs propriétaires et ne sont pas associées à Aura.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Données personnelles</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Les informations envoyées par les formulaires et lors d\'une commande servent uniquement à traiter votre demande, votre commande et votre compte client. Elles ne sont ni cédées ni vendues. Vous pouvez demander leur accès, leur rectification ou leur suppression à ' . AURA_EMAIL . ', et saisir la CNIL (www.cnil.fr).</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Cookies</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Ce site utilise uniquement les cookies nécessaires à son fonctionnement (panier, connexion à l\'espace client). Il ne dépose pas de cookie de suivi ou publicitaire.</p><!-- /wp:paragraph -->';
	}
	return '<!-- wp:paragraph --><p>Les présentes conditions s\'appliquent à toutes les commandes passées sur la boutique en ligne Aura, marque de Léa FOURELS &amp; CO (entreprise individuelle, 11 rue du Vigneau, 07300 Saint-Jean-de-Muzols, SIRET 995 067 261 00025).</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>1. Produits</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Les produits proposés sont décrits avec le plus grand soin. Les photographies ne sont pas contractuelles. Les offres sont valables dans la limite des stocks disponibles ; les éditions limitées sont proposées en quantités restreintes.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>2. Prix</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Les prix sont indiqués en euros, toutes taxes comprises (TVA non applicable, article 293 B du CGI). La livraison est offerte. Le prix applicable est celui affiché au moment de la validation de la commande.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>3. Commande et paiement</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>La commande est validée après acceptation des présentes conditions et paiement. Le paiement se fait à la commande, par les moyens proposés lors du passage en caisse. Les paiements en ligne sont sécurisés. Un e-mail de confirmation récapitule la commande.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>4. Livraison</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Les commandes sont livrées à l\'adresse indiquée lors de la commande, en France et à l\'international grâce à nos partenaires. Le délai est indiqué à titre indicatif. En cas de colis endommagé, merci de le signaler dès réception à ' . AURA_EMAIL . '.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>5. Droit de rétractation</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Vous disposez de 14 jours à compter de la réception pour exercer votre droit de rétractation, sans avoir à vous justifier, en nous écrivant à ' . AURA_EMAIL . '. Le produit doit être retourné dans les 14 jours suivants, en parfait état. Le remboursement intervient dans les 14 jours suivant la réception du retour. Conformément à l\'article L221-28 du Code de la consommation, ce droit ne s\'applique pas aux produits descellés après la livraison qui ne peuvent être renvoyés pour des raisons d\'hygiène, ni aux produits personnalisés.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>6. Garanties</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Les produits bénéficient de la garantie légale de conformité (articles L217-3 et suivants du Code de la consommation) et de la garantie des vices cachés (articles 1641 et suivants du Code civil).</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>7. Programme de fidélité</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Les clients disposant d\'un compte cumulent 1 point par euro dépensé sur les commandes livrées. Chaque palier de ' . AURA_POINTS_PALIER . ' points donne droit à un bon d\'achat de ' . AURA_POINTS_REMISE . ' €, utilisable une fois, valable 12 mois, non échangeable contre de l\'argent.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>8. Médiation et litiges</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>En cas de litige, contactez-nous d\'abord à ' . AURA_EMAIL . '. À défaut de solution amiable, vous pouvez recourir gratuitement au médiateur de la consommation : ' . $med . '. Le droit français s\'applique.</p><!-- /wp:paragraph -->';
}

require get_template_directory() . '/inc-plus.php';
require get_template_directory() . '/inc-catalogue.php';
