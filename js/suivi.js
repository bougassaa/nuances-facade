/**
 * Suivi Google Ads, chargé seulement si le visiteur accepte (bandeau cookies).
 * Conversions : formulaire de contact envoyé et clic sur le numéro de téléphone.
 */
(function () {
    const ID = 'AW-18658311987';
    const CONVERSIONS = {
        formulaire: ID + '/3UqvCOS7v9UdELP-_MBF',
        telephone: ID + '/vVA4CJnQv9UdELP-_MBF',
    };
    const CLE = 'nf-consentement';
    const DUREE = 180 * 24 * 3600 * 1000; // on redemande au bout de 6 mois
    const bandeau = document.getElementById('bandeau-cookies');
    let actif = false;

    function lireChoix() {
        try {
            const c = JSON.parse(localStorage.getItem(CLE));
            return c && Date.now() - c.date < DUREE ? c.choix : null;
        } catch (e) {
            return null;
        }
    }

    function gtag() {
        window.dataLayer.push(arguments);
    }

    function convertir(nom) {
        if (actif && CONVERSIONS[nom]) {
            gtag('event', 'conversion', {send_to: CONVERSIONS[nom]});
        }
    }

    function activer() {
        if (actif) {
            return;
        }
        actif = true;
        window.dataLayer = window.dataLayer || [];
        // Mesure des annonces uniquement : ni publicité personnalisée, ni statistiques.
        gtag('consent', 'default', {
            ad_storage: 'granted',
            ad_user_data: 'granted',
            ad_personalization: 'denied',
            analytics_storage: 'denied',
        });
        gtag('js', new Date());
        gtag('config', ID);
        const s = document.createElement('script');
        s.async = true;
        s.src = 'https://www.googletagmanager.com/gtag/js?id=' + ID;
        document.head.appendChild(s);

        const envoye = document.querySelector('[data-conversion]');
        if (envoye) {
            convertir(envoye.dataset.conversion);
        }
    }

    function effacerCookies() {
        const domaine = location.hostname.replace(/^www\./, '');
        document.cookie.split(';').forEach(function (c) {
            const nom = c.split('=')[0].trim();
            if (nom.indexOf('_gcl') === 0) {
                document.cookie = nom + '=; Max-Age=0; path=/; domain=.' + domaine;
                document.cookie = nom + '=; Max-Age=0; path=/';
            }
        });
    }

    document.addEventListener('click', function (e) {
        const el = e.target instanceof Element ? e.target : null;
        if (!el) {
            return;
        }
        const bouton = el.closest('[data-consentement]');
        if (bouton) {
            const choix = bouton.dataset.consentement;
            const etaitActif = actif;
            try {
                localStorage.setItem(CLE, JSON.stringify({choix: choix, date: Date.now()}));
            } catch (err) { /* stockage bloqué : le choix vaut pour cette page */ }
            bandeau.hidden = true;
            if (choix === 'oui') {
                activer();
            } else {
                effacerCookies();
                if (etaitActif) {
                    location.reload(); // décharge le tag déjà présent
                }
            }
        } else if (el.closest('#gerer-cookies')) {
            e.preventDefault();
            bandeau.hidden = false;
        } else if (el.closest('a[href^="tel:"]')) {
            convertir('telephone');
        }
    });

    const choix = lireChoix();
    if (choix === 'oui') {
        activer();
    } else if (choix === null) {
        bandeau.hidden = false;
    }
})();
