<?php get_header(); $nb = lfs_nb_offres(); ?>

<section class="ouverture">
	<span class="esperluette" aria-hidden="true">&amp;</span>
	<div class="wrap">
		<p class="etiquette">Groupe · Création · Beauté · Solidarité</p>
		<h1>Relier les talents, les métiers et les personnes.</h1>
		<p class="accroche">Ce qui nous relie nous rend plus forts.</p>
		<div class="actions"><?php echo lfs_bouton('Découvrir nos marques', lfs_url('nos-marques'), 'clair') . lfs_bouton('Nous contacter', lfs_url('contact'), 'ligne-clair'); ?></div>
	</div>
</section>

<section class="chiffres-bande" aria-label="Le groupe en chiffres"><div class="wrap">
	<ul class="chiffres">
		<li><strong>2</strong><span>marques : Ardéweb et Aura</span></li>
		<li><strong>1</strong><span>association solidaire</span></li>
		<li><strong>30+</strong><span>familles accompagnées</span></li>
		<li><strong><?php echo (int) $nb; ?></strong><span>postes ouverts en CDI</span></li>
	</ul>
</div></section>

<section class="band"><div class="wrap duo">
	<div>
		<p class="etiquette">Le groupe</p><div class="souligne"></div>
		<h2>Une entreprise familiale devenue groupe</h2>
		<p class="lead">Léa FOURELS &amp; CO réunit deux marques, l'une de création, l'autre de beauté, ainsi qu'une association solidaire.</p>
		<p>Chacune garde son savoir-faire et son caractère. Toutes avancent ensemble, avec la même exigence et la même chaleur. Vous avez un seul interlocuteur, qui vous oriente vers la bonne marque.</p>
		<div class="actions"><?php echo lfs_bouton('Qui sommes-nous', lfs_url('le-groupe'), 'ligne'); ?></div>
	</div>
	<ul class="verbes">
		<li><strong>Relier</strong><span>les métiers, les marques et les personnes.</span></li>
		<li><strong>Créer</strong><span>des sites, des supports et des produits qui donnent envie.</span></li>
		<li><strong>Soutenir</strong><span>les projets des écoles, des associations et des entreprises.</span></li>
		<li><strong>Accompagner</strong><span>celles et ceux qui traversent une période difficile.</span></li>
	</ul>
</div></section>

<section class="band ivoire" id="marques"><div class="wrap">
	<?php lfs_titre_section('Nos marques', 'Deux marques, un même lien', 'Création web et beauté : deux métiers différents, une même façon de travailler.'); ?>
	<div class="grille-marques">
		<a class="carte-marque" href="<?php echo esc_url(lfs_url('nos-marques/ardeweb')); ?>">
			<div class="carte-marque-logo"><img src="<?php echo esc_url(lfs_img('ardeweb.png')); ?>" alt="" width="104" height="60" loading="lazy"></div>
			<p class="etiquette">Création web · Objets publicitaires</p><h3>Ardéweb</h3>
			<p>Sites internet, identité visuelle, supports imprimés et objets publicitaires pour faire connaître votre activité.</p>
			<span class="lien">Découvrir Ardéweb<?php echo lfs_icone('fleche'); ?></span>
		</a>
		<a class="carte-marque" href="<?php echo esc_url(lfs_url('nos-marques/aura')); ?>">
			<div class="carte-marque-logo"><img src="<?php echo esc_url(lfs_img('aura-monogramme.png')); ?>" alt="" width="78" height="60" loading="lazy"></div>
			<p class="etiquette">Beauté · Parfums</p><h3>Aura</h3>
			<p>Des parfums d'inspiration à prix justes, la Mallette Voyageuse, nos propres créations et un concept store de pièces choisies une à une.</p>
			<span class="lien">Découvrir Aura<?php echo lfs_icone('fleche'); ?></span>
		</a>
	</div>
	<a class="bandeau-asso" href="<?php echo esc_url(lfs_url('association-live-believe')); ?>">
		<div><p class="etiquette">Et une association solidaire</p><h3>Association Live &amp; Believe</h3><p>Hébergement d'urgence, aide alimentaire, accompagnement social et soutien psychologique, pour les personnes et les familles en grande difficulté.</p></div>
		<div class="bandeau-asso-chiffre"><strong>30+</strong><span>familles déjà accompagnées</span></div>
		<span class="lien">Découvrir l'association<?php echo lfs_icone('fleche'); ?></span>
	</a>
</div></section>

<?php $actus = get_posts(['numberposts' => 3]); if ($actus) : ?>
<section class="band"><div class="wrap">
	<?php lfs_titre_section('À la une', 'Les dernières actualités'); ?>
	<div class="grille-articles"><?php foreach ($actus as $p) echo lfs_carte_article($p); ?></div>
	<div class="actions centre"><?php echo lfs_bouton('Toutes les actualités', lfs_url('actualites'), 'ligne'); ?></div>
