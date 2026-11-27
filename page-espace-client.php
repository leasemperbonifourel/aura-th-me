<?php get_header();
$u = wp_get_current_user(); ?>

<section class="page-tete petite"><div class="wrap">
	<p class="sur">Espace client</p>
	<h1><?php echo $u->exists() ? 'Bonjour ' . esc_html($u->first_name ?: $u->display_name) . ',' : 'Votre espace client'; ?></h1>
</div></section>

<?php if (!$u->exists()) : ?>
<section><div class="wrap deux">
	<div>
		<h2>Retrouvez vos devis <em>et vos factures</em></h2>
		<p>Votre espace est créé lors de votre première demande de devis. Vous y suivez vos demandes, téléchargez vos devis et factures, et réglez en ligne.</p>
		<div class="boutons"><a class="btn lign" href="<?php echo esc_url(aw_url('devis')); ?>">Faire une demande de devis</a></div>
	</div>
	<div class="formulaire connexion">
		<h3>Se connecter</h3>
		<?php wp_login_form(['redirect' => aw_url('espace-client'), 'label_username' => 'E-mail ou identifiant', 'label_password' => 'Mot de passe', 'label_remember' => 'Rester connecté', 'label_log_in' => 'Se connecter']); ?>
		<p class="petit"><a href="<?php echo esc_url(wp_lostpassword_url(aw_url('espace-client'))); ?>">Mot de passe oublié ou première connexion ?</a></p>
	</div>
</div></section>

<?php else :
	$devis = get_posts(['post_type' => 'devis', 'numberposts' => 50, 'meta_key' => '_aw_client', 'meta_value' => $u->ID]);
	$factures = get_posts(['post_type' => 'facture', 'post_status' => 'publish', 'numberposts' => 100, 'meta_key' => '_aw_client', 'meta_value' => $u->ID]);
	$a_payer = 0;
	foreach ($factures as $f) if (get_post_meta($f->ID, '_aw_statut', true) === 'a_payer') $a_payer += (float) get_post_meta($f->ID, '_aw_montant', true);
	$sd = aw_statuts_devis(); $sf = aw_statuts_facture();
	$stripe = (bool) get_option('aw_stripe_sk');
	$p = $_GET['paiement'] ?? ''; ?>
