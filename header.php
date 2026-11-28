<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="evitement" href="#contenu">Aller au contenu</a>
<header class="entete"><div class="wrap">
	<a class="marque" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Léa FOURELS &amp; CO, accueil"><img src="<?php echo esc_url(lfs_img('lfs-logo-compact.svg')); ?>" alt="Léa FOURELS &amp; CO" width="118" height="42"></a>
	<button class="menu-bouton" type="button" aria-expanded="false" aria-controls="nav"><span class="menu-trait" aria-hidden="true"></span><span class="menu-texte">Menu</span></button>
	<nav class="nav" id="nav" aria-label="Navigation principale">
		<ul>
			<li><a href="<?php echo esc_url(lfs_url('le-groupe')); ?>"<?php echo lfs_courant('le-groupe'); ?>>Le groupe</a></li>
			<li class="a-sous"><a href="<?php echo esc_url(lfs_url('nos-marques')); ?>"<?php echo lfs_courant('nos-marques'); ?>>Nos marques</a>
				<button class="sous-bouton" type="button" aria-expanded="false" aria-label="Afficher les marques"><svg viewBox="0 0 12 8" width="10" height="7" aria-hidden="true"><path d="M1 1l5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></button>
				<ul class="sous">
					<li><a href="<?php echo esc_url(lfs_url('nos-marques/ardeweb')); ?>"><img src="<?php echo esc_url(lfs_img('ardeweb.png')); ?>" alt="" width="35" height="20"><span><strong>Ardéweb</strong>Création web et objets publicitaires</span></a></li>
					<li><a href="<?php echo esc_url(lfs_url('nos-marques/aura')); ?>"><img src="<?php echo esc_url(lfs_img('aura-monogramme.png')); ?>" alt="" width="26" height="20"><span><strong>Aura</strong>Parfums et concept store</span></a></li>
				</ul>
			</li>
			<li><a href="<?php echo esc_url(lfs_url('association-live-believe')); ?>"<?php echo lfs_courant('association-live-believe'); ?>>L'association</a></li>
			<li><a href="<?php echo esc_url(lfs_url('engagements')); ?>"<?php echo lfs_courant('engagements'); ?>>Engagements</a></li>
			<li><a href="<?php echo esc_url(lfs_url('actualites')); ?>"<?php echo (is_home() || is_singular('post') || is_category()) ? ' aria-current="page"' : ''; ?>>Actualités</a></li>
			<li><a href="<?php echo esc_url(lfs_url('recrutement')); ?>"<?php echo (lfs_courant('recrutement') || is_singular('offre')) ? ' aria-current="page"' : ''; ?>>Recrutement</a></li>
			<li class="nav-wa"><a class="bouton wa" href="<?php echo esc_url(lfs_wa()); ?>" target="_blank" rel="noopener"><?php echo lfs_icone('wa'); ?>WhatsApp</a></li>
			<li class="nav-contact"><a class="bouton plein petit" href="<?php echo esc_url(lfs_url('contact')); ?>"<?php echo lfs_courant('contact'); ?>>Contact</a></li>
		</ul>
	</nav>
</div></header>
<main id="contenu">
