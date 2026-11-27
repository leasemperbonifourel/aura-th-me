<?php get_header(); ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">À propos</p>
	<h1>Aura, une adresse <em>pas comme les autres</em></h1>
	<p class="intro">Des produits rigoureusement sélectionnés, et une valeur au cœur de tout : l'authenticité.</p>
</div></section>

<section><div class="wrap deux">
	<div><p class="sur">Notre histoire</p><h2>Née en Ardèche, par passion</h2></div>
	<div>
		<p>Aura est née de l'amour des parfums et des belles matières. L'idée : rendre accessibles des produits de qualité, sans compromis, et les choisir comme on choisirait pour ses proches.</p>
		<p>Aura réunit deux univers. D'un côté, les parfums : des parfums d'inspiration à prix justes et nos propres créations. De l'autre, un concept store : des pièces de petits créateurs, des éditions limitées et des produits de l'Ardèche. Une sélection courte et soignée, que l'on ne trouve pas partout.</p>
		<p>Aura est une marque du groupe Léa FOURELS &amp; CO.</p>
	</div>
</div></section>

<section class="fond"><div class="wrap">
	<p class="sur">Nos engagements</p><h2>Ce qui compte pour nous</h2>
	<div class="engagements"><span>Fabriqué en France et en Europe</span><span>Jamais testé sur les animaux</span><span>Prix justes</span><span>Livraison offerte partout</span><span>Paiement sécurisé</span><span>Un accompagnement personnalisé</span></div>
</div></section>

<section><div class="wrap deux-cartes">
	<a class="carte lien grand" href="<?php echo esc_url(aura_url('parfums')); ?>"><p class="sur">Univers 01</p><h3>Les Parfums</h3><p>249 parfums d'inspiration, les Mallettes Voyageuses, Sky &amp; Dreamers.</p><span>Découvrir →</span></a>
	<a class="carte lien grand" href="<?php echo esc_url(aura_url('concept-store')); ?>"><p class="sur">Univers 02</p><h3>Le Concept Store</h3><p>Petits créateurs, éditions limitées et produits de l'Ardèche.</p><span>Découvrir →</span></a>
</div></section>

<?php get_footer();
