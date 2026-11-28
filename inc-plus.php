<?php
/**
 * Aura — fonctionnalités : Trouver mon parfum, réservation des Mallettes, cartes cadeaux, parrainage
 */
defined('ABSPATH') || exit;

define('AURA_PARRAIN_FILLEUL', 5);   // remise offerte au filleul sur sa première commande (€)
define('AURA_PARRAIN_PARRAIN', 5);   // bon offert au parrain quand la commande du filleul est livrée (€)
define('AURA_CADEAU_MONTANTS', [25, 50, 75, 100]);

/* ---------- Mise en place ---------- */
add_action('init', function () {
	if (get_option('aura_setup_plus') === '1') return;
	$parfums = get_page_by_path('parfums');
	if ($parfums) aura_page('trouver-mon-parfum', 'Trouver mon parfum', $parfums->ID);
	flush_rewrite_rules();
	update_option('aura_setup_plus', '1');
}, 45);
add_action('init', function () {
	if (!class_exists('WooCommerce') || !did_action('woocommerce_init') || get_option('aura_setup_plus_wc') === '1') return;
	// Coupon de parrainage (validé seulement pour un filleul, voir plus bas)
	if (!wc_get_coupon_id_by_code('parrainage')) {
		$c = new WC_Coupon();
		$c->set_code('parrainage');
		$c->set_discount_type('fixed_cart');
		$c->set_amount(AURA_PARRAIN_FILLEUL);
		$c->set_usage_limit_per_user(1);
		$c->set_description('Remise de bienvenue pour un filleul (parrainage Aura)');
		$c->save();
	}
	// Produit « Carte cadeau Aura »
	if (!get_option('aura_carte_cadeau_id')) {
		$p = new WC_Product_Variable();
		$p->set_name('Carte cadeau Aura');
		$p->set_slug('carte-cadeau-aura');
		$p->set_description('Offrez un moment Aura : la carte cadeau est envoyée par e-mail avec un code à utiliser sur la boutique en ligne. Valable 12 mois.');
		$p->set_short_description('Un code cadeau envoyé par e-mail, à la personne de votre choix. Valable 12 mois.');
		$p->set_virtual(true);
		$p->set_status('publish');
		$cat = get_term_by('name', 'Idées cadeaux', 'product_cat');
		if ($cat) $p->set_category_ids([$cat->term_id]);
		$att = new WC_Product_Attribute();
		$att->set_name('Montant');
		$att->set_options(array_map(fn($m) => $m . ' €', AURA_CADEAU_MONTANTS));
		$att->set_visible(true);
		$att->set_variation(true);
		$p->set_attributes([$att]);
		$id = $p->save();
		foreach (AURA_CADEAU_MONTANTS as $m) {
			$v = new WC_Product_Variation();
			$v->set_parent_id($id);
			$v->set_attributes(['montant' => $m . ' €']);
			$v->set_regular_price($m);
			$v->set_virtual(true);
			$v->save();
		}
		WC_Product_Variable::sync($id);
		update_post_meta($id, '_aura_carte_cadeau', 1);
		update_option('aura_carte_cadeau_id', $id);
	}
	update_option('aura_setup_plus_wc', '1');
}, 46);

/* ================================================================
   1. TROUVER MON PARFUM
   ================================================================ */
