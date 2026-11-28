<?php
/**
 * Offres d'emploi et candidatures
 */
defined('ABSPATH') || exit;

function lfs_champs_offre() {
	return [
		'_ref' => 'Référence', '_pole' => 'Pôle', '_contrat' => 'Contrat', '_temps' => 'Temps de travail', '_salaire' => 'Rémunération',
		'_lieu' => 'Lieu', '_debut' => 'Prise de poste', '_limite' => 'Date limite de candidature', '_nb' => 'Nombre de postes', '_profil' => 'Profil recherché',
	];
}
function lfs_poles() {
	return ['direction' => 'Direction et ressources humaines', 'commercial' => 'Commercial · Ardéweb et Aura', 'association' => 'Association Live & Believe'];
}

add_action('init', function () {
	register_post_type('offre', [
		'labels' => ['name' => 'Offres d\'emploi', 'singular_name' => 'Offre d\'emploi', 'add_new' => 'Ajouter une offre', 'add_new_item' => 'Ajouter une offre', 'edit_item' => 'Modifier l\'offre', 'all_items' => 'Toutes les offres', 'menu_name' => 'Recrutement'],
		'public' => true, 'has_archive' => false, 'rewrite' => ['slug' => 'offres-emploi', 'with_front' => false], 'menu_icon' => 'dashicons-groups', 'menu_position' => 21,
		'supports' => ['title', 'editor', 'excerpt', 'page-attributes'], 'show_in_rest' => true,
	]);
	register_post_type('candidature', [
		'labels' => ['name' => 'Candidatures', 'singular_name' => 'Candidature', 'edit_item' => 'Candidature', 'all_items' => 'Candidatures reçues'],
		'public' => false, 'show_ui' => true, 'show_in_menu' => 'edit.php?post_type=offre', 'supports' => ['title'], 'capability_type' => 'post', 'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true,
	]);
	register_post_type('demande', [
		'labels' => ['name' => 'Messages reçus', 'singular_name' => 'Message', 'edit_item' => 'Message', 'all_items' => 'Messages reçus', 'menu_name' => 'Messages'],
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email-alt', 'menu_position' => 22, 'supports' => ['title'], 'capability_type' => 'post', 'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true,
	]);
});

