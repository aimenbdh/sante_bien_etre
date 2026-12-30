# Répit Santé – Santé & Bien-être inclusif (MVC)

Modules réalisés : **Utilisateur** (CRUD, activer/désactiver, changer mot de passe)
et **DemandeRegroupement** (CRUD, accepter, refuser), avec **contrôle de saisie**
en JavaScript (côté client) **et** en PHP (côté serveur).

## Structure MVC

```
sante_bien_etre/
├── index.php                  ← routeur (index.php?c=utilisateur&a=create)
├── config/database.php        ← connexion PDO MySQL (XAMPP)
├── models/
│   ├── Utilisateur.php
│   └── DemandeRegroupement.php
├── controllers/
│   ├── Controller.php         ← classe de base
│   ├── AccueilController.php
│   ├── UtilisateurController.php
│   └── DemandeRegroupementController.php
├── views/
│   ├── layout/header.php, footer.php
│   ├── accueil.php
│   ├── utilisateur/index.php, form.php
│   └── demande/index.php, form.php
├── public/
│   ├── css/style.css
│   └── js/app.js, validation-utilisateur.js, validation-demande.js
└── database/sante_bien_etre.sql
```

## Lancer le projet avec XAMPP

1. Ouvrir le **XAMPP Control Panel** → démarrer **Apache** et **MySQL**.
2. Aller sur http://localhost/phpmyadmin → onglet **Importer** →
   choisir `database/sante_bien_etre.sql` → **Exécuter**.
3. Copier le dossier `sante_bien_etre` dans `C:\xampp\htdocs\`
   (ou utiliser le lien symbolique, voir plus bas).
4. Ouvrir http://localhost/sante_bien_etre/

Comptes de test : mot de passe `Sante2026!`.

### Garder le projet dans E:\khalile (sans copier)
Ouvrir **cmd en administrateur** puis :
```
mklink /J C:\xampp\htdocs\sante_bien_etre E:\khalile\sante_bien_etre
```
Ainsi, tu modifies les fichiers dans VS Code (E:\khalile) et Apache les sert directement.

## Métier avancé : planification intelligente

Menu **Planification** (`index.php?c=planification`) :

- **Score de priorité sur 100**, détaillé sur chaque carte : échéance (40 max),
  attente (2 points par jour, 30 max), besoins repérés dans le commentaire
  (10 points chacun, 30 max). Haute à partir de 60, moyenne à partir de 35.
- **Proposition automatique** : premier jour ouvré disponible à partir de la date
  souhaitée, avec le coordinateur le moins chargé. Un coordinateur déjà choisi est conservé.
- **Capacité** : 3 demandes par coordinateur et par jour (`Planification::CAPACITE_JOUR`).
- **Valider la proposition** ou **Tout planifier** : la demande passe à « Acceptée ».

Fichiers : `models/Planification.php`, `controllers/PlanificationController.php`,
`views/planification/index.php`.

Base déjà importée ? Importer `database/migration_planification.sql` (les données sont conservées).

## Contrôle de saisie

| Champ | Règle |
|---|---|
| Nom / Prénom | obligatoire, 2–50 lettres (accents, espace, - et ' autorisés) |
| Email | obligatoire, format valide, unique (vérifié côté serveur) |
| Téléphone | facultatif, 8 chiffres commençant par 2–9 (+216 accepté) |
| Rôle | obligatoire, parmi patient / médecin / coordinateur / admin |
| Mot de passe | ≥ 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre + confirmation identique |
| Parcours de soins | obligatoire, doit exister |
| Coordinateur | facultatif |
| Date souhaitée | obligatoire, pas dans le passé, moins d'un an |
| Commentaire | obligatoire, 10 à 500 caractères (compteur en direct) |

Les formulaires ont l'attribut `novalidate` : la validation est faite par **JavaScript**
(messages sous chaque champ, bordure rouge/verte, focus sur la 1ʳᵉ erreur),
puis revérifiée en **PHP** dans les contrôleurs.

## Accessibilité (inclusif)
Boutons **A− / A+** (taille du texte) et **◐** (contraste élevé) dans l'en-tête,
lien « Aller au contenu », navigation au clavier, messages d'erreur lus par les
lecteurs d'écran (`aria-live`, `aria-invalid`).