function aura_familles() {
	return [
		'F' => ['Florale', 'Rose, jasmin, fleur d\'oranger : des parfums lumineux et romantiques, la famille la plus riche.', 'Pour les âmes douces qui aiment les bouquets et la féminité délicate, ou la fraîcheur d\'un jardin.'],
		'B' => ['Boisée', 'Cèdre, santal, vétiver : des parfums chauds, élégants et rassurants.', 'Pour celles et ceux qui aiment la nature, les matières brutes et une élégance discrète.'],
		'O' => ['Orientale ou ambrée', 'Vanille, épices, résines : des parfums enveloppants, sensuels et mystérieux.', 'Pour les soirées qui durent et les personnalités qui aiment laisser une empreinte.'],
		'H' => ['Hespéridée ou fraîche', 'Citron, bergamote, mandarine : des parfums vifs, pétillants et lumineux.', 'Pour l\'énergie du matin, les beaux jours et ceux qui aiment la légèreté.'],
		'G' => ['Gourmande', 'Caramel, praliné, fruits : des parfums doux et réconfortants, comme une douceur sucrée.', 'Pour les amoureux du cocooning et des parfums qui donnent envie de s\'approcher.'],
		'A' => ['Aromatique ou fougère', 'Lavande, herbes, mousse : des parfums nets, toniques et naturels.', 'Pour les esprits libres qui aiment le grand air et la simplicité.'],
	];
}
function aura_questions() {
	return [
		['Votre moment préféré de la journée ?', [['Le petit matin', 'H2A1'], ['Un après-midi ensoleillé', 'F2H1'], ['Le soir, au coin du feu', 'B2O1'], ['Une soirée qui dure', 'O2G1']]],
		['Le paysage qui vous apaise ?', [['Le bord de mer', 'H2A1'], ['Un jardin en fleurs', 'F3'], ['Une forêt', 'B2A1'], ['Un marché aux épices', 'O3']]],
		['La gourmandise qui vous fait craquer ?', [['Un sorbet citron', 'H3'], ['Un macaron à la rose', 'F2G1'], ['Une crème brûlée à la vanille', 'G2O1'], ['Un carré de chocolat noir', 'B1O1G1']]],
		['La matière que vous aimez porter ?', [['Le lin', 'H1A2'], ['La soie', 'F2O1'], ['Un pull tout doux', 'G2B1'], ['Le cuir', 'B2O1']]],
		['Les notes qui vous parlent le plus ?', [['Les agrumes', 'H3'], ['Les fleurs', 'F3'], ['La vanille et le caramel', 'G3'], ['Les bois et l\'encens', 'B2O1'], ['La lavande et les herbes', 'A3']]],
		['L\'intensité que vous préférez ?', [['Légère, près de la peau', 'H1F1A1'], ['Présente sans être envahissante', 'F1B1G1'], ['Un vrai sillage', 'O2G1B1']]],
		['Pour quelle occasion ?', [['Tous les jours', 'H1A1F1'], ['Un rendez-vous', 'O1F1G1'], ['Les grandes occasions', 'O2B1'], ['Pour offrir', 'F1G1H1']]],
	];
}

/* ================================================================
   2. RÉSERVATION DES MALLETTES VOYAGEUSES
   ================================================================ */
