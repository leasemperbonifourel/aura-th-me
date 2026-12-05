<?php get_header();
$parfums = aura_catalogue_parfums();
$boutique = aura_catalogue_boutique();
$services = aura_catalogue_services();
$familles = [];
foreach (aura_familles() as $k => $f) $familles[$k] = ['nom' => $f[0], 'notes' => $f[1]];
$donnees = ['parfums' => $parfums, 'boutique' => $boutique, 'services' => $services, 'familles' => $familles, 'collections' => AURA_COLLECTIONS, 'genres' => AURA_GENRES];
$nb_parfums = max(249, count($parfums)); ?>

<section class="page-tete cat-tete"><div class="wrap">
	<p class="sur">Le catalogue Aura</p>
	<h1>Toute la gamme, <em>à portée de main.</em></h1>
	<p class="intro">Parfums d'inspiration, créations Aura, pièces du concept store et cartes cadeaux : explorez, filtrez par envie, et composez votre sélection pour la recevoir ou commander.</p>
	<div class="cat-chiffres">
		<span><strong><?php echo (int) $nb_parfums; ?></strong> parfums</span>
		<span><strong><?php echo count($boutique); ?></strong> pièces du concept store</span>
		<span><strong>0 €</strong> de livraison</span>
	</div>
</div></section>

<section class="cat"><div class="wrap">
	<noscript><p class="alerte ko">Le catalogue a besoin de JavaScript pour s'afficher. Vous pouvez aussi <a href="<?php echo esc_url(aura_url('parfums/liste-des-parfums')); ?>">recevoir la liste des parfums</a>.</p></noscript>

	<div class="cat-onglets" role="tablist" aria-label="Univers du catalogue">
		<button type="button" role="tab" data-onglet="tout" aria-selected="true">Toute la gamme</button>
		<button type="button" role="tab" data-onglet="parfum" aria-selected="false">Les Parfums</button>
		<button type="button" role="tab" data-onglet="boutique" aria-selected="false">Le Concept Store</button>
		<button type="button" role="tab" data-onglet="service" aria-selected="false">Cadeaux &amp; services</button>
	</div>

	<div class="cat-outils">
		<label class="cat-recherche"><span class="sr">Rechercher</span>
			<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
			<input type="search" placeholder="Un nom, un n°, une note (vanille, rose…)" autocomplete="off">
		</label>
		<label class="cat-tri"><span class="sr">Trier</span>
			<select>
				<option value="ordre">Ordre du catalogue</option>
				<option value="nom">De A à Z</option>
				<option value="nouveau">Nouveautés d'abord</option>
			</select>
		</label>
		<button type="button" class="cat-filtres-btn" aria-expanded="false" aria-controls="cat-filtres">Filtres <span class="cat-nbf" hidden></span></button>
	</div>

	<div class="cat-corps">
		<aside id="cat-filtres" class="cat-filtres" aria-label="Filtres"></aside>
		<div class="cat-resultats">
			<p class="cat-compte" aria-live="polite"></p>
			<div class="cat-familles" hidden></div>
			<div class="cat-grille"></div>
			<div class="cat-vide" hidden>
				<?php echo aura_etoiles('etoiles'); ?>
				<h3>Aucun produit ne correspond</h3>
				<p>Essayez d'autres filtres, ou laissez-nous vous conseiller : dites-nous ce que vous aimez.</p>
				<div class="boutons centre"><button type="button" class="btn lign cat-raz">Effacer les filtres</button><a class="btn" href="<?php echo esc_url(aura_url('parfums/trouver-mon-parfum')); ?>">Trouver mon parfum</a></div>
			</div>
			<div class="cat-liste-complete" hidden>
				<p><strong>Ce n'est qu'un avant-goût.</strong> La gamme compte <?php echo (int) $nb_parfums; ?> parfums d'inspiration : recevez la liste complète et à jour, avec nos conseils.</p>
				<a class="btn" href="<?php echo esc_url(aura_url('parfums/liste-des-parfums')); ?>">Recevoir la liste complète</a>
			</div>
		</div>
	</div>
</div></section>

<section class="fond cat-selection" id="ma-selection"><div class="wrap deux">
	<div>
		<p class="sur">Ma sélection</p>
		<h2>Vos coups de cœur</h2>
		<p class="cat-sel-vide">Touchez le cœur d'un produit pour l'ajouter ici. Votre sélection reste enregistrée sur cet appareil.</p>
		<ul class="cat-sel-liste"></ul>
		<div class="boutons cat-sel-actions" hidden>
			<button type="button" class="btn lign cat-imprimer">Imprimer ma sélection</button>
			<button type="button" class="btn lign cat-partager">Copier le lien</button>
			<button type="button" class="fleche-btn cat-vider">Tout retirer</button>
		</div>
	</div>
	<div>
		<?php aura_form_debut('Ma sélection du catalogue'); ?>
			<input type="hidden" name="selection" value="">
			<p class="form-titre">Envoyez-nous votre sélection</p>
			<p class="petit">Nous vous répondons avec la disponibilité, le prix total et la façon la plus simple de commander : par message, en réunion, avec une Mallette ou en ligne.</p>
			<div class="ligne"><label>Nom et prénom<input name="nom" required autocomplete="name"></label><label>E-mail<input type="email" name="email" required autocomplete="email"></label></div>
			<div class="ligne"><label>Téléphone (facultatif)<input type="tel" name="telephone" autocomplete="tel"></label><label>Commune<input name="commune" autocomplete="address-level2"></label></div>
			<label>Message (facultatif)<textarea name="message" rows="3" placeholder="Contenances souhaitées, un cadeau à préparer, une question…"></textarea></label>
			<p class="petit">Vos informations servent uniquement à répondre à votre demande. Voir nos <a href="<?php echo esc_url(aura_url('mentions-legales')); ?>">mentions légales</a>.</p>
			<div><button class="btn" type="submit">Envoyer ma sélection</button></div>
		</form>
	</div>
</div></section>

<a class="cat-flottant" href="#ma-selection" hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg>Ma sélection <span>0</span></a>

<div class="cat-fiche" role="dialog" aria-modal="true" aria-labelledby="cat-fiche-titre" hidden>
	<div class="cat-fiche-fond" data-fermer></div>
	<article class="cat-fiche-boite" tabindex="-1">
		<button type="button" class="cat-fermer" data-fermer aria-label="Fermer">×</button>
		<div class="cat-fiche-contenu"></div>
	</article>
</div>

<script type="application/json" id="aura-catalogue"><?php echo wp_json_encode($donnees, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?></script>
<script type="application/json" id="aura-liens"><?php echo wp_json_encode(['mallette' => aura_url('parfums/mallette-voyageuse'), 'liste' => aura_url('parfums/liste-des-parfums'), 'quiz' => aura_url('parfums/trouver-mon-parfum')], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES); ?></script>

<?php wp_enqueue_script('aura-catalogue', get_template_directory_uri() . '/assets/catalogue.js', [], AURA_V . '.' . filemtime(get_template_directory() . '/assets/catalogue.js'), true); get_footer();
