</main>
<footer class="pied"><div class="wrap">
	<div class="pied-haut">
		<div class="pied-marque">
			<span class="nom">Aura</span><?php echo aura_etoiles('etoiles'); ?>
			<p>Parfums d'inspiration et concept store. Des produits choisis avec soin, fabriqués en France et en Europe, jamais testés sur les animaux.</p>
			<p class="soutien"><span>Avec le soutien de</span><span class="soutien-logo"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/region-aura-clair.png'); ?>" alt="La Région Auvergne-Rhône-Alpes" width="137" height="32"></span></p>
		</div>
		<div>
			<h4>Les Parfums</h4>
			<p><a href="<?php echo esc_url(aura_url('catalogue')); ?>">Le catalogue</a><br>
			<a href="<?php echo esc_url(aura_url('parfums/parfums-d-inspiration')); ?>">Les parfums d'inspiration</a><br>
			<a href="<?php echo esc_url(aura_url('parfums/mallette-voyageuse')); ?>">Les Mallettes Voyageuses</a><br>
			<a href="<?php echo esc_url(aura_url('parfums/liste-des-parfums')); ?>">Recevoir la liste</a><br>
			<a href="<?php echo esc_url(aura_url('parfums/histoire-du-parfum')); ?>">L'histoire du parfum</a></p>
		</div>
		<div>
			<h4>Le Concept Store</h4>
			<p><a href="<?php echo esc_url(aura_url('concept-store')); ?>">L'esprit concept store</a><br>
			<a href="<?php echo esc_url(aura_wc_url('shop')); ?>">La boutique</a><br>
			<a href="<?php echo esc_url(aura_wc_url('myaccount')); ?>">Mon espace client</a><br>
			<a href="<?php echo esc_url(aura_wc_url('cart')); ?>">Mon panier</a></p>
		</div>
		<div>
			<h4>Nous contacter</h4>
			<p><a href="tel:+33685190762"><?php echo AURA_TEL; ?></a><br>
			<a href="mailto:<?php echo AURA_EMAIL; ?>"><?php echo AURA_EMAIL; ?></a><br>
			<a href="https://www.instagram.com/aura.livebelieve/">Instagram</a> · <a href="https://www.tiktok.com/@aura.livebelieve">TikTok</a> · Facebook<br>@aura.livebelieve</p>
		</div>
	</div>
	<div class="pied-infos">
		<span>Livraison offerte partout</span>
		<span class="pied-paiement"><span>Paiement sécurisé</span><?php echo aura_icones_paiement('clair'); ?></span>
		<span>Paiement à la commande · Prix TTC</span>
	</div>
	<div class="bas">
		<span>© <?php echo date('Y'); ?> Aura — Une marque LFS &amp; CO</span>
		<span><a href="<?php echo esc_url(aura_url('mentions-legales')); ?>">Mentions légales</a> · <a href="<?php echo esc_url(aura_url('conditions-generales-de-vente')); ?>">CGV</a><?php if ($pp = get_privacy_policy_url()) : ?> · <a href="<?php echo esc_url($pp); ?>">Confidentialité</a><?php endif; ?></span>
	</div>
</div></footer>
<?php wp_footer(); ?>
</body>
</html>