add_action('init', function () {
	register_post_type('reservation', [
		'labels' => ['name' => 'Mallettes', 'singular_name' => 'Réservation', 'all_items' => 'Réservations', 'edit_item' => 'Réservation de Mallette', 'menu_name' => 'Mallettes'],
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-calendar-alt', 'supports' => ['title'], 'menu_position' => 27,
	]);
});
function aura_nb_mallettes() { return max(1, (int) get_option('aura_nb_mallettes', 1)); }
function aura_jours_pris() {
	$battement = (int) get_option('aura_battement', 1); // jours de préparation entre deux prêts
	$jours = [];
	$res = get_posts(['post_type' => 'reservation', 'numberposts' => 500, 'post_status' => 'publish', 'meta_query' => [['key' => '_fin', 'value' => date('Y-m-d', strtotime('-1 day')), 'compare' => '>=']]]);
	foreach ($res as $r) {
		if (get_post_meta($r->ID, '_statut', true) === 'annulee') continue;
		$d = strtotime(get_post_meta($r->ID, '_debut', true));
		$f = strtotime(get_post_meta($r->ID, '_fin', true) . " +$battement day");
		for ($t = $d; $t <= $f; $t += DAY_IN_SECONDS) { $k = date('Y-m-d', $t); $jours[$k] = ($jours[$k] ?? 0) + 1; }
	}
	$complets = [];
	foreach ($jours as $k => $n) if ($n >= aura_nb_mallettes()) $complets[] = $k;
	foreach ((array) get_option('aura_jours_fermes', []) as $k) $complets[] = $k;
	return array_values(array_unique($complets));
}
add_action('admin_post_nopriv_aura_reserver', 'aura_reserver');
add_action('admin_post_aura_reserver', 'aura_reserver');
function aura_reserver() {
	$retour = remove_query_arg(['resa', 'du', 'au'], wp_get_referer() ?: home_url('/'));
	$err = fn($c) => wp_safe_redirect(add_query_arg('resa', $c, $retour) . '#reserver') ?: exit;
	if (!isset($_POST['_aura']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_aura'])), 'aura_reserver') || !empty($_POST['site'])) { $err('erreur'); exit; }
	$nom = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
	$email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	$debut = sanitize_text_field(wp_unslash($_POST['debut'] ?? ''));
	$duree = (int) ($_POST['duree'] ?? 0);
	if (!$nom || !is_email($email) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $debut) || !in_array($duree, [2, 3, 7, 14], true) || strtotime($debut) < strtotime('tomorrow')) { $err('erreur'); exit; }
	$fin = date('Y-m-d', strtotime($debut . ' +' . ($duree - 1) . ' day'));
	$pris = aura_jours_pris();
	for ($t = strtotime($debut); $t <= strtotime($fin); $t += DAY_IN_SECONDS) if (in_array(date('Y-m-d', $t), $pris, true)) { $err('indispo'); exit; }
	$champs = ['telephone' => 'Téléphone', 'structure' => 'Structure', 'commune' => 'Commune', 'option' => 'Option', 'message' => 'Message'];
	$id = wp_insert_post(['post_type' => 'reservation', 'post_status' => 'publish', 'post_title' => 'Mallette — ' . $nom . ' (' . date_i18n('j M', strtotime($debut)) . ' → ' . date_i18n('j M Y', strtotime($fin)) . ')']);
	update_post_meta($id, '_debut', $debut); update_post_meta($id, '_fin', $fin); update_post_meta($id, '_statut', 'confirmee');
	update_post_meta($id, '_nom', $nom); update_post_meta($id, '_email', $email);
	$detail = '';
	foreach ($champs as $k => $l) { $v = $k === 'message' ? sanitize_textarea_field(wp_unslash($_POST[$k] ?? '')) : sanitize_text_field(wp_unslash($_POST[$k] ?? '')); update_post_meta($id, '_' . $k, $v); if ($v !== '') $detail .= "$l : $v\n"; }
	$periode = 'du ' . date_i18n('l j F Y', strtotime($debut)) . ' au ' . date_i18n('l j F Y', strtotime($fin));
	wp_mail(AURA_EMAIL, "[Aura] Mallette réservée — $nom", "Nouvelle réservation confirmée automatiquement $periode.\n\nNom : $nom\nE-mail : $email\n$detail\nÀ gérer dans WordPress → Mallettes.", ['Reply-To: ' . $email]);
	wp_mail($email, 'Aura — votre Mallette Voyageuse est réservée', "Bonjour $nom,\n\nBonne nouvelle : votre Mallette Voyageuse est réservée $periode.\n\nNous vous contactons très vite pour organiser la remise de la Mallette.\n\nÀ très bientôt,\nAura — " . AURA_TEL . "\n" . AURA_EMAIL);
	wp_safe_redirect(add_query_arg(['resa' => 'ok', 'du' => $debut, 'au' => $fin], $retour) . '#reserver'); exit;
}
/* Administration des réservations */
add_action('add_meta_boxes', function () {
	add_meta_box('aura_resa', 'Réservation', function ($p) {
		wp_nonce_field('aura_resa_admin', 'aura_resa_n');
		$m = fn($k) => esc_attr(get_post_meta($p->ID, $k, true));
		echo '<p><label>Du <input type="date" name="debut" value="' . $m('_debut') . '"></label> &nbsp; <label>au <input type="date" name="fin" value="' . $m('_fin') . '"></label></p>';
		echo '<p><label>Statut <select name="statut">';
		foreach (['confirmee' => 'Confirmée', 'remise' => 'Mallette remise', 'rendue' => 'Mallette rendue', 'annulee' => 'Annulée'] as $k => $l) echo '<option value="' . $k . '"' . selected(get_post_meta($p->ID, '_statut', true), $k, false) . '>' . $l . '</option>';
		echo '</select></label></p><table class="widefat striped"><tbody>';
		foreach (['_nom' => 'Nom', '_email' => 'E-mail', '_telephone' => 'Téléphone', '_structure' => 'Structure', '_commune' => 'Commune', '_option' => 'Option', '_message' => 'Message'] as $k => $l) echo '<tr><th style="width:140px">' . $l . '</th><td>' . nl2br(esc_html(get_post_meta($p->ID, $k, true))) . '</td></tr>';
		echo '</tbody></table><p class="description">Une réservation « Annulée » libère les dates dans le calendrier du site.</p>';
	}, 'reservation', 'normal', 'high');
});
add_action('save_post_reservation', function ($id) {
	if (!isset($_POST['aura_resa_n']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['aura_resa_n'])), 'aura_resa_admin') || !current_user_can('edit_post', $id)) return;
	foreach (['debut' => '_debut', 'fin' => '_fin'] as $k => $m) { $v = sanitize_text_field(wp_unslash($_POST[$k] ?? '')); if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) update_post_meta($id, $m, $v); }
	$s = sanitize_key($_POST['statut'] ?? 'confirmee');
	if (in_array($s, ['confirmee', 'remise', 'rendue', 'annulee'], true)) update_post_meta($id, '_statut', $s);
});
add_filter('manage_reservation_posts_columns', fn($c) => ['cb' => $c['cb'], 'title' => 'Réservation', 'aura_dates' => 'Dates', 'aura_statut' => 'Statut']);
add_action('manage_reservation_posts_custom_column', function ($col, $id) {
	if ($col === 'aura_dates') echo esc_html(date_i18n('j M', strtotime(get_post_meta($id, '_debut', true))) . ' → ' . date_i18n('j M Y', strtotime(get_post_meta($id, '_fin', true))));
	if ($col === 'aura_statut') echo esc_html(['confirmee' => 'Confirmée', 'remise' => 'Remise', 'rendue' => 'Rendue', 'annulee' => 'Annulée'][get_post_meta($id, '_statut', true)] ?? '—');
}, 10, 2);
add_action('admin_menu', function () {
	add_submenu_page('edit.php?post_type=reservation', 'Réglages des Mallettes', 'Réglages', 'manage_options', 'aura-mallettes', function () {
		if (isset($_POST['aura_m']) && check_admin_referer('aura_m')) {
			update_option('aura_nb_mallettes', max(1, (int) $_POST['nb']));
			update_option('aura_battement', max(0, (int) $_POST['battement']));
			$f = array_filter(array_map('trim', explode("\n", sanitize_textarea_field(wp_unslash($_POST['fermes'] ?? '')))), fn($d) => preg_match('/^\d{4}-\d{2}-\d{2}$/', $d));
			update_option('aura_jours_fermes', array_values($f));
			echo '<div class="updated"><p>Enregistré.</p></div>';
		}
		echo '<div class="wrap"><h1>Réglages des Mallettes Voyageuses</h1><form method="post">';
		wp_nonce_field('aura_m');
		echo '<table class="form-table"><tr><th>Nombre de Mallettes disponibles</th><td><input type="number" min="1" name="nb" value="' . aura_nb_mallettes() . '" class="small-text"></td></tr>';
		echo '<tr><th>Jours de préparation entre deux prêts</th><td><input type="number" min="0" name="battement" value="' . (int) get_option('aura_battement', 1) . '" class="small-text"></td></tr>';
		echo '<tr><th>Jours indisponibles (congés…)</th><td><textarea name="fermes" rows="5" class="large-text code" placeholder="2026-12-24">' . esc_textarea(implode("\n", (array) get_option('aura_jours_fermes', []))) . '</textarea><p class="description">Une date par ligne, au format AAAA-MM-JJ.</p></td></tr></table>';
		echo '<p><button class="button button-primary" name="aura_m" value="1">Enregistrer</button></p></form></div>';
	});
});

