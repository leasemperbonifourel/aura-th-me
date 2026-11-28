// Menu mobile
(function () {
  var bouton = document.querySelector('.menu-bouton');
  var nav = document.getElementById('nav');
  if (bouton && nav) {
    bouton.addEventListener('click', function () {
      var ouvert = nav.classList.toggle('ouvert');
      bouton.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
      bouton.textContent = ouvert ? 'Fermer' : 'Menu';
    });
  }

  // Les formulaires sont traités par Netlify une fois le site en ligne.
  // Ailleurs (aperçu, fichier ouvert sur l'ordinateur), on évite un envoi qui échouerait.
  var enLigne = /leafourelsandco\.(fr|netlify\.app)$/.test(location.hostname);
  if (!enLigne) {
    document.querySelectorAll('form[data-netlify]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var zone = form.querySelector('.message-envoi');
        if (zone) zone.textContent = "Aperçu : ce formulaire enverra les messages une fois le site en ligne sur Netlify.";
      });
    });
  }

  // Pré-remplir le sujet du formulaire de contact (contact.html?sujet=...)
  var sujet = new URLSearchParams(location.search).get('sujet');
  var select = document.getElementById('sujet');
  if (sujet && select) {
    for (var i = 0; i < select.options.length; i++) {
      if (select.options[i].value === sujet) { select.selectedIndex = i; break; }
    }
  }
})();
