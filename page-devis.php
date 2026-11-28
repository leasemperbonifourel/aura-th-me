<?php get_header();
$g = aw_grille();
$pre = isset($_GET['besoin']) ? sanitize_text_field(wp_unslash($_GET['besoin'])) : '';
$map = ['Site vitrine' => 'site', 'Boutique en ligne' => 'site', 'Refonte' => 'site', 'Identité visuelle' => 'identite', 'Objets publicitaires' => 'objets', 'Accompagnement' => 'suivi'];
$pre_b = $map[$pre] ?? '';
$pre_site = ['Site vitrine' => 'vitrine', 'Boutique en ligne' => 'boutique', 'Refonte' => 'refonte'][$pre] ?? 'vitrine';
$u = wp_get_current_user();
$envoi = $_GET['envoi'] ?? ''; ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">Devis gratuit</p>
	<h1>Racontez-nous votre projet, <em>on fait le calcul avec vous.</em></h1>
	<p class="intro">Quatre petites étapes, et l'estimation se met à jour au fur et à mesure. Rien ne vous engage : c'est juste pour y voir clair, ensemble.</p>
</div></section>

<section><div class="wrap">
<?php if ($envoi === 'ok') : ?>
	<div id="formulaire" class="merci">
		<?php echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/ardeweb-monogramme.svg') . '" alt="" width="90">'; ?>
		<h2>Merci, c'est bien arrivé à l'atelier !</h2>
		<p>Vous allez recevoir le récapitulatif de votre estimation par e-mail. On revient vers vous très vite, le temps de bien regarder votre projet. Après validation du devis, un acompte de 30 % du montant est demandé.</p>
		<?php if (($_GET['compte'] ?? '') === '1') : ?><p><strong>Votre espace client est créé :</strong> un e-mail vous permet de choisir votre mot de passe.</p><?php endif; ?>
		<div class="boutons"><a class="btn" href="<?php echo esc_url(aw_url('espace-client')); ?>">Mon espace client</a><a class="btn lign" href="<?php echo esc_url(home_url('/')); ?>">Retour à l'accueil</a></div>
	</div>
