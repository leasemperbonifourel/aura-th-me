</main>
<?php if (!is_page('contact')) : ?><section class="bande-nl"><div class="wrap"><?php echo lf_newsletter(); ?></div></section><?php endif; ?>
<footer class="pied"><div class="wrap">
	<?php echo lf_illu('brin', 'illu illu-brin'); ?>
	<div class="pied-haut">
		<a href="<?php echo esc_url(home_url('/')); ?>" aria-label="Accueil"><?php echo lf_logo(); ?></a>
		<nav aria-label="Pied de page"><a href="<?php echo esc_url(lf_blog_url()); ?>">Blog</a><a href="<?php echo esc_url(lf_url('a-propos')); ?>">À propos</a><a href="<?php echo esc_url(lf_url('contact')); ?>">Contact</a></nav>
		<?php echo lf_reseaux(); ?>
	</div>
	<div class="bas">
		<span>© <?php echo date('Y'); ?> Léa Fourels</span>
		<span><a href="<?php echo esc_url(lf_url('mentions-legales')); ?>">Mentions légales</a> · <a href="<?php echo esc_url(get_privacy_policy_url() ?: lf_url('politique-de-confidentialite')); ?>">RGPD &amp; confidentialité</a></span>
	</div>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
