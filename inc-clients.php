<?php
/**
 * Ardéweb — devis interactifs, espace client, factures et paiements
 */
defined('ABSPATH') || exit;

/* ---------- Grille tarifaire 2026 (prix TTC, TVA non applicable art. 293 B du CGI) ---------- */
function aw_grille() {
	return [
		'sites' => [
			'page-unique' => ['Page unique', 690],
			'vitrine' => ['Site vitrine (jusqu\'à 5 pages)', 1490],
			'pro' => ['Site pro (jusqu\'à 10 pages)', 2790],
			'boutique' => ['Boutique en ligne (jusqu\'à 50 produits)', 3990],
			'refonte' => ['Refonte d\'un site existant', 990],
		],
		'page_sup' => 150,
		'redaction' => 90,
		'identite' => [
			'logo' => ['Logo', 590],
			'logo-charte' => ['Logo + charte', 1490],
			'kit' => ['Kit réseaux', 290],
		],
		'objets' => [
			'stylo' => ['Stylo plastique', 0.60, 250],
			'stylo-metal' => ['Stylo métal', 2.40, 100],
			'tote' => ['Tote bag coton', 3.50, 100],
			'mug' => ['Mug céramique', 4.90, 50],
			'usb' => ['Clé USB 8 Go', 5.90, 50],
			'tshirt' => ['T-shirt coton', 8.90, 25],
			'gourde' => ['Gourde inox', 9.90, 50],
			'polo' => ['Polo', 17.90, 20],
		],
		'bat' => 45,
		'suivi' => [
			'aucun' => ['Pas de suivi', 0],
			'essentiel' => ['Essentiel', 49],
			'serenite' => ['Sérénité', 129],
		],
	];
}
function aw_euro($n) { return number_format((float) $n, (floor($n) == $n ? 0 : 2), ',', ' ') . ' €'; }

/* ---------- Rôle client, types de contenus ---------- */
add_action('init', function () {
	if (!get_role('client')) add_role('client', 'Client', ['read' => true]);
	register_post_type('devis', [
		'labels' => ['name' => 'Devis', 'singular_name' => 'Devis', 'all_items' => 'Tous les devis', 'edit_item' => 'Modifier le devis', 'add_new_item' => 'Ajouter un devis', 'menu_name' => 'Devis'],
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-clipboard', 'supports' => ['title'], 'menu_position' => 25,
	]);
	register_post_type('facture', [
		'labels' => ['name' => 'Factures', 'singular_name' => 'Facture', 'all_items' => 'Toutes les factures', 'add_new' => 'Ajouter', 'add_new_item' => 'Ajouter une facture', 'edit_item' => 'Modifier la facture', 'menu_name' => 'Factures'],
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-media-spreadsheet', 'supports' => ['title'], 'menu_position' => 26,
	]);
});
function aw_statuts_devis() { return ['recu' => 'Reçu', 'en_cours' => 'En préparation', 'envoye' => 'Devis envoyé', 'accepte' => 'Accepté', 'refuse' => 'Refusé']; }
function aw_statuts_facture() { return ['a_payer' => 'À payer', 'payee' => 'Payée', 'annulee' => 'Annulée']; }

/* Les clients ne voient pas l'administration */
add_action('admin_init', function () {
	if (wp_doing_ajax() || !is_user_logged_in()) return;
	$u = wp_get_current_user();
	if (in_array('client', (array) $u->roles, true) && !current_user_can('edit_posts')) { wp_safe_redirect(aw_url('espace-client')); exit; }
});
add_filter('show_admin_bar', function ($s) { return current_user_can('edit_posts') ? $s : false; });
add_filter('login_redirect', function ($to, $req, $user) {
	if ($user instanceof WP_User && in_array('client', (array) $user->roles, true)) return aw_url('espace-client');
	return $to;
}, 10, 3);