/* ================================================================
   3. CARTES CADEAUX
   ================================================================ */
function aura_est_carte($product) {
	if (!$product) return false;
	$id = $product->is_type('variation') ? $product->get_parent_id() : $product->get_id();
	return (bool) get_post_meta($id, '_aura_carte_cadeau', true);
}
add_action('woocommerce_before_add_to_cart_button', function () {
	global $product;
	if (!aura_est_carte($product)) return;
	echo '<div class="carte-cadeau-champs"><p class="sur">Personnaliser la carte</p>';
	echo '<p class="form-row"><label>Prénom de la personne gâtée<input name="cadeau_pour" maxlength="60"></label></p>';
	echo '<p class="form-row"><label>Son e-mail (laissez vide pour la recevoir vous-même)<input type="email" name="cadeau_email"></label></p>';
	echo '<p class="form-row"><label>Votre petit mot<textarea name="cadeau_message" maxlength="400" rows="3"></textarea></label></p></div>';
});
add_filter('woocommerce_add_cart_item_data', function ($data, $pid) {
	if (!aura_est_carte(wc_get_product($pid))) return $data;
	$data['aura_cadeau'] = ['pour' => sanitize_text_field(wp_unslash($_POST['cadeau_pour'] ?? '')), 'email' => sanitize_email(wp_unslash($_POST['cadeau_email'] ?? '')), 'message' => sanitize_textarea_field(wp_unslash($_POST['cadeau_message'] ?? ''))];
	$data['unique_key'] = md5(microtime());
	return $data;
}, 10, 2);
add_filter('woocommerce_get_item_data', function ($items, $ci) {
	if (!empty($ci['aura_cadeau']['pour'])) $items[] = ['key' => 'Pour', 'value' => esc_html($ci['aura_cadeau']['pour'])];
	if (!empty($ci['aura_cadeau']['email'])) $items[] = ['key' => 'Envoyée à', 'value' => esc_html($ci['aura_cadeau']['email'])];
	return $items;
}, 10, 2);
add_action('woocommerce_checkout_create_order_line_item', function ($item, $key, $values) {
	if (empty($values['aura_cadeau'])) return;
	$item->add_meta_data('Pour', $values['aura_cadeau']['pour']);
	$item->add_meta_data('Envoyée à', $values['aura_cadeau']['email']);
	$item->add_meta_data('_aura_cadeau_message', $values['aura_cadeau']['message']);
}, 10, 3);
function aura_emettre_cartes($order_id) {
	$o = wc_get_order($order_id);
	if (!$o || !$o->is_paid()) return;
	foreach ($o->get_items() as $item) {
		$prod = $item->get_product();
		if (!aura_est_carte($prod) || $item->get_meta('_aura_codes')) continue;
		$montant = round((float) $item->get_total() / max(1, $item->get_quantity()), 2);
		$dest = $item->get_meta('Envoyée à') ?: $o->get_billing_email();
		$pour = $item->get_meta('Pour');
		$codes = [];
		for ($i = 0; $i < $item->get_quantity(); $i++) {
			$c = new WC_Coupon();
			$c->set_code('AURA-CADEAU-' . strtoupper(wp_generate_password(6, false)));
			$c->set_discount_type('fixed_cart');
			$c->set_amount($montant);
			$c->set_usage_limit(1);
			$c->set_date_expires(strtotime('+12 months'));
			$c->set_description('Carte cadeau — commande ' . $o->get_order_number());
			$c->save();
			$codes[] = $c->get_code();
		}
		$item->add_meta_data('_aura_codes', implode(', ', $codes));
		$item->save();
		$msg = $item->get_meta('_aura_cadeau_message');
		$html = '<div style="font-family:Georgia,serif;background:#FBF8F3;padding:32px;color:#2B1D18"><div style="max-width:520px;margin:0 auto;background:#fff;border:1px solid #E6DDD2;border-radius:16px;padding:32px;text-align:center">'
			. '<p style="letter-spacing:.2em;text-transform:uppercase;font:600 12px Arial;color:#A07A4F">Carte cadeau</p><h1 style="color:#662323;font-weight:400;margin:6px 0 18px">Aura</h1>'
			. ($pour ? '<p style="font-size:18px">Pour ' . esc_html($pour) . '</p>' : '')
			. ($msg ? '<p style="font-style:italic;color:#5A3E2E">« ' . nl2br(esc_html($msg)) . ' »</p>' : '')
			. '<p style="font-size:42px;margin:18px 0;color:#662323">' . wp_strip_all_tags(wc_price($montant)) . '</p>';
		foreach ($codes as $code) $html .= '<p style="font:700 20px monospace;letter-spacing:.12em;background:#F1E9DE;border-radius:10px;padding:12px">' . esc_html($code) . '</p>';
		$html .= '<p style="font:14px/1.6 Arial;color:#5A3E2E">À utiliser sur la boutique en ligne Aura, en saisissant le code au moment de payer. Valable 12 mois, en une seule fois.</p>'
			. '<p><a href="' . esc_url(wc_get_page_permalink('shop')) . '" style="display:inline-block;background:#662323;color:#fff;padding:12px 24px;border-radius:999px;text-decoration:none;font:600 14px Arial">Découvrir la boutique</a></p></div></div>';
		wp_mail($dest, 'Une carte cadeau Aura pour vous ✨', $html, ['Content-Type: text/html; charset=UTF-8']);
		if ($dest !== $o->get_billing_email()) wp_mail($o->get_billing_email(), 'Votre carte cadeau Aura est bien partie', "Bonjour,\n\nVotre carte cadeau de " . wp_strip_all_tags(wc_price($montant)) . " a été envoyée à $dest.\n\nMerci et à bientôt,\nAura");
	}
}
add_action('woocommerce_order_status_processing', 'aura_emettre_cartes');
add_action('woocommerce_order_status_completed', 'aura_emettre_cartes');
add_action('woocommerce_payment_complete', 'aura_emettre_cartes');

