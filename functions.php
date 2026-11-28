<?php
/**
 * Thème Léa Fourels — blog personnel « cocon »
 */
defined('ABSPATH') || exit;

if ((($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') && empty($_SERVER['HTTPS'])) $_SERVER['HTTPS'] = 'on';

define('LF_V', '1.0.1');
define('LF_EMAIL', 'contact-professionnel@leasfourel.fr');
define('LF_SOCIAL', ['Instagram' => 'https://www.instagram.com/leafourels/', 'TikTok' => 'https://www.tiktok.com/@leafourels', 'Facebook' => 'https://www.facebook.com/leafourels']);

/* Ne jamais remplacer ce thème par un thème public du même nom */
add_filter('site_transient_update_themes', function ($t) { if (is_object($t)) unset($t->response[get_stylesheet()]); return $t; });

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script', 'comment-form', 'comment-list']);
	add_theme_support('responsive-embeds');
	add_theme_support('align-wide');
	add_theme_support('editor-styles');
	add_image_size('lf-carte', 800, 600, true);
	add_image_size('lf-une', 1400, 900, true);
	add_image_size('lf-arche', 700, 900, true);
});
add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('lf-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Nunito+Sans:opsz,wght@6..12,400;6..12,600;6..12,700&family=DM+Mono:wght@400&display=swap', [], null);
	wp_enqueue_style('leafourels', get_stylesheet_uri(), ['lf-fonts'], LF_V . '.' . filemtime(get_stylesheet_directory() . '/style.css'));
	wp_enqueue_script('leafourels', get_template_directory_uri() . '/assets/lf.js', [], LF_V, true);
});
add_action('wp_head', function () {
	echo '<meta name="theme-color" content="#FFFFFF">' . "\n";
	echo '<link rel="icon" href="data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="32" fill="#C38E8D"/><text x="32" y="43" font-family="Georgia,serif" font-size="30" fill="#fff" text-anchor="middle">LF</text></svg>') . '">' . "\n";
}, 2);

function lf_url($path) { $p = get_page_by_path($path); return $p ? get_permalink($p) : home_url('/' . trim($path, '/') . '/'); }
function lf_blog_url() { $id = (int) get_option('page_for_posts'); return $id ? get_permalink($id) : home_url('/blog/'); }
function lf_courant($path) { return (is_page() && get_page_uri(get_queried_object()) === $path) ? ' aria-current="page"' : ''; }
function lf_photo($f, $alt = '', $cls = '') { return '<img class="' . esc_attr($cls) . '" src="' . esc_url(get_template_directory_uri() . '/assets/photos/' . $f) . '" alt="' . esc_attr($alt) . '" loading="lazy">'; }
function lf_logo() { return '<img src="' . esc_url(get_template_directory_uri() . '/assets/logo-leafourels.png') . '" alt="Léa Fourels" width="179" height="46">'; }
function lf_lecture($post = null) { $m = max(1, (int) round(str_word_count(wp_strip_all_tags(get_post_field('post_content', $post))) / 220)); return $m . ' min de lecture'; }
function lf_rubrique($post = null) { $c = get_the_category($post); return $c ? $c[0] : null; }
function lf_icone($n) {
	$i = [
		'Instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>',
		'TikTok' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.1v12.4a2.6 2.6 0 1 1-1.8-2.5V9.7a5.7 5.7 0 1 0 4.9 5.7V9.1a7.3 7.3 0 0 0 4.3 1.4V7.4a4.3 4.3 0 0 1-3.2-1.6z"/></svg>',
		'Facebook' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-7.5H16l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 3.9v2.3H8v3h2.5V21z"/></svg>',
	];
	return $i[$n] ?? '';
}
function lf_reseaux() {
	$h = '<ul class="reseaux">';
	foreach (LF_SOCIAL as $n => $u) $h .= '<li><a href="' . esc_url($u) . '" target="_blank" rel="noopener" aria-label="' . esc_attr($n) . '">' . lf_icone($n) . '</a></li>';
	return $h . '</ul>';
}

