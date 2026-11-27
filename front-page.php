<?php get_header(); ?>

<section class="accueil-tete">
	<?php echo aura_etoiles('etoiles grand'); ?>
	<div class="wrap">
		<p class="sur">Aura · Ardèche</p>
		<h1>Deux univers,<br><em>une même exigence.</em></h1>
		<p class="intro">Des parfums d'inspiration à prix justes, et un concept store de pièces choisies une à une. Authentiques, fabriqués en France et en Europe.</p>
	</div>
</section>

<section class="portes"><div class="wrap">
	<a class="porte porte-parfums" href="<?php echo esc_url(aura_url('parfums')); ?>">
		<svg class="trait" viewBox="0 0 120 160" aria-hidden="true"><rect x="48" y="10" width="24" height="18" rx="3"/><path d="M54 28v10h12V28"/><rect x="24" y="38" width="72" height="108" rx="16"/><path d="M40 70h40M40 82h28"/></svg>
		<span class="porte-sur">Univers 01</span>
		<h2>Les Parfums</h2>
		<p>249 parfums d'inspiration des plus grandes maisons, les Mallettes Voyageuses, et nos créations Sky &amp; Dreamers.</p>
		<span class="porte-lien">Entrer dans l'univers Parfums <span aria-hidden="true">→</span></span>
	</a>
	<a class="porte porte-shop" href="<?php echo esc_url(aura_url('concept-store')); ?>">
		<svg class="trait" viewBox="0 0 120 160" aria-hidden="true"><path d="M26 58h68l-6 88H32z"/><path d="M44 58V46a16 16 0 0 1 32 0v12"/><path d="M60 92c-8-10-20-2-12 8l12 12 12-12c8-10-4-18-12-8z"/></svg>
		<span class="porte-sur">Univers 02</span>
		<h2>Le Concept Store</h2>
		<p>Petits créateurs, éditions limitées et produits de l'Ardèche. Une sélection courte, rare et soignée, à commander en ligne.</p>
		<span class="porte-lien">Entrer dans le Concept Store <span aria-hidden="true">→</span></span>
	</a>
</div></section>

<section><div class="wrap">
	<p class="sur centre">L'esprit Aura</p>
	<h2 class="centre">Authentique, accessible, choisi avec soin</h2>
	<div class="trois">
		<div class="carte"><span class="n">01</span><h3>Une sélection exigeante</h3><p>Chaque produit est choisi un à un, pour sa qualité, sa tenue et son histoire.</p></div>
		<div class="carte"><span class="n">02</span><h3>Fabriqué en France et en Europe</h3><p>Exclusivement des produits fabriqués en France et en Europe, jamais testés sur les animaux.</p></div>
		<div class="carte"><span class="n">03</span><h3>Des prix justes</h3><p>Le plaisir d'un beau produit, sans le prix d'une grande marque. Livraison offerte partout.</p></div>
	</div>
</div></section>

<section class="annonce"><div class="wrap etroit centre">
	<?php echo aura_etoiles('etoiles'); ?>
	<p class="sur">Création Aura</p>
	<h2>Sky &amp; Dreamers</h2>
	<p>Nos deux premiers parfums signés Aura, fruits d'un an et demi de création. 90 ml · 47&nbsp;€.</p>
	<p class="dates"><span>Précommandes dès le 25 décembre 2026 à 17 h</span><span>Sortie le 7 mars 2027 à 12 h</span></p>
</div></section>

<section><div class="wrap deux">
	<div><p class="sur">Pour les structures</p><h2>Des ventes qui financent vos projets</h2></div>
	<div>
		<p>Écoles, entreprises, CSE, clubs sportifs, établissements de santé et médico-sociaux, associations : une partie des ventes peut être reversée pour financer une sortie, un voyage ou un projet. Nous organisons tout avec vous.</p>
		<div class="boutons"><a class="btn" href="<?php echo esc_url(aura_url('parfums/mallette-voyageuse')); ?>">Organiser une vente</a></div>
	</div>
</div></section>

<?php get_footer();
