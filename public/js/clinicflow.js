// Bouton Retour : revient à la page précédente de l'application
(function () {
    var retour = document.getElementById('cf-retour');
    if (!retour || !document.referrer || history.length < 2) return;

    var avant = new URL(document.referrer);
    // Jamais vers un autre site, un formulaire déjà envoyé ou la page de connexion
    if (avant.origin !== location.origin || avant.pathname === location.pathname
        || /\/(login|inscription|correction|consultation)/.test(avant.pathname)) return;

    retour.addEventListener('click', function (e) {
        e.preventDefault();
        history.back();
    });
})();

// Cloche : le compteur se met à jour toutes les 30 secondes
(function () {
    var cloche = document.getElementById('cf-cloche');
    if (!cloche) return;

    var total = Number(cloche.dataset.total);
    var titre = document.title;
    var dernierGeste = Date.now();

    function afficher(n) {
        var pastille = document.getElementById('cf-pastille');
        pastille.textContent = n;
        pastille.hidden = n === 0;
        cloche.setAttribute('aria-label', cloche.title + ' : ' + n);
        document.title = n ? '(' + n + ') ' + titre : titre;
    }

    ['click', 'keydown', 'mousemove', 'touchstart', 'scroll'].forEach(function (nom) {
        addEventListener(nom, function () { dernierGeste = Date.now(); }, { passive: true });
    });

    afficher(total);

    setInterval(function () {
        // Sans activité depuis 15 minutes, on arrête : la session doit pouvoir expirer
        if (document.hidden || Date.now() - dernierGeste > 15 * 60 * 1000) return;

        fetch(cloche.dataset.url, { headers: { Accept: 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (donnees) {
                if (!donnees) return;
                if (donnees.total > total) document.getElementById('cf-nouveau').hidden = false;
                total = donnees.total;
                afficher(total);
            })
            .catch(function () {});
    }, 30000);
})();
