<?php get_header(); ?>
<section class="page-tete"><div class="wrap etroit">
	<h1>On s'écrit ?</h1>
	<p class="intro">Une question, une collaboration, ou simplement envie de papoter : je te réponds avec plaisir.</p>
</div></section>
<section class="page-corps"><div class="wrap contact-grille" id="contact">
	<div>
		<p class="sur">E-mail</p>
		<p><a class="gros-lien" href="mailto:<?php echo LF_EMAIL; ?>"><?php echo LF_EMAIL; ?></a></p>
		<p class="sur">Réseaux</p>
		<?php echo lf_reseaux(); ?>
	</div>
	<form class="carte-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
		<input type="hidden" name="action" value="lf_contact"><?php wp_nonce_field('lf_contact', '_lf', false); ?>
		<input class="hp" name="site_hp" tabindex="-1" autocomplete="off" aria-hidden="true">
		<?php if (($_GET['envoi'] ?? '') === 'ok') echo '<p class="alerte" role="status">Merci, ton message est bien parti ! Je te réponds vite.</p>'; elseif (($_GET['envoi'] ?? '') === 'erreur') echo '<p class="alerte ko" role="alert">Le message n\'a pas pu partir : vérifie ton e-mail et ton message.</p>'; ?>
		<div class="ligne"><label>Prénom<input name="prenom" autocomplete="given-name"></label><label>E-mail<input type="email" name="email" required autocomplete="email"></label></div>
		<label>Message<textarea name="message" required></textarea></label>
		<p class="petit">Tes informations servent uniquement à te répondre et sont conservées 3 ans au plus. <a href="<?php echo esc_url(get_privacy_policy_url() ?: lf_url('politique-de-confidentialite')); ?>">Politique de confidentialité (RGPD)</a></p>
		<button class="btn">Envoyer</button>
	</form>
</div></section>
<section class="bande-nl"><div class="wrap"><?php echo lf_newsletter(); ?></div></section>
<?php get_footer();