/* Carte d'article */
function lf_carte($post = null, $cls = '') {
	$post = get_post($post);
	$r = lf_rubrique($post);
	ob_start(); ?>
	<article class="carte-art <?php echo esc_attr($cls); ?>">
		<a class="carte-img" href="<?php echo esc_url(get_permalink($post)); ?>" tabindex="-1" aria-hidden="true">
			<?php if (has_post_thumbnail($post)) echo get_the_post_thumbnail($post, $cls === 'une' ? 'lf-une' : 'lf-carte'); else echo '<span class="carte-vide">' . lf_logo() . '</span>'; ?>
		</a>
		<div class="carte-txt">
			<p class="meta"><?php if ($r) echo '<a class="puce-rub" href="' . esc_url(get_category_link($r)) . '">' . esc_html($r->name) . '</a>'; ?><span><?php echo esc_html(get_the_date('j M Y', $post)); ?> · <?php echo esc_html(lf_lecture($post)); ?></span></p>
			<h3><a href="<?php echo esc_url(get_permalink($post)); ?>"><?php echo esc_html(get_the_title($post)); ?></a></h3>
			<?php if ($cls === 'une') echo '<p>' . esc_html(wp_trim_words(get_the_excerpt($post), 32)) . '</p>'; ?>
		</div>
	</article>
	<?php return ob_get_clean();
}
function lf_rubriques_nav() {
	$cats = array_filter(get_categories(['hide_empty' => false]), fn($c) => !in_array($c->slug, ['non-classe', 'uncategorized'], true));
	$h = '<nav class="rubriques" aria-label="Rubriques"><a href="' . esc_url(lf_blog_url()) . '"' . (is_home() ? ' aria-current="page"' : '') . '>Tout</a>';
	foreach ($cats as $c) $h .= '<a href="' . esc_url(get_category_link($c)) . '"' . (is_category($c->term_id) ? ' aria-current="page"' : '') . '>' . esc_html($c->name) . '</a>';
	return $h . '</nav>';
}

