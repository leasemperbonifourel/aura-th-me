<?php get_header(); the_post(); $id = get_the_ID(); $m = fn($k) => get_post_meta($id, $k, true); $nb = (int) $m('_nb');
lfs_tete('Recrutement · ' . (lfs_poles()[$m('_pole')] ?? 'Offre d\'emploi'), esc_html(get_the_title()) . ($nb > 1 ? ' <em>· ' . $nb . ' postes</em>' : ''), esc_html(get_the_excerpt()), lfs_bouton('Postuler', '#postuler', 'clair') . lfs_bouton('Toutes les offres', lfs_url('recrutement') . '#offres', 'ligne-clair')); ?>
<section class="band"><div class="wrap offre-detail">
	<div class="texte contenu"><?php the_content(); ?></div>
	<aside class="offre-fiche">
		<dl>
			<?php foreach (['_ref' => 'Référence', '_contrat' => 'Contrat', '_temps' => 'Temps de travail', '_salaire' => 'Rémunération', '_lieu' => 'Lieu', '_debut' => 'Prise de poste', '_limite' => 'Date limite'] as $k => $l) if ($m($k)) echo '<div><dt>' . $l . '</dt><dd>' . esc_html($m($k)) . '</dd></div>'; ?>
		</dl>
		<a class="bouton plein" href="#postuler">Postuler à cette offre</a>
		<a class="bouton wa" href="<?php echo esc_url(lfs_wa('Bonjour, j\'ai une question sur l\'offre « ' . get_the_title() . ' » (réf. ' . $m('_ref') . ').')); ?>" target="_blank" rel="noopener"><?php echo lfs_icone('wa'); ?>Une question ?</a>
	</aside>
</div></section>
<section class="band ivoire"><div class="wrap duo">
	<div><p class="etiquette">Postuler</p><div class="souligne"></div><h2>Envoyez-nous votre candidature</h2><p class="lead">Quelques informations, votre CV, et c'est parti. Vous recevez un e-mail de confirmation.</p></div>
	<?php echo lfs_formulaire_candidature($id); ?>
</div></section>
<?php get_footer();
