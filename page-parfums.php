<?php get_header(); ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">L'univers Parfums</p>
	<h1>Le parfum qui vous ressemble, <em>sans compromis.</em></h1>
	<p class="intro">249 parfums d'inspiration des plus grandes maisons, de belle qualité et à prix accessibles, à sentir chez vous avant de choisir.</p>
	<div class="boutons"><a class="btn" href="<?php echo esc_url(aura_url('catalogue') . '#parfums'); ?>">Voir le catalogue</a><a class="btn lign" href="<?php echo esc_url(aura_url('parfums/trouver-mon-parfum')); ?>">Trouver mon parfum</a><a class="btn lign" href="<?php echo esc_url(aura_url('parfums/mallette-voyageuse')); ?>">Réserver une Mallette</a></div>
</div></section>

<section><div class="wrap">
	<div class="chiffres">
		<div><strong>249</strong><span>parfums d'inspiration</span></div>
		<div><strong>FR · EU</strong><span>fabriqués en France et en Europe</span></div>
		<div><strong>0 €</strong><span>de livraison, partout</span></div>
	</div>
</div></section>

<section class="fond"><div class="wrap">
	<p class="sur">Notre exigence</p>
	<h2>Une origine claire, en France et en Europe</h2>
	<div class="deux-cartes">
		<div class="carte"><h3>Fabriqués en France</h3><p>Une partie de nos parfums est 100 % française, en collections Classique et Prestige, dans un flacon rechargeable de 75 ml.</p></div>
		<div class="carte"><h3>Fabriqués en Europe</h3><p>Les autres sont fabriqués en Europe, selon des recettes françaises, en plusieurs contenances, avec les créations LOVE.</p></div>
	</div>
</div>
</div></section>

<section><div class="wrap">
	<p class="sur">Explorer</p>
	<h2>Tout l'univers Parfums</h2>
	<div class="grille-liens">
		<a class="carte lien" href="<?php echo esc_url(aura_url('parfums/parfums-d-inspiration')); ?>"><h3>Les parfums d'inspiration</h3><p>Ce que c'est, nos collections, nos contenances.</p><span>Découvrir →</span></a>
		<a class="carte lien" href="<?php echo esc_url(aura_url('parfums/mallette-voyageuse')); ?>"><h3>Les Mallettes Voyageuses</h3><p>Les 249 parfums prêtés chez vous, de 2 jours à 2 semaines.</p><span>Réserver →</span></a>
		<a class="carte lien" href="<?php echo esc_url(aura_url('parfums/histoire-du-parfum')); ?>"><h3>L'histoire du parfum</h3><p>Des encens antiques à la pyramide olfactive.</p><span>Lire →</span></a>
		<a class="carte lien" href="<?php echo esc_url(aura_url('catalogue') . '#parfums'); ?>"><h3>Le catalogue</h3><p>Toute la gamme à explorer, par famille, collection ou note.</p><span>Explorer →</span></a>
		<a class="carte lien" href="<?php echo esc_url(aura_url('parfums/liste-des-parfums')); ?>"><h3>La liste des parfums</h3><p>Recevez la liste à jour et nos conseils personnalisés.</p><span>La demander →</span></a>
	</div>
</div></section>

<section class="annonce"><div class="wrap etroit centre">
	<?php echo aura_etoiles('etoiles'); ?>
	<p class="sur">Création Aura</p>
	<h2>Sky &amp; Dreamers</h2>
	<p>Nos deux premiers parfums signés Aura. 90 ml · 47&nbsp;€.</p>
	<p class="dates"><span>Précommandes dès le 25 décembre 2026 à 17 h</span><span>Sortie le 7 mars 2027 à 12 h</span></p>
</div></section>

<section><div class="wrap deux">
	<div><p class="sur">Comment commander</p><h2>Simple, proche, sans détour</h2></div>
	<div>
		<ul class="liste">
			<li>Par téléphone ou par message au <?php echo AURA_TEL; ?></li>
			<li>Lors d'une réunion à domicile ou avec une Mallette Voyageuse</li>
			<li>Sur les marchés où Aura est présente</li>
			<li>Bientôt dans notre boutique de Tain-l'Hermitage</li>
		</ul>
		<p class="petit">Le paiement se fait à la commande : carte bancaire, Wero, virement, espèces ou 3× sans frais avec Alma. Livraison offerte, en Ardèche comme partout ailleurs.</p>
	</div>
</div></section>

<?php get_footer();