/* Fiche d'une offre dans l'administration */
add_action('add_meta_boxes', function () {
	add_meta_box('lfs_offre', 'Détails du poste', function ($p) {
		wp_nonce_field('lfs_offre', 'lfs_offre_n');
		echo '<table class="form-table">';
		foreach (lfs_champs_offre() as $k => $l) {
			$v = get_post_meta($p->ID, $k, true);
			echo '<tr><th><label for="' . $k . '">' . $l . '</label></th><td>';
			if ($k === '_pole') {
				echo '<select id="_pole" name="_pole">';
				foreach (lfs_poles() as $pk => $pl) echo '<option value="' . $pk . '"' . selected($v, $pk, false) . '>' . esc_html($pl) . '</option>';
				echo '</select>';
			} elseif ($k === '_profil') {
				echo '<textarea id="_profil" name="_profil" rows="3" class="large-text">' . esc_textarea($v) . '</textarea>';
			} else {
				echo '<input id="' . $k . '" name="' . $k . '" value="' . esc_attr($v) . '" class="regular-text">';
			}
			echo '</td></tr>';
		}
		echo '<tr><th>Statut</th><td><label><input type="checkbox" name="_statut" value="pourvue"' . checked(get_post_meta($p->ID, '_statut', true), 'pourvue', false) . '> Poste pourvu (l\'offre est masquée du site)</label></td></tr></table>';
	}, 'offre', 'normal', 'high');
	add_meta_box('lfs_candidature', 'Candidature', 'lfs_boite_candidature', 'candidature', 'normal', 'high');
	add_meta_box('lfs_demande', 'Message', function ($p) {
		echo '<table class="widefat striped"><tbody>';
		foreach (['_nom' => 'Nom', '_email' => 'E-mail', '_tel' => 'Téléphone', '_sujet' => 'Sujet', '_dest' => 'Envoyé à'] as $k => $l) echo '<tr><th style="width:140px">' . $l . '</th><td>' . esc_html(get_post_meta($p->ID, $k, true)) . '</td></tr>';
		echo '<tr><th>Message</th><td>' . nl2br(esc_html(get_post_meta($p->ID, '_message', true))) . '</td></tr></tbody></table>';
	}, 'demande', 'normal', 'high');
});
add_action('save_post_offre', function ($id) {
	if (!isset($_POST['lfs_offre_n']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['lfs_offre_n'])), 'lfs_offre') || !current_user_can('edit_post', $id)) return;
	foreach (array_keys(lfs_champs_offre()) as $k) {
		$v = wp_unslash($_POST[$k] ?? '');
		update_post_meta($id, $k, $k === '_profil' ? sanitize_textarea_field($v) : sanitize_text_field($v));
	}
	update_post_meta($id, '_statut', isset($_POST['_statut']) ? 'pourvue' : 'ouverte');
});
add_filter('manage_offre_posts_columns', fn($c) => ['cb' => $c['cb'], 'title' => 'Poste', 'lfs_ref' => 'Référence', 'lfs_pole' => 'Pôle', 'lfs_statut' => 'Statut', 'lfs_cand' => 'Candidatures']);
add_action('manage_offre_posts_custom_column', function ($col, $id) {
	if ($col === 'lfs_ref') echo esc_html(get_post_meta($id, '_ref', true));
	if ($col === 'lfs_pole') echo esc_html(lfs_poles()[get_post_meta($id, '_pole', true)] ?? '—');
	if ($col === 'lfs_statut') echo get_post_meta($id, '_statut', true) === 'pourvue' ? 'Pourvu' : '<strong style="color:#2f7d4a">Ouverte</strong>';
	if ($col === 'lfs_cand') echo (int) (new WP_Query(['post_type' => 'candidature', 'post_status' => 'private', 'meta_key' => '_offre', 'meta_value' => $id, 'fields' => 'ids', 'posts_per_page' => -1]))->found_posts;
}, 10, 2);
add_filter('manage_candidature_posts_columns', fn($c) => ['cb' => $c['cb'], 'title' => 'Candidat·e', 'lfs_poste' => 'Poste', 'date' => 'Reçue le']);
add_action('manage_candidature_posts_custom_column', function ($col, $id) {
	if ($col === 'lfs_poste') { $o = (int) get_post_meta($id, '_offre', true); echo esc_html($o ? get_the_title($o) : 'Candidature spontanée'); }
}, 10, 2);
add_filter('manage_demande_posts_columns', fn($c) => ['cb' => $c['cb'], 'title' => 'De', 'lfs_sujet' => 'Sujet', 'date' => 'Reçu le']);
add_action('manage_demande_posts_custom_column', function ($col, $id) { if ($col === 'lfs_sujet') echo esc_html(get_post_meta($id, '_sujet', true)); }, 10, 2);

function lfs_boite_candidature($p) {
	$o = (int) get_post_meta($p->ID, '_offre', true);
	echo '<table class="widefat striped"><tbody>';
	echo '<tr><th style="width:160px">Poste</th><td>' . esc_html($o ? get_the_title($o) . ' (' . get_post_meta($o, '_ref', true) . ')' : 'Candidature spontanée') . '</td></tr>';
	foreach (['_nom' => 'Nom', '_email' => 'E-mail', '_tel' => 'Téléphone', '_ville' => 'Ville'] as $k => $l) echo '<tr><th>' . $l . '</th><td>' . esc_html(get_post_meta($p->ID, $k, true)) . '</td></tr>';
	echo '<tr><th>Message</th><td>' . nl2br(esc_html(get_post_meta($p->ID, '_message', true))) . '</td></tr>';
	foreach (['_cv' => 'CV', '_lettre' => 'Lettre de motivation'] as $k => $l) {
		if (!get_post_meta($p->ID, $k, true)) continue;
		$u = wp_nonce_url(admin_url('admin-post.php?action=lfs_fichier&c=' . $p->ID . '&f=' . ltrim($k, '_')), 'lfs_fichier_' . $p->ID);
		echo '<tr><th>' . $l . '</th><td><a class="button" href="' . esc_url($u) . '">Télécharger</a></td></tr>';
	}
	echo '</tbody></table><p class="description">Les candidatures sont conservées 2 ans au plus. Pensez à supprimer celles qui ne sont plus utiles.</p>';
}