/* Page de connexion WordPress aux couleurs d'Ardéweb (création du mot de passe, oubli) */
add_action('login_enqueue_scripts', function () {
	$logo = esc_url(get_template_directory_uri() . '/assets/ardeweb-monogramme.svg');
	echo '<style>body.login{background:#F3EBE1;font-family:Manrope,Arial,sans-serif}#login h1 a{background:url(' . $logo . ') center/contain no-repeat;width:140px;height:80px}.login form{border:1px solid #E2D3C1;border-radius:6px;box-shadow:none}.wp-core-ui .button-primary{background:#995510;border-color:#995510;border-radius:6px}.wp-core-ui .button-primary:hover{background:#7A420C;border-color:#7A420C}.login a{color:#7A420C!important}</style>';
});
add_filter('login_headerurl', function () { return home_url('/'); });

/* ---------- Fichiers PDF protégés (factures et devis) ---------- */
function aw_dossier_prive() {
	$up = wp_upload_dir();
	$dir = trailingslashit($up['basedir']) . 'ardeweb-prive';
	if (!is_dir($dir)) {
		wp_mkdir_p($dir);
		file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n");
		file_put_contents($dir . '/index.php', '<?php // Silence');
	}
	return $dir;
}
add_action('post_edit_form_tag', function ($post) {
	if (in_array($post->post_type, ['facture', 'devis'], true)) echo ' enctype="multipart/form-data"';
});
function aw_enregistrer_pdf($post_id, $champ) {
	if (empty($_FILES[$champ]['name']) || !empty($_FILES[$champ]['error'])) return;
	$type = wp_check_filetype_and_ext($_FILES[$champ]['tmp_name'], $_FILES[$champ]['name'], ['pdf' => 'application/pdf']);
	if ($type['ext'] !== 'pdf') return;
	$nom = $post_id . '-' . wp_generate_password(16, false) . '.pdf';
	$ancien = get_post_meta($post_id, '_aw_pdf', true);
	if (move_uploaded_file($_FILES[$champ]['tmp_name'], aw_dossier_prive() . '/' . $nom)) {
		if ($ancien && file_exists(aw_dossier_prive() . '/' . basename($ancien))) @unlink(aw_dossier_prive() . '/' . basename($ancien));
		update_post_meta($post_id, '_aw_pdf', $nom);
		update_post_meta($post_id, '_aw_pdf_nom', sanitize_file_name($_FILES[$champ]['name']));
	}
}
function aw_lien_pdf($post_id) {
	return add_query_arg(['aw_pdf' => $post_id, '_n' => wp_create_nonce('aw_pdf_' . $post_id)], home_url('/'));
}
add_action('template_redirect', function () {
	if (empty($_GET['aw_pdf'])) return;
	$id = (int) $_GET['aw_pdf'];
	$post = get_post($id);
	$ok = $post && in_array($post->post_type, ['facture', 'devis'], true) && is_user_logged_in()
		&& wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_n'] ?? '')), 'aw_pdf_' . $id)
		&& ((int) get_post_meta($id, '_aw_client', true) === get_current_user_id() || current_user_can('edit_posts'));
	$f = $ok ? aw_dossier_prive() . '/' . basename((string) get_post_meta($id, '_aw_pdf', true)) : '';
	if (!$ok || !is_file($f)) { status_header(404); wp_die('Document introuvable.', 'Ardéweb', ['response' => 404]); }
	nocache_headers();
	header('Content-Type: application/pdf');
	header('Content-Disposition: inline; filename="' . (get_post_meta($id, '_aw_pdf_nom', true) ?: 'document.pdf') . '"');
	header('Content-Length: ' . filesize($f));
	readfile($f);
	exit;
});