/* ---------- Newsletter ---------- */
function lf_newsletter($titre = 'Garde un œil sur mon actualité', $cls = '') {
	ob_start(); ?>
	<div class="newsletter <?php echo esc_attr($cls); ?>" id="newsletter">
		<div>
			<p class="sur">La newsletter</p>
			<h2><?php echo esc_html($titre); ?></h2>
			<p>Les nouveaux articles, mes coups de cœur et un peu de douceur, directement dans ta boîte mail. 100 % gratuit &amp; sans spam.</p>
		</div>
		<form class="nl-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
			<input type="hidden" name="action" value="lf_newsletter">
			<?php wp_nonce_field('lf_nl', '_lf', false); ?>
			<input class="hp" name="site_hp" tabindex="-1" autocomplete="off" aria-hidden="true">
			<?php if (($_GET['nl'] ?? '') === 'ok') echo '<p class="alerte" role="status">Merci ! Ton inscription est bien enregistrée 💌</p>'; elseif (($_GET['nl'] ?? '') === 'erreur') echo '<p class="alerte ko" role="alert">Oups, vérifie ton adresse e-mail et réessaie.</p>'; ?>
			<div class="nl-champs">
				<label><span class="sr">Prénom</span><input name="prenom" placeholder="Ton prénom" autocomplete="given-name"></label>
				<label><span class="sr">E-mail</span><input type="email" name="email" required placeholder="Ton e-mail" autocomplete="email"></label>
				<button class="btn">Je m'inscris</button>
			</div>
			<label class="case"><input type="checkbox" name="consent" value="1" required> <span>J'accepte de recevoir la newsletter et que mon e-mail et mon prénom soient utilisés à cette fin. Désinscription en un clic, à tout moment. <a href="<?php echo esc_url(get_privacy_policy_url() ?: lf_url('politique-de-confidentialite')); ?>">Politique de confidentialité (RGPD)</a></span></label>
		</form>
	</div>
	<?php return ob_get_clean();
}
add_action('admin_post_nopriv_lf_newsletter', 'lf_inscription');
add_action('admin_post_lf_newsletter', 'lf_inscription');
function lf_inscription() {
	$retour = remove_query_arg('nl', wp_get_referer() ?: home_url('/'));
	$email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	$prenom = sanitize_text_field(wp_unslash($_POST['prenom'] ?? ''));
	if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_lf'] ?? '')), 'lf_nl') || !empty($_POST['site_hp']) || !is_email($email) || empty($_POST['consent'])) {
		wp_safe_redirect(add_query_arg('nl', 'erreur', $retour) . '#newsletter'); exit;
	}
	$ok = apply_filters('lf_newsletter_inscrire', null, $email, $prenom); // branchement Hostinger Reach
	// Copie de sécurité dans WordPress (Outils → Abonnés newsletter)
	$liste = get_option('lf_abonnes', []);
	$liste[strtolower($email)] = ['prenom' => $prenom, 'date' => current_time('mysql'), 'reach' => $ok ? 1 : 0, 'consentement' => 'case cochée le ' . current_time('mysql')];
	update_option('lf_abonnes', $liste, false);
	wp_safe_redirect(add_query_arg('nl', 'ok', $retour) . '#newsletter'); exit;
}
add_action('admin_menu', function () {
	add_management_page('Abonnés newsletter', 'Abonnés newsletter', 'manage_options', 'lf-abonnes', function () {
		$l = get_option('lf_abonnes', []);
		echo '<div class="wrap"><h1>Abonnés newsletter (' . count($l) . ')</h1><p>Copie de sécurité des inscriptions faites sur le site. Les envois se font depuis Hostinger Reach.</p><table class="widefat striped"><thead><tr><th>E-mail</th><th>Prénom</th><th>Date</th><th>Envoyé à Reach</th></tr></thead><tbody>';
		foreach (array_reverse($l, true) as $e => $d) echo '<tr><td>' . esc_html($e) . '</td><td>' . esc_html($d['prenom']) . '</td><td>' . esc_html($d['date']) . '</td><td>' . ($d['reach'] ? '✓' : '—') . '</td></tr>';
		echo '</tbody></table></div>';
	});
});

/* ---------- Formulaire de contact ---------- */
add_action('admin_post_nopriv_lf_contact', 'lf_contact');
add_action('admin_post_lf_contact', 'lf_contact');
function lf_contact() {
	$retour = remove_query_arg('envoi', wp_get_referer() ?: home_url('/'));
	$nom = sanitize_text_field(wp_unslash($_POST['prenom'] ?? ''));
	$email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	$msg = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
	$ok = false;
	if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_lf'] ?? '')), 'lf_contact') && empty($_POST['site_hp']) && is_email($email) && $msg) {
		$ok = wp_mail(LF_EMAIL, '[leasfourel.fr] Message de ' . ($nom ?: $email), "Prénom : $nom\nE-mail : $email\n\n$msg", ['Reply-To: ' . $email]);
	}
	wp_safe_redirect(add_query_arg('envoi', $ok ? 'ok' : 'erreur', $retour) . '#contact'); exit;
}

