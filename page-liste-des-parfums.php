<?php get_header(); ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">Liste des parfums</p>
	<h1>Recevez la liste <em>complète</em></h1>
	<p class="intro">Laissez-nous vos coordonnées : nous vous envoyons la liste à jour de nos 249 parfums, avec nos conseils.</p>
</div></section>

<section><div class="wrap deux">
	<div><p class="sur">Votre demande</p><h2>Un conseil personnalisé</h2>
		<p>Dites-nous les parfums que vous aimez : nous vous indiquons ceux de notre sélection qui pourraient vous plaire.</p>
		<p>Vous préférez en parler ? Appelez ou écrivez au <a href="tel:+33685190762"><?php echo AURA_TEL; ?></a>.</p>
	</div>
	<?php aura_form_debut('Demande de la liste des parfums'); ?>
		<div class="ligne"><label>Nom et prénom<input name="nom" required autocomplete="name"></label><label>Commune<input name="commune"></label></div>
		<div class="ligne"><label>E-mail<input type="email" name="email" required autocomplete="email"></label><label>Téléphone (facultatif)<input type="tel" name="telephone" autocomplete="tel"></label></div>
		<label>Recevoir la liste par<select name="envoi_par"><option>E-mail</option><option>Message (SMS / WhatsApp)</option></select></label>
		<label>Vos parfums préférés (facultatif)<textarea name="message" placeholder="Les parfums que vous portez ou aimez : nous vous conseillons."></textarea></label>
		<p class="petit">Vos informations servent uniquement à vous envoyer la liste. Voir nos <a href="<?php echo esc_url(aura_url('mentions-legales')); ?>">mentions légales</a>.</p>
		<div><button class="btn" type="submit">Recevoir la liste</button></div>
	</form>
</div></section>

<?php get_footer();