<section class="espace"><div class="wrap">
	<?php if ($p === 'ok') echo '<p class="alerte ok">Merci, votre paiement a bien été reçu.</p>'; elseif ($p === 'annule') echo '<p class="alerte">Le paiement a été annulé : votre facture reste à régler.</p>'; elseif ($p === 'erreur') echo '<p class="alerte ko">Le paiement en ligne n\'a pas pu démarrer. Réessayez, ou utilisez un autre mode de paiement.</p>'; ?>

	<div class="tuiles">
		<a class="tuile" href="#devis"><span>Mes devis</span><strong><?php echo count($devis); ?></strong></a>
		<a class="tuile" href="#factures"><span>Mes factures</span><strong><?php echo count($factures); ?></strong></a>
		<a class="tuile<?php echo $a_payer ? ' due' : ''; ?>" href="#paiement"><span>Reste à régler</span><strong><?php echo esc_html(aw_euro($a_payer)); ?></strong></a>
	</div>

	<div id="devis" class="bloc-espace">
		<div class="titre-ligne"><h2>Mes devis</h2><a class="btn petit-btn" href="<?php echo esc_url(aw_url('devis')); ?>">Nouvelle demande</a></div>
		<?php if (!$devis) : ?><p class="petit">Aucune demande pour l'instant.</p><?php else : ?>
		<div class="tableau"><table><thead><tr><th>Demande</th><th>Date</th><th>Statut</th><th>Montant</th><th></th></tr></thead><tbody>
		<?php foreach ($devis as $d) : $st = get_post_meta($d->ID, '_aw_statut', true) ?: 'recu'; $fin = get_post_meta($d->ID, '_aw_final', true); ?>
			<tr><td><strong><?php echo esc_html(get_the_title($d)); ?></strong></td><td><?php echo esc_html(get_the_date('j M Y', $d)); ?></td>
			<td><span class="statut s-<?php echo esc_attr($st); ?>"><?php echo esc_html($sd[$st] ?? ''); ?></span></td>
			<td class="montant"><?php echo $fin !== '' ? esc_html(aw_euro($fin)) : '<small>estimé</small> ' . esc_html(aw_euro(get_post_meta($d->ID, '_aw_total', true))); ?></td>
			<td><?php if (get_post_meta($d->ID, '_aw_pdf', true)) echo '<a class="fleche" href="' . esc_url(aw_lien_pdf($d->ID)) . '" target="_blank">Télécharger le PDF</a>'; ?></td></tr>
		<?php endforeach; ?>
		</tbody></table></div>
		<?php endif; ?>
	</div>

	<div id="factures" class="bloc-espace">
		<h2>Mes factures</h2>
		<?php if (!$factures) : ?><p class="petit">Aucune facture pour l'instant.</p><?php else : ?>
		<div class="tableau"><table><thead><tr><th>Facture</th><th>Date</th><th>Échéance</th><th>Statut</th><th>Montant</th><th>Actions</th></tr></thead><tbody>
		<?php foreach ($factures as $f) : $st = get_post_meta($f->ID, '_aw_statut', true) ?: 'a_payer'; $date = get_post_meta($f->ID, '_aw_date', true); $ech = get_post_meta($f->ID, '_aw_echeance', true); $cb = get_post_meta($f->ID, '_aw_lien_cb', true); ?>
			<tr><td><strong><?php echo esc_html(get_the_title($f)); ?></strong></td>
			<td><?php echo $date ? esc_html(date_i18n('j M Y', strtotime($date))) : '—'; ?></td>
			<td><?php echo $ech ? esc_html(date_i18n('j M Y', strtotime($ech))) : '—'; ?></td>
			<td><span class="statut s-<?php echo esc_attr($st); ?>"><?php echo esc_html($sf[$st] ?? ''); ?></span></td>
			<td class="montant"><?php echo esc_html(aw_euro(get_post_meta($f->ID, '_aw_montant', true))); ?></td>
			<td class="actions">
				<?php if (get_post_meta($f->ID, '_aw_pdf', true)) echo '<a class="fleche" href="' . esc_url(aw_lien_pdf($f->ID)) . '" target="_blank">PDF</a>'; ?>
				<?php if ($st === 'a_payer') : ?>
					<?php if ($stripe) : ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="aw_payer"><input type="hidden" name="facture" value="<?php echo $f->ID; ?>"><?php wp_nonce_field('aw_payer_' . $f->ID, '_aw', false); ?><button class="btn petit-btn">Payer par carte</button></form><?php endif; ?>
					<?php if ($cb) : ?><a class="btn petit-btn lign" href="<?php echo esc_url($cb); ?>" target="_blank" rel="noopener">Lien de paiement</a><?php endif; ?>
				<?php endif; ?>
			</td></tr>
		<?php endforeach; ?>
		</tbody></table></div>
		<?php endif; ?>
	</div>

	<div id="paiement" class="bloc-espace">
		<h2>Modes de paiement</h2>
		<div class="paiements">
			<?php if ($stripe) : ?><div class="carte"><span class="ic-carte" aria-hidden="true"><?php echo aw_icone_paiement('cb'); ?></span><h3>Carte bancaire en ligne</h3><p>Réglez une facture en un clic avec le bouton « Payer par carte » : paiement sécurisé par Stripe, Ardéweb n'a jamais accès à vos coordonnées bancaires.</p></div><?php endif; ?>
			<div class="carte"><span class="ic-carte" aria-hidden="true"><?php echo aw_icone_paiement('cb'); ?></span><h3>Lien de paiement</h3><p>Quand une facture comporte un lien de paiement, cliquez sur « Lien de paiement » pour régler par carte sur une page sécurisée.</p></div>
			<div class="carte"><span class="ic-carte" aria-hidden="true"><?php echo aw_icone_paiement('sepa'); ?></span><h3>Prélèvement SEPA</h3><p>Idéal pour les formules de suivi mensuelles : vous signez un mandat une fois, et les échéances sont prélevées automatiquement. Demandez-le nous par e-mail.</p></div>
			<div class="carte"><h3>3× sans frais <img class="logo-alma" src="<?php echo esc_url(get_template_directory_uri() . '/assets/alma.png'); ?>" alt="avec Alma" width="60" height="16"></h3><p>Réglez votre projet en trois fois, sans frais, par carte bancaire. Sur demande, on vous envoie votre lien Alma (sous réserve d'acceptation par Alma).</p></div>
			<div class="carte"><span class="ic-carte" aria-hidden="true"><?php echo aw_icone_paiement('virement'); ?></span><h3>Virement bancaire</h3>
				<?php if (get_option('aw_rib_iban')) : ?>
					<dl class="rib"><?php foreach (['aw_rib_titulaire' => 'Titulaire', 'aw_rib_iban' => 'IBAN', 'aw_rib_bic' => 'BIC', 'aw_rib_banque' => 'Banque'] as $k => $l) if (get_option($k)) echo '<dt>' . $l . '</dt><dd>' . esc_html(get_option($k)) . '</dd>'; ?></dl>
					<p class="petit">Indiquez le numéro de facture en référence du virement.</p>
				<?php else : ?><p>Nos coordonnées bancaires figurent sur chaque facture. Indiquez le numéro de facture en référence du virement.</p><?php endif; ?>
			</div>
		</div>
		<p class="acompte">Après validation du devis, un acompte de 30 % du montant est demandé ; le solde est réglé à la livraison.</p><p class="petit"> Une question sur une facture ? <a href="mailto:<?php echo AW_EMAIL; ?>"><?php echo AW_EMAIL; ?></a> · <?php echo AW_TEL; ?></p>
	</div>

	<div class="bloc-espace compte">
		<h2>Mon compte</h2>
		<p><?php echo esc_html($u->display_name); ?> · <?php echo esc_html($u->user_email); ?></p>
		<div class="boutons"><a class="btn lign petit-btn" href="<?php echo esc_url(wp_lostpassword_url(aw_url('espace-client'))); ?>">Changer mon mot de passe</a><a class="btn lign petit-btn" href="<?php echo esc_url(wp_logout_url(aw_url('espace-client'))); ?>">Se déconnecter</a></div>
	</div>
</div></section>
<?php endif;
get_footer();