/* ---------- Mise en place ---------- */
function lf_page($slug, $titre, $contenu = '') {
	$p = get_page_by_path($slug);
	if ($p) return $p->ID;
	return wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $titre, 'post_content' => $contenu]);
}
add_action('init', function () {
	if (get_option('lf_setup') === LF_V) return;
	$accueil = lf_page('accueil', 'Accueil');
	$blog = lf_page('blog', 'Blog');
	lf_page('a-propos', 'À propos', lf_texte('apropos'));
	lf_page('contact', 'Contact');
	lf_page('mentions-legales', 'Mentions légales', lf_texte('mentions'));
	$priv = (int) get_option('wp_page_for_privacy_policy');
	if ($priv && get_post($priv)) wp_update_post(['ID' => $priv, 'post_title' => 'Confidentialité', 'post_name' => 'confidentialite', 'post_status' => 'publish', 'post_content' => lf_texte('rgpd')]);
	update_option('show_on_front', 'page');
	update_option('page_on_front', $accueil);
	update_option('page_for_posts', $blog);
	update_option('blogname', 'Léa Fourels');
	update_option('blogdescription', 'Un blog où douceur et inspiration se mêlent pour créer un cocon de découvertes');
	update_option('timezone_string', 'Europe/Paris');
	update_option('date_format', 'j F Y');
	update_option('permalink_structure', '/%postname%/');
	update_option('posts_per_page', 9);
	update_option('default_comment_status', 'closed');
	// Rubriques
	$ids = [];
	foreach (['Entrepreneuriat', 'Musique & culture', 'Engagements', 'Lifestyle & cocon'] as $c) {
		$t = term_exists($c, 'category');
		$ids[$c] = $t ? (int) $t['term_id'] : (int) (wp_insert_term($c, 'category')['term_id'] ?? 0);
	}
	$nc = get_category_by_slug('non-classe') ?: get_category_by_slug('uncategorized');
	if ($nc && $ids['Entrepreneuriat']) { update_option('default_category', $ids['Entrepreneuriat']); wp_delete_term($nc->term_id, 'category'); }
	foreach (['hello-world', 'bonjour-tout-le-monde'] as $s) { $p = get_page_by_path($s, OBJECT, 'post'); if ($p) wp_delete_post($p->ID, true); }
	foreach (['sample-page', 'page-d-exemple'] as $s) { $p = get_page_by_path($s); if ($p) wp_delete_post($p->ID, true); }
	// Premier article (brouillon à relire)
	if (!get_page_by_path('lentreprenariat-et-moi', OBJECT, 'post')) {
		wp_insert_post(['post_type' => 'post', 'post_status' => 'draft', 'post_name' => 'lentreprenariat-et-moi', 'post_title' => 'L\'entreprenariat & moi', 'post_content' => lf_texte('article'), 'post_category' => [$ids['Entrepreneuriat']]]);
	}
	flush_rewrite_rules();
	update_option('lf_setup', LF_V);
}, 30);

/* Passage au domaine leasfourel.fr dès la première visite en HTTPS */
add_action('init', function () {
	$h = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
	if (!in_array($h, ['leasfourel.fr', 'www.leasfourel.fr'], true) || !is_ssl()) return;
	if (untrailingslashit(get_option('home')) === 'https://leasfourel.fr') return;
	update_option('home', 'https://leasfourel.fr'); update_option('siteurl', 'https://leasfourel.fr'); flush_rewrite_rules();
	wp_safe_redirect('https://leasfourel.fr' . (strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/'), 301); exit;
}, 1);

require get_template_directory() . '/inc-textes.php';
require get_template_directory() . '/inc-illus.php';
require get_template_directory() . '/inc-parcours.php';

/* Branchement Hostinger Reach : on transmet l'inscription à l'API du plugin Hostinger Reach */
add_filter('lf_newsletter_inscrire', function ($ok, $email, $prenom) {
	if (!class_exists('WP_REST_Request') || !rest_get_server()->get_routes('hostinger-reach/v1')) return $ok;
	$req = new WP_REST_Request('POST', '/hostinger-reach/v1/contact');
	$req->set_header('content-type', 'application/x-www-form-urlencoded');
	$req->set_body_params(['email' => $email, 'name' => $prenom, 'group' => '', 'tags' => 'site-leasfourel', 'metadata.plugin' => 'hostinger-reach']);
	$res = rest_do_request($req);
	return !$res->is_error() && $res->get_status() < 300;
}, 10, 3);
