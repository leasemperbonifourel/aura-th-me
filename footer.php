</main>
<section class="appel"><div class="wrap">
	<div>
		<p class="sur">On en parle ?</p>
		<h2>Un projet qui mijote ? <em>Venez nous le raconter.</em></h2>
	</div>
	<div class="boutons">
		<a class="btn clair" href="<?php echo esc_url(aw_url('devis')); ?>">Raconter mon projet</a>
		<a class="btn lign-clair" href="<?php echo esc_url(AW_RDV); ?>" target="_blank" rel="noopener">Prendre rendez-vous</a>
	</div>
</div></section>
<footer class="pied"><div class="wrap">
	<div class="pied-haut">
		<div>
			<?php echo aw_logo(); ?>
			<p>Un atelier de création ardéchois : sites internet, logos, objets publicitaires et un coup de main quand il le faut. Une marque LFS &amp; CO.</p>
		</div>
		<div>
			<h4>Prestations</h4>
			<p><?php foreach (aw_poles() as $slug => $p) echo '<a href="' . esc_url(aw_url($slug)) . '">' . esc_html($p[0]) . '</a><br>'; ?></p>
		</div>
		<div>
			<h4>Ardéweb</h4>
			<p><a href="<?php echo esc_url(aw_url('realisations')); ?>">Réalisations</a><br><a href="<?php echo esc_url(aw_url('tarifs')); ?>">Tarifs</a><br><a href="<?php echo esc_url(aw_url('a-propos')); ?>">À propos</a><br><a href="<?php echo esc_url(aw_url('devis')); ?>">Devis en ligne</a><br><a href="<?php echo esc_url(aw_url('espace-client')); ?>">Espace client</a></p>
		</div>
		<div>
			<h4>Contact</h4>
			<p><a href="tel:+33685190762"><?php echo AW_TEL; ?></a><br><a href="mailto:<?php echo AW_EMAIL; ?>"><?php echo AW_EMAIL; ?></a><br><a href="<?php echo esc_url(AW_RDV); ?>" target="_blank" rel="noopener">Prendre rendez-vous</a><br>Saint-Jean-de-Muzols, Ardèche</p>
		</div>
	</div>
	<div class="bas">
		<span>© <?php echo date('Y'); ?> Ardéweb — Une marque LFS &amp; CO</span>
		<span><a href="<?php echo esc_url(aw_url('mentions-legales')); ?>">Mentions légales</a><?php if ($pp = get_privacy_policy_url()) : ?> · <a href="<?php echo esc_url($pp); ?>">Confidentialité</a><?php endif; ?></span>
	</div>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
