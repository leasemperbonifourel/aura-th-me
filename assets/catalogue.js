/* Aura — catalogue interactif */
(function () {
	var src = document.getElementById('aura-catalogue');
	if (!src) return;
	var D = JSON.parse(src.textContent), L = JSON.parse(document.getElementById('aura-liens').textContent);
	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); };
	var esc = function (t) { return String(t == null ? '' : t).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
	var norm = function (t) { return String(t || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); };

	var COUL = { F: '#C98E8E', B: '#8C6A4B', O: '#9A5D45', H: '#C7A746', G: '#B5835E', A: '#7C8466' };
	var TOUS = D.parfums.concat(D.boutique, D.services), PAR_ID = {};
	TOUS.forEach(function (p, i) {
		p.i = i;
		p.cherche = norm([p.nom, p.ref, p.ref ? 'n°' + p.ref : '', p.genre, p.collection, p.origine, p.tete, p.coeur, p.fond, p.desc, (p.rayons || []).join(' '), p.famille && D.familles[p.famille] ? D.familles[p.famille].nom : ''].join(' '));
		if (p.formats) {
			var px = p.formats.map(function (f) { return parseFloat(String(f.prix).replace(',', '.').replace(/[^\d.]/g, '')); }).filter(function (n) { return !isNaN(n); });
			p.min = px.length ? Math.min.apply(null, px) : null;
		}
		PAR_ID[p.id] = p;
	});

	/* ---------- État ---------- */
	var etat = { onglet: 'tout', q: '', tri: 'ordre', f: {} };
	var GROUPES = {
		parfum: [
			{ cle: 'genre', titre: 'Pour', val: function (p) { return p.genre; } },
			{ cle: 'famille', titre: 'Famille olfactive', val: function (p) { return p.famille; }, lib: function (v) { return D.familles[v] ? D.familles[v].nom : v; }, ordre: Object.keys(D.familles) },
			{ cle: 'collection', titre: 'Collection', val: function (p) { return p.collection; } },
			{ cle: 'origine', titre: 'Fabrication', val: function (p) { return p.origine; }, lib: function (v) { return 'En ' + v; } }
		],
		boutique: [
			{ cle: 'rayon', titre: 'Rayon', val: function (p) { return p.rayons; } },
			{ cle: 'stock', titre: 'Disponibilité', val: function (p) { return p.stock ? 'En stock' : ''; } }
		]
	};
	var sel = [];
	try { sel = JSON.parse(localStorage.getItem('aura-selection') || '[]').filter(function (id) { return PAR_ID[id]; }); } catch (e) {}
	var partage = new URLSearchParams(location.search).get('selection');
	if (partage) partage.split(',').forEach(function (id) { if (PAR_ID[id] && sel.indexOf(id) < 0) sel.push(id); });

	var grille = $('.cat-grille'), filtres = $('.cat-filtres'), compte = $('.cat-compte'), vide = $('.cat-vide');

	/* ---------- Visuels ---------- */
	function flacon(p) {
		var c = COUL[p.famille] || (p.collection === 'Création Aura' ? '#662323' : '#A07A4F');
		return '<svg class="cat-flacon" viewBox="0 0 120 160" aria-hidden="true"><rect x="49" y="12" width="22" height="18" rx="3" fill="' + c + '" opacity=".55"/><path d="M54 30v9h12v-9" fill="none" stroke="' + c + '" stroke-width="2"/><rect x="26" y="39" width="68" height="106" rx="16" fill="' + c + '" opacity=".16" stroke="' + c + '" stroke-width="2"/><rect x="26" y="88" width="68" height="57" rx="16" fill="' + c + '" opacity=".28"/><text x="60" y="76" text-anchor="middle" font-family="Fraunces,Georgia,serif" font-size="' + (p.ref && p.ref.length > 3 ? 14 : 18) + '" fill="' + c + '">' + esc(p.ref ? 'N°' + p.ref : '✦') + '</text></svg>';
	}
	var ICONES = {
		mallette: '<path d="M22 56h76v70H22z"/><path d="M46 56V44h28v12M22 82h76"/><path d="M54 78h12v10H54z"/>',
		quiz: '<circle cx="60" cy="84" r="36"/><path d="M50 74a10 10 0 1 1 14 9c-3 2-4 4-4 8M60 102v2"/>',
		structure: '<path d="M24 126V64l36-22 36 22v62"/><path d="M50 126V96h20v30M40 76h8M72 76h8"/>',
		cadeau: '<rect x="24" y="64" width="72" height="62" rx="6"/><path d="M20 52h80v14H20zM60 52v74"/><path d="M60 52c-6-14-26-16-24-4 2 6 14 4 24 4zM60 52c6-14 26-16 24-4-2 6-14 4-24 4z"/>'
	};
	function visuel(p) {
		if (p.img) return '<img src="' + esc(p.img) + '" alt="" loading="lazy">';
		if (p.type === 'service') return '<svg class="cat-icone" viewBox="0 0 120 160" aria-hidden="true">' + (ICONES[p.icone] || ICONES.cadeau) + '</svg>';
		if (p.type === 'boutique') return '<svg class="cat-icone" viewBox="0 0 120 160" aria-hidden="true"><path d="M26 58h68l-6 88H32z"/><path d="M44 58V46a16 16 0 0 1 32 0v12"/></svg>';
		return flacon(p);
	}
	function prixCourt(p) {
		if (p.type === 'parfum') return p.min != null ? (p.formats.length > 1 ? 'dès ' : '') + String(p.min).replace('.', ',') + ' €' : '';
		return p.prix || '';
	}
	function surTitre(p) {
		if (p.type === 'parfum') return [p.ref ? 'N° ' + p.ref : '', p.genre].filter(Boolean).join(' · ') || 'Parfum';
		if (p.type === 'boutique') return (p.rayons && p.rayons[0]) || 'Concept Store';
		return 'Cadeaux & services';
	}
	function meta(p) {
		if (p.type === 'parfum') {
			var b = [];
			if (p.famille && D.familles[p.famille]) b.push('<span class="cat-fam"><i style="background:' + COUL[p.famille] + '"></i>' + esc(D.familles[p.famille].nom) + '</span>');
			if (p.collection) b.push('<span>' + esc(p.collection) + '</span>');
			return b.join('');
		}
		if (p.type === 'boutique') return p.stock ? '' : '<span>Épuisé</span>';
		return '';
	}
	function coeur(p) {
		var on = sel.indexOf(p.id) >= 0;
		return '<button type="button" class="cat-coeur" data-coeur="' + p.id + '" aria-pressed="' + on + '" aria-label="' + (on ? 'Retirer ' : 'Ajouter ') + esc(p.nom) + (on ? ' de' : ' à') + ' ma sélection"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg></button>';
	}
	function carte(p) {
		var ouvrir = p.type === 'service'
			? '<a class="cat-ouvrir" href="' + esc(p.url) + '">'
			: '<button type="button" class="cat-ouvrir" data-fiche="' + p.id + '">';
		var fin = p.type === 'service' ? '</a>' : '</button>';
		return '<article class="cat-carte cat-' + p.type + '">' +
			ouvrir + '<span class="cat-visuel">' + visuel(p) + (p.etiquette ? '<span class="cat-etiquette">' + esc(p.etiquette) + '</span>' : '') + '</span>' +
			'<span class="cat-infos"><span class="cat-sur">' + esc(surTitre(p)) + '</span><span class="cat-nom">' + esc(p.nom) + '</span>' +
			(meta(p) ? '<span class="cat-meta">' + meta(p) + '</span>' : '') +
			(p.type === 'service' ? '<span class="cat-desc">' + esc(p.desc) + '</span><span class="cat-action">' + esc(p.action) + ' →</span>' : '') +
			'<span class="cat-prix">' + esc(prixCourt(p)) + '</span></span>' + fin + coeur(p) + '</article>';
	}

	/* ---------- Filtres ---------- */
	function valeurs(p, g) { var v = g.val(p); return Array.isArray(v) ? v : (v ? [v] : []); }
	function dessinerFiltres() {
		var types = etat.onglet === 'tout' ? ['parfum', 'boutique'] : (GROUPES[etat.onglet] ? [etat.onglet] : []);
		var html = '';
		types.forEach(function (t) {
			var items = TOUS.filter(function (p) { return p.type === t; });
			if (!items.length) return;
			if (etat.onglet === 'tout') html += '<p class="cat-f-univers">' + (t === 'parfum' ? 'Les Parfums' : 'Le Concept Store') + '</p>';
			GROUPES[t].forEach(function (g) {
				var n = {};
				items.forEach(function (p) { valeurs(p, g).forEach(function (v) { n[v] = (n[v] || 0) + 1; }); });
				var cles = Object.keys(n);
				if (!cles.length) return;
				if (g.ordre) cles.sort(function (a, b) { return g.ordre.indexOf(a) - g.ordre.indexOf(b); });
				else if (g.cle === 'genre') cles.sort(function (a, b) { return D.genres.indexOf(a) - D.genres.indexOf(b); });
				else if (g.cle === 'collection') cles.sort(function (a, b) { var x = D.collections.indexOf(a), y = D.collections.indexOf(b); return (x < 0 ? 99 : x) - (y < 0 ? 99 : y) || a.localeCompare(b); });
				else cles.sort(function (a, b) { return a.localeCompare(b, 'fr'); });
				html += '<fieldset><legend>' + esc(g.titre) + '</legend><div class="cat-puces">' + cles.map(function (v) {
					var on = (etat.f[g.cle] || []).indexOf(v) >= 0;
					return '<button type="button" class="cat-puce" data-type="' + t + '" data-g="' + g.cle + '" data-v="' + esc(v) + '" aria-pressed="' + on + '">' +
						(g.cle === 'famille' ? '<i style="background:' + COUL[v] + '"></i>' : '') + esc(g.lib ? g.lib(v) : v) + ' <small>' + n[v] + '</small></button>';
				}).join('') + '</div></fieldset>';
			});
		});
		var actifs = nbActifs();
		if (actifs) html += '<button type="button" class="fleche-btn cat-raz">Effacer les filtres</button>';
		if (!html) html = '<p class="petit">Aucun filtre pour cet univers.</p>';
		filtres.innerHTML = html;
		var b = $('.cat-nbf'); b.hidden = !actifs; b.textContent = actifs;
	}
	function nbActifs() { return Object.keys(etat.f).reduce(function (s, k) { return s + etat.f[k].length; }, 0); }
	function groupe(cle) { var r; Object.keys(GROUPES).forEach(function (t) { GROUPES[t].forEach(function (g) { if (g.cle === cle) r = g; }); }); return r; }

	function correspond(p) {
		if (etat.onglet !== 'tout' && p.type !== etat.onglet) return false;
		if (etat.q) { var mots = norm(etat.q).split(/\s+/).filter(Boolean); if (!mots.every(function (m) { return p.cherche.indexOf(m) >= 0; })) return false; }
		var ok = true;
		Object.keys(etat.f).forEach(function (cle) {
			var vs = etat.f[cle]; if (!vs.length) return;
			var g = groupe(cle);
			var type = GROUPES.parfum.indexOf(g) >= 0 ? 'parfum' : 'boutique';
			if (p.type !== type) { ok = false; return; }
			if (!valeurs(p, g).some(function (v) { return vs.indexOf(v) >= 0; })) ok = false;
		});
		return ok;
	}

	/* ---------- Affichage ---------- */
	function afficher() {
		var res = TOUS.filter(correspond);
		res.sort(function (a, b) {
			if (etat.tri === 'nom') return a.nom.localeCompare(b.nom, 'fr');
			if (etat.tri === 'nouveau') return (b.date || 0) - (a.date || 0);
			var ta = ['parfum', 'boutique', 'service'].indexOf(a.type), tb = ['parfum', 'boutique', 'service'].indexOf(b.type);
			if (ta !== tb) return ta - tb;
			if (a.type === 'parfum') {
				var na = parseFloat(a.ref), nb = parseFloat(b.ref);
				if (!isNaN(na) && !isNaN(nb) && na !== nb) return na - nb;
				if (a.ordre !== b.ordre) return a.ordre - b.ordre;
			}
			return a.i - b.i;
		});
		grille.innerHTML = res.map(carte).join('');
		vide.hidden = res.length > 0;
		compte.textContent = res.length + (res.length > 1 ? ' produits' : ' produit') + (etat.q ? ' pour « ' + etat.q + ' »' : '');
		var lc = $('.cat-liste-complete');
		lc.hidden = !(etat.onglet === 'tout' || etat.onglet === 'parfum') || D.parfums.length >= 249;
		var fam = $('.cat-familles');
		fam.hidden = etat.onglet !== 'parfum' || !D.parfums.some(function (p) { return p.famille; });
		if (!fam.hidden) fam.innerHTML = Object.keys(D.familles).map(function (k) {
			var on = (etat.f.famille || []).indexOf(k) >= 0;
			return '<button type="button" class="cat-fam-carte" data-type="parfum" data-g="famille" data-v="' + k + '" aria-pressed="' + on + '" style="--c:' + COUL[k] + '"><strong>' + esc(D.familles[k].nom) + '</strong><span>' + esc(D.familles[k].notes.split(':')[0]) + '</span></button>';
		}).join('');
	}
	function tout() { dessinerFiltres(); afficher(); }

	/* ---------- Fiche détaillée ---------- */
	var fiche = $('.cat-fiche'), ficheC = $('.cat-fiche-contenu'), retourFocus = null;
	function ouvrirFiche(id, depuis) {
		var p = PAR_ID[id]; if (!p) return;
		var h = '<div class="cat-f-visuel">' + visuel(p) + '</div><div class="cat-f-texte">';
		h += '<p class="sur">' + esc(p.type === 'parfum' ? [p.collection || 'Parfum d\'inspiration', p.origine ? 'Fabriqué en ' + p.origine : ''].filter(Boolean).join(' · ') : surTitre(p)) + '</p>';
		h += '<h2 id="cat-fiche-titre">' + esc(p.nom) + (p.type === 'parfum' && p.ref ? ' <small>N° ' + esc(p.ref) + '</small>' : '') + '</h2>';
		if (p.etiquette) h += '<p><span class="cat-etiquette statique">' + esc(p.etiquette) + '</span></p>';
		if (p.type === 'parfum') {
			var tags = [p.genre ? 'Pour ' + p.genre.toLowerCase() : '', p.famille && D.familles[p.famille] ? 'Famille ' + D.familles[p.famille].nom.toLowerCase() : ''].filter(Boolean);
			if (tags.length) h += '<p class="cat-f-tags">' + tags.map(esc).join(' · ') + '</p>';
			if (p.desc) h += '<p>' + esc(p.desc) + '</p>';
			if (p.tete || p.coeur || p.fond) {
				h += '<div class="cat-pyramide"><p class="sur">La pyramide olfactive</p>';
				[['Tête', p.tete, 'Les premières minutes'], ['Cœur', p.coeur, 'Les premières heures'], ['Fond', p.fond, 'Le sillage qui reste']].forEach(function (n, k) {
					if (n[1]) h += '<div class="cat-niveau n' + k + '"><strong>' + n[0] + '</strong><span>' + esc(n[1]) + '</span><small>' + n[2] + '</small></div>';
				});
				h += '</div>';
			} else if (p.famille && D.familles[p.famille]) h += '<p class="petit">' + esc(D.familles[p.famille].notes) + '</p>';
			if (p.formats.length) h += '<table class="cat-formats"><caption class="sr">Contenances et prix</caption><tbody>' + p.formats.map(function (f) { return '<tr><th>' + esc(f.taille) + '</th><td>' + esc(f.prix) + '</td></tr>'; }).join('') + '</tbody></table>';
		} else {
			if (p.desc) h += '<p>' + esc(p.desc) + '</p>';
			if (p.prix) h += '<p class="cat-f-prix">' + esc(p.prix) + '</p>';
			if (p.type === 'boutique' && !p.stock) h += '<p class="petit">Actuellement épuisé.</p>';
		}
		var on = sel.indexOf(p.id) >= 0;
		h += '<div class="boutons"><button type="button" class="btn cat-f-coeur" data-coeur="' + p.id + '" aria-pressed="' + on + '">' + (on ? '♥ Dans ma sélection' : '♡ Ajouter à ma sélection') + '</button>';
		if (p.type === 'parfum') h += '<a class="btn lign" href="' + esc(L.mallette) + '">Le sentir avec la Mallette</a>';
		if (p.url) h += '<a class="btn lign" href="' + esc(p.url) + '">' + (p.type === 'boutique' ? 'Voir et commander en ligne' : esc(p.action || 'Découvrir')) + '</a>';
		h += '</div>';
		if (p.type === 'parfum') h += '<p class="petit cat-f-note">Pour savoir quel grand parfum il évoque, ou pour commander, ajoutez-le à votre sélection et envoyez-la nous.</p>';
		var proches = TOUS.filter(function (x) { return x !== p && x.type === p.type && (p.type === 'parfum' ? p.famille && x.famille === p.famille : (x.rayons || []).some(function (r) { return (p.rayons || []).indexOf(r) >= 0; })); });
		proches.sort(function (a, b) { return (b.genre === p.genre) - (a.genre === p.genre); });
		if (proches.length) h += '<div class="cat-proches"><p class="sur">' + (p.type === 'parfum' ? 'Dans la même famille' : 'Dans le même rayon') + '</p><div>' + proches.slice(0, 4).map(function (x) { return '<button type="button" data-fiche="' + x.id + '"><span class="cat-mini">' + visuel(x) + '</span><span>' + esc(x.nom) + '</span></button>'; }).join('') + '</div></div>';
		h += '</div>';
		ficheC.innerHTML = h;
		if (fiche.hidden) retourFocus = depuis || document.activeElement;
		fiche.hidden = false;
		document.documentElement.classList.add('cat-bloque');
		$('.cat-fiche-boite').scrollTop = 0;
		$('.cat-fiche-boite').focus();
		history.replaceState(null, '', '#fiche-' + id);
	}
	function fermerFiche() {
		if (fiche.hidden) return;
		fiche.hidden = true;
		document.documentElement.classList.remove('cat-bloque');
		history.replaceState(null, '', location.pathname + location.search);
		if (retourFocus && document.contains(retourFocus)) retourFocus.focus();
	}

	/* ---------- Ma sélection ---------- */
	function libelle(p) {
		if (p.type === 'parfum') return (p.ref ? 'N°' + p.ref + ' ' : '') + p.nom + (p.formats.length ? ' (' + p.formats.map(function (f) { return f.taille + (f.prix ? ' ' + f.prix : ''); }).join(', ') + ')' : '');
		return p.nom + (p.prix ? ' (' + p.prix + ')' : '');
	}
	function sauver() {
		try { localStorage.setItem('aura-selection', JSON.stringify(sel)); } catch (e) {}
		var liste = $('.cat-sel-liste');
		liste.innerHTML = sel.map(function (id) {
			var p = PAR_ID[id];
			return '<li><span class="cat-mini">' + visuel(p) + '</span><span class="cat-sel-txt"><button type="button" data-fiche="' + p.id + '">' + esc(p.nom) + '</button><small>' + esc([surTitre(p), p.type === 'parfum' ? p.formats.map(function (f) { return f.taille + (f.prix ? ' · ' + f.prix : ''); }).join(' / ') : p.prix].filter(Boolean).join(' — ')) + '</small></span><button type="button" class="cat-retirer" data-coeur="' + p.id + '" aria-label="Retirer ' + esc(p.nom) + '">×</button></li>';
		}).join('');
		$('.cat-sel-vide').hidden = sel.length > 0;
		$('.cat-sel-actions').hidden = !sel.length;
		var f = $('.cat-flottant'); f.hidden = !sel.length; $('span', f).textContent = sel.length;
		var champ = $('input[name=selection]'); if (champ) champ.value = sel.map(function (id) { return libelle(PAR_ID[id]); }).join(' · ');
		$$('[data-coeur]').forEach(function (b) {
			var on = sel.indexOf(b.dataset.coeur) >= 0;
			b.setAttribute('aria-pressed', on);
			if (b.classList.contains('cat-f-coeur')) b.textContent = on ? '♥ Dans ma sélection' : '♡ Ajouter à ma sélection';
		});
	}
	function basculer(id) {
		var k = sel.indexOf(id);
		if (k >= 0) sel.splice(k, 1); else sel.push(id);
		sauver();
		var f = $('.cat-flottant'); f.classList.remove('pulse'); void f.offsetWidth; if (k < 0) f.classList.add('pulse');
	}

	/* ---------- Événements ---------- */
	document.addEventListener('click', function (e) {
		var b;
		if ((b = e.target.closest('[data-coeur]'))) { e.preventDefault(); basculer(b.dataset.coeur); return; }
		if ((b = e.target.closest('[data-fiche]'))) { ouvrirFiche(b.dataset.fiche, b); return; }
		if (e.target.closest('[data-fermer]')) { fermerFiche(); return; }
		if ((b = e.target.closest('[data-g]'))) {
			var g = b.dataset.g, v = b.dataset.v, l = etat.f[g] = etat.f[g] || [], k = l.indexOf(v);
			if (k >= 0) l.splice(k, 1); else l.push(v);
			if (!l.length) delete etat.f[g];
			if (etat.onglet === 'tout' && k < 0) choisirOnglet(b.dataset.type, true);
			tout(); return;
		}
		if (e.target.closest('.cat-raz')) { etat.f = {}; etat.q = ''; $('.cat-recherche input').value = ''; tout(); return; }
	});
	function choisirOnglet(o, garder) {
		etat.onglet = o;
		if (!garder) etat.f = {};
		$$('.cat-onglets [role=tab]').forEach(function (t) { t.setAttribute('aria-selected', t.dataset.onglet === o); });
	}
	$$('.cat-onglets [role=tab]').forEach(function (t) {
		t.addEventListener('click', function () { choisirOnglet(t.dataset.onglet); tout(); });
	});
	var minuteur;
	$('.cat-recherche input').addEventListener('input', function (e) { clearTimeout(minuteur); minuteur = setTimeout(function () { etat.q = e.target.value.trim(); afficher(); }, 120); });
	$('.cat-tri select').addEventListener('change', function (e) { etat.tri = e.target.value; afficher(); });
	var fb = $('.cat-filtres-btn');
	fb.addEventListener('click', function () { var o = filtres.classList.toggle('ouvert'); fb.setAttribute('aria-expanded', o); });
	document.addEventListener('keydown', function (e) {
		if (fiche.hidden) return;
		if (e.key === 'Escape') fermerFiche();
		if (e.key === 'Tab') {
			var f = $$('button, a[href], input, select, textarea', $('.cat-fiche-boite')).filter(function (x) { return !x.disabled && x.offsetParent; });
			if (!f.length) return;
			if (e.shiftKey && document.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
			else if (!e.shiftKey && document.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
		}
	});
	$('.cat-imprimer').addEventListener('click', function () { document.documentElement.classList.add('cat-impression'); window.print(); });
	window.addEventListener('afterprint', function () { document.documentElement.classList.remove('cat-impression'); });
	$('.cat-vider').addEventListener('click', function () { if (confirm('Retirer tous les produits de votre sélection ?')) { sel = []; sauver(); } });
	$('.cat-partager').addEventListener('click', function (e) {
		var url = location.origin + location.pathname + '?selection=' + sel.join(',');
		var b = e.currentTarget, ok = function () { b.textContent = 'Lien copié ✓'; setTimeout(function () { b.textContent = 'Copier le lien'; }, 2200); };
		if (navigator.share && /Mobi|Android/i.test(navigator.userAgent)) navigator.share({ title: 'Ma sélection Aura', url: url }).catch(function () {});
		else if (navigator.clipboard) navigator.clipboard.writeText(url).then(ok, function () { prompt('Copiez ce lien :', url); });
		else prompt('Copiez ce lien :', url);
	});

	/* ---------- Démarrage ---------- */
	var hash = location.hash.match(/^#(parfums|boutique|services)$/);
	if (hash) choisirOnglet({ parfums: 'parfum', boutique: 'boutique', services: 'service' }[hash[1]]);
	tout();
	sauver();
	var m = location.hash.match(/^#fiche-([a-z0-9-]+)$/i);
	if (m && PAR_ID[m[1]]) ouvrirFiche(m[1]);
})();
