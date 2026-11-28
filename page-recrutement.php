<?php get_header(); $nb = lfs_nb_offres();
lfs_tete('Nous rejoindre · Recrutement 2027', 'Construisons <em>le groupe ensemble</em>', 'Création, beauté, solidarité : rejoignez une équipe familiale en pleine croissance.', lfs_bouton('Voir les offres', '#offres', 'clair') . lfs_bouton('Candidature spontanée', '#postuler', 'ligne-clair'), $nb ? '<div class="chiffre-cote"><strong>' . (int) $nb . '</strong><span>postes en CDI à Tain-l\'Hermitage (26), prise de poste le 3 mars 2027.</span></div>' : ''); ?>
<section class="band serre ivoire"><div class="wrap">
	<dl class="conditions">
		<div><dt>Contrat</dt><dd>CDI, pour tous les postes</dd></div>
		<div><dt>Lieu</dt><dd>Tain-l'Hermitage (26)</dd></div>
		<div><dt>Prise de poste</dt><dd>3 mars 2027</dd></div>
		<div><dt>Date limite</dt><dd>15 janvier 2027</dd></div>
		<div><dt>Avantages</dt><dd>Mutuelle prise en charge à 80 % et carte Swile</dd></div>
	</dl>
	<p class="note">Tous nos postes sont ouverts aux personnes en situation de handicap.</p>
</div></section>
<section class="band" id="offres"><div class="wrap">
	<?php lfs_titre_section('Nos offres', 'Les postes ouverts'); ?>
	<?php $poles = lfs_poles(); $toutes = lfs_offres(); if ($toutes) : ?>
	<div class="filtres" role="group" aria-label="Filtrer les offres"><button type="button" aria-pressed="true" data-f="">Toutes</button><?php foreach ($poles as $k => $l) echo '<button type="button" aria-pressed="false" data-f="' . esc_attr($k) . '">' . esc_html(explode(' · ', $l)[0]) . '</button>'; ?></div>
	<?php foreach ($poles as $k => $l) { $o = lfs_offres($k); if (!$o) continue; echo '<div class="groupe-offres" data-pole="' . esc_attr($k) . '"><h3 class="pole">' . esc_html($l) . '</h3><ul class="liste-offres">'; foreach ($o as $x) echo lfs_ligne_offre($x); echo '</ul></div>'; } ?>
	<?php else : ?><p class="vide">Aucun poste ouvert pour le moment. Les candidatures spontanées sont toujours les bienvenues.</p><?php endif; ?>
</div></section>
<section class="band ivoire"><div class="wrap duo">
	<div><p class="etiquette">Candidature spontanée</p><div class="souligne"></div><h2>Envie de nous rejoindre autrement&nbsp;?</h2><p class="lead">Présentez-nous votre parcours : nous lisons toutes les candidatures et vous répondons.</p><p>Vous pouvez aussi écrire à <a href="mailto:<?php echo LFS_RECRUT; ?>"><?php echo LFS_RECRUT; ?></a>.</p></div>
	<?php echo lfs_formulaire_candidature(0); ?>
</div></section>
<?php get_footer();