/* ================================================================
   4. PARRAINAGE
   ================================================================ */
function aura_code_parrain($uid) {
	$c = get_user_meta($uid, 'aura_code_parrain', true);
	if (!$c) {
		$u = get_userdata($uid);
		$base = strtoupper(remove_accents(preg_replace('/[^A-Za-z]/', '', $u->first_name ?: $u->display_name ?: 'AURA')));
		$c = substr($base ?: 'AURA', 0, 8) . '-' . strtoupper(wp_generate_password(4, false));
		update_user_meta($uid, 'aura_code_parrain', $c);
	}
	return $c;
}
function aura_uid_par_code($code) {
	$u = get_users(['meta_key' => 'aura_code_parrain', 'meta_value' => $code, 'number' => 1, 'fields' => 'ID']);
	return $u ? (int) $u[0] : 0;
}
add_action('init', function () {
	if (empty($_GET['parrain'])) return;
	$code = strtoupper(sanitize_text_field(wp_unslash($_GET['parrain'])));
	if (aura_uid_par_code($code)) setcookie('aura_parrain', $code, time() + 30 * DAY_IN_SECONDS, COOKIEPATH ?: '/', COOKIE_DOMAIN, is_ssl(), true);
	$_COOKIE['aura_parrain'] = $code;
});
function aura_filleul_eligible($email = '') {
	$code = sanitize_text_field(wp_unslash($_COOKIE['aura_parrain'] ?? ''));
	$parrain = $code ? aura_uid_par_code($code) : 0;
	if (!$parrain) return false;
	$uid = get_current_user_id();
	if ($uid && $uid === $parrain) return false;
	$pu = get_userdata($parrain);
	if ($email && $pu && strcasecmp($pu->user_email, $email) === 0) return false;
	$args = ['limit' => 1, 'status' => ['wc-processing', 'wc-completed', 'wc-on-hold'], 'return' => 'ids'];
	if ($uid) $args['customer_id'] = $uid; elseif ($email) $args['billing_email'] = $email; else return true;
	return !wc_get_orders($args);
}
add_filter('woocommerce_coupon_is_valid', function ($valid, $coupon) {
	if (strtolower($coupon->get_code()) !== 'parrainage') return $valid;
	$email = (WC()->customer) ? WC()->customer->get_billing_email() : '';
	if (!aura_filleul_eligible($email)) throw new Exception('Cette remise est réservée à la première commande d\'un filleul Aura.');
	return $valid;
}, 10, 2);
add_action('woocommerce_cart_loaded_from_session', function ($cart) {
	static $fait = false;
	if ($fait || is_admin() || empty($_COOKIE['aura_parrain']) || $cart->is_empty() || $cart->has_discount('parrainage')) return;
	$fait = true;
	if (aura_filleul_eligible()) { $cart->apply_coupon('parrainage'); wc_clear_notices(); }
});
function aura_noter_parrain($order) {
	$order = is_numeric($order) ? wc_get_order($order) : $order;
	if (!$order || !in_array('parrainage', array_map('strtolower', $order->get_coupon_codes()), true)) return;
	$code = sanitize_text_field(wp_unslash($_COOKIE['aura_parrain'] ?? ''));
	if ($code) { $order->update_meta_data('_aura_parrain', $code); $order->save(); }
}
add_action('woocommerce_checkout_order_processed', fn($id) => aura_noter_parrain($id));
add_action('woocommerce_store_api_checkout_order_processed', fn($o) => aura_noter_parrain($o));
add_action('woocommerce_order_status_completed', function ($id) {
	$o = wc_get_order($id);
	if (!$o || !$o->get_meta('_aura_parrain') || $o->get_meta('_aura_parrain_recompense')) return;
	$puid = aura_uid_par_code($o->get_meta('_aura_parrain'));
	if (!$puid || $puid === (int) $o->get_customer_id()) return;
	$code = aura_bon($puid, AURA_PARRAIN_PARRAIN, 'Bon parrainage Aura');
	$o->update_meta_data('_aura_parrain_recompense', $code); $o->save();
	update_user_meta($puid, 'aura_filleuls', (int) get_user_meta($puid, 'aura_filleuls', true) + 1);
	$pu = get_userdata($puid);
	if ($pu) wp_mail($pu->user_email, 'Merci pour votre parrainage ✨', "Bonjour,\n\nUne personne que vous avez parrainée vient de recevoir sa première commande Aura. Pour vous remercier, voici un bon de " . AURA_PARRAIN_PARRAIN . " € : $code\n\nIl vous attend aussi dans votre espace client. Valable 12 mois.\n\nMerci,\nAura");
}, 20);
add_action('woocommerce_account_dashboard', function () {
	$uid = get_current_user_id();
	$lien = add_query_arg('parrain', aura_code_parrain($uid), home_url('/'));
	$n = (int) get_user_meta($uid, 'aura_filleuls', true);
	echo '<div class="parrainage"><p class="sur">Parrainage</p><h3>Partagez Aura, soyez remercié·e</h3>';
	echo '<p>Vos proches profitent de <strong>' . AURA_PARRAIN_FILLEUL . ' € offerts</strong> sur leur première commande, et vous recevez un <strong>bon de ' . AURA_PARRAIN_PARRAIN . ' €</strong> dès qu\'ils l\'ont reçue.</p>';
	echo '<div class="lien-parrain"><input readonly value="' . esc_attr($lien) . '" aria-label="Votre lien de parrainage" onclick="this.select()"><button type="button" class="button" onclick="navigator.clipboard&&navigator.clipboard.writeText(this.previousElementSibling.value);this.textContent=\'Copié ✓\'">Copier</button></div>';
	echo '<p class="petit">' . ($n ? $n . ' filleul' . ($n > 1 ? 's' : '') . ' parrainé' . ($n > 1 ? 's' : '') . ' · merci !' : 'Partagez votre lien par message, sur les réseaux ou par e-mail.') . '</p></div>';
}, 20);

