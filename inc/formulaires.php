<?php
/**
 * Formulaires : contact (orienté vers la bonne adresse), candidature avec CV, lettre d'information
 */
defined('ABSPATH') || exit;

function lfs_sujets() {
	return [
		'groupe' => ['Le groupe LFS & CO', LFS_EMAIL],
		'ardeweb' => ['Ardéweb · devis, site, logo, objets', LFS_ARDEWEB],
		'aura' => ['Aura · commande, conseil, Mallette', LFS_EMAIL],
		'financement' => ['Aura · financer un projet (école, club, CSE)', LFS_EMAIL],
		'aide' => ['Association · demander de l\'aide', LFS_ASSO],
		'soutien' => ['Association · don, bénévolat, partenariat', LFS_ASSO],
		'presse' => ['Presse et médias', LFS_EMAIL],
		'partenariat' => ['Partenariat ou fournisseur', LFS_EMAIL],
		'recrutement' => ['Recrutement', LFS_RECRUT],
		'autre' => ['Autre demande', LFS_EMAIL],
	];
}
function lfs_alerte($cle, $ok, $ko) {
	$v = sanitize_key($_GET[$cle] ?? '');
	if ($v === 'ok') return '<p class="alerte ok" role="status">' . $ok . '</p>';
	if ($v && $v !== 'ok') return '<p class="alerte ko" role="alert">' . $ko . '</p>';
	return '';
}
function lfs_pot_de_miel() { return '<p class="hp" aria-hidden="true"><label>Ne pas remplir<input name="site_web" tabindex="-1" autocomplete="off"></label></p>'; }
function lfs_retour($cle, $val, $ancre) {
	$r = remove_query_arg(['contact', 'candidature', 'lettre'], wp_get_referer() ?: home_url('/'));
	wp_safe_redirect(add_query_arg($cle, $val, $r) . '#' . $ancre);
	exit;
}
function lfs_mail_html($titre, $lignes, $pied = '') {
	$h = '<div style="background:#f4efe7;padding:28px;font-family:Arial,sans-serif;color:#1f2d2a"><div style="max-width:560px;margin:0 auto;background:#fbf9f5;border-top:3px solid #a6633f;padding:28px">';
	$h .= '<p style="margin:0 0 6px;font-size:11px;letter-spacing:.25em;text-transform:uppercase;color:#a6633f">Léa FOURELS &amp; CO</p><h1 style="font-family:Georgia,serif;font-weight:400;font-size:24px;margin:0 0 18px">' . esc_html($titre) . '</h1>';
	foreach ($lignes as $l => $v) $h .= $l === '' ? '<p style="line-height:1.6">' . nl2br(esc_html($v)) . '</p>' : '<p style="margin:0 0 8px"><strong>' . esc_html($l) . ' :</strong> ' . nl2br(esc_html($v)) . '</p>';
	if ($pied) $h .= '<p style="margin-top:22px;font-size:13px;color:#5d6560;line-height:1.6">' . $pied . '</p>';
	return $h . '</div></div>';
}