/* Téléchargement sécurisé des pièces jointes (dossier protégé, réservé à l'administration) */
add_action('admin_post_lfs_fichier', function () {
	$c = (int) ($_GET['c'] ?? 0);
	$f = sanitize_key($_GET['f'] ?? '');
	if (!$c || !in_array($f, ['cv', 'lettre'], true) || !current_user_can('edit_post', $c) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'] ?? '')), 'lfs_fichier_' . $c)) wp_die('Accès refusé.');
	$chemin = get_post_meta($c, '_' . $f, true);
	$dir = lfs_dossier_candidatures();
	if (!$chemin || strpos(realpath($chemin) ?: '', realpath($dir) ?: '-') !== 0 || !file_exists($chemin)) wp_die('Fichier introuvable.');
	nocache_headers();
	header('Content-Type: ' . (wp_check_filetype($chemin)['type'] ?: 'application/octet-stream'));
	header('Content-Disposition: attachment; filename="' . basename($chemin) . '"');
	header('Content-Length: ' . filesize($chemin));
	readfile($chemin);
	exit;
});
function lfs_dossier_candidatures() {
	$up = wp_upload_dir();
	$dir = trailingslashit($up['basedir']) . 'lfs-candidatures-' . substr(wp_hash('lfs-candidatures'), 0, 12);
	if (!is_dir($dir)) {
		wp_mkdir_p($dir);
		file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n");
		file_put_contents($dir . '/index.php', '<?php // Silence.');
	}
	return $dir;
}

/* Suppression automatique des candidatures de plus de 2 ans */
add_action('lfs_menage_candidatures', function () {
	$vieilles = get_posts(['post_type' => 'candidature', 'post_status' => 'any', 'numberposts' => 100, 'date_query' => [['before' => '2 years ago']]]);
	foreach ($vieilles as $v) {
		foreach (['_cv', '_lettre'] as $k) { $f = get_post_meta($v->ID, $k, true); if ($f && file_exists($f)) wp_delete_file($f); }
		wp_delete_post($v->ID, true);
	}
});
add_action('init', function () { if (!wp_next_scheduled('lfs_menage_candidatures')) wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'lfs_menage_candidatures'); });

/* Liste publique des offres */
function lfs_offres($pole = '') {
	$args = ['post_type' => 'offre', 'posts_per_page' => -1, 'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'], 'meta_query' => [['key' => '_statut', 'value' => 'pourvue', 'compare' => '!=']]];
	if ($pole) $args['meta_query'][] = ['key' => '_pole', 'value' => $pole];
	return get_posts($args);
}
function lfs_ligne_offre($o) {
	$m = fn($k) => get_post_meta($o->ID, $k, true);
	$nb = (int) $m('_nb');
	$h = '<li class="offre" data-pole="' . esc_attr($m('_pole')) . '"><a href="' . esc_url(get_permalink($o)) . '">';
	$h .= '<div><h3>' . esc_html(get_the_title($o)) . ($nb > 1 ? ' <span class="nb">' . $nb . ' postes</span>' : '') . '</h3><p>' . esc_html(get_the_excerpt($o)) . '</p></div>';
	$h .= '<ul class="puces"><li>' . esc_html($m('_contrat')) . '</li><li>' . esc_html($m('_temps')) . '</li><li>' . esc_html($m('_salaire')) . '</li><li>Réf. ' . esc_html($m('_ref')) . '</li></ul>';
	$h .= '<span class="voir">Voir l\'offre' . lfs_icone('fleche') . '</span></a></li>';
	return $h;
}