/* ---------- Mention dans les CGV ---------- */
add_action('init', function () {
	if (get_option('aura_cgv_plus') === '1') return;
	$id = (int) get_option('aura_cgv');
	$p = $id ? get_post($id) : null;
	if ($p && strpos($p->post_content, 'Cartes cadeaux') === false) {
		$add = '<!-- wp:heading --><h2>9. Cartes cadeaux</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Les cartes cadeaux sont envoyées par e-mail sous forme de code, après paiement. Elles sont valables 12 mois, utilisables en une seule fois sur la boutique en ligne, ni remboursables ni échangeables contre de l\'argent.</p><!-- /wp:paragraph -->'
			. '<!-- wp:heading --><h2>10. Parrainage</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Un client peut parrainer un proche grâce à son lien personnel. Le filleul bénéficie de ' . AURA_PARRAIN_FILLEUL . ' € de remise sur sa première commande ; le parrain reçoit un bon de ' . AURA_PARRAIN_PARRAIN . ' €, valable 12 mois, une fois la commande du filleul livrée. Le parrainage de soi-même n\'est pas possible.</p><!-- /wp:paragraph -->'
			. '<!-- wp:heading --><h2>11. Mallettes Voyageuses</h2><!-- /wp:heading --><!-- wp:paragraph --><p>La réservation en ligne d\'une Mallette Voyageuse est gratuite et confirmée par e-mail. L\'emprunteur s\'engage à restituer la Mallette complète et en bon état à la date prévue.</p><!-- /wp:paragraph -->';
		wp_update_post(['ID' => $id, 'post_content' => $p->post_content . $add]);
	}
	update_option('aura_cgv_plus', '1');
}, 47);