/* ---------- Contact ---------- */
function lfs_formulaire_contact($sujet = '') {
	$sujet = $sujet ?: sanitize_key($_GET['sujet'] ?? '');
	ob_start(); ?>
	<form class="formulaire" id="formulaire" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
		<?php echo lfs_alerte('contact', 'Merci, votre message est bien envoyé. Nous vous répondons au plus vite, en général sous 48 heures ouvrées.', 'Le message n\'a pas pu être envoyé : vérifiez votre nom, votre e-mail et la case de consentement.'); ?>
		<input type="hidden" name="action" value="lfs_contact">
		<?php wp_nonce_field('lfs_contact', '_lfs', false); echo lfs_pot_de_miel(); ?>
		<div class="ligne">
			<p><label for="c-nom">Nom et prénom</label><input id="c-nom" name="nom" required autocomplete="name"></p>
			<p><label for="c-email">E-mail</label><input id="c-email" type="email" name="email" required autocomplete="email"></p>
		</div>
		<div class="ligne">
			<p><label for="c-tel">Téléphone <span class="facultatif">(facultatif)</span></label><input id="c-tel" type="tel" name="tel" autocomplete="tel"></p>
			<p><label for="c-sujet">Votre demande concerne</label><select id="c-sujet" name="sujet"><?php foreach (lfs_sujets() as $k => $s) echo '<option value="' . esc_attr($k) . '"' . selected($sujet, $k, false) . '>' . esc_html($s[0]) . '</option>'; ?></select></p>
		</div>
		<p><label for="c-message">Message</label><textarea id="c-message" name="message" rows="6" required></textarea></p>
		<p class="case"><input id="c-ok" type="checkbox" name="consentement" value="1" required><label for="c-ok">J'accepte que mes informations soient utilisées pour répondre à ma demande, comme expliqué dans la <a href="<?php echo esc_url(lfs_url('politique-de-confidentialite')); ?>">politique de confidentialité</a>.</label></p>
		<div class="actions"><button class="bouton plein" type="submit">Envoyer le message</button><a class="bouton wa" href="<?php echo esc_url(lfs_wa()); ?>" target="_blank" rel="noopener"><?php echo lfs_icone('wa'); ?>Écrire sur WhatsApp</a></div>
	</form>
	<?php return ob_get_clean();
}
add_action('admin_post_nopriv_lfs_contact', 'lfs_traiter_contact');
add_action('admin_post_lfs_contact', 'lfs_traiter_contact');
function lfs_traiter_contact() {
	if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_lfs'] ?? '')), 'lfs_contact') || !empty($_POST['site_web'])) lfs_retour('contact', 'erreur', 'formulaire');
	$nom = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
	$email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	$tel = sanitize_text_field(wp_unslash($_POST['tel'] ?? ''));
	$msg = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
	$sujets = lfs_sujets();
	$k = sanitize_key($_POST['sujet'] ?? 'autre');
	$s = $sujets[$k] ?? $sujets['autre'];
	if (!$nom || !is_email($email) || !$msg || empty($_POST['consentement'])) lfs_retour('contact', 'erreur', 'formulaire');
	$id = wp_insert_post(['post_type' => 'demande', 'post_status' => 'private', 'post_title' => $nom . ' — ' . $s[0]]);
	foreach (['_nom' => $nom, '_email' => $email, '_tel' => $tel, '_sujet' => $s[0], '_message' => $msg, '_dest' => $s[1]] as $m => $v) update_post_meta($id, $m, $v);
	$h = ['Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $nom . ' <' . $email . '>'];
	wp_mail($s[1], '[LFS & CO] ' . $s[0] . ' — ' . $nom, lfs_mail_html('Nouveau message du site', ['Sujet' => $s[0], 'Nom' => $nom, 'E-mail' => $email, 'Téléphone' => $tel ?: '—', '' => $msg], 'Répondez directement à cet e-mail pour écrire à ' . esc_html($nom) . '. Le message est aussi enregistré dans WordPress → Messages.'), $h);
	wp_mail($email, 'Léa FOURELS & CO — nous avons bien reçu votre message', lfs_mail_html('Merci ' . $nom, ['' => "Nous avons bien reçu votre message concernant : " . $s[0] . ".\nNous vous répondons au plus vite, en général sous 48 heures ouvrées."], 'Léa FOURELS &amp; CO · ' . LFS_TEL . ' · ' . LFS_EMAIL), ['Content-Type: text/html; charset=UTF-8']);
	lfs_retour('contact', 'ok', 'formulaire');
}

/* ---------- Candidature ---------- */
function lfs_formulaire_candidature($offre = 0) {
	ob_start(); ?>
	<form class="formulaire" id="postuler" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" enctype="multipart/form-data">
		<?php echo lfs_alerte('candidature', 'Merci, votre candidature est bien envoyée. Un e-mail de confirmation vient de partir, et nous revenons vers vous rapidement.', 'La candidature n\'a pas pu être envoyée : vérifiez les champs obligatoires et votre CV (PDF, Word ou ODT, 5 Mo au plus).'); ?>
		<input type="hidden" name="action" value="lfs_candidature">
		<input type="hidden" name="offre" value="<?php echo (int) $offre; ?>">
		<?php wp_nonce_field('lfs_candidature', '_lfs', false); echo lfs_pot_de_miel(); ?>
		<div class="ligne">
			<p><label for="p-nom">Nom et prénom</label><input id="p-nom" name="nom" required autocomplete="name"></p>
			<p><label for="p-email">E-mail</label><input id="p-email" type="email" name="email" required autocomplete="email"></p>
		</div>
		<div class="ligne">
			<p><label for="p-tel">Téléphone</label><input id="p-tel" type="tel" name="tel" required autocomplete="tel"></p>
			<p><label for="p-ville">Ville</label><input id="p-ville" name="ville" autocomplete="address-level2"></p>
		</div>
		<?php if (!$offre) : ?>
			<p><label for="p-poste">Poste visé</label><select id="p-poste" name="offre_choisie"><option value="0">Candidature spontanée</option><?php foreach (lfs_offres() as $o) echo '<option value="' . $o->ID . '">' . esc_html(get_the_title($o) . ' · ' . get_post_meta($o->ID, '_ref', true)) . '</option>'; ?></select></p>
		<?php endif; ?>
		<div class="ligne">
			<p><label for="p-cv">Votre CV</label><input id="p-cv" type="file" name="cv" accept=".pdf,.doc,.docx,.odt" required><span class="aide">PDF, Word ou ODT · 5 Mo au plus</span></p>
			<p><label for="p-lettre">Lettre de motivation <span class="facultatif">(facultatif)</span></label><input id="p-lettre" type="file" name="lettre" accept=".pdf,.doc,.docx,.odt"><span class="aide">PDF, Word ou ODT · 5 Mo au plus</span></p>
		</div>
		<p><label for="p-message">Quelques mots sur vous <span class="facultatif">(facultatif)</span></label><textarea id="p-message" name="message" rows="5"></textarea></p>
		<p class="case"><input id="p-ok" type="checkbox" name="consentement" value="1" required><label for="p-ok">J'accepte que ma candidature soit conservée 2 ans au plus pour les recrutements du groupe, comme expliqué dans la <a href="<?php echo esc_url(lfs_url('politique-de-confidentialite')); ?>">politique de confidentialité</a>.</label></p>
		<div class="actions"><button class="bouton plein" type="submit">Envoyer ma candidature</button></div>
	</form>
	<?php return ob_get_clean();
}
add_action('admin_post_nopriv_lfs_candidature', 'lfs_traiter_candidature');
add_action('admin_post_lfs_candidature', 'lfs_traiter_candidature');
function lfs_traiter_candidature() {
	if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_lfs'] ?? '')), 'lfs_candidature') || !empty($_POST['site_web'])) lfs_retour('candidature', 'erreur', 'postuler');
	$nom = sanitize_text_field(wp_unslash($_POST['nom'] ?? ''));
	$email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	$tel = sanitize_text_field(wp_unslash($_POST['tel'] ?? ''));
	$ville = sanitize_text_field(wp_unslash($_POST['ville'] ?? ''));
	$msg = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
	$offre = (int) ($_POST['offre'] ?? 0) ?: (int) ($_POST['offre_choisie'] ?? 0);
	if ($offre && get_post_type($offre) !== 'offre') $offre = 0;
	if (!$nom || !is_email($email) || !$tel || empty($_POST['consentement']) || empty($_FILES['cv']['name'])) lfs_retour('candidature', 'erreur', 'postuler');
	$dir = lfs_dossier_candidatures();
	$fichiers = [];
	foreach (['cv', 'lettre'] as $k) {
		if (empty($_FILES[$k]['name'])) continue;
		$f = $_FILES[$k];
		$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
		if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 5 * MB_IN_BYTES || !in_array($ext, ['pdf', 'doc', 'docx', 'odt'], true) || !is_uploaded_file($f['tmp_name'])) lfs_retour('candidature', 'erreur', 'postuler');
		$verif = wp_check_filetype_and_ext($f['tmp_name'], $f['name']);
		if (empty($verif['ext'])) lfs_retour('candidature', 'erreur', 'postuler');
		$dest = $dir . '/' . gmdate('Ymd-His') . '-' . sanitize_file_name($k . '-' . remove_accents($nom)) . '-' . wp_generate_password(6, false) . '.' . $ext;
		if (!move_uploaded_file($f['tmp_name'], $dest)) lfs_retour('candidature', 'erreur', 'postuler');
		$fichiers[$k] = $dest;
	}
	$poste = $offre ? get_the_title($offre) . ' (réf. ' . get_post_meta($offre, '_ref', true) . ')' : 'Candidature spontanée';
	$id = wp_insert_post(['post_type' => 'candidature', 'post_status' => 'private', 'post_title' => $nom . ' — ' . ($offre ? get_post_meta($offre, '_ref', true) : 'spontanée')]);
	foreach (['_nom' => $nom, '_email' => $email, '_tel' => $tel, '_ville' => $ville, '_message' => $msg, '_offre' => $offre] as $m => $v) update_post_meta($id, $m, $v);
	foreach ($fichiers as $k => $f) update_post_meta($id, '_' . $k, $f);
	$h = ['Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $nom . ' <' . $email . '>'];
	wp_mail(LFS_RECRUT, '[Recrutement] ' . $poste . ' — ' . $nom, lfs_mail_html('Nouvelle candidature', ['Poste' => $poste, 'Nom' => $nom, 'E-mail' => $email, 'Téléphone' => $tel, 'Ville' => $ville ?: '—', '' => $msg], 'Le CV' . (isset($fichiers['lettre']) ? ' et la lettre sont joints' : ' est joint') . '. La candidature est aussi enregistrée dans WordPress → Recrutement → Candidatures reçues.'), $h, array_values($fichiers));
	wp_mail($email, 'Léa FOURELS & CO — votre candidature est bien reçue', lfs_mail_html('Merci ' . $nom, ['' => "Nous avons bien reçu votre candidature pour : " . $poste . ".\nNous l'étudions avec attention et revenons vers vous rapidement."], 'Recrutement · Léa FOURELS &amp; CO · ' . LFS_RECRUT), ['Content-Type: text/html; charset=UTF-8']);
	lfs_retour('candidature', 'ok', 'postuler');
}

/* ---------- Lettre d'information (Hostinger Reach + copie dans WordPress) ---------- */
function lfs_formulaire_lettre() {
	ob_start(); ?>
	<form class="lettre-form" id="lettre" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
		<?php echo lfs_alerte('lettre', 'Merci, vous êtes bien inscrit·e à la lettre du groupe.', 'L\'inscription n\'a pas abouti : vérifiez votre e-mail et la case de consentement.'); ?>
		<input type="hidden" name="action" value="lfs_lettre">
		<?php wp_nonce_field('lfs_lettre', '_lfs', false); echo lfs_pot_de_miel(); ?>
		<div class="lettre-champs"><label class="sr" for="l-email">Votre e-mail</label><input id="l-email" type="email" name="email" placeholder="Votre e-mail" required autocomplete="email"><button class="bouton plein" type="submit">S'inscrire</button></div>
		<p class="case"><input id="l-ok" type="checkbox" name="consentement" value="1" required><label for="l-ok">J'accepte de recevoir la lettre du groupe (quelques e-mails par an). Désinscription en un clic.</label></p>
	</form>
	<?php return ob_get_clean();
}
add_action('admin_post_nopriv_lfs_lettre', 'lfs_traiter_lettre');
add_action('admin_post_lfs_lettre', 'lfs_traiter_lettre');
function lfs_traiter_lettre() {
	$email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_lfs'] ?? '')), 'lfs_lettre') || !empty($_POST['site_web']) || !is_email($email) || empty($_POST['consentement'])) lfs_retour('lettre', 'erreur', 'lettre');
	$ok = false;
	if (class_exists('WP_REST_Request') && rest_get_server()->get_routes('hostinger-reach/v1')) {
		$req = new WP_REST_Request('POST', '/hostinger-reach/v1/contact');
		$req->set_header('content-type', 'application/x-www-form-urlencoded');
		$req->set_body_params(['email' => $email, 'name' => '', 'group' => '', 'tags' => 'site-lfsco', 'metadata.plugin' => 'hostinger-reach']);
		$res = rest_do_request($req);
		$ok = !$res->is_error() && $res->get_status() < 300;
	}
	$l = get_option('lfs_abonnes', []);
	$l[strtolower($email)] = ['date' => current_time('mysql'), 'reach' => $ok ? 1 : 0];
	update_option('lfs_abonnes', $l, false);
	lfs_retour('lettre', 'ok', 'lettre');
}
add_action('admin_menu', function () {
	add_management_page('Abonnés à la lettre', 'Abonnés à la lettre', 'manage_options', 'lfs-abonnes', function () {
		$l = get_option('lfs_abonnes', []);
		echo '<div class="wrap"><h1>Abonnés à la lettre du groupe (' . count($l) . ')</h1><p>Copie de sécurité des inscriptions faites sur le site. Les envois se font depuis Hostinger Reach.</p><table class="widefat striped"><thead><tr><th>E-mail</th><th>Date</th><th>Transmis à Reach</th></tr></thead><tbody>';
		foreach (array_reverse($l, true) as $e => $d) echo '<tr><td>' . esc_html($e) . '</td><td>' . esc_html($d['date']) . '</td><td>' . ($d['reach'] ? '✓' : '—') . '</td></tr>';
		echo '</tbody></table></div>';
	});
});
