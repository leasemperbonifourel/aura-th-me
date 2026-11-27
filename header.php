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
	<a class="marque" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Léa Fourels — accueil"><?php echo lf_logo(); ?></a>
	<button class="menu-btn" aria-expanded="false" aria-controls="menu"><span></span><span></span><span class="sr">Menu</span></button>
	<nav id="menu" class="menu" aria-label="Navigation principale">
		<ul>
			<li><a href="<?php echo esc_url(lf_blog_url()); ?>"<?php echo (is_home() || is_single() || is_category()) ? ' aria-current="page"' : ''; ?>>Blog</a></li>
			<li><a href="<?php echo esc_url(lf_url('a-propos')); ?>"<?php echo lf_courant('a-propos'); ?>>À propos</a></li>
			<li><a href="<?php echo esc_url(lf_url('contact')); ?>"<?php echo lf_courant('contact'); ?>>Contact</a></li>
			<li><a class="btn petit-btn" href="#newsletter">Newsletter</a></li>
		</ul>
	</nav>
</div></header>
<main id="contenu">
