/* =========================================================
   Contrôle de saisie – Utilisateur
   ========================================================= */
(function () {
    'use strict';

    const REGEX_NOM = /^[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,50}$/;
    const REGEX_EMAIL = /^[^\s@]+@[^\s@]+\.[a-zA-Z]{2,}$/;
    const REGEX_TEL = /^(\+216)?[2-9]\d{7}$/;
    const ROLES = ['patient', 'medecin', 'coordinateur', 'admin'];

    const verifierNom = (libelle) => (v) => {
        v = v.trim();
        if (v === '') return `Le ${libelle} est obligatoire.`;
        if (v.length < 2) return `Le ${libelle} doit contenir au moins 2 lettres.`;
        if (v.length > 50) return `Le ${libelle} ne doit pas dépasser 50 caractères.`;
        if (!REGEX_NOM.test(v)) return `Le ${libelle} ne doit contenir que des lettres, espaces, - ou '.`;
        return '';
    };

    const verifierMotDePasse = (v) => {
        if (v === '') return 'Le mot de passe est obligatoire.';
        if (v.length < 8) return 'Au moins 8 caractères.';
        if (!/[A-Z]/.test(v)) return 'Ajoutez au moins une majuscule.';
        if (!/[a-z]/.test(v)) return 'Ajoutez au moins une minuscule.';
        if (!/\d/.test(v)) return 'Ajoutez au moins un chiffre.';
        return '';
    };

    const verifierConfirmation = (v, form) => {
        if (v === '') return 'Veuillez confirmer le mot de passe.';
        if (v !== form.querySelector('#motDePasse').value) return 'Les mots de passe ne correspondent pas.';
        return '';
    };

    /* ---- Formulaire principal (ajout / modification) ---- */
    const form = document.getElementById('form-utilisateur');
    if (form) {
        const regles = {
            nom: verifierNom('nom'),
            prenom: verifierNom('prénom'),
            email: (v) => {
                v = v.trim();
                if (v === '') return "L'email est obligatoire.";
                if (!REGEX_EMAIL.test(v)) return "Format d'email invalide (ex : nom@domaine.tn).";
                return '';
            },
            telephone: (v) => {
                v = v.replace(/\s+/g, '');
                if (v === '') return ''; // facultatif
                if (!REGEX_TEL.test(v)) return 'Numéro invalide : 8 chiffres commençant par 2 à 9 (ex : 22 345 678).';
                return '';
            },
            role: (v) => ROLES.includes(v) ? '' : 'Veuillez choisir un rôle.',
        };
        if (form.dataset.mode === 'create') {
            regles.motDePasse = verifierMotDePasse;
            regles.confirmation = verifierConfirmation;
        }
        Validation.brancher(form, regles);

        // Saisie : n'autoriser que chiffres, espaces et + dans le téléphone
        const tel = form.querySelector('#telephone');
        tel && tel.addEventListener('input', () => { tel.value = tel.value.replace(/[^\d+ ]/g, ''); });
    }

    /* ---- Formulaire de changement de mot de passe ---- */
    const formMdp = document.getElementById('form-mdp');
    if (formMdp) {
        Validation.brancher(formMdp, { motDePasse: verifierMotDePasse, confirmation: verifierConfirmation });
    }

    /* ---- Indicateur de force du mot de passe ---- */
    document.querySelectorAll('#motDePasse').forEach(input => {
        const barre = input.parentElement.querySelector('#force-barre');
        if (!barre) return;
        input.addEventListener('input', () => {
            const v = input.value;
            let score = 0;
            if (v.length >= 8) score++;
            if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
            if (/\d/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) score++;
            const couleurs = ['#c62828', '#e8336f', '#f2a33a', '#1fa3ad', '#1b8a5a'];
            barre.style.width = (score * 25) + '%';
            barre.style.background = couleurs[score];
        });
    });
})();