/* Nom du site : « Aura » quand WordPress a gardé le nom de domaine par défaut */
add_action('init', function () {
	$n = get_option('blogname');
	if ($n === '' || strpos($n, '.') !== false) update_option('blogname', 'Aura');
}, 5);

/* Visuel de la carte cadeau quand le produit n'a pas encore d'image */
add_action('init', function () {
	$id = (int) get_option('aura_carte_cadeau_id');
	if (!$id || get_option('aura_carte_img') === '1' || has_post_thumbnail($id) || !function_exists('wp_upload_dir')) return;
	$src = get_template_directory() . '/assets/carte-cadeau.jpg';
	$up = wp_upload_dir();
	if (!file_exists($src) || !empty($up['error'])) return;
	$dest = trailingslashit($up['path']) . 'carte-cadeau-aura.jpg';
	if (!copy($src, $dest)) return;
	$att = wp_insert_attachment(['post_mime_type' => 'image/jpeg', 'post_title' => 'Carte cadeau Aura', 'post_status' => 'inherit'], $dest, $id);
	if (!$att || is_wp_error($att)) return;
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata($att, wp_generate_attachment_metadata($att, $dest));
	set_post_thumbnail($id, $att);
	update_option('aura_carte_img', '1');
}, 60);

/* Mention du soutien de la Région dans les mentions légales */
add_action('init', function () {
	if (get_option('aura_soutien_region') === '1') return;
	$p = get_page_by_path('mentions-legales');
	if ($p && strpos($p->post_content, 'Auvergne-Rhône-Alpes') === false) {
		wp_update_post(['ID' => $p->ID, 'post_content' => $p->post_content . '<!-- wp:heading --><h2>Soutien</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Aura bénéficie du soutien de la Région Auvergne-Rhône-Alpes.</p><!-- /wp:paragraph -->']);
	}
	update_option('aura_soutien_region', '1');
}, 48);

