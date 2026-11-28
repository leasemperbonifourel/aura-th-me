<?php get_header();
lfs_tete('Espace presse', 'Parler de <em>Léa FOURELS &amp; CO</em>', 'Présentation, chiffres clés, communiqués et logos à télécharger.'); ?>
<section class="band"><div class="wrap duo">
	<div><p class="etiquette">En bref</p><div class="souligne"></div><h2>Le groupe en quelques lignes</h2></div>
	<div class="texte">
		<p class="lead">Fondé en 2026 à Saint-Jean-de-Muzols (Ardèche) par Léa S.FOUREL, Léa FOURELS &amp; CO est un groupe familial qui réunit deux marques, Ardéweb (création web, identité visuelle et objets publicitaires) et Aura (parfums d'inspiration et concept store), ainsi que l'association solidaire Live &amp; Believe.</p>
		<p>Le groupe est dirigé par Léa S.FOUREL, dirigeante, et Théo SEMPERBONI, directeur général. En 2027, il recrute 13 collaborateurs en CDI à Tain-l'Hermitage (Drôme) et lance Sky et Dreamers, les premiers parfums signés Aura.</p>
	</div>
</div></section>
<section class="band serre ivoire"><div class="wrap">
	<ul class="chiffres">
		<li><strong>2026</strong><span>année de création</span></li>
		<li><strong>2</strong><span>marques et une association</span></li>
		<li><strong>249</strong><span>parfums d'inspiration chez Aura</span></li>
		<li><strong>30+</strong><span>familles accompagnées</span></li>
	</ul>
</div></section>
<?php $cp = get_category_by_slug('communiques-de-presse'); $com = $cp ? get_posts(['category' => $cp->term_id, 'numberposts' => 6]) : []; ?>
<section class="band"><div class="wrap">
	<?php lfs_titre_section('Communiqués', 'Nos communiqués de presse'); ?>
	<?php if ($com) : ?><div class="grille-articles"><?php foreach ($com as $p) echo lfs_carte_article($p); ?></div>
	<?php else : ?><p class="vide">Nos communiqués seront publiés ici. En attendant, retrouvez toute l'actualité du groupe dans <a href="<?php echo esc_url(lfs_url('actualites')); ?>">nos actualités</a>.</p><?php endif; ?>
</div></section>
<section class="band ivoire" id="kit"><div class="wrap">
	<?php lfs_titre_section('Kit média', 'Logos à télécharger', 'Merci de ne pas modifier les logos (couleurs, proportions) et de leur laisser un peu d\'espace autour.'); ?>
	<ul class="grille-logos">
		<li><div class="logo-apercu"><img src="<?php echo esc_url(lfs_img('lfs-logo-compact.svg')); ?>" alt="Logo Léa FOURELS &amp; CO" width="160" height="57"></div><strong>Léa FOURELS &amp; CO</strong><a class="lien" href="<?php echo esc_url(lfs_img('lfs-logo-compact.svg')); ?>" download><?php echo lfs_icone('dl'); ?>SVG</a></li>
		<li><div class="logo-apercu sombre-fond"><img src="<?php echo esc_url(lfs_img('lfs-logo-clair.svg')); ?>" alt="Logo Léa FOURELS &amp; CO, version claire" width="160" height="57"></div><strong>Version sur fond foncé</strong><a class="lien" href="<?php echo esc_url(lfs_img('lfs-logo-clair.svg')); ?>" download><?php echo lfs_icone('dl'); ?>SVG</a></li>
		<li><div class="logo-apercu"><img src="<?php echo esc_url(lfs_img('ardeweb.png')); ?>" alt="Logo Ardéweb" width="110" height="63"></div><strong>Ardéweb</strong><a class="lien" href="<?php echo esc_url(lfs_img('ardeweb.png')); ?>" download><?php echo lfs_icone('dl'); ?>PNG</a></li>
		<li><div class="logo-apercu"><img src="<?php echo esc_url(lfs_img('aura-monogramme.png')); ?>" alt="Logo Aura" width="82" height="63"></div><strong>Aura</strong><a class="lien" href="<?php echo esc_url(lfs_img('aura-monogramme.png')); ?>" download><?php echo lfs_icone('dl'); ?>PNG</a></li>
	</ul>
	<div class="couleurs"><p class="etiquette">Couleurs du groupe</p><ul><li><span style="background:#1f2d2a"></span>Forêt #1F2D2A</li><li><span style="background:#a6633f"></span>Cuivre #A6633F</li><li><span style="background:#d9a79c"></span>Rose poudré #D9A79C</li><li><span style="background:#f4efe7;border:1px solid #dde2da"></span>Lin #F4EFE7</li></ul></div>
</div></section>
<section class="band serre sombre"><div class="wrap recrute">
	<div><p class="etiquette">Contact presse</p><h2>Une interview, un reportage&nbsp;?</h2><p>Léa S.FOUREL répond aux journalistes : <a href="mailto:<?php echo LFS_EMAIL; ?>"><?php echo LFS_EMAIL; ?></a> · <a href="tel:<?php echo LFS_TEL_LIEN; ?>"><?php echo LFS_TEL; ?></a></p></div>
	<div class="actions"><?php echo lfs_bouton('Écrire au service presse', add_query_arg('sujet', 'presse', lfs_url('contact')) . '#formulaire', 'clair'); ?></div>
</div></section>
<?php get_footer();