/* ---------- Administration : fiches facture et devis ---------- */
function aw_select_clients($name, $actuel) {
	$users = get_users(['role__in' => ['client', 'subscriber', 'customer'], 'orderby' => 'display_name', 'number' => 500]);
	$h = '<select name="' . esc_attr($name) . '" style="width:100%"><option value="">— Choisir un client —</option>';
	foreach ($users as $u) $h .= '<option value="' . $u->ID . '"' . selected($actuel, $u->ID, false) . '>' . esc_html($u->display_name . ' — ' . $u->user_email) . '</option>';
	return $h . '</select>';
}
add_action('add_meta_boxes', function () {
	add_meta_box('aw_facture', 'Facture', function ($post) {
		wp_nonce_field('aw_admin', 'aw_admin_n');
		$m = fn($k) => esc_attr(get_post_meta($post->ID, $k, true));
		echo '<table class="form-table"><tbody>';
		echo '<tr><th>Client</th><td>' . aw_select_clients('aw_client', (int) get_post_meta($post->ID, '_aw_client', true)) . '<p class="description">Le client doit avoir un compte (il est créé automatiquement quand il fait une demande de devis, ou dans Comptes → Ajouter, rôle « Client »).</p></td></tr>';
		echo '<tr><th>Numéro</th><td><input name="aw_numero" value="' . $m('_aw_numero') . '" placeholder="2026-001" class="regular-text"></td></tr>';
		echo '<tr><th>Montant TTC (€)</th><td><input name="aw_montant" type="number" step="0.01" min="0" value="' . $m('_aw_montant') . '" class="small-text" style="width:140px"></td></tr>';
		echo '<tr><th>Date</th><td><input name="aw_date" type="date" value="' . $m('_aw_date') . '"> &nbsp; Échéance <input name="aw_echeance" type="date" value="' . $m('_aw_echeance') . '"></td></tr>';
		echo '<tr><th>Statut</th><td><select name="aw_statut">';
		foreach (aw_statuts_facture() as $k => $l) echo '<option value="' . $k . '"' . selected(get_post_meta($post->ID, '_aw_statut', true) ?: 'a_payer', $k, false) . '>' . $l . '</option>';
		echo '</select></td></tr>';
		echo '<tr><th>Lien de paiement CB</th><td><input name="aw_lien_cb" type="url" value="' . $m('_aw_lien_cb') . '" placeholder="https://pay.sumup.com/…" class="large-text"><p class="description">Facultatif : un lien SumUp (ou autre) affiché sur cette facture.</p></td></tr>';
		$pdf = get_post_meta($post->ID, '_aw_pdf', true);
		echo '<tr><th>PDF de la facture</th><td>' . ($pdf ? '<p><a href="' . esc_url(aw_lien_pdf($post->ID)) . '" target="_blank">Voir le PDF actuel (' . esc_html(get_post_meta($post->ID, '_aw_pdf_nom', true)) . ')</a></p>' : '') . '<input type="file" name="aw_pdf" accept="application/pdf"><p class="description">Le fichier est privé : seul le client concerné peut le télécharger depuis son espace.</p></td></tr>';
		echo '</tbody></table>';
	}, 'facture', 'normal', 'high');

	add_meta_box('aw_devis', 'Demande de devis', function ($post) {
		wp_nonce_field('aw_admin', 'aw_admin_n');
		$uid = (int) get_post_meta($post->ID, '_aw_client', true);
		$u = $uid ? get_userdata($uid) : null;
		echo '<p><strong>Client :</strong> ' . ($u ? esc_html($u->display_name . ' — ' . $u->user_email) : esc_html(get_post_meta($post->ID, '_aw_email', true))) . '</p>';
		echo '<p><strong>Estimation :</strong> ' . esc_html(aw_euro(get_post_meta($post->ID, '_aw_total', true))) . (get_post_meta($post->ID, '_aw_mensuel', true) ? ' + ' . esc_html(aw_euro(get_post_meta($post->ID, '_aw_mensuel', true))) . ' / mois' : '') . '</p>';
		echo '<pre style="white-space:pre-wrap;background:#f6f7f7;padding:12px;border-radius:4px">' . esc_html(get_post_meta($post->ID, '_aw_detail', true)) . '</pre>';
		echo '<p><label><strong>Statut</strong> <select name="aw_statut">';
		foreach (aw_statuts_devis() as $k => $l) echo '<option value="' . $k . '"' . selected(get_post_meta($post->ID, '_aw_statut', true) ?: 'recu', $k, false) . '>' . $l . '</option>';
		echo '</select></label></p>';
		echo '<p><label><strong>Montant du devis final TTC (€)</strong> <input name="aw_final" type="number" step="0.01" min="0" value="' . esc_attr(get_post_meta($post->ID, '_aw_final', true)) . '" style="width:140px"></label></p>';
		$pdf = get_post_meta($post->ID, '_aw_pdf', true);
		echo '<p><strong>PDF du devis</strong> ' . ($pdf ? '<a href="' . esc_url(aw_lien_pdf($post->ID)) . '" target="_blank">voir le PDF actuel</a> · ' : '') . '<input type="file" name="aw_pdf" accept="application/pdf"></p>';
		echo '<p class="description">Le client voit le statut, le montant final et le PDF dans son espace.</p>';
	}, 'devis', 'normal', 'high');
});
add_action('save_post', function ($id, $post) {
	if (!in_array($post->post_type, ['facture', 'devis'], true)) return;
	if (!isset($_POST['aw_admin_n']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['aw_admin_n'])), 'aw_admin') || !current_user_can('edit_post', $id) || wp_is_post_revision($id)) return;
	if ($post->post_type === 'facture') {
		update_post_meta($id, '_aw_client', (int) ($_POST['aw_client'] ?? 0));
		foreach (['aw_numero' => '_aw_numero', 'aw_date' => '_aw_date', 'aw_echeance' => '_aw_echeance'] as $k => $m) update_post_meta($id, $m, sanitize_text_field(wp_unslash($_POST[$k] ?? '')));
		update_post_meta($id, '_aw_montant', round((float) str_replace(',', '.', wp_unslash($_POST['aw_montant'] ?? 0)), 2));
		$st = sanitize_key($_POST['aw_statut'] ?? 'a_payer');
		update_post_meta($id, '_aw_statut', array_key_exists($st, aw_statuts_facture()) ? $st : 'a_payer');
		update_post_meta($id, '_aw_lien_cb', esc_url_raw(wp_unslash($_POST['aw_lien_cb'] ?? '')));
		$num = get_post_meta($id, '_aw_numero', true);
		static $titre = false;
		if ($num && $post->post_title !== 'Facture ' . $num && !$titre) {
			$titre = true;
			wp_update_post(['ID' => $id, 'post_title' => 'Facture ' . $num]);
		}
	} else {
		$st = sanitize_key($_POST['aw_statut'] ?? 'recu');
		update_post_meta($id, '_aw_statut', array_key_exists($st, aw_statuts_devis()) ? $st : 'recu');
		$fin = wp_unslash($_POST['aw_final'] ?? '');
		update_post_meta($id, '_aw_final', $fin === '' ? '' : round((float) str_replace(',', '.', $fin), 2));
	}
	aw_enregistrer_pdf($id, 'aw_pdf');
}, 10, 2);

