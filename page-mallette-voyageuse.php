<?php get_header(); ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">Les Mallettes Voyageuses</p>
	<h1>La parfumerie <em>vient à vous</em></h1>
	<p class="intro">249 parfums d'inspiration à faire sentir autour de vous, prêtés de 2 jours à 2 semaines.</p>
	<div class="boutons"><a class="btn" href="#formulaire">Réserver une Mallette</a></div>
</div></section>

<section><div class="wrap deux">
	<div><p class="sur">Comment ça marche</p><h2>En quatre étapes</h2>
		<div class="frise">
			<div><strong>1. Vous réservez</strong>Remplissez le formulaire, nous vous recontactons pour fixer les dates.</div>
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

<section class="fond"><div class="wrap deux">
	<div><p class="sur">Réserver</p><h2>Demander une Mallette</h2>
		<p>Particulier, école, entreprise, CSE, club ou association : dites-nous en un peu plus sur votre projet. Les ventes peuvent aussi financer une sortie ou un voyage.</p>
	</div>
	<?php aura_form_debut('Réservation de la Mallette Voyageuse'); ?>
		<div class="ligne"><label>Nom et prénom<input name="nom" required autocomplete="name"></label><label>Structure (facultatif)<input name="structure" placeholder="École, entreprise, CSE…"></label></div>
		<div class="ligne"><label>E-mail<input type="email" name="email" required autocomplete="email"></label><label>Téléphone<input type="tel" name="telephone" required autocomplete="tel"></label></div>
		<div class="ligne"><label>Commune<input name="commune" required></label><label>Durée souhaitée<select name="duree"><option>2 à 3 jours</option><option>1 semaine</option><option>2 semaines</option></select></label></div>
		<div class="ligne"><label>Date souhaitée<input type="date" name="date"></label><label>Option<select name="option"><option>Sans terminal de paiement</option><option>Avec terminal de paiement CB</option></select></label></div>
		<label>Message<textarea name="message" placeholder="Votre projet, le nombre de personnes, un financement à organiser…"></textarea></label>
		<p class="petit">Vos informations servent uniquement à organiser le prêt. Voir nos <a href="<?php echo esc_url(aura_url('mentions-legales')); ?>">mentions légales</a>.</p>
		<div><button class="btn" type="submit">Envoyer ma demande</button></div>
	</form>
</div></section>

<?php get_footer();
