</main>
<section class="appel"><div class="wrap">
	<h2>Un projet de site ou de logo ? <em>Parlons-en.</em></h2>
	<div class="boutons">
		<a class="btn clair" href="<?php echo esc_url(aw_url('devis')); ?>">Estimer mon projet</a>
		<a class="btn lign-clair" href="<?php echo esc_url(AW_RDV); ?>" target="_blank" rel="noopener">Prendre rendez-vous</a>
		<a class="btn lign-clair btn-wa" href="<?php echo esc_url(aw_whatsapp()); ?>" target="_blank" rel="noopener"><?php echo aw_icone_whatsapp(); ?>WhatsApp</a>
	</div>
</div></section>
<footer class="pied"><div class="wrap">
	<div class="pied-haut">
		<div>
			<?php echo aw_logo(); ?>
			<p>Atelier de graphisme et de webdesign à Saint-Jean-de-Muzols (07).<br>Une marque LFS &amp; CO.</p>
		</div>
		<nav aria-label="Prestations">
			<p><?php foreach (aw_poles() as $slug => $p) echo '<a href="' . esc_url(aw_url($slug)) . '">' . esc_html($p[0]) . '</a><br>'; ?></p>
		</nav>
		<div>
			<p><a href="tel:+33685190762"><?php echo AW_TEL; ?></a> · <a href="<?php echo esc_url(aw_whatsapp()); ?>" target="_blank" rel="noopener">WhatsApp</a><br><a href="mailto:<?php echo AW_EMAIL; ?>"><?php echo AW_EMAIL; ?></a><br><a href="<?php echo esc_url(aw_url('espace-client')); ?>">Espace client</a><br><a href="<?php echo esc_url(aw_url('a-propos')); ?>">À propos</a></p>
		</div>
	</div>
	<div class="pied-milieu">
		<?php echo aw_icones_paiement(); ?>
		<p class="region"><span>Avec le soutien de</span><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/region-aura.png'); ?>" alt="La Région Auvergne-Rhône-Alpes" width="137" height="32"></p>
	</div>
	<div class="bas">
		<span>© <?php echo date('Y'); ?> Ardéweb</span>
		<span><a href="<?php echo esc_url(aw_url('mentions-legales')); ?>">Mentions légales</a> · <a href="<?php echo esc_url(aw_url('conditions-generales-de-vente')); ?>">CGV</a> · <a href="<?php echo esc_url(get_privacy_policy_url() ?: aw_url('politique-de-confidentialite')); ?>">RGPD</a></span>
	</div>
</div></footer>
<a class="wa-flottant" href="<?php echo esc_url(aw_whatsapp()); ?>" target="_blank" rel="noopener" aria-label="Écrire à Ardéweb sur WhatsApp"><?php echo aw_icone_whatsapp(); ?><span>WhatsApp</span></a>
<?php wp_footer(); ?>
</body>
</html>
