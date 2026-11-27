<?php get_header(); ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">Le Concept Store</p>
	<h1>Des pièces rares, <em>choisies une à une.</em></h1>
	<p class="intro">Petits créateurs, éditions limitées et produits de l'Ardèche : une sélection courte et authentique, fabriquée en France et en Europe.</p>
	<div class="boutons"><a class="btn" href="<?php echo esc_url(aura_wc_url('shop')); ?>">Entrer dans la boutique</a><a class="btn lign" href="<?php echo esc_url(aura_wc_url('myaccount')); ?>">Mon espace client</a></div>
</div></section>

<section><div class="wrap">
	<div class="trois">
		<div class="carte"><span class="n">01</span><h3>Petits créateurs</h3><p>Des artisans et des ateliers indépendants, que l'on rencontre et que l'on a envie de faire connaître.</p></div>
		<div class="carte"><span class="n">02</span><h3>Éditions limitées</h3><p>Des séries courtes et des pièces uniques. Quand c'est parti, c'est parti.</p></div>
		<div class="carte"><span class="n">03</span><h3>L'Ardèche à l'honneur</h3><p>Des produits de notre territoire, pour offrir ou se faire plaisir.</p></div>
	</div>
</div></section>

<?php
$cats = taxonomy_exists('product_cat') ? get_terms(['taxonomy' => 'product_cat', 'hide_empty' => false, 'exclude' => (int) get_option('default_product_cat')]) : [];
if ($cats && !is_wp_error($cats)) : ?>
<section class="fond"><div class="wrap">
	<p class="sur">Explorer</p><h2>Les rayons du concept store</h2>
	<div class="rayons">
		<?php foreach ($cats as $i => $c) : ?>
			<a class="rayon" href="<?php echo esc_url(get_term_link($c)); ?>"><span class="n"><?php echo sprintf('%02d', $i + 1); ?></span><strong><?php echo esc_html($c->name); ?></strong><span class="fl" aria-hidden="true">→</span></a>
		<?php endforeach; ?>
	</div>
</div></section>
<?php endif; ?>

<?php if (shortcode_exists('products')) : ?>
<section><div class="wrap">
	<p class="sur">Nouveautés</p><h2>Les dernières arrivées</h2>
	<?php
	$html = do_shortcode('[products limit="6" columns="3" orderby="date" order="DESC"]');
	if (strpos($html, 'product') !== false) echo $html;
	else do_action('woocommerce_no_products_found');
	?>
	<div class="boutons centre"><a class="btn" href="<?php echo esc_url(aura_wc_url('shop')); ?>">Voir toute la boutique</a></div>
</div></section>
<?php endif; ?>

<section class="fond-sombre"><div class="wrap deux">
	<div><?php echo aura_etoiles('etoiles'); ?><p class="sur">Le Cercle Aura</p><h2>Votre fidélité récompensée</h2></div>
	<div>
		<p>Créez votre espace client : suivez vos commandes, gardez vos adresses et cumulez des points à chaque achat. 1 € dépensé = 1 point ; tous les <?php echo AURA_POINTS_PALIER; ?> points, un bon d'achat de <?php echo AURA_POINTS_REMISE; ?> € vous attend.</p>
		<div class="boutons"><a class="btn clair" href="<?php echo esc_url(aura_wc_url('myaccount')); ?>">Créer mon espace</a></div>
	</div>
</div></section>

<section><div class="wrap deux">
	<div><p class="sur">Bon à savoir</p><h2>Commander en toute sérénité</h2></div>
	<div><ul class="liste">
		<li>Livraison offerte, en France et à l'international</li>
		<li>Paiement en ligne sécurisé</li>
		<li>14 jours pour changer d'avis (voir nos <a href="<?php echo esc_url(aura_url('conditions-generales-de-vente')); ?>">CGV</a>)</li>
		<li>Une question ? <a href="tel:+33685190762"><?php echo AURA_TEL; ?></a> · <a href="mailto:<?php echo AURA_EMAIL; ?>"><?php echo AURA_EMAIL; ?></a></li>
	</ul></div>
</div></section>

<?php get_footer();
