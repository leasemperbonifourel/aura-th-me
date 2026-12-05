<?php
/**
 * Aura — Catalogue interactif : fiches parfums (administration + import en masse) et données de la page Catalogue
 */
defined('ABSPATH') || exit;

define('AURA_COLLECTIONS', ['Classique', 'Prestige', 'LOVE', 'Enfants', 'Création Aura']);
define('AURA_GENRES', ['Femme', 'Homme', 'Mixte', 'Enfant']);

/* ---------- Fiches parfums ---------- */
add_action('init', function () {
	register_post_type('parfum', [
		'labels' => [
			'name' => 'Parfums', 'singular_name' => 'Parfum', 'all_items' => 'Tous les parfums', 'add_new' => 'Ajouter un parfum',
			'add_new_item' => 'Ajouter un parfum', 'edit_item' => 'Modifier le parfum', 'search_items' => 'Rechercher un parfum',
			'not_found' => 'Aucun parfum', 'menu_name' => 'Catalogue parfums', 'featured_image' => 'Photo du flacon',
			'set_featured_image' => 'Choisir la photo du flacon', 'remove_featured_image' => 'Retirer la photo',
		],
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-star-filled', 'menu_position' => 26,
		'supports' => ['title', 'excerpt', 'thumbnail', 'page-attributes'],
	]);
});

/* Première mise en place : page Catalogue + créations Aura */
add_action('init', function () {
	if (get_option('aura_setup_catalogue') === '1') return;
	aura_page('catalogue', 'Le catalogue Aura');
	foreach (['Sky', 'Dreamers'] as $i => $nom) {
		if (get_page_by_path(sanitize_title($nom), OBJECT, 'parfum')) continue;
		$id = wp_insert_post(['post_type' => 'parfum', 'post_status' => 'publish', 'post_title' => $nom, 'post_name' => sanitize_title($nom), 'menu_order' => $i,
			'post_excerpt' => 'Création signée Aura, fruit d\'un an et demi de travail. Précommandes dès le 25 décembre 2026 à 17 h, sortie le 7 mars 2027 à 12 h.']);
		if ($id && !is_wp_error($id)) {
			update_post_meta($id, '_collection', 'Création Aura');
			update_post_meta($id, '_contenances', '90 ml | 47 €');
			update_post_meta($id, '_etiquette', 'Précommande');
		}
	}
	flush_rewrite_rules();
	update_option('aura_setup_catalogue', '1');
}, 47);

function aura_parfum_champs() {
	return [
		'_ref' => ['N° / référence', 'text', 'Ex. 112. Sert à trier et à retrouver le parfum.'],
		'_genre' => ['Pour', 'select', AURA_GENRES],
		'_famille' => ['Famille olfactive', 'famille', ''],
		'_collection' => ['Collection', 'liste', AURA_COLLECTIONS],
		'_origine' => ['Fabrication', 'select', ['France', 'Europe']],
		'_tete' => ['Notes de tête', 'text', 'Ex. bergamote, poire'],
		'_coeur' => ['Notes de cœur', 'text', 'Ex. jasmin, fleur d\'oranger'],
		'_fond' => ['Notes de fond', 'text', 'Ex. vanille, patchouli'],
		'_contenances' => ['Contenances et prix', 'textarea', 'Une ligne par format, ex. « 30 ml | 15 € »'],
		'_etiquette' => ['Étiquette', 'liste', ['Nouveauté', 'Coup de cœur', 'Précommande', 'Édition limitée', 'Bientôt de retour']],
		'_inspiration' => ['Inspiration (privé)', 'text', 'Jamais affiché sur le site : uniquement pour vous retrouver dans l\'administration.'],
	];
}

