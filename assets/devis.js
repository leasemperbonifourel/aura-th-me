(function () {
	var f = document.querySelector('form.config');
	if (!f) return;
	f.classList.add('js');
	var etapes = [].slice.call(f.querySelectorAll('.etape'));
	var puces = [].slice.call(f.querySelectorAll('.progression li'));
	var prec = f.querySelector('[data-nav=prec]'), suiv = f.querySelector('[data-nav=suiv]'), env = f.querySelector('[data-nav=envoyer]');
	var lignesEl = document.querySelector('.recap-lignes'), totalEl = document.querySelector('[data-total]');
	var mensEl = document.querySelector('[data-mensuel]'), mensP = document.querySelector('.recap-mensuel');
	var i = 0;

	function euro(n) {
		var d = Math.round(n * 100) % 100 !== 0;
		return n.toLocaleString('fr-FR', { minimumFractionDigits: d ? 2 : 0, maximumFractionDigits: 2 }) + ' €';
	}
	function besoins() {
		return [].slice.call(f.querySelectorAll('input[name="besoins[]"]:checked')).map(function (x) { return x.value; });
	}
	function montrer(n) {
		i = Math.max(0, Math.min(etapes.length - 1, n));
		etapes.forEach(function (e, k) { e.hidden = k !== i; });
		puces.forEach(function (p, k) { p.classList.toggle('actif', k === i); p.classList.toggle('fait', k < i); });
		prec.hidden = i === 0;
		suiv.hidden = i === etapes.length - 1;
		env.hidden = i !== etapes.length - 1;
		var b = besoins();
		f.querySelectorAll('.bloc-option').forEach(function (o) { o.hidden = b.indexOf(o.dataset.besoin) < 0; });
		f.querySelector('.aucun-besoin').hidden = b.length > 0;
		var top = f.getBoundingClientRect().top + window.scrollY - 110;
		if (window.scrollY > top) window.scrollTo({ top: top, behavior: 'smooth' });
	}
	function calcul() {
		var b = besoins(), l = [], total = 0, mens = 0;
		if (b.indexOf('site') >= 0) {
			var t = f.querySelector('input[name=site_type]:checked');
			if (t) { l.push([t.dataset.nom, +t.dataset.prix]); total += +t.dataset.prix; }
			['pages_sup', 'redaction'].forEach(function (n) {
				var x = f.querySelector('input[name=' + n + ']'), q = Math.max(0, parseInt(x.value, 10) || 0);
				if (q) { l.push([x.dataset.nom + ' × ' + q, q * x.dataset.prix]); total += q * x.dataset.prix; }
			});
		}
		if (b.indexOf('identite') >= 0) {
			f.querySelectorAll('input[name="identite[]"]:checked').forEach(function (x) {
				if (x.value) { l.push([x.dataset.nom, +x.dataset.prix]); total += +x.dataset.prix; }
			});
		}
		if (b.indexOf('objets') >= 0) {
			f.querySelectorAll('.objet input').forEach(function (x) {
				var q = parseInt(x.value, 10) || 0;
				if (q <= 0) { x.classList.remove('sous-min'); return; }
				var min = +x.dataset.min, qq = Math.max(q, min);
				x.classList.toggle('sous-min', q < min);
				var p = Math.round(qq * x.dataset.unite * 100) / 100;
				l.push([x.dataset.nom + ' × ' + qq + (q < min ? ' (minimum)' : '') + ' + bon à tirer', p + +x.dataset.bat]);
				total += p + +x.dataset.bat;
			});
		}
		if (b.indexOf('suivi') >= 0) {
			var s = f.querySelector('input[name=suivi]:checked');
			if (s) mens = +s.dataset.mensuel;
		}
		lignesEl.innerHTML = '';
		if (!l.length && !mens) { var v = document.createElement('li'); v.className = 'vide'; v.textContent = 'Choisissez vos besoins pour voir l\'estimation.'; lignesEl.appendChild(v); }
		l.forEach(function (x) {
			var li = document.createElement('li'), a = document.createElement('span'), c = document.createElement('strong');
			a.textContent = x[0]; c.textContent = euro(x[1]); li.appendChild(a); li.appendChild(c); lignesEl.appendChild(li);
		});
		totalEl.textContent = (total ? 'à partir de ' : '') + euro(total);
		mensP.hidden = !mens;
		mensEl.textContent = euro(mens) + ' / mois';
	}
	f.addEventListener('input', calcul);
	f.addEventListener('change', function () { calcul(); if (i === 1) montrer(1); });
	suiv.addEventListener('click', function () {
		if (i === 0 && !besoins().length) { f.querySelector('.choix-grands').classList.add('alerte-choix'); setTimeout(function () { f.querySelector('.choix-grands').classList.remove('alerte-choix'); }, 900); return; }
		montrer(i + 1);
	});
	prec.addEventListener('click', function () { montrer(i - 1); });
	f.addEventListener('submit', function (e) {
		var n = f.querySelector('input[name=nom]'), m = f.querySelector('input[name=email]');
		if (!n.value.trim() || !m.checkValidity() || !m.value) { e.preventDefault(); montrer(3); (n.value.trim() ? m : n).focus(); n.reportValidity && (n.value.trim() ? m.reportValidity() : n.reportValidity()); }
	});
	montrer(0);
	calcul();
})();
