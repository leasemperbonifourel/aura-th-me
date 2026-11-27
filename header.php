<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="evitement" href="#contenu">Aller au contenu</a>
<header class="entete"><div class="wrap nav">
	<a class="marque" href="<?php echo esc_url(home_url('/')); ?>"><?php echo aw_logo(); ?></a>
	<nav id="menu" class="menu" aria-label="Navigation">
		<ul>
			<li class="deroulant"><a href="<?php echo esc_url(aw_url('creation-de-sites')); ?>">Prestations</a>
				<ul>
					<?php foreach (aw_poles() as $slug => $p) : ?>
						<li><a href="<?php echo esc_url(aw_url($slug)); ?>"<?php echo aw_courant($slug); ?>><span class="n"><?php echo $p[2]; ?></span><?php echo esc_html($p[0]); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</li>
			<li><a href="<?php echo esc_url(aw_url('realisations')); ?>"<?php echo aw_courant('realisations'); ?>>Réalisations</a></li>
			<li><a href="<?php echo esc_url(aw_url('tarifs')); ?>"<?php echo aw_courant('tarifs'); ?>>Tarifs</a></li>
			<li><a href="<?php echo esc_url(aw_url('a-propos')); ?>"<?php echo aw_courant('a-propos'); ?>>À propos</a></li>
			<li class="mobile-seul"><a href="<?php echo esc_url(aw_url('espace-client')); ?>">Espace client</a></li>
			<li class="mobile-seul"><a href="<?php echo esc_url(aw_url('devis')); ?>">Devis en ligne</a></li>
		</ul>
	</nav>
	<a class="lien-client" href="<?php echo esc_url(aw_url('espace-client')); ?>"<?php echo aw_courant('espace-client'); ?>><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg><span>Espace client</span></a>
	<a class="btn petit-btn cta-nav" href="<?php echo esc_url(aw_url('devis')); ?>">Devis en ligne</a>
	<button class="menu-btn" aria-expanded="false" aria-controls="menu"><span></span><span></span><span class="sr">Menu</span></button>
</div></header>
<main id="contenu">
