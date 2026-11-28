<?php get_header();
lfs_tete('Contact', 'Un projet, une question&nbsp;? <em>Parlons-en.</em>', 'Un seul interlocuteur pour toutes nos marques et pour l\'association : nous vous orientons vers la bonne personne.'); ?>
<section class="band serre ivoire"><div class="wrap">
	<div class="contact-options">
		<a href="<?php echo esc_url(lfs_wa()); ?>" target="_blank" rel="noopener"><?php echo lfs_icone('wa'); ?><span><strong>WhatsApp</strong>Écrivez-nous, réponse rapide</span></a>
		<a href="tel:<?php echo LFS_TEL_LIEN; ?>"><?php echo lfs_icone('tel'); ?><span><strong><?php echo LFS_TEL; ?></strong>Appel direct</span></a>
		<a href="mailto:<?php echo LFS_EMAIL; ?>"><?php echo lfs_icone('mail'); ?><span><strong>E-mail</strong><?php echo LFS_EMAIL; ?></span></a>
		<a href="<?php echo esc_url(LFS_RDV); ?>" target="_blank" rel="noopener"><?php echo lfs_icone('rdv'); ?><span><strong>Rendez-vous</strong>Choisissez votre créneau</span></a>
	</div>
</div></section>
<section class="band"><div class="wrap contact-duo">
	<div class="contact-infos">
		<p class="etiquette">Écrire à la bonne adresse</p><div class="souligne"></div>
		<dl>
			<div><dt>Le groupe</dt><dd><a href="mailto:<?php echo LFS_EMAIL; ?>"><?php echo LFS_EMAIL; ?></a></dd></div>
			<div><dt>Ardéweb</dt><dd><a href="mailto:<?php echo LFS_ARDEWEB; ?>"><?php echo LFS_ARDEWEB; ?></a> · <a href="https://ardeweb.fr" target="_blank" rel="noopener">ardeweb.fr</a></dd></div>
			<div><dt>Aura</dt><dd><a href="mailto:<?php echo LFS_EMAIL; ?>"><?php echo LFS_EMAIL; ?></a> · <a href="https://women-liberty.fr" target="_blank" rel="noopener">women-liberty.fr</a></dd></div>
			<div><dt>Association Live &amp; Believe</dt><dd><a href="mailto:<?php echo LFS_ASSO; ?>"><?php echo LFS_ASSO; ?></a></dd></div>
			<div><dt>Recrutement</dt><dd><a href="mailto:<?php echo LFS_RECRUT; ?>"><?php echo LFS_RECRUT; ?></a></dd></div>
			<div><dt>Adresse</dt><dd><?php echo esc_html(LFS_ADRESSE); ?></dd></div>
			<div><dt>Réseaux sociaux</dt><dd><a href="https://www.instagram.com/lfsco_groupe/" target="_blank" rel="noopener">@lfsco_groupe</a> · <a href="https://www.instagram.com/aura.livebelieve/" target="_blank" rel="noopener">@aura.livebelieve</a></dd></div>
		</dl>
		<div class="urgence-carte"><p class="etiquette">Besoin d'aide d'urgence</p><p>Pour un hébergement ce soir, appelez le <a href="tel:115">115</a>, le numéro gratuit de l'urgence sociale. En cas de danger, appelez le <a href="tel:112">112</a>.</p></div>
	</div>
	<div><h2 class="titre-form">Votre message</h2><?php echo lfs_formulaire_contact(); ?></div>
</div></section>
<?php get_footer();
