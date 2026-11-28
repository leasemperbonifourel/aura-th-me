<?php get_header();
$q = aura_questions(); $fam = aura_familles(); ?>

<section class="page-tete"><div class="wrap">
	<p class="sur">Trouver mon parfum</p>
	<h1>Quel parfum <em>vous ressemble ?</em></h1>
	<p class="intro">Sept petites questions, une minute à peine, pour découvrir votre famille olfactive et recevoir une sélection de parfums choisie pour vous.</p>
</div></section>

<section><div class="wrap etroit">
	<?php if (($_GET['envoi'] ?? '') === 'ok') : ?>
	<div class="quiz-merci" id="formulaire"><?php echo aura_etoiles('etoiles'); ?><h2>Merci, c'est noté !</h2><p>Nous vous envoyons très vite votre sélection de parfums, choisie selon votre famille olfactive.</p><div class="boutons"><a class="btn" href="<?php echo esc_url(aura_url('parfums/mallette-voyageuse')); ?>">Réserver une Mallette pour les sentir</a></div></div>
	<?php else : ?>
	<div class="quiz" data-familles='<?php echo esc_attr(wp_json_encode(array_map(fn($f) => ['nom' => $f[0], 'notes' => $f[1], 'pour' => $f[2]], $fam))); ?>'>
		<div class="quiz-barre" aria-hidden="true"><span></span></div>
		<?php foreach ($q as $i => $question) : ?>
			<fieldset class="quiz-q" data-q="<?php echo $i; ?>"<?php echo $i ? ' hidden' : ''; ?>>
				<legend><span class="sur">Question <?php echo $i + 1; ?> sur <?php echo count($q); ?></span><?php echo esc_html($question[0]); ?></legend>
				<div class="quiz-choix">
					<?php foreach ($question[1] as $c) : ?>
						<button type="button" data-score="<?php echo esc_attr($c[1]); ?>"><?php echo esc_html($c[0]); ?></button>
					<?php endforeach; ?>
				</div>
				<?php if ($i) : ?><button type="button" class="quiz-retour">← Question précédente</button><?php endif; ?>
			</fieldset>
		<?php endforeach; ?>

		<div class="quiz-resultat" hidden aria-live="polite">
			<?php echo aura_etoiles('etoiles'); ?>
			<p class="sur">Votre famille olfactive</p>
			<h2 class="res-nom"></h2>
			<p class="res-notes"></p>
			<p class="res-pour"></p>
			<p class="res-second petit"></p>

			<?php aura_form_debut('Ma sélection « Trouver mon parfum »'); ?>
				<input type="hidden" name="resultat" value="">
				<p class="form-titre">Recevez votre sélection personnalisée</p>
				<div class="ligne"><label>Prénom<input name="nom" required autocomplete="given-name"></label><label>E-mail<input type="email" name="email" required autocomplete="email"></label></div>
				<label>Téléphone (facultatif)<input type="tel" name="telephone" autocomplete="tel"></label>
				<label>Un parfum que vous aimez déjà ? (facultatif)<textarea name="message" rows="3"></textarea></label>
				<p class="petit">Vos informations servent uniquement à vous envoyer votre sélection. Voir nos <a href="<?php echo esc_url(aura_url('mentions-legales')); ?>">mentions légales</a>.</p>
				<div class="boutons"><button class="btn" type="submit">Recevoir ma sélection</button><a class="btn lign" href="<?php echo esc_url(aura_url('parfums/mallette-voyageuse')); ?>">Les sentir avec la Mallette</a></div>
			</form>
			<p><button type="button" class="quiz-refaire fleche-btn">Refaire le questionnaire</button></p>
		</div>
	</div>
	<?php endif; ?>
</div></section>

<?php wp_enqueue_script('aura-plus', get_template_directory_uri() . '/assets/aura-plus.js', [], AURA_V, true); get_footer();
