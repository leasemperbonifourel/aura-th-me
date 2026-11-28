<?php get_header();
lfs_tete('L\'association solidaire du groupe LFS &amp; CO', 'Association Live &amp; Believe', 'Un toit, un repas, un nouveau départ.', lfs_bouton('Demander de l\'aide', add_query_arg('sujet', 'aide', lfs_url('contact')) . '#formulaire', 'clair') . lfs_bouton('Soutenir l\'association', '#agir', 'ligne-clair'), '<div class="chiffre-cote"><strong>30+</strong><span>familles déjà accompagnées, avec le soutien de nos partenaires Carrefour France et Groupe U Coopérative.</span></div>'); ?>
<aside class="urgence" role="note"><div class="wrap"><strong>Besoin d'un hébergement ce soir&nbsp;?</strong> Appelez le <a href="tel:115">115</a>, le numéro gratuit de l'urgence sociale. En cas de danger, appelez le <a href="tel:112">112</a>.</div></aside>
<section class="band"><div class="wrap duo">
	<div><p class="etiquette">Notre mission</p><div class="souligne"></div><h2>Agir vite, accompagner longtemps</h2>
	<p class="lead">L'association vient en aide aux personnes et aux familles en grande difficulté qui ont besoin d'une réponse rapide : un endroit où dormir, de quoi manger, et quelqu'un pour les aider à se relever.</p>
	<p>Nous croyons qu'une main tendue au bon moment peut changer le cours d'une vie.</p></div>
	<ul class="filets">
		<li><strong>Hébergement d'urgence</strong><span>Une solution pour dormir à l'abri quand il n'y en a plus aucune, le temps de reprendre pied.</span></li>
		<li><strong>Aide alimentaire</strong><span>Courses, colis et produits d'hygiène, avec le soutien de Carrefour France et de Groupe U Coopérative.</span></li>
		<li><strong>Accompagnement social</strong><span>Un suivi par des travailleurs sociaux diplômés d'État et un soutien psychologique.</span></li>
		<li><strong>Retour à l'insertion</strong><span>Démarches administratives, accès aux droits, recherche d'emploi ou de formation.</span></li>
	</ul>
</div></section>
<section class="band ivoire"><div class="wrap">
	<?php lfs_titre_section('L\'accompagnement', 'Trois étapes, à votre rythme'); ?>
	<ol class="etapes trois">
		<li><h3>Le premier rendez-vous</h3><p>Nous vous écoutons, faisons le point sur vos besoins et répondons d'abord aux urgences.</p></li>
		<li><h3>Le suivi</h3><p>Des rendez-vous réguliers, des aides concrètes et des démarches faites ensemble.</p></li>
		<li><h3>Le nouveau départ</h3><p>Nous mesurons le chemin parcouru. Et la porte reste toujours ouverte.</p></li>
	</ol>
	<p class="engagements-ligne"><strong>Nos engagements :</strong> une écoute sans jugement · le respect de la confidentialité · le respect de vos choix.</p>
</div></section>
<section class="band"><div class="wrap duo">
	<div><p class="etiquette">Une équipe de professionnels</p><div class="souligne"></div><h2>Évaluer l'urgence, apporter la bonne aide</h2>
	<p class="lead">Chaque demande est étudiée selon un protocole strict, qui permet d'évaluer le degré d'urgence et de décider de l'aide la plus juste.</p>
	<p>L'association est présidée par Léa S.FOUREL, avec Théo SEMPERBONI comme co-président.</p></div>
	<ul class="filets">
		<li><strong>Travailleurs sociaux</strong><span>Des professionnels diplômés d'État, de l'urgence à la stabilisation.</span></li>
		<li><strong>Psychologue</strong><span>Un espace d'écoute et de soutien, pour reprendre confiance.</span></li>
		<li><strong>Chargé·e de réinsertion</strong><span>Pour retrouver un logement, un emploi ou une formation.</span></li>
	</ul>
</div></section>
<section class="band sauge" id="agir"><div class="wrap">
	<?php lfs_titre_section('Agir avec nous', 'Vous aussi, vous pouvez y croire'); ?>
	<ul class="grille-agir">
		<li><h3>Faire un don</h3><p>Financier ou en nature : denrées, produits d'hygiène, vêtements.</p><a class="lien" href="<?php echo esc_url(add_query_arg('sujet', 'soutien', lfs_url('contact'))); ?>#formulaire">Proposer un don<?php echo lfs_icone('fleche'); ?></a></li>
		<li><h3>Adhérer</h3><p>Adhérent, bienfaiteur ou bénévole : une cotisation unique de 10 € par an.</p><a class="lien" href="<?php echo esc_url(add_query_arg('sujet', 'soutien', lfs_url('contact'))); ?>#formulaire">Devenir adhérent<?php echo lfs_icone('fleche'); ?></a></li>
		<li><h3>Devenir bénévole</h3><p>Quelques heures pour accueillir, collecter ou accompagner.</p><a class="lien" href="<?php echo esc_url(add_query_arg('sujet', 'soutien', lfs_url('contact'))); ?>#formulaire">Rejoindre l'équipe<?php echo lfs_icone('fleche'); ?></a></li>
		<li><h3>Devenir partenaire</h3><p>Entreprises et commerces, rejoignez Carrefour France et Groupe U Coopérative à nos côtés.</p><a class="lien" href="<?php echo esc_url(add_query_arg('sujet', 'soutien', lfs_url('contact'))); ?>#formulaire">Devenir partenaire<?php echo lfs_icone('fleche'); ?></a></li>
	</ul>
</div></section>
<section class="band serre"><div class="wrap recrute">
	<div><p class="etiquette">Besoin d'aide</p><h2>Parlons-en, en toute confidentialité</h2><p>Un premier échange suffit pour faire le point sur votre situation, sans jugement. <a href="mailto:<?php echo LFS_ASSO; ?>"><?php echo LFS_ASSO; ?></a> · <a href="tel:<?php echo LFS_TEL_LIEN; ?>"><?php echo LFS_TEL; ?></a></p></div>
	<div class="actions"><?php echo lfs_bouton('Écrire à l\'association', add_query_arg('sujet', 'aide', lfs_url('contact')) . '#formulaire') . lfs_bouton('WhatsApp', lfs_wa('Bonjour, je contacte l\'association Live & Believe.'), 'ligne', true); ?></div>
</div></section>
<?php get_footer();