/* Colonnes dans les listes */
add_filter('manage_facture_posts_columns', function ($c) { return ['cb' => $c['cb'], 'title' => 'Facture', 'aw_client' => 'Client', 'aw_montant' => 'Montant', 'aw_statut' => 'Statut', 'date' => 'Ajoutée le']; });
add_filter('manage_devis_posts_columns', function ($c) { return ['cb' => $c['cb'], 'title' => 'Demande', 'aw_client' => 'Client', 'aw_montant' => 'Estimation', 'aw_statut' => 'Statut', 'date' => 'Reçue le']; });
foreach (['facture', 'devis'] as $pt) {
	add_action("manage_{$pt}_posts_custom_column", function ($col, $id) use ($pt) {
		if ($col === 'aw_client') { $u = get_userdata((int) get_post_meta($id, '_aw_client', true)); echo $u ? esc_html($u->display_name) : '—'; }
		if ($col === 'aw_montant') echo esc_html(aw_euro($pt === 'facture' ? get_post_meta($id, '_aw_montant', true) : get_post_meta($id, '_aw_total', true)));
		if ($col === 'aw_statut') { $l = $pt === 'facture' ? aw_statuts_facture() : aw_statuts_devis(); $s = get_post_meta($id, '_aw_statut', true); echo esc_html($l[$s] ?? '—'); }
	}, 10, 2);
}

