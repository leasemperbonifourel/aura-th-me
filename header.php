<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); $u = aura_univers(); $nb = aura_panier_nb(); ?>
<a class="evitement" href="#contenu">Aller au contenu</a>
<div class="bandeau"><div class="wrap">
	<span>Livraison offerte partout</span><span class="pt">·</span><span>Fabriqué en France et en Europe</span><span class="pt">·</span><span>Paiement sécurisé</span>
</div></div>
<header class="entete"><div class="wrap nav">
	<a class="marque" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Aura — accueil">
		<img src="<?php echo esc_url(aura_asset('logo-aura.png')); ?>" alt="Aura" width="72" height="55">
	</a>
	<nav class="univers" aria-label="Univers">
		<a class="u-parfums" href="<?php echo esc_url(aura_url('parfums')); ?>"<?php echo $u === 'parfums' ? ' aria-current="true"' : ''; ?>>Les Parfums</a>
		<a class="u-shop" href="<?php echo esc_url(aura_url('concept-store')); ?>"<?php echo $u === 'shop' ? ' aria-current="true"' : ''; ?>>Le Concept Store</a>
	</nav>
	<div class="actions">
		<a class="ic" href="<?php echo esc_url(aura_wc_url('myaccount')); ?>" aria-label="Mon espace client"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg></a>
		<a class="ic" href="<?php echo esc_url(aura_wc_url('cart')); ?>" aria-label="Mon panier"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l-1.2 12H6.2z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span class="panier-nb"<?php echo $nb ? '' : ' hidden'; ?>><?php echo (int) $nb; ?></span></a>
		<button class="menu-btn" aria-expanded="false" aria-controls="menu">Menu</button>
	</div>
</div>
<nav id="menu" class="sous-menu" aria-label="Navigation"><div class="wrap">
	<?php if ($u === 'shop') : ?>
		<ul>
			<li><a href="<?php echo esc_url(aura_url('concept-store')); ?>"<?php echo aura_courant('concept-store'); ?>>L'esprit concept store</a></li>
			<li><a href="<?php echo esc_url(aura_wc_url('shop')); ?>"<?php echo (function_exists('is_shop') && is_shop()) ? ' aria-current="page"' : ''; ?>>La boutique</a></li>
			<li><a href="<?php echo esc_url(aura_url('catalogue') . '#boutique'); ?>">Le catalogue</a></li>
			<?php if (taxonomy_exists('product_cat')) foreach (get_terms(['taxonomy' => 'product_cat', 'hide_empty' => false, 'exclude' => (int) get_option('default_product_cat'), 'number' => 5]) as $t) : if (is_wp_error($t)) continue; ?>
				<li><a href="<?php echo esc_url(get_term_link($t)); ?>"<?php echo is_tax('product_cat', $t->term_id) ? ' aria-current="page"' : ''; ?>><?php echo esc_html($t->name); ?></a></li>
			<?php endforeach; ?>
			<?php if ($cid = (int) get_option('aura_carte_cadeau_id')) : ?><li><a href="<?php echo esc_url(get_permalink($cid)); ?>">Cartes cadeaux</a></li><?php endif; ?>
		</ul>
	<?php else : ?>
		<ul>
			<li><a href="<?php echo esc_url(aura_url('parfums')); ?>"<?php echo aura_courant('parfums'); ?>>L'univers parfums</a></li>
			<li><a href="<?php echo esc_url(aura_url('catalogue')); ?>"<?php echo aura_courant('catalogue'); ?>>Le catalogue</a></li>
			<li><a href="<?php echo esc_url(aura_url('parfums/trouver-mon-parfum')); ?>"<?php echo aura_courant('parfums/trouver-mon-parfum'); ?>>Trouver mon parfum</a></li>
			<li><a href="<?php echo esc_url(aura_url('parfums/parfums-d-inspiration')); ?>"<?php echo aura_courant('parfums/parfums-d-inspiration'); ?>>Les parfums d'inspiration</a></li>
			<li><a href="<?php echo esc_url(aura_url('parfums/histoire-du-parfum')); ?>"<?php echo aura_courant('parfums/histoire-du-parfum'); ?>>L'histoire du parfum</a></li>
			<li><a href="<?php echo esc_url(aura_url('parfums/mallette-voyageuse')); ?>"<?php echo aura_courant('parfums/mallette-voyageuse'); ?>>Les Mallettes Voyageuses</a></li>
			<li><a href="<?php echo esc_url(aura_url('parfums/liste-des-parfums')); ?>"<?php echo aura_courant('parfums/liste-des-parfums'); ?>>Liste des parfums</a></li>
			<li><a href="<?php echo esc_url(aura_url('a-propos')); ?>"<?php echo aura_courant('a-propos'); ?>>À propos</a></li>
		</ul>
	<?php endif; ?>
	<p class="autre-univers">
		<?php if ($u === 'shop') : ?><a href="<?php echo esc_url(aura_url('parfums')); ?>">Univers Parfums →</a>
		<?php else : ?><a href="<?php echo esc_url(aura_url('concept-store')); ?>">Concept Store →</a><?php endif; ?>
	</p>
</div></nav>
</header>
<main id="contenu">
