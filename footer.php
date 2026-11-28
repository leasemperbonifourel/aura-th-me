</main>
<footer class="pied"><div class="wrap">
	<div class="pied-haut">
		<div class="pied-marque">
			<img src="<?php echo esc_url(lfs_img('lfs-logo-clair.svg')); ?>" alt="Léa FOURELS &amp; CO" width="140" height="50">
			<p>Relier les talents, les métiers et les personnes. Un groupe familial ardéchois : création web, beauté et solidarité.</p>
			<p class="soutien"><span>Avec le soutien de</span><span class="soutien-logo"><img src="<?php echo esc_url(lfs_img('region-aura-clair.png')); ?>" alt="La Région Auvergne-Rhône-Alpes" width="137" height="32"></span></p>
			<div class="pied-lettre"><p class="etiquette">La lettre du groupe</p><?php echo lfs_formulaire_lettre(); ?></div>
		</div>
		<div>
			<p class="etiquette">Le groupe</p>
			<ul>
				<li><a href="<?php echo esc_url(lfs_url('le-groupe')); ?>">Qui sommes-nous</a></li>
				<li><a href="<?php echo esc_url(lfs_url('engagements')); ?>">Nos engagements</a></li>
				<li><a href="<?php echo esc_url(lfs_url('actualites')); ?>">Actualités</a></li>
				<li><a href="<?php echo esc_url(lfs_url('espace-presse')); ?>">Espace presse</a></li>
				<li><a href="<?php echo esc_url(lfs_url('recrutement')); ?>">Recrutement</a></li>
			</ul>
		</div>
		<div>
			<p class="etiquette">Nos marques</p>
			<ul>
				<li><a href="<?php echo esc_url(lfs_url('nos-marques/ardeweb')); ?>">Ardéweb</a></li>
				<li><a href="<?php echo esc_url(lfs_url('nos-marques/aura')); ?>">Aura</a></li>
				<li><a href="<?php echo esc_url(lfs_url('association-live-believe')); ?>">Association Live &amp; Believe</a></li>
			</ul>
		</div>
		<div>
			<p class="etiquette">Nous joindre</p>
			<ul class="pied-contact">
				<li><a href="tel:<?php echo LFS_TEL_LIEN; ?>"><?php echo lfs_icone('tel') . LFS_TEL; ?></a></li>
				<li><a href="<?php echo esc_url(lfs_wa()); ?>" target="_blank" rel="noopener"><?php echo lfs_icone('wa'); ?>WhatsApp</a></li>
				<li><a href="mailto:<?php echo LFS_EMAIL; ?>"><?php echo lfs_icone('mail') . LFS_EMAIL; ?></a></li>
				<li><a href="<?php echo esc_url(LFS_RDV); ?>" target="_blank" rel="noopener"><?php echo lfs_icone('rdv'); ?>Prendre rendez-vous</a></li>
				<li><a href="https://www.instagram.com/lfsco_groupe/" target="_blank" rel="noopener"><?php echo lfs_icone('insta'); ?>@lfsco_groupe</a></li>
				<li><span><?php echo lfs_icone('lieu'); ?>11 rue du Vigneau<br>07300 Saint-Jean-de-Muzols</span></li>
			</ul>
		</div>
	</div>
	<div class="pied-bas">
		<p>© <?php echo esc_html(wp_date('Y')); ?> Léa FOURELS &amp; CO · Site réalisé par Ardéweb</p>
		<p><a href="<?php echo esc_url(lfs_url('mentions-legales')); ?>">Mentions légales</a><a href="<?php echo esc_url(lfs_url('politique-de-confidentialite')); ?>">Confidentialité</a><a href="<?php echo esc_url(lfs_url('plan-du-site')); ?>">Plan du site</a></p>
	</div>
</div></footer>
<a class="wa-flottant" href="<?php echo esc_url(lfs_wa()); ?>" target="_blank" rel="noopener" aria-label="Écrire à Léa FOURELS &amp; CO sur WhatsApp"><?php echo lfs_icone('wa'); ?><span>WhatsApp</span></a>
<?php wp_footer(); ?>
</body>
</html>