<?php else : ?>
	<?php if ($envoi === 'erreur') echo '<p class="alerte ko">Votre demande n\'a pas pu être envoyée. Vérifiez votre nom et votre e-mail, ou écrivez-nous à ' . AW_EMAIL . '.</p>'; ?>
	<div class="configurateur">
	<form id="formulaire" class="config" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" novalidate>
		<input type="hidden" name="action" value="aw_devis">
		<?php wp_nonce_field('aw_devis', '_aw', false); ?>
		<input class="hp" name="site_web_hp" tabindex="-1" autocomplete="off" aria-hidden="true">
		<ol class="progression" aria-hidden="true"><li class="actif">Besoin</li><li>Options</li><li>Projet</li><li>Coordonnées</li></ol>

		<fieldset class="etape" data-etape="1">
			<legend><span class="sur">Étape 1 sur 4</span>De quoi avez-vous besoin ?</legend>
			<p class="petit">Plusieurs choix possibles.</p>
			<div class="choix-grands">
				<?php foreach (['site' => ['Un site internet', 'Page unique, vitrine, pro, boutique ou refonte', 'dès 690 €'], 'identite' => ['Une identité visuelle', 'Logo, charte, kit réseaux', 'dès 290 €'], 'objets' => ['Des objets publicitaires', 'Stylos, textile, mugs, gourdes…', 'dès 0,60 € l\'unité'], 'suivi' => ['Un suivi de site', 'Hébergement, mises à jour, sauvegardes', 'dès 49 € / mois']] as $k => $c) : ?>
					<label class="choix"><input type="checkbox" name="besoins[]" value="<?php echo $k; ?>"<?php checked($pre_b, $k); ?>><span><strong><?php echo esc_html($c[0]); ?></strong><small><?php echo esc_html($c[1]); ?></small><em><?php echo esc_html($c[2]); ?></em></span></label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<fieldset class="etape" data-etape="2">
			<legend><span class="sur">Étape 2 sur 4</span>Précisez vos options</legend>
			<div class="bloc-option" data-besoin="site">
				<h3>Votre site internet</h3>
				<div class="choix-liste">
					<?php foreach ($g['sites'] as $k => $s) : ?>
						<label class="choix ligne-choix"><input type="radio" name="site_type" value="<?php echo $k; ?>" data-prix="<?php echo $s[1]; ?>" data-nom="<?php echo esc_attr($s[0]); ?>"<?php checked($pre_site, $k); ?>><span><strong><?php echo esc_html($s[0]); ?></strong><em><?php echo ($k === 'boutique' || $k === 'refonte' ? 'à partir de ' : '') . esc_html(aw_euro($s[1])); ?></em></span></label>
					<?php endforeach; ?>
				</div>
				<div class="ligne">
					<label>Pages supplémentaires <small>(<?php echo aw_euro($g['page_sup']); ?> la page)</small><input type="number" name="pages_sup" min="0" max="50" value="0" data-prix="<?php echo $g['page_sup']; ?>" data-nom="Page(s) supplémentaire(s)"></label>
					<label>Pages à rédiger par nos soins <small>(<?php echo aw_euro($g['redaction']); ?> la page)</small><input type="number" name="redaction" min="0" max="50" value="0" data-prix="<?php echo $g['redaction']; ?>" data-nom="Rédaction (pages)"></label>
				</div>
			</div>
			<div class="bloc-option" data-besoin="identite">
				<h3>Votre identité visuelle</h3>
				<div class="choix-liste">
					<label class="choix ligne-choix"><input type="radio" name="identite[]" value="" checked data-prix="0"><span><strong>Pas de logo pour l'instant</strong><em>—</em></span></label>
					<?php foreach (['logo', 'logo-charte'] as $k) : ?>
						<label class="choix ligne-choix"><input type="radio" name="identite[]" value="<?php echo $k; ?>" data-prix="<?php echo $g['identite'][$k][1]; ?>" data-nom="<?php echo esc_attr($g['identite'][$k][0]); ?>"><span><strong><?php echo esc_html($g['identite'][$k][0]); ?></strong><em><?php echo aw_euro($g['identite'][$k][1]); ?></em></span></label>
					<?php endforeach; ?>
					<label class="choix ligne-choix"><input type="checkbox" name="identite[]" value="kit" data-prix="<?php echo $g['identite']['kit'][1]; ?>" data-nom="Kit réseaux"><span><strong>+ Kit réseaux</strong><small>Bannières, photo de profil, 6 modèles</small><em><?php echo aw_euro($g['identite']['kit'][1]); ?></em></span></label>
				</div>
			</div>
			<div class="bloc-option" data-besoin="objets">
				<h3>Vos objets publicitaires</h3>
				<p class="petit">Indiquez les quantités souhaitées (prix unitaire, marquage inclus). Bon à tirer : <?php echo aw_euro($g['bat']); ?> par objet.</p>
				<div class="objets">
					<?php foreach ($g['objets'] as $k => $o) : ?>
						<label class="objet"><span><strong><?php echo esc_html($o[0]); ?></strong><small><?php echo aw_euro($o[1]); ?> l'unité · minimum <?php echo (int) $o[2]; ?></small></span><input type="number" name="objets[<?php echo $k; ?>]" min="0" step="1" placeholder="0" data-unite="<?php echo $o[1]; ?>" data-min="<?php echo (int) $o[2]; ?>" data-nom="<?php echo esc_attr($o[0]); ?>" data-bat="<?php echo $g['bat']; ?>"></label>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="bloc-option" data-besoin="suivi">
				<h3>Votre suivi</h3>
				<div class="choix-liste">
					<?php foreach ($g['suivi'] as $k => $s) if ($k !== 'aucun') : ?>
						<label class="choix ligne-choix"><input type="radio" name="suivi" value="<?php echo $k; ?>" data-mensuel="<?php echo $s[1]; ?>" data-nom="Suivi <?php echo esc_attr($s[0]); ?>"<?php checked($k, 'essentiel'); ?>><span><strong><?php echo esc_html($s[0]); ?></strong><small><?php echo $k === 'essentiel' ? 'Hébergement, domaine, mises à jour, sauvegardes hebdo' : 'Tout l\'Essentiel + sauvegardes quotidiennes, 1 h de modifications, rapport mensuel'; ?></small><em><?php echo aw_euro($s[1]); ?> / mois</em></span></label>
					<?php endif; ?>
				</div>
			</div>
			<p class="aucun-besoin petit">Revenez à l'étape 1 pour choisir au moins un besoin, ou passez directement à la suite.</p>
		</fieldset>

		<fieldset class="etape" data-etape="3">
			<legend><span class="sur">Étape 3 sur 4</span>Parlez-nous de votre projet</legend>
			<div class="ligne">
				<label>Délai souhaité<select name="delai"><option value="">Pas d'urgence</option><option>Moins d'un mois</option><option>1 à 3 mois</option><option>Plus de 3 mois</option></select></label>
				<label>Site actuel (facultatif)<input type="url" name="existant" placeholder="https://"></label>
			</div>
			<label>Votre projet, en quelques mots<textarea name="message" placeholder="Ce que vous faites, ce dont vous rêvez, les sites ou les logos qui vous plaisent…"></textarea></label>
		</fieldset>

		<fieldset class="etape" data-etape="4">
			<legend><span class="sur">Étape 4 sur 4</span>Vos coordonnées</legend>
			<div class="ligne"><label>Nom et prénom<input name="nom" required autocomplete="name" value="<?php echo esc_attr($u->exists() ? $u->display_name : ''); ?>"></label><label>Entreprise ou structure<input name="structure" autocomplete="organization"></label></div>
			<div class="ligne"><label>E-mail<input type="email" name="email" required autocomplete="email" value="<?php echo esc_attr($u->exists() ? $u->user_email : ''); ?>"<?php echo $u->exists() ? ' readonly' : ''; ?>></label><label>Téléphone<input type="tel" name="telephone" autocomplete="tel"></label></div>
			<?php if (!$u->exists()) : ?><label class="case"><input type="checkbox" name="compte" value="1" checked> Créer mon espace client pour suivre ma demande, retrouver mes devis et mes factures</label><?php endif; ?>
			<p class="petit">Vos informations servent uniquement à établir votre devis et à suivre votre projet (voir notre <a href="<?php echo esc_url(get_privacy_policy_url() ?: aw_url('politique-de-confidentialite')); ?>" target="_blank">politique de confidentialité RGPD</a>). Le devis final sera soumis à nos <a href="<?php echo esc_url(aw_url('conditions-generales-de-vente')); ?>" target="_blank">conditions générales de vente</a>.</p>
		</fieldset>

		<div class="config-nav">
			<button type="button" class="btn lign" data-nav="prec">Précédent</button>
			<button type="button" class="btn" data-nav="suiv">Suivant</button>
			<button type="submit" class="btn" data-nav="envoyer">Envoyer à l'atelier</button>
		</div>
	</form>

	<aside class="recap" aria-live="polite">
		<p class="sur">Votre estimation</p><p class="recap-mot">On fait le compte au fur et à mesure.</p>
		<ul class="recap-lignes"><li class="vide">Choisissez vos besoins pour voir l'estimation.</li></ul>
		<p class="recap-total"><span>Total estimé</span><strong data-total>0 €</strong></p>
		<p class="recap-mensuel" hidden><span>Puis</span><strong data-mensuel>0 € / mois</strong></p>
		<p class="petit">Prix TTC, TVA non applicable (art. 293 B du CGI). Estimation indicative : le devis définitif est établi après échange, gratuitement et sans engagement.</p>
		<?php echo aw_icones_paiement('icones-paiement clair'); ?>
		<p class="acompte">Après validation du devis, un acompte de 30 % du montant est demandé. Le solde est réglé à la livraison.</p>
		<p class="petit">Vous préférez en parler ? <a href="<?php echo esc_url(AW_RDV); ?>" target="_blank" rel="noopener">Prenez rendez-vous</a> appelez le <a href="tel:+33685190762"><?php echo AW_TEL; ?></a> ou écrivez-nous sur <a href="<?php echo esc_url(aw_whatsapp('Bonjour Ardéweb, j\'ai une question sur mon devis.')); ?>" target="_blank" rel="noopener">WhatsApp</a>.</p>
	</aside>
	</div>
<?php endif; ?>
</div></section>

<?php wp_enqueue_script('aw-devis', get_template_directory_uri() . '/assets/devis.js', [], AW_V, true); get_footer();
