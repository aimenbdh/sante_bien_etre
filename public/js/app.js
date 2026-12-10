/* =========================================================
   Script commun : menu mobile, accessibilité, recherche
   instantanée, confirmations, messages flash
   ========================================================= */
(function () {
    'use strict';

    /* ---- Menu mobile ---- */
    const burger = document.querySelector('.burger');
    const menu = document.getElementById('menu');
    if (burger && menu) {
        burger.addEventListener('click', () => {
            const ouvert = menu.classList.toggle('ouvert');
            burger.setAttribute('aria-expanded', ouvert);
        });
    }

    /* ---- Accessibilité : taille du texte + contraste (mémorisés) ---- */
    const lire = (cle, def) => { try { return localStorage.getItem(cle) ?? def; } catch (e) { return def; } };
    const ecrire = (cle, val) => { try { localStorage.setItem(cle, val); } catch (e) { /* ignoré */ } };

    let taille = parseInt(lire('rs-taille', '100'), 10);
    const appliquerTaille = () => { document.documentElement.style.fontSize = taille + '%'; ecrire('rs-taille', taille); };
    appliquerTaille();

    const btnContraste = document.querySelector('[data-a11y="contraste"]');
    if (lire('rs-contraste', '0') === '1') {
        document.body.classList.add('contraste');
        btnContraste && btnContraste.setAttribute('aria-pressed', 'true');
    }

    document.querySelectorAll('[data-a11y]').forEach(btn => {
        btn.addEventListener('click', () => {
            const action = btn.dataset.a11y;
            if (action === 'plus' && taille < 150) taille += 10;
            if (action === 'moins' && taille > 80) taille -= 10;
            if (action === 'contraste') {
                const actif = document.body.classList.toggle('contraste');
                btn.setAttribute('aria-pressed', actif);
                ecrire('rs-contraste', actif ? '1' : '0');
            }
            appliquerTaille();
        });
    });

    /* ---- Recherche instantanée dans les cartes ---- */
    document.querySelectorAll('[data-filtre]').forEach(input => {
        const cartes = document.querySelectorAll(input.dataset.filtre);
        const msg = document.getElementById('aucun-resultat');
        input.addEventListener('input', () => {
            const q = input.value.trim().toLowerCase();
            let visibles = 0;
            cartes.forEach(c => {
                const ok = (c.dataset.texte || c.textContent.toLowerCase()).includes(q);
                c.hidden = !ok;
                if (ok) visibles++;
            });
            if (msg) msg.hidden = visibles !== 0;
        });
    });

    /* ---- Confirmation avant suppression / refus ---- */
    document.querySelectorAll('form[data-confirmer]').forEach(f => {
        f.addEventListener('submit', e => {
            if (!window.confirm(f.dataset.confirmer)) e.preventDefault();
        });
    });

    /* ---- Fermeture / disparition des messages flash ---- */
    document.querySelectorAll('.flash').forEach(fl => {
        fl.querySelector('.flash-close')?.addEventListener('click', () => fl.remove());
        setTimeout(() => fl.remove(), 6000);
    });
})();

/* =========================================================
   Outils de validation partagés (utilisés par les formulaires)
   ========================================================= */
const Validation = {
    afficher(champ, message) {
        const span = document.getElementById('err-' + champ.id);
        if (span) span.textContent = message || '';
        champ.classList.toggle('invalide', !!message);
        champ.classList.toggle('valide', !message && champ.value.trim() !== '');
        champ.setAttribute('aria-invalid', message ? 'true' : 'false');
        return !message;
    },
    /** Branche la validation "en direct" puis bloque l'envoi si erreur */
    brancher(form, regles) {
        Object.keys(regles).forEach(id => {
            const champ = form.querySelector('#' + id);
            if (!champ) return;
            const verifier = () => Validation.afficher(champ, regles[id](champ.value, form));
            champ.addEventListener('blur', verifier);
            champ.addEventListener('input', () => { if (champ.classList.contains('invalide') || champ.classList.contains('valide')) verifier(); });
            champ.addEventListener('change', verifier);
        });

        form.addEventListener('submit', e => {
            let premierInvalide = null;
            Object.keys(regles).forEach(id => {
                const champ = form.querySelector('#' + id);
                if (!champ) return;
                const ok = Validation.afficher(champ, regles[id](champ.value, form));
                if (!ok && !premierInvalide) premierInvalide = champ;
            });
            if (premierInvalide) {
                e.preventDefault();
                premierInvalide.focus();
            }
        });
    }
};