/* ---------- Réglages : RIB et Stripe ---------- */
add_action('admin_menu', function () {
	add_options_page('Paiements Ardéweb', 'Paiements Ardéweb', 'manage_options', 'aw-paiements', function () {
		if (isset($_POST['aw_reglages']) && check_admin_referer('aw_reglages')) {
			foreach (['aw_rib_titulaire', 'aw_rib_iban', 'aw_rib_bic', 'aw_rib_banque', 'aw_stripe_pk'] as $k) update_option($k, sanitize_text_field(wp_unslash($_POST[$k] ?? '')));
			foreach (['aw_stripe_sk', 'aw_stripe_whsec'] as $k) { $v = sanitize_text_field(wp_unslash($_POST[$k] ?? '')); if ($v !== '' && strpos($v, '•') === false) update_option($k, $v, false); }
			echo '<div class="updated"><p>Réglages enregistrés.</p></div>';
		}
		$o = fn($k) => esc_attr(get_option($k, ''));
		$masque = fn($k) => get_option($k) ? '••••••••' . substr(get_option($k), -4) : '';
		echo '<div class="wrap"><h1>Paiements Ardéweb</h1><form method="post">';
		wp_nonce_field('aw_reglages');
		echo '<h2>Virement bancaire</h2><p>Affiché dans l\'espace client de chaque client connecté.</p><table class="form-table">';
		echo '<tr><th>Titulaire</th><td><input name="aw_rib_titulaire" value="' . $o('aw_rib_titulaire') . '" class="regular-text" placeholder="Léa S.FOUREL EI"></td></tr>';
		echo '<tr><th>IBAN</th><td><input name="aw_rib_iban" value="' . $o('aw_rib_iban') . '" class="regular-text"></td></tr>';
		echo '<tr><th>BIC</th><td><input name="aw_rib_bic" value="' . $o('aw_rib_bic') . '" class="regular-text"></td></tr>';
		echo '<tr><th>Banque</th><td><input name="aw_rib_banque" value="' . $o('aw_rib_banque') . '" class="regular-text"></td></tr></table>';
		echo '<h2>Paiement par carte en ligne (Stripe)</h2><p>Dans votre tableau de bord Stripe : Développeurs → Clés API. Laissez vide pour masquer le bouton « Payer par carte ».</p><table class="form-table">';
		echo '<tr><th>Clé secrète</th><td><input name="aw_stripe_sk" value="' . esc_attr($masque('aw_stripe_sk')) . '" class="regular-text" placeholder="sk_live_…" autocomplete="off"></td></tr>';
		echo '<tr><th>Secret du webhook (facultatif)</th><td><input name="aw_stripe_whsec" value="' . esc_attr($masque('aw_stripe_whsec')) . '" class="regular-text" placeholder="whsec_…" autocomplete="off"><p class="description">Adresse du webhook à créer dans Stripe (événement checkout.session.completed) : <code>' . esc_html(rest_url('ardeweb/v1/stripe')) . '</code></p></td></tr></table>';
		echo '<p><button class="button button-primary" name="aw_reglages" value="1">Enregistrer</button></p></form></div>';
	});
});

