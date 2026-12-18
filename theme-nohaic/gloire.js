(function () {
  var symboles = ['✨', '👑', '⭐', '🏆', '✦'];

  function paillettes(x, y, nombre) {
    for (var i = 0; i < nombre; i++) {
      var p = document.createElement('span');
      p.className = 'paillette';
      p.textContent = symboles[Math.floor(Math.random() * symboles.length)];
      p.style.left = x + 'px';
      p.style.top = y + 'px';
      p.style.setProperty('--dx', (Math.random() - 0.5) * 300 + 'px');
      p.style.setProperty('--dy', (Math.random() - 0.2) * 300 + 'px');
      document.body.appendChild(p);
      setTimeout(p.remove.bind(p), 1700);
    }
  }

  // Compteur d'hommages, conservé dans le navigateur
  var bouton = document.getElementById('rendre-hommage');
  var compteur = document.getElementById('compteur-hommages');
  // Gloire de base : les hommages accumulés depuis la nuit des temps
  var GLOIRE_DE_BASE = 1000000000;
  if (bouton && compteur) {
    var total = parseInt(localStorage.getItem('hommages') || '0', 10);
    compteur.textContent = (GLOIRE_DE_BASE + total).toLocaleString('fr-FR');
    bouton.addEventListener('click', function (e) {
      total++;
      localStorage.setItem('hommages', total);
      compteur.textContent = (GLOIRE_DE_BASE + total).toLocaleString('fr-FR');
      paillettes(e.clientX, e.clientY, 14);
    });
  }

  // Une petite pluie dorée sur la couronne
  var couronne = document.querySelector('.couronne');
  if (couronne) {
    couronne.addEventListener('click', function (e) { paillettes(e.clientX, e.clientY, 20); });
  }
})();
