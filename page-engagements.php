<?php get_header();
lfs_tete('Nos engagements', 'Entreprendre <em>autrement</em>', 'Créer de la valeur, et la partager : avec nos clients, nos équipes et notre territoire.'); ?>
<section class="band"><div class="wrap">
	<ul class="grille-engagements">
		<li><span class="n">01</span><h3>Solidarité</h3><p>Le groupe porte l'association Live &amp; Believe : hébergement d'urgence, aide alimentaire et accompagnement des familles en grande difficulté. Plus de 30 familles déjà accompagnées.</p><a class="lien" href="<?php echo esc_url(lfs_url('association-live-believe')); ?>">Découvrir l'association<?php echo lfs_icone('fleche'); ?></a></li>
		<li><span class="n">02</span><h3>Fabriqué en France et en Europe</h3><p>Chez Aura, les produits sont exclusivement fabriqués en France et en Europe, et jamais testés sur les animaux.</p><a class="lien" href="<?php echo esc_url(lfs_url('nos-marques/aura')); ?>">Découvrir Aura<?php echo lfs_icone('fleche'); ?></a></li>
		<li><span class="n">03</span><h3>Financer les projets locaux</h3><p>Écoles, clubs, CSE, établissements médico-sociaux : grâce aux ventes de parfums, nous reversons un pourcentage pour financer leurs sorties, voyages et équipements.</p><a class="lien" href="<?php echo esc_url(add_query_arg('sujet', 'financement', lfs_url('contact'))); ?>#formulaire">Monter un projet<?php echo lfs_icone('fleche'); ?></a></li>
		<li><span class="n">04</span><h3>Inclusion</h3><p>Tous nos postes sont ouverts aux personnes en situation de handicap, et la plupart aux débutant·es. Nous formons nos équipes plutôt que d'exiger des parcours parfaits.</p><a class="lien" href="<?php echo esc_url(lfs_url('recrutement')); ?>">Voir nos offres<?php echo lfs_icone('fleche'); ?></a></li>
		<li><span class="n">05</span><h3>Des équipes bien accompagnées</h3><p>Des contrats en CDI, une mutuelle prise en charge à 80 %, une carte Swile pour les repas, la mobilité et les cadeaux.</p></li>
		<li><span class="n">06</span><h3>Ancrage local</h3><p>Un groupe né en Ardèche, qui travaille avec les entreprises, les associations et les commerces entre Ardèche et Drôme.</p></li>
	</ul>
</div></section>
<section class="band serre sombre"><div class="wrap recrute">
	<div><p class="etiquette">Partenaires</p><h2>Ils agissent à nos côtés</h2><p>La Région Auvergne-Rhône-Alpes soutient Léa FOURELS &amp; CO et sa marque Aura. Carrefour France et Groupe U Coopérative soutiennent l'aide alimentaire de l'association Live &amp; Believe.</p></div>
	<?php echo lfs_bouton('Devenir partenaire', add_query_arg('sujet', 'partenariat', lfs_url('contact')) . '#formulaire', 'clair'); ?>
</div></section>
<?php get_footer();