/* ---------- Stripe Checkout ---------- */
function aw_stripe($method, $path, $body = []) {
	$sk = get_option('aw_stripe_sk');
	if (!$sk) return new WP_Error('stripe', 'Paiement en ligne non configuré.');
	$r = wp_remote_request('https://api.stripe.com/v1/' . $path, ['method' => $method, 'timeout' => 20, 'headers' => ['Authorization' => 'Bearer ' . $sk], 'body' => $body]);
	if (is_wp_error($r)) return $r;
	$d = json_decode(wp_remote_retrieve_body($r), true);
	if (wp_remote_retrieve_response_code($r) >= 300) return new WP_Error('stripe', $d['error']['message'] ?? 'Erreur Stripe');
	return $d;
}
function aw_facture_du_client($id) {
	$p = get_post($id);
	return ($p && $p->post_type === 'facture' && $p->post_status === 'publish' && (int) get_post_meta($id, '_aw_client', true) === get_current_user_id()) ? $p : null;
}
add_action('admin_post_aw_payer', function () {
	$id = (int) ($_POST['facture'] ?? 0);
	if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_aw'] ?? '')), 'aw_payer_' . $id) || !aw_facture_du_client($id) || get_post_meta($id, '_aw_statut', true) !== 'a_payer') {
		wp_safe_redirect(add_query_arg('paiement', 'erreur', aw_url('espace-client'))); exit;
	}
	$montant = (int) round((float) get_post_meta($id, '_aw_montant', true) * 100);
	$u = wp_get_current_user();
	$s = aw_stripe('POST', 'checkout/sessions', [
		'mode' => 'payment', 'locale' => 'fr', 'customer_email' => $u->user_email, 'client_reference_id' => (string) $id,
		'metadata[facture]' => (string) $id,
		'line_items[0][quantity]' => 1, 'line_items[0][price_data][currency]' => 'eur', 'line_items[0][price_data][unit_amount]' => $montant,
		'line_items[0][price_data][product_data][name]' => 'Ardéweb — ' . get_the_title($id),
		'success_url' => add_query_arg(['paiement' => 'ok', 'session' => '{CHECKOUT_SESSION_ID}'], aw_url('espace-client')) . '#factures',
		'cancel_url' => add_query_arg('paiement', 'annule', aw_url('espace-client')) . '#factures',
	]);
	if (is_wp_error($s) || empty($s['url'])) { wp_safe_redirect(add_query_arg('paiement', 'erreur', aw_url('espace-client'))); exit; }
	update_post_meta($id, '_aw_stripe_session', sanitize_text_field($s['id']));
	wp_redirect($s['url']); exit;
});
function aw_marquer_payee($id, $source) {
	if (get_post_meta($id, '_aw_statut', true) === 'payee') return;
	update_post_meta($id, '_aw_statut', 'payee');
	update_post_meta($id, '_aw_paye_le', current_time('mysql'));
	update_post_meta($id, '_aw_paye_par', $source);
	wp_mail(AW_EMAIL, '[Ardéweb] ' . get_the_title($id) . ' payée par carte', get_the_title($id) . ' a été réglée en ligne (' . aw_euro(get_post_meta($id, '_aw_montant', true)) . ').');
}
/* Retour de Stripe : vérification directe de la session */
add_action('template_redirect', function () {
	if (!is_page('espace-client') || ($_GET['paiement'] ?? '') !== 'ok' || empty($_GET['session']) || !is_user_logged_in()) return;
	$s = aw_stripe('GET', 'checkout/sessions/' . rawurlencode(sanitize_text_field(wp_unslash($_GET['session']))));
	if (is_wp_error($s)) return;
	$id = (int) ($s['metadata']['facture'] ?? 0);
	if (($s['payment_status'] ?? '') === 'paid' && aw_facture_du_client($id) && get_post_meta($id, '_aw_stripe_session', true) === $s['id']) aw_marquer_payee($id, 'stripe');
});
/* Webhook Stripe (facultatif) */
add_action('rest_api_init', function () {
	register_rest_route('ardeweb/v1', '/stripe', ['methods' => 'POST', 'permission_callback' => '__return_true', 'callback' => function (WP_REST_Request $r) {
		$secret = get_option('aw_stripe_whsec');
		$payload = $r->get_body();
		$sig = $r->get_header('stripe_signature');
		if (!$secret || !$sig) return new WP_REST_Response(['ok' => false], 400);
		$parts = [];
		foreach (explode(',', $sig) as $p) { [$k, $v] = array_pad(explode('=', $p, 2), 2, ''); $parts[$k][] = $v; }
		$t = $parts['t'][0] ?? '';
		$attendu = hash_hmac('sha256', $t . '.' . $payload, $secret);
		$valide = false;
		foreach ($parts['v1'] ?? [] as $v) if (hash_equals($attendu, $v)) $valide = true;
		if (!$valide || abs(time() - (int) $t) > 600) return new WP_REST_Response(['ok' => false], 400);
		$e = json_decode($payload, true);
		if (($e['type'] ?? '') === 'checkout.session.completed') {
			$o = $e['data']['object'];
			$id = (int) ($o['metadata']['facture'] ?? 0);
			$p = get_post($id);
			if ($p && $p->post_type === 'facture' && ($o['payment_status'] ?? '') === 'paid' && get_post_meta($id, '_aw_stripe_session', true) === $o['id']) aw_marquer_payee($id, 'stripe');
		}
		return new WP_REST_Response(['ok' => true], 200);
	}]);
});

