<?php get_header();
$pre = isset($_GET['besoin']) ? sanitize_text_field(wp_unslash($_GET['besoin'])) : '';
$besoins = ['Site vitrine', 'Boutique en ligne', 'Refonte', 'Identité visuelle', 'Objets publicitaires', 'Accompagnement', 'Sur mesure']; ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">Devis gratuit</p>
	<h1>Parlez-nous <em>de votre projet.</em></h1>
	<p class="intro">Quelques lignes suffisent : nous revenons vers vous rapidement avec des questions, puis un devis détaillé et sans engagement.</p>
</div></section>

<section><div class="wrap deux devis">
	<div>
		<p class="sur">Vous préférez en parler ?</p>
		<h2>Réservez un créneau</h2>
		<p>Choisissez directement un moment pour échanger par téléphone ou en visio.</p>
		<div class="boutons"><a class="btn" href="<?php echo esc_url(AW_RDV); ?>" target="_blank" rel="noopener">Prendre rendez-vous</a></div>
		<ul class="liste contact">
			<li><a href="tel:+33685190762"><?php echo AW_TEL; ?></a></li>
			<li><a href="mailto:<?php echo AW_EMAIL; ?>"><?php echo AW_EMAIL; ?></a></li>
		</ul>
	</div>
	<form id="formulaire" class="formulaire" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
		<input type="hidden" name="action" value="aw_devis">
		<?php wp_nonce_field('aw_devis', '_aw', false); ?>
		<input class="hp" name="site_web_hp" tabindex="-1" autocomplete="off" aria-hidden="true">
		<?php if (isset($_GET['envoi'])) echo $_GET['envoi'] === 'ok' ? '<p class="alerte ok">Merci ! Votre demande est bien partie, nous revenons vers vous très vite.</p>' : '<p class="alerte ko">Votre demande n\'a pas pu être envoyée. Écrivez-nous à ' . AW_EMAIL . ' ou appelez le ' . AW_TEL . '.</p>'; ?>
		<fieldset><legend>Votre besoin</legend>
			<div class="puces">
				<?php foreach ($besoins as $b) : ?><label class="puce"><input type="checkbox" name="besoins[]" value="<?php echo esc_attr($b); ?>"<?php checked($pre, $b); ?>><span><?php echo esc_html($b); ?></span></label><?php endforeach; ?>
			</div>
		</fieldset>
		<div class="ligne"><label>Nom et prénom<input name="nom" required autocomplete="name"></label><label>Entreprise ou structure<input name="structure" autocomplete="organization"></label></div>
		<div class="ligne"><label>E-mail<input type="email" name="email" required autocomplete="email"></label><label>Téléphone<input type="tel" name="telephone" autocomplete="tel"></label></div>
		<div class="ligne">
			<label>Budget envisagé<select name="budget"><option value="">Je ne sais pas encore</option><option>Moins de 500 €</option><option>500 à 1 500 €</option><option>1 500 à 3 000 €</option><option>Plus de 3 000 €</option></select></label>
			<label>Délai souhaité<select name="delai"><option value="">Pas d'urgence</option><option>Moins d'un mois</option><option>1 à 3 mois</option><option>Plus de 3 mois</option></select></label>
		</div>
		<label>Site actuel (facultatif)<input type="url" name="existant" placeholder="https://"></label>
		<label>Votre projet<textarea name="message" required placeholder="Votre activité, ce que vous souhaitez, vos idées, vos exemples préférés…"></textarea></label>
		<p class="petit">Vos informations servent uniquement à répondre à votre demande. Voir notre <a href="<?php echo esc_url(get_privacy_policy_url() ?: aw_url('mentions-legales')); ?>">politique de confidentialité</a>.</p>
		<div><button class="btn" type="submit">Envoyer ma demande</button></div>
	</form>
</div></section>

<?php get_footer();
