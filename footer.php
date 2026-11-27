</main>
<section class="appel"><div class="wrap">
	<div>
		<p class="sur">On en parle ?</p>
		<h2>Un projet de site ou de logo ? <em>Parlons-en.</em></h2>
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
			<p>Atelier de graphisme et de webdesign en Ardèche : sites internet, identités visuelles, objets publicitaires. Une marque LFS &amp; CO.</p>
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
	<p class="moyens"><span>Paiement</span><?php foreach (AW_PAIEMENTS as $m) echo '<em>' . esc_html($m) . '</em>'; ?></p>
	<p class="region"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.4 6.9H22l-6 4.4 2.3 7L12 16l-6.3 4.3 2.3-7-6-4.4h7.6z"/></svg><?php echo esc_html(AW_REGION); ?></p>
	<div class="bas">
		<span>© <?php echo date('Y'); ?> Ardéweb — Une marque LFS &amp; CO</span>
		<span><a href="<?php echo esc_url(aw_url('mentions-legales')); ?>">Mentions légales</a> · <a href="<?php echo esc_url(aw_url('conditions-generales-de-vente')); ?>">CGV</a> · <a href="<?php echo esc_url(get_privacy_policy_url() ?: aw_url('politique-de-confidentialite')); ?>">RGPD &amp; confidentialité</a></span>
	</div>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
