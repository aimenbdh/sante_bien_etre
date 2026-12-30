<?php require_once __DIR__ . '/../helpers.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Répit Santé – Santé & Bien-être inclusif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<a class="skip-link" href="#contenu">Aller au contenu</a>

<header class="topbar">
    <a class="logo" href="index.php" aria-label="Répit Santé – accueil">
        <svg viewBox="0 0 48 44" class="logo-ico" aria-hidden="true">
            <path d="M24 41S4 28 4 14.5A10.5 10.5 0 0 1 24 9a10.5 10.5 0 0 1 20 5.5C44 28 24 41 24 41z" fill="none" stroke="#0f2f63" stroke-width="3.5"/>
            <rect x="19" y="14" width="10" height="24" rx="2" fill="#e8336f"/>
            <rect x="12" y="21" width="24" height="10" rx="2" fill="#e8336f"/>
            <path d="M6 26h10l3-5 4 9 3-4h16" fill="none" stroke="#fff" stroke-width="2"/>
        </svg>
        <span><b class="logo-a">Répit</b> <b class="logo-b">Santé</b></span>
    </a>

    <button class="burger" type="button" aria-expanded="false" aria-controls="menu" aria-label="Ouvrir le menu">☰</button>

    <nav id="menu" class="nav" aria-label="Navigation principale">
        <a href="index.php"                class="<?= $pageActive === 'accueil' ? 'actif' : '' ?>" <?= $pageActive === 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a>
        <a href="index.php?c=utilisateur"  class="<?= $pageActive === 'utilisateur' ? 'actif' : '' ?>" <?= $pageActive === 'utilisateur' ? 'aria-current="page"' : '' ?>>Utilisateurs</a>
        <a href="index.php?c=demande"      class="<?= $pageActive === 'demande' ? 'actif' : '' ?>" <?= $pageActive === 'demande' ? 'aria-current="page"' : '' ?>>Demandes de regroupement</a>
        <a href="index.php?c=planification" class="<?= $pageActive === 'planification' ? 'actif' : '' ?>" <?= $pageActive === 'planification' ? 'aria-current="page"' : '' ?>>Planification</a>
    </nav>

    <div class="a11y" role="group" aria-label="Accessibilité">
        <button type="button" data-a11y="moins" title="Réduire le texte">A−</button>
        <button type="button" data-a11y="plus" title="Agrandir le texte">A+</button>
        <button type="button" data-a11y="contraste" title="Contraste élevé" aria-pressed="false">◐</button>
    </div>
</header>

<main id="contenu" class="page">
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="flash flash-<?= e($f['type']) ?>" role="status"><?= e($f['message']) ?>
        <button type="button" class="flash-close" aria-label="Fermer">×</button>
    </div>
<?php endif; ?>