</div></section>
<?php endif; ?>

<section class="band sombre histoire"><div class="wrap duo">
	<div>
		<p class="etiquette">Notre histoire</p><div class="souligne"></div>
		<h2>Ce qui nous relie nous rend plus forts</h2>
	</div>
	<div class="recit">
		<p>En janvier 2026, un proche que j'appréciais énormément est parti rejoindre les étoiles. Quelques mois plus tôt, il m'avait dit :</p>
		<blockquote>« Si t'en as marre, tu prends tes cliques et tes claques, et on t'aidera. »</blockquote>
		<p>Le 7 janvier, je créais mon entreprise. Le 28 mars, jour de son anniversaire, naissait Léa FOURELS &amp; CO.</p>
		<p>Ce qui nous relie nous rend plus forts : c'était lui, et c'est ce que je suis aujourd'hui.</p>
		<p class="signature">Léa S.FOUREL <span>Dirigeante</span></p>
	</div>
</div></section>

<section class="band ivoire"><div class="wrap">
	<?php lfs_titre_section('L\'équipe dirigeante', 'Deux personnes, une même direction', 'Une sœur et un frère, à la tête du groupe et de chacune de ses marques.'); ?>
	<div class="grille-direction">
		<article class="personne"><span class="initiales" aria-hidden="true">LF</span><div><p class="etiquette">Dirigeante</p><h3>Léa S.FOUREL</h3><p>Fondatrice du groupe. Elle porte la vision de Léa FOURELS &amp; CO, crée les marques, signe les parfums Aura et préside l'association Live &amp; Believe.</p></div></article>
		<article class="personne"><span class="initiales" aria-hidden="true">TS</span><div><p class="etiquette">Directeur général</p><h3>Théo SEMPERBONI</h3><p>Il pilote le fonctionnement du groupe et ses équipes, est co-président de l'association Live &amp; Believe et dirige la formation.</p></div></article>
	</div>
</div></section>

<section class="band sauge"><div class="wrap duo">
	<div>
		<p class="etiquette">Vos projets</p><div class="souligne"></div>
		<h2>Financer une sortie, un voyage, un projet</h2>
		<p class="lead">Grâce aux ventes de parfums Aura, votre structure finance ses projets : nous reversons un pourcentage des ventes et travaillons main dans la main avec vous.</p>
		<div class="actions"><?php echo lfs_bouton('Monter un projet avec nous', add_query_arg('sujet', 'financement', lfs_url('contact')) . '#formulaire'); ?></div>
	</div>
	<ul class="filets">
		<li><strong>Établissements scolaires</strong><span>De l'école primaire à l'enseignement supérieur.</span></li>
		<li><strong>Entreprises et CSE</strong><span>Pour vos équipes et vos événements.</span></li>
		<li><strong>Clubs sportifs et associations</strong><span>Associations caritatives comprises.</span></li>
		<li><strong>Santé et médico-social</strong><span>Maisons de retraite, IME, DITEP, CMPP, CAMSP.</span></li>
	</ul>
</div></section>

<?php if ($nb) : ?>
<section class="band serre"><div class="wrap recrute">
	<div><p class="etiquette">Nous recrutons</p><h2><?php echo (int) $nb; ?> postes en CDI</h2><p>Direction et ressources humaines, commercial, concept store Aura et association. À Tain-l'Hermitage (26), prise de poste le 3 mars 2027.</p></div>
	<?php echo lfs_bouton('Voir les offres', lfs_url('recrutement')); ?>
</div></section>
<?php endif; ?>

<section class="band serre ivoire contact-bande"><div class="wrap">
	<div><p class="etiquette">Une question&nbsp;?</p><h2>Parlons-en, comme vous préférez</h2></div>
	<div class="contact-options">
		<a href="<?php echo esc_url(lfs_wa()); ?>" target="_blank" rel="noopener"><?php echo lfs_icone('wa'); ?><span><strong>WhatsApp</strong>Réponse rapide</span></a>
		<a href="tel:<?php echo LFS_TEL_LIEN; ?>"><?php echo lfs_icone('tel'); ?><span><strong><?php echo LFS_TEL; ?></strong>Appel direct</span></a>
		<a href="<?php echo esc_url(lfs_url('contact')); ?>#formulaire"><?php echo lfs_icone('mail'); ?><span><strong>Formulaire</strong>Réponse sous 48 h</span></a>
		<a href="<?php echo esc_url(LFS_RDV); ?>" target="_blank" rel="noopener"><?php echo lfs_icone('rdv'); ?><span><strong>Rendez-vous</strong>En visio ou au téléphone</span></a>
	</div>
</div></section>

<?php get_footer();
