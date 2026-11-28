/* Trouver mon parfum */
(function () {
	var q = document.querySelector('.quiz');
	if (!q) return;
	var fam = JSON.parse(q.dataset.familles), etapes = [].slice.call(q.querySelectorAll('.quiz-q')), res = q.querySelector('.quiz-resultat'), barre = q.querySelector('.quiz-barre span'), choix = [];
	function aller(i) {
		etapes.forEach(function (e, k) { e.hidden = k !== i; });
		res.hidden = i < etapes.length;
		barre.style.width = Math.round(i / etapes.length * 100) + '%';
		var b = i < etapes.length ? etapes[i].querySelector('button') : res.querySelector('h2');
		if (b) b.focus({ preventScroll: true });
	}
	function resultat() {
		var s = {};
		choix.forEach(function (c) { (c.match(/[A-Z]\d/g) || []).forEach(function (p) { s[p[0]] = (s[p[0]] || 0) + +p[1]; }); });
		var t = Object.keys(s).sort(function (a, b) { return s[b] - s[a]; });
		var f = fam[t[0]], g = t[1] ? fam[t[1]] : null;
		res.querySelector('.res-nom').textContent = f.nom;
		res.querySelector('.res-notes').textContent = f.notes;
		res.querySelector('.res-pour').textContent = f.pour;
		res.querySelector('.res-second').textContent = g ? 'Avec une touche ' + g.nom.toLowerCase() + '.' : '';
		res.querySelector('input[name=resultat]').value = f.nom + (g ? ' (touche ' + g.nom.toLowerCase() + ')' : '');
		aller(etapes.length);
	}
	etapes.forEach(function (e, i) {
		e.querySelectorAll('.quiz-choix button').forEach(function (b) {
			b.addEventListener('click', function () { choix[i] = b.dataset.score; choix.length = i + 1; i + 1 < etapes.length ? aller(i + 1) : resultat(); });
		});
		var r = e.querySelector('.quiz-retour'); if (r) r.addEventListener('click', function () { aller(i - 1); });
	});
	q.querySelector('.quiz-refaire').addEventListener('click', function () { choix = []; aller(0); });
})();

/* Calendrier des Mallettes */
(function () {
	var f = document.querySelector('form.resa');
	if (!f) return;
	var pris = JSON.parse(f.dataset.pris || '[]'), grille = f.querySelector('.cal-jours'), titre = f.querySelector('.cal-mois'), debut = f.querySelector('input[name=debut]'), duree = f.querySelector('select[name=duree]'), periode = f.querySelector('.resa-periode'), envoi = f.querySelector('button[type=submit]');
	var auj = new Date(); auj.setHours(0, 0, 0, 0);
	var mois = new Date(auj.getFullYear(), auj.getMonth(), 1), choix = null;
	if (new Date(auj.getFullYear(), auj.getMonth() + 1, 0).getDate() - auj.getDate() < 7) mois.setMonth(mois.getMonth() + 1);
	var iso = function (d) { return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); };
	var lisible = function (d) { return d.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long' }); };
	function plage(d) { var r = [], n = +duree.value; for (var i = 0; i < n; i++) { var x = new Date(d); x.setDate(x.getDate() + i); r.push(iso(x)); } return r; }
	function libre(d) { return d > auj && plage(d).every(function (k) { return pris.indexOf(k) < 0; }); }
	function dessiner() {
		titre.textContent = mois.toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' });
		grille.innerHTML = '';
		['L', 'M', 'M', 'J', 'V', 'S', 'D'].forEach(function (j) { var s = document.createElement('span'); s.className = 'cal-js'; s.textContent = j; grille.appendChild(s); });
		var decal = (mois.getDay() + 6) % 7;
		for (var i = 0; i < decal; i++) grille.appendChild(document.createElement('span'));
		var nb = new Date(mois.getFullYear(), mois.getMonth() + 1, 0).getDate(), sel = choix ? plage(choix) : [];
		for (var j = 1; j <= nb; j++) {
			var d = new Date(mois.getFullYear(), mois.getMonth(), j), k = iso(d), b = document.createElement('button');
			b.type = 'button'; b.textContent = j; b.dataset.d = k;
			b.setAttribute('aria-label', lisible(d));
			if (d <= auj || pris.indexOf(k) >= 0) { b.disabled = true; b.className = d <= auj ? 'passe' : 'pris'; }
			if (sel.indexOf(k) >= 0) b.classList.add('choisi');
			grille.appendChild(b);
		}
		f.querySelector('.cal-nav[data-d="-1"]').disabled = mois <= new Date(auj.getFullYear(), auj.getMonth(), 1);
	}
	function maj() {
		if (choix && !libre(choix)) { periode.textContent = 'Ces dates ne sont pas toutes libres : choisissez un autre début ou une durée plus courte.'; periode.className = 'resa-periode ko'; debut.value = ''; envoi.disabled = true; }
		else if (choix) { var fin = new Date(choix); fin.setDate(fin.getDate() + +duree.value - 1); periode.textContent = 'Du ' + lisible(choix) + ' au ' + lisible(fin); periode.className = 'resa-periode ok'; debut.value = iso(choix); envoi.disabled = false; }
		dessiner();
	}
	grille.addEventListener('click', function (e) { var b = e.target.closest('button[data-d]'); if (!b || b.disabled) return; var p = b.dataset.d.split('-'); choix = new Date(+p[0], +p[1] - 1, +p[2]); maj(); });
	f.querySelectorAll('.cal-nav').forEach(function (b) { b.addEventListener('click', function () { mois.setMonth(mois.getMonth() + +b.dataset.d); dessiner(); }); });
	duree.addEventListener('change', maj);
	dessiner();
})();
