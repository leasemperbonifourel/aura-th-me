<?php get_header(); ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">Les Mallettes Voyageuses</p>
	<h1>La parfumerie <em>vient à vous</em></h1>
	<p class="intro">249 parfums d'inspiration à faire sentir autour de vous, prêtés de 2 jours à 2 semaines.</p>
	<div class="boutons"><a class="btn" href="#reserver">Réserver une Mallette</a></div>
</div></section>

<section><div class="wrap deux">
	<div><p class="sur">Comment ça marche</p><h2>En quatre étapes</h2>
		<div class="frise">
			<div><strong>1. Vous réservez</strong>Choisissez vos dates dans le calendrier : la réservation est confirmée tout de suite par e-mail.</div>
			<div><strong>2. Vous faites découvrir</strong>Famille, collègues, amis : chacun sent les parfums et note ses coups de cœur sur le bon de commande.</div>
			<div><strong>3. Nous récupérons la Mallette</strong>À la fin du prêt, avec les bons de commande et les paiements.</div>
			<div><strong>4. Nous préparons les commandes</strong>Livraison offerte, partout.</div>
		</div>
	</div>
	<div><p class="sur">Dans la Mallette</p><h2>Tout est prévu</h2>
		<ul class="liste">
			<li>Les échantillons des 249 parfums d'inspiration, gamme enfants comprise</li>
			<li>Mouillettes et petit pot de grains de café</li>
			<li>Listes de parfums et catalogues produits</li>
			<li>Bons de commande et deux stylos</li>
			<li>Pochette pour les paiements en espèces</li>
			<li>En option : terminal de paiement par carte bancaire</li>
		</ul>
	</div>
</div></section>

<section class="fond" id="reserver"><div class="wrap">
	<p class="sur">Réserver en ligne</p>
	<h2>Choisissez vos dates</h2>
	<p class="intro">Les jours grisés sont déjà pris. Choisissez une date de début et une durée : votre réservation est confirmée tout de suite par e-mail.</p>
	<?php $resa = $_GET['resa'] ?? '';
	if ($resa === 'ok') echo '<p class="alerte ok">C\'est réservé ! Votre Mallette vous attend du ' . esc_html(date_i18n('j F', strtotime(sanitize_text_field(wp_unslash($_GET['du'] ?? ''))))) . ' au ' . esc_html(date_i18n('j F Y', strtotime(sanitize_text_field(wp_unslash($_GET['au'] ?? ''))))) . '. Un e-mail de confirmation vient de partir, et nous vous contactons pour la remise.</p>';
	elseif ($resa === 'indispo') echo '<p class="alerte ko">Désolé, ces dates viennent d\'être prises. Choisissez-en d\'autres dans le calendrier.</p>';
	elseif ($resa === 'erreur') echo '<p class="alerte ko">La réservation n\'a pas pu aboutir : vérifiez vos dates, votre nom et votre e-mail.</p>'; ?>
	<form class="resa" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" data-pris='<?php echo esc_attr(wp_json_encode(aura_jours_pris())); ?>'>
		<input type="hidden" name="action" value="aura_reserver">
		<?php wp_nonce_field('aura_reserver', '_aura', false); ?>
		<input class="hp" name="site" tabindex="-1" autocomplete="off" aria-hidden="true">
		<input type="hidden" name="debut" required>
		<div class="resa-cal">
			<div class="cal-tete"><button type="button" class="cal-nav" data-d="-1" aria-label="Mois précédent">‹</button><strong class="cal-mois"></strong><button type="button" class="cal-nav" data-d="1" aria-label="Mois suivant">›</button></div>
			<div class="cal-jours" role="grid"></div>
			<p class="cal-legende"><span class="l-libre"></span>Libre <span class="l-pris"></span>Déjà pris <span class="l-choix"></span>Votre réservation</p>
		</div>
		<div class="resa-form">
			<label>Durée du prêt<select name="duree"><option value="2">2 jours</option><option value="3">3 jours</option><option value="7" selected>1 semaine</option><option value="14">2 semaines</option></select></label>
			<p class="resa-periode">Choisissez une date de début dans le calendrier.</p>
			<div class="ligne"><label>Nom et prénom<input name="nom" required autocomplete="name"></label><label>Structure (facultatif)<input name="structure" placeholder="École, entreprise, CSE…"></label></div>
			<div class="ligne"><label>E-mail<input type="email" name="email" required autocomplete="email"></label><label>Téléphone<input type="tel" name="telephone" required autocomplete="tel"></label></div>
			<div class="ligne"><label>Commune<input name="commune" required></label><label>Option<select name="option"><option>Sans terminal de paiement</option><option>Avec terminal de paiement CB</option></select></label></div>
			<label>Message (facultatif)<textarea name="message" rows="3" placeholder="Votre projet, le nombre de personnes, un financement à organiser…"></textarea></label>
			<p class="petit">Prêt gratuit. Vos informations servent uniquement à organiser le prêt. Voir nos <a href="<?php echo esc_url(aura_url('conditions-generales-de-vente')); ?>">CGV</a>.</p>
			<button class="btn" type="submit" disabled>Réserver la Mallette</button>
		</div>
	</form>
</div></section>

<?php wp_enqueue_script('aura-plus', get_template_directory_uri() . '/assets/aura-plus.js', [], AURA_V, true); get_footer();
