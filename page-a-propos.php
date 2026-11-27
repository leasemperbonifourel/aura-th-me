<?php get_header(); while (have_posts()) : the_post(); ?>
<section class="hero apropos"><div class="wrap hero-grille">
	<figure class="arche" aria-hidden="true"><span class="arche-illu"><?php echo lf_illu('livre', 'illu illu-livre-grand'); ?><?php echo lf_illu('brin', 'illu arche-brin'); ?></span></figure>
	<div class="hero-txt">
		<p class="signature">À propos</p>
		<h1>Moi, c'est Léa</h1>
		<p class="intro">Ardéchoise, webdesigner-graphiste, entrepreneuse et présidente d'association. Voici mon histoire, de mes premiers pas à aujourd'hui.</p>
		<div class="boutons"><a class="btn bleu" href="#parcours">Découvrir mon parcours</a></div>
		<?php echo lf_reseaux(); ?>
	</div>
</div></section>
<section class="parcours-page" id="parcours"><div class="wrap">
	<?php echo lf_illu('livre', 'illu illu-centre petite'); ?>
	<h2>Mon parcours</h2>
	<p class="intro centre">Personnel, scolaire, professionnel et engagé : toutes les étapes qui ont fait de moi celle que je suis.</p>
	<?php echo lf_parcours(); ?>
</div></section>
<section class="citation-bande"><div class="wrap etroit">
	<blockquote>« Si tu en as marre du salariat, tu prends tes affaires et tu te lances à ton compte, tu n'as rien à perdre. »</blockquote>
	<p class="petit">La promesse qui a tout changé</p>
</div></section>
<?php endwhile; get_footer();
