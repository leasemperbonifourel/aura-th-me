(function () {
	var b = document.querySelector('.menu-btn'), m = document.getElementById('menu');
	if (b && m) b.addEventListener('click', function () {
		var o = m.classList.toggle('ouvert');
		b.setAttribute('aria-expanded', o);
		b.textContent = o ? 'Fermer' : 'Menu';
	});
})();
