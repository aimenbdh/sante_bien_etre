/* =========================================================
   Contrôle de saisie – DemandeRegroupement
   ========================================================= */
(function () {
    'use strict';

    const form = document.getElementById('form-demande');
    if (!form) return;

    const creation = form.dataset.mode === 'create';
    const MIN = 10, MAX = 500;

    const aujourdhui = () => { const d = new Date(); d.setHours(0, 0, 0, 0); return d; };
    const versISO = (d) => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');

    // Bornes du calendrier : aujourd'hui (en création) → dans 1 an
    const champDate = form.querySelector('#dateSouhaitee');
    const dansUnAn = aujourdhui(); dansUnAn.setFullYear(dansUnAn.getFullYear() + 1);
    if (creation) champDate.min = versISO(aujourdhui());
    champDate.max = versISO(dansUnAn);

    const regles = {
        idParcours: (v) => (v === '' || !/^\d+$/.test(v)) ? 'Veuillez choisir un parcours de soins.' : '',

        idCoordinateur: (v) => (v !== '' && !/^\d+$/.test(v)) ? 'Coordinateur invalide.' : '',

        dateSouhaitee: (v) => {
            if (v === '') return 'La date souhaitée est obligatoire.';
            if (!/^\d{4}-\d{2}-\d{2}$/.test(v)) return 'Format de date invalide.';
            const d = new Date(v + 'T00:00:00');
            if (isNaN(d.getTime())) return 'Date invalide.';
            if (creation && d < aujourdhui()) return 'La date souhaitée ne peut pas être dans le passé.';
            if (d > dansUnAn) return "La date doit être dans moins d'un an.";
            return '';
        },

        commentaire: (v) => {
            const n = v.trim().length;
            if (n === 0) return 'Le commentaire est obligatoire.';
            if (n < MIN) return `Au moins ${MIN} caractères (encore ${MIN - n}).`;
            if (n > MAX) return `Maximum ${MAX} caractères.`;
            return '';
        },
    };

    if (form.querySelector('#statut')) {
        regles.statut = (v) => ['en_attente', 'acceptee', 'refusee'].includes(v) ? '' : 'Statut invalide.';
    }

    Validation.brancher(form, regles);

    // Compteur de caractères du commentaire
    const zone = form.querySelector('#commentaire');
    const compteur = document.getElementById('compteur');
    const majCompteur = () => {
        const n = zone.value.length;
        compteur.textContent = `${n} / ${MAX} caractères`;
        compteur.classList.toggle('limite', n > MAX - 30);
    };
    zone.addEventListener('input', majCompteur);
    majCompteur();
})();
