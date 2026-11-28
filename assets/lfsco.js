(function () {
	var b = document.querySelector('.menu-bouton'), nav = document.getElementById('nav');
	if (b && nav) {
		b.addEventListener('click', function () {
			var o = b.getAttribute('aria-expanded') !== 'true';
			b.setAttribute('aria-expanded', o); nav.classList.toggle('ouvert', o); document.body.classList.toggle('menu-ouvert', o);
		});
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && nav.classList.contains('ouvert')) { b.click(); b.focus(); } });
	}
	document.querySelectorAll('.sous-bouton').forEach(function (s) {
		s.addEventListener('click', function () {
			var o = s.getAttribute('aria-expanded') !== 'true';
			s.setAttribute('aria-expanded', o); s.parentNode.classList.toggle('sous-ouvert', o);
		});
	});
	var e = document.querySelector('.entete');
	if (e) { var f = function () { e.classList.toggle('defile', window.scrollY > 8); }; f(); window.addEventListener('scroll', f, { passive: true }); }
	var filtres = document.querySelectorAll('.filtres button[data-f]');
	filtres.forEach(function (btn) {
		btn.addEventListener('click', function () {
			filtres.forEach(function (x) { x.setAttribute('aria-pressed', x === btn); });
			document.querySelectorAll('.groupe-offres').forEach(function (g) { g.hidden = btn.dataset.f && g.dataset.pole !== btn.dataset.f; });
		});
	});
	document.querySelectorAll('input[type=file]').forEach(function (i) {
		i.addEventListener('change', function () {
			var f = i.files[0], aide = i.parentNode.querySelector('.aide');
			if (!f || !aide) return;
			if (f.size > 5 * 1024 * 1024) { aide.textContent = 'Fichier trop lourd : 5 Mo au plus.'; aide.classList.add('ko'); i.value = ''; return; }
			aide.textContent = f.name; aide.classList.remove('ko');
		});
	});
})();