/* ================================================================
   Icônes des moyens de paiement
   ================================================================ */
function aura_icones_paiement($cls = '') {
	$s = 'fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"';
	$moyens = [
		'Carte bancaire' => '<svg viewBox="0 0 32 24" ' . $s . '><rect x="2" y="3" width="28" height="18" rx="3"/><path d="M2 9h28"/><path d="M6 16h6"/><rect x="22" y="13.5" width="4.5" height="4" rx="1"/></svg>',
		'Wero' => '<span class="txt">Wero</span>',
		'Lien de paiement sécurisé' => '<svg viewBox="0 0 32 24" ' . $s . '><path d="M13.5 14.5a4 4 0 0 0 5.7 0l3.6-3.6a4 4 0 0 0-5.7-5.7l-1.4 1.4"/><path d="M18.5 9.5a4 4 0 0 0-5.7 0l-3.6 3.6a4 4 0 0 0 5.7 5.7l1.4-1.4"/></svg>',
		'Virement bancaire' => '<svg viewBox="0 0 32 24" ' . $s . '><path d="M4 9 16 3l12 6"/><path d="M5 9h22"/><path d="M8 11v7M13 11v7M19 11v7M24 11v7"/><path d="M4 21h24"/></svg>',
		'Espèces' => '<svg viewBox="0 0 32 24" ' . $s . '><rect x="2" y="5" width="28" height="14" rx="2"/><circle cx="16" cy="12" r="3.2"/><path d="M6.5 9v6M25.5 9v6"/></svg>',
	];
	$h = '<ul class="icones-paiement ' . esc_attr($cls) . '" aria-label="Moyens de paiement acceptés">';
	foreach ($moyens as $l => $svg) $h .= '<li title="' . esc_attr($l) . '">' . $svg . '<span class="sr">' . esc_html($l) . '</span></li>';
	$h .= '<li class="ic-alma" title="Paiement en 3 fois sans frais avec Alma"><span class="x3" aria-hidden="true">3×</span><img src="' . esc_url(get_template_directory_uri() . '/assets/alma.png') . '" alt="" width="44" height="12"><span class="sr">Paiement en 3 fois sans frais avec Alma</span></li>';
	return $h . '</ul>';
}
/* Sur la fiche produit, sous le bouton d'ajout au panier */
add_action('woocommerce_single_product_summary', function () {
	echo '<div class="paiement-produit"><p class="petit"><strong>Paiement sécurisé</strong> · livraison offerte partout</p>' . aura_icones_paiement() . '</div>';
}, 35);