/* ---------- Réception d'un devis interactif ---------- */
add_action('admin_post_nopriv_aw_devis', 'aw_devis_interactif');
add_action('admin_post_aw_devis', 'aw_devis_interactif');
function aw_devis_interactif() {
	$retour = aw_url('devis');
	if (!isset($_POST['_aw']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_aw'])), 'aw_devis') || !empty($_POST['site_web_hp'])) {
		wp_safe_redirect(add_query_arg('envoi', 'erreur', $retour) . '#formulaire'); exit;
	}
	$g = aw_grille();
	$nom = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
	$email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	if (!$nom || !is_email($email)) { wp_safe_redirect(add_query_arg('envoi', 'erreur', $retour) . '#formulaire'); exit; }

	// Recalcul côté serveur de l'estimation (le navigateur ne fait foi de rien)
	$lignes = []; $total = 0; $mensuel = 0;
	$besoins = array_map('sanitize_key', (array) wp_unslash($_POST['besoins'] ?? []));
	if (in_array('site', $besoins, true)) {
		$t = sanitize_key($_POST['site_type'] ?? '');
		if (isset($g['sites'][$t])) { $lignes[] = [$g['sites'][$t][0], $g['sites'][$t][1]]; $total += $g['sites'][$t][1]; }
		$ps = max(0, min(50, (int) ($_POST['pages_sup'] ?? 0)));
		if ($ps) { $lignes[] = ["$ps page(s) supplémentaire(s)", $ps * $g['page_sup']]; $total += $ps * $g['page_sup']; }
		$re = max(0, min(50, (int) ($_POST['redaction'] ?? 0)));
		if ($re) { $lignes[] = ["Rédaction de $re page(s)", $re * $g['redaction']]; $total += $re * $g['redaction']; }
	}
	if (in_array('identite', $besoins, true)) {
		foreach (array_map('sanitize_key', (array) wp_unslash($_POST['identite'] ?? [])) as $k) if (isset($g['identite'][$k])) { $lignes[] = $g['identite'][$k]; $total += $g['identite'][$k][1]; }
	}
	if (in_array('objets', $besoins, true)) {
		foreach ((array) wp_unslash($_POST['objets'] ?? []) as $k => $q) {
			$k = sanitize_key($k); $q = (int) $q;
			if (!isset($g['objets'][$k]) || $q <= 0) continue;
			$q = max($q, $g['objets'][$k][2]);
			$lignes[] = [$g['objets'][$k][0] . " × $q", round($q * $g['objets'][$k][1], 2)];
			$total += round($q * $g['objets'][$k][1], 2) + $g['bat'];
			$lignes[] = ['Bon à tirer — ' . $g['objets'][$k][0], $g['bat']];
		}
	}
	if (in_array('suivi', $besoins, true)) {
		$s = sanitize_key($_POST['suivi'] ?? '');
		if (isset($g['suivi'][$s]) && $g['suivi'][$s][1]) { $mensuel = $g['suivi'][$s][1]; $lignes[] = ['Suivi ' . $g['suivi'][$s][0] . ' (par mois)', $mensuel]; }
	}
	$champs = ['structure' => 'Structure', 'telephone' => 'Téléphone', 'delai' => 'Délai souhaité', 'existant' => 'Site actuel'];
	$detail = '';
	foreach ($lignes as $l) $detail .= '• ' . $l[0] . ' : ' . aw_euro($l[1]) . "\n";
	$detail .= "\nEstimation : " . aw_euro($total) . ($mensuel ? ' + ' . aw_euro($mensuel) . ' / mois' : '') . "\n\n";
	foreach ($champs as $k => $l) { $v = sanitize_text_field(wp_unslash($_POST[$k] ?? '')); if ($v !== '') $detail .= "$l : $v\n"; }
	$msg = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
	if ($msg !== '') $detail .= "\nProjet :\n$msg\n";

	// Compte client
	$uid = get_current_user_id();
	$nouveau = false;
	if (!$uid) {
		$u = get_user_by('email', $email);
		if ($u) $uid = $u->ID;
		elseif (!empty($_POST['compte'])) {
			$login = sanitize_user(current(explode('@', $email)), true) ?: 'client';
			while (username_exists($login)) $login .= wp_rand(1, 9);
			$uid = wp_insert_user(['user_login' => $login, 'user_email' => $email, 'user_pass' => wp_generate_password(20), 'display_name' => $nom, 'first_name' => $nom, 'role' => 'client']);
			if (is_wp_error($uid)) $uid = 0; else { $nouveau = true; wp_new_user_notification($uid, null, 'user'); }
		}
	}
	$id = wp_insert_post(['post_type' => 'devis', 'post_status' => 'publish', 'post_title' => 'Devis — ' . $nom . (!empty($_POST['structure']) ? ' (' . sanitize_text_field(wp_unslash($_POST['structure'])) . ')' : '')]);
	if ($id && !is_wp_error($id)) {
		update_post_meta($id, '_aw_client', (int) $uid);
		update_post_meta($id, '_aw_email', $email);
		update_post_meta($id, '_aw_total', $total);
		update_post_meta($id, '_aw_mensuel', $mensuel);
		update_post_meta($id, '_aw_detail', "Nom : $nom\nE-mail : $email\n\n" . $detail);
		update_post_meta($id, '_aw_statut', 'recu');
	}
	wp_mail(AW_EMAIL, "[Ardéweb] Nouvelle demande de devis — $nom", "Nom : $nom\nE-mail : $email\n\n" . $detail . "\nÀ retrouver dans WordPress → Devis.", ['Reply-To: ' . $nom . ' <' . $email . '>']);
	wp_mail($email, 'Ardéweb — votre demande de devis', "Bonjour $nom,\n\nMerci pour votre demande. Voici le récapitulatif de votre estimation :\n\n" . $detail . "\nCette estimation est indicative : nous revenons vers vous très vite avec un devis détaillé.\nAprès validation du devis, un acompte de 30 % du montant est demandé, le solde étant réglé à la livraison.\n" . ($uid ? "\nVous pouvez suivre votre demande dans votre espace client : " . aw_url('espace-client') . "\n" : '') . "\nÀ très bientôt,\nArdéweb — " . AW_TEL);
	wp_safe_redirect(add_query_arg(['envoi' => 'ok', 'compte' => $nouveau ? '1' : '0'], $retour) . '#formulaire'); exit;
}

/* Pages personnelles : jamais mises en cache */
add_action('template_redirect', function () {
	if (is_page(['espace-client', 'devis'])) { nocache_headers(); header('Cache-Control: private, no-store, max-age=0'); }
}, 1);