add_action('add_meta_boxes', function () {
	add_meta_box('aura_parfum', 'Fiche du parfum', function ($p) {
		wp_nonce_field('aura_parfum', '_aura_parfum');
		echo '<table class="form-table" role="presentation">';
		foreach (aura_parfum_champs() as $k => [$label, $type, $opt]) {
			$v = get_post_meta($p->ID, $k, true);
			echo '<tr><th><label for="' . esc_attr($k) . '">' . esc_html($label) . '</label></th><td>';
			if ($type === 'select' || $type === 'famille') {
				$choix = $type === 'famille' ? array_map(fn($f) => $f[0], aura_familles()) : array_combine($opt, $opt);
				echo '<select id="' . esc_attr($k) . '" name="' . esc_attr($k) . '"><option value="">—</option>';
				foreach ($choix as $val => $lib) echo '<option value="' . esc_attr($val) . '"' . selected($v, $val, false) . '>' . esc_html($lib) . '</option>';
				echo '</select>';
			} elseif ($type === 'liste') {
				echo '<input class="regular-text" id="' . esc_attr($k) . '" name="' . esc_attr($k) . '" value="' . esc_attr($v) . '" list="' . esc_attr($k) . '-l"><datalist id="' . esc_attr($k) . '-l">';
				foreach ($opt as $o) echo '<option value="' . esc_attr($o) . '">';
				echo '</datalist>';
			} elseif ($type === 'textarea') {
				echo '<textarea class="large-text" rows="3" id="' . esc_attr($k) . '" name="' . esc_attr($k) . '">' . esc_textarea($v) . '</textarea><p class="description">' . esc_html($opt) . '</p>';
			} else {
				echo '<input class="regular-text" id="' . esc_attr($k) . '" name="' . esc_attr($k) . '" value="' . esc_attr($v) . '"><p class="description">' . esc_html($opt) . '</p>';
			}
			echo '</td></tr>';
		}
		echo '</table><p class="description">Le « Résumé » ci-dessous sert de description courte sur la fiche. La photo du flacon est facultative : sans photo, un flacon aux couleurs de la famille olfactive s\'affiche.</p>';
	}, 'parfum', 'normal', 'high');
});
add_action('save_post_parfum', function ($id) {
	if (!isset($_POST['_aura_parfum']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_aura_parfum'])), 'aura_parfum') || !current_user_can('edit_post', $id)) return;
	foreach (aura_parfum_champs() as $k => $c) {
		if (!isset($_POST[$k])) continue;
		$v = $c[1] === 'textarea' ? sanitize_textarea_field(wp_unslash($_POST[$k])) : sanitize_text_field(wp_unslash($_POST[$k]));
		update_post_meta($id, $k, $v);
	}
});
add_filter('manage_parfum_posts_columns', function ($c) {
	return ['cb' => $c['cb'], 'ref' => 'N°', 'title' => 'Nom', 'genre' => 'Pour', 'famille' => 'Famille', 'collection' => 'Collection', 'origine' => 'Fabrication', 'contenances' => 'Formats'];
});
add_action('manage_parfum_posts_custom_column', function ($col, $id) {
	$f = aura_familles();
	$m = ['ref' => '_ref', 'genre' => '_genre', 'collection' => '_collection', 'origine' => '_origine'];
	if (isset($m[$col])) echo esc_html(get_post_meta($id, $m[$col], true));
	if ($col === 'famille') echo esc_html($f[get_post_meta($id, '_famille', true)][0] ?? '');
	if ($col === 'contenances') echo nl2br(esc_html(get_post_meta($id, '_contenances', true)));
}, 10, 2);
// La recherche de l'administration trouve aussi le n° et l'inspiration
add_filter('posts_search', function ($search, $q) {
	global $wpdb;
	if (!is_admin() || !$q->is_main_query() || $q->get('post_type') !== 'parfum' || !($s = $q->get('s'))) return $search;
	$like = '%' . $wpdb->esc_like($s) . '%';
	$ids = $wpdb->get_col($wpdb->prepare("SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key IN ('_ref','_inspiration','_tete','_coeur','_fond') AND meta_value LIKE %s", $like));
	if (!$ids) return $search;
	return preg_replace('/^\s*AND\s*\(/', ' AND (' . $wpdb->posts . '.ID IN (' . implode(',', array_map('intval', $ids)) . ') OR ', $search, 1);
}, 10, 2);

/* ---------- Import en masse (copier-coller depuis Excel ou un tableur) ---------- */
add_action('admin_menu', function () {
	add_submenu_page('edit.php?post_type=parfum', 'Importer la liste des parfums', 'Importer une liste', 'edit_posts', 'aura-import', 'aura_import_page');
});
function aura_import_colonnes() { return ['N°', 'Nom', 'Pour', 'Famille', 'Collection', 'Fabrication', 'Notes de tête', 'Notes de cœur', 'Notes de fond', 'Contenances et prix', 'Description', 'Inspiration (privé)']; }
function aura_import_page() {
	$rapport = '';
	if (isset($_POST['aura_import']) && check_admin_referer('aura_import') && current_user_can('edit_posts')) {
		$r = aura_importer(wp_unslash($_POST['aura_import']));
		$rapport = '<div class="notice notice-success"><p>' . sprintf('%d parfum(s) ajouté(s), %d mis à jour, %d ligne(s) ignorée(s).', $r[0], $r[1], $r[2]) . '</p></div>';
	}
	echo '<div class="wrap"><h1>Importer la liste des parfums</h1>' . $rapport;
	echo '<p>Copiez les lignes de votre tableur (Excel, Numbers, Google Sheets) et collez-les ci-dessous, une ligne par parfum, colonnes dans cet ordre :</p>';
	echo '<p><code>' . esc_html(implode(' · ', aura_import_colonnes())) . '</code></p>';
	echo '<p>Les colonnes peuvent être séparées par une tabulation (copier-coller d\'un tableur) ou par un point-virgule. Seul le nom est obligatoire ; une ligne d\'en-têtes est ignorée. Un parfum qui existe déjà (même n° ou même nom) est mis à jour, sans rien effacer de ce qui est laissé vide.</p>';
	echo '<p>Famille : Florale, Boisée, Orientale, Fraîche (ou Hespéridée), Gourmande, Aromatique (ou Fougère). Plusieurs formats : séparez-les par « / », ex. <code>30 ml 15 € / 75 ml 29 €</code>.</p>';
	echo '<form method="post">';
	wp_nonce_field('aura_import');
	echo '<textarea name="aura_import" rows="16" class="large-text code" placeholder="12	Nuit d\'Ambre	Femme	Orientale	Prestige	France	bergamote	rose, jasmin	vanille, ambre	75 ml 29 €	Un sillage chaud et enveloppant."></textarea>';
	submit_button('Importer');
	echo '</form></div>';
}
function aura_famille_code($txt) {
	$t = remove_accents(mb_strtolower(trim($txt)));
	if ($t === '') return '';
	if (strlen($t) === 1 && isset(aura_familles()[strtoupper($t)])) return strtoupper($t);
	$map = ['flor' => 'F', 'bois' => 'B', 'orient' => 'O', 'ambr' => 'O', 'hesp' => 'H', 'frai' => 'H', 'agrum' => 'H', 'gourm' => 'G', 'aroma' => 'A', 'foug' => 'A'];
	foreach ($map as $k => $c) if (strpos($t, $k) !== false) return $c;
	return '';
}
function aura_importer($texte) {
	$aj = $maj = $ign = 0;
	$lignes = preg_split('/\r\n|\r|\n/', trim($texte));
	foreach ($lignes as $n => $l) {
		if (trim($l) === '') continue;
		$c = array_map('trim', str_getcsv($l, strpos($l, "\t") !== false ? "\t" : ';'));
		$c = array_pad($c, 12, '');
		$nom = sanitize_text_field($c[1]);
		if ($nom === '' || ($n === 0 && in_array(mb_strtolower($nom), ['nom', 'name', 'parfum'], true))) { $ign++; continue; }
		$ref = sanitize_text_field($c[0]);
		$exist = null;
		if ($ref !== '') {
			$x = get_posts(['post_type' => 'parfum', 'post_status' => 'any', 'numberposts' => 1, 'meta_key' => '_ref', 'meta_value' => $ref, 'fields' => 'ids']);
			$exist = $x ? $x[0] : null;
		}
		if (!$exist) {
			$x = get_posts(['post_type' => 'parfum', 'post_status' => 'any', 'numberposts' => 1, 'title' => $nom, 'fields' => 'ids']);
			$exist = $x ? $x[0] : null;
		}
		$post = ['post_type' => 'parfum', 'post_status' => 'publish', 'post_title' => $nom];
		if ($c[10] !== '') $post['post_excerpt'] = sanitize_textarea_field($c[10]);
		if (is_numeric($ref)) $post['menu_order'] = (int) $ref;
		if ($exist) { $post['ID'] = $exist; wp_update_post($post); $id = $exist; $maj++; }
		else { $id = wp_insert_post($post); if (!$id || is_wp_error($id)) { $ign++; continue; } $aj++; }
		$genre = ucfirst(mb_strtolower($c[2]));
		if (in_array($genre, ['Femmes', 'Féminin'], true)) $genre = 'Femme';
		if (in_array($genre, ['Hommes', 'Masculin'], true)) $genre = 'Homme';
		if (in_array($genre, ['Unisexe', 'Mixtes'], true)) $genre = 'Mixte';
		if (in_array($genre, ['Enfants', 'Kids'], true)) $genre = 'Enfant';
		$orig = remove_accents(mb_strtolower($c[5]));
		$meta = [
			'_ref' => $ref, '_genre' => $genre, '_famille' => aura_famille_code($c[3]), '_collection' => sanitize_text_field($c[4]),
			'_origine' => strpos($orig, 'fr') === 0 ? 'France' : ($orig !== '' ? 'Europe' : ''),
			'_tete' => $c[6], '_coeur' => $c[7], '_fond' => $c[8],
			'_contenances' => implode("\n", array_filter(array_map('trim', explode('/', $c[9])))), '_inspiration' => $c[11],
		];
		foreach ($meta as $k => $v) if ($v !== '') update_post_meta($id, $k, $k === '_contenances' ? sanitize_textarea_field($v) : sanitize_text_field($v));
	}
	return [$aj, $maj, $ign];
}

/* ---------- Données pour la page Catalogue ---------- */
function aura_catalogue_parfums() {
	$out = [];
	foreach (get_posts(['post_type' => 'parfum', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC']]) as $p) {
		$formats = [];
		foreach (preg_split('/\r\n|\r|\n/', (string) get_post_meta($p->ID, '_contenances', true)) as $l) {
			if (trim($l) === '') continue;
			$parts = array_map('trim', preg_split('/\s*\|\s*/', $l, 2));
			if (count($parts) < 2 && preg_match('/^(.*?)\s+(\d[\d,.\s]*\s*€)$/u', trim($l), $m)) $parts = [$m[1], $m[2]];
			$formats[] = ['taille' => $parts[0], 'prix' => $parts[1] ?? ''];
		}
		$out[] = [
			'id' => 'p' . $p->ID, 'type' => 'parfum', 'nom' => get_the_title($p), 'ref' => (string) get_post_meta($p->ID, '_ref', true),
			'genre' => (string) get_post_meta($p->ID, '_genre', true), 'famille' => (string) get_post_meta($p->ID, '_famille', true),
			'collection' => (string) get_post_meta($p->ID, '_collection', true), 'origine' => (string) get_post_meta($p->ID, '_origine', true),
			'tete' => (string) get_post_meta($p->ID, '_tete', true), 'coeur' => (string) get_post_meta($p->ID, '_coeur', true), 'fond' => (string) get_post_meta($p->ID, '_fond', true),
			'desc' => wp_strip_all_tags($p->post_excerpt), 'formats' => $formats, 'etiquette' => (string) get_post_meta($p->ID, '_etiquette', true),
			'img' => (string) get_the_post_thumbnail_url($p, 'medium_large'), 'ordre' => (int) $p->menu_order, 'date' => get_post_time('U', true, $p),
		];
	}
	return $out;
}
function aura_catalogue_boutique() {
	if (!function_exists('wc_get_products')) return [];
	$out = [];
	foreach (wc_get_products(['status' => 'publish', 'limit' => 300, 'visibility' => 'catalog', 'orderby' => 'date', 'order' => 'DESC']) as $pr) {
		$cats = wp_get_post_terms($pr->get_id(), 'product_cat', ['fields' => 'names']);
		$prix = html_entity_decode(wp_strip_all_tags($pr->get_price_html()), ENT_QUOTES, 'UTF-8');
		$out[] = [
			'id' => 'b' . $pr->get_id(), 'type' => 'boutique', 'nom' => $pr->get_name(), 'rayons' => is_wp_error($cats) ? [] : array_values(array_diff($cats, ['Non classé', 'Uncategorized'])),
			'desc' => wp_strip_all_tags($pr->get_short_description() ?: wp_trim_words($pr->get_description(), 40)), 'prix' => trim(preg_replace('/\s+/u', ' ', $prix)),
			'img' => (string) wp_get_attachment_image_url($pr->get_image_id(), 'medium_large'), 'url' => get_permalink($pr->get_id()),
			'stock' => $pr->is_in_stock(), 'etiquette' => $pr->is_on_sale() ? 'Promotion' : '', 'date' => (int) ($pr->get_date_created() ? $pr->get_date_created()->getTimestamp() : 0),
		];
	}
	return $out;
}
function aura_catalogue_services() {
	$s = [
		['id' => 's-mallette', 'nom' => 'La Mallette Voyageuse', 'desc' => 'Les échantillons des 249 parfums prêtés chez vous, de 2 jours à 2 semaines, pour les faire sentir autour de vous. Prêt gratuit.', 'prix' => 'Prêt gratuit', 'url' => aura_url('parfums/mallette-voyageuse'), 'action' => 'Réserver mes dates', 'icone' => 'mallette'],
		['id' => 's-quiz', 'nom' => 'Trouver mon parfum', 'desc' => 'Sept petites questions pour découvrir votre famille olfactive et recevoir une sélection choisie pour vous.', 'prix' => '1 minute', 'url' => aura_url('parfums/trouver-mon-parfum'), 'action' => 'Faire le questionnaire', 'icone' => 'quiz'],
		['id' => 's-structures', 'nom' => 'Ventes pour les structures', 'desc' => 'Écoles, CSE, clubs, associations : une partie des ventes peut financer votre sortie, votre voyage ou votre projet.', 'prix' => 'Sur mesure', 'url' => aura_url('parfums/mallette-voyageuse'), 'action' => 'Organiser une vente', 'icone' => 'structure'],
	];
	if ($cid = (int) get_option('aura_carte_cadeau_id')) {
		array_unshift($s, ['id' => 's-cadeau', 'nom' => 'La carte cadeau Aura', 'desc' => 'Un code envoyé par e-mail à la personne de votre choix, valable 12 mois sur toute la boutique.', 'prix' => implode(' · ', array_map(fn($m) => $m . ' €', AURA_CADEAU_MONTANTS)), 'url' => get_permalink($cid), 'action' => 'Offrir une carte', 'icone' => 'cadeau']);
	}
	foreach ($s as &$x) $x['type'] = 'service';
	return $s;
}

/* Envoi d'une sélection depuis le catalogue (réutilise le formulaire du thème) */
add_filter('aura_form_types', function ($t) { $t[] = 'Ma sélection du catalogue'; return $t; });
