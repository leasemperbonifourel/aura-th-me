<?php get_header();
lfs_tete('Une marque LFS &amp; CO · Création web et objets publicitaires', 'Ardéweb', 'Faire connaître votre activité, en ligne et sur le terrain.', lfs_bouton('Estimer mon projet', 'https://ardeweb.fr/devis/', 'clair', true) . lfs_bouton('Écrire sur WhatsApp', lfs_wa('Bonjour Ardéweb, j\'aimerais parler de mon projet.'), 'ligne-clair', true), '<div class="logo-cadre"><img src="' . esc_url(lfs_img('ardeweb.png')) . '" alt="Logo Ardéweb" width="160" height="92"></div>'); ?>
<section class="band"><div class="wrap">
	<?php lfs_titre_section('Ce que nous créons', 'De votre site à vos objets publicitaires', 'Une même image partout où vos clients vous rencontrent.'); ?>
	<ul class="grille-services">
		<li><p class="etiquette">Web</p><h3>Sites internet</h3><p>Un site clair, rapide et lisible sur téléphone, qui présente votre activité et donne envie de vous contacter.</p><span class="prix">dès 690 € TTC</span></li>
		<li><p class="etiquette">Image</p><h3>Identité visuelle</h3><p>Logo, couleurs, typographies et charte graphique, pour une image cohérente sur tous vos supports.</p><span class="prix">dès 290 € TTC</span></li>
		<li><p class="etiquette">Objets</p><h3>Objets publicitaires</h3><p>Textile, goodies, cadeaux d'affaires : votre logo bien imprimé, sur le bon support.</p><span class="prix">dès 0,60 € TTC l'unité</span></li>
		<li><p class="etiquette">Suivi</p><h3>Accompagnement</h3><p>Hébergement, maintenance, mises à jour et sauvegardes, pour un site toujours à jour et en sécurité.</p><span class="prix">dès 49 € TTC par mois</span></li>
	</ul>
	<p class="note">Prix TTC, TVA non applicable (article 293 B du CGI). Chaque projet fait l'objet d'un devis gratuit et personnalisé.</p>
</div></section>
<section class="band ivoire"><div class="wrap">
	<?php lfs_titre_section('Notre méthode', 'Quatre étapes, un seul interlocuteur'); ?>
	<ol class="etapes">
		<li><h3>Le brief</h3><p>Nous parlons de votre activité, de vos clients et de vos envies.</p></li>
		<li><h3>Le devis</h3><p>Clair et détaillé. Un acompte de 30 % est demandé à la validation.</p></li>
		<li><h3>Les maquettes</h3><p>Nous créons, vous relisez, nous ajustons jusqu'à la bonne version.</p></li>
		<li><h3>La livraison</h3><p>Site en ligne ou fichiers finaux, et nous restons joignables.</p></li>
	</ol>
</div></section>
<section class="band serre sombre"><div class="wrap recrute">
	<div><p class="etiquette">Votre projet</p><h2>Tous les tarifs et le devis en ligne</h2><p>Sur ardeweb.fr, estimez votre projet en quatre questions et suivez vos devis et factures dans votre espace client.</p></div>
	<div class="actions"><?php echo lfs_bouton('Aller sur ardeweb.fr', 'https://ardeweb.fr', 'clair', true) . lfs_bouton('Nous écrire', add_query_arg('sujet', 'ardeweb', lfs_url('contact')) . '#formulaire', 'ligne-clair'); ?></div>
</div></section>
<?php get_footer();
