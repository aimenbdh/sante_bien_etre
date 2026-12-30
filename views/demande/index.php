<?php
$classesStatut = ['en_attente' => 'badge-rose', 'acceptee' => 'badge-lu', 'refusee' => 'badge-gris'];
$scripts = [];
?>
<section class="hero">
    <div>
        <p class="hero-sur">Parcours de soins</p>
        <h1>Demandes de regroupement</h1>
        <p class="hero-sous">Regroupez plusieurs rendez-vous le même jour pour limiter les déplacements.</p>
    </div>
    <a class="btn btn-rose" href="index.php?c=demande&a=create">+ Nouvelle demande</a>
</section>

<nav class="filtres" aria-label="Filtrer par statut">
    <a href="index.php?c=demande" class="<?= $statut === '' ? 'actif' : '' ?>">Toutes <b><?= $stats['total'] ?></b></a>
    <?php foreach (DemandeRegroupement::STATUTS as $val => $lib): ?>
        <a href="index.php?c=demande&statut=<?= $val ?>" class="<?= $statut === $val ? 'actif' : '' ?>"><?= $lib ?> <b><?= $stats[$val] ?></b></a>
    <?php endforeach; ?>
</nav>

<form class="recherche" method="get" action="index.php" role="search">
    <input type="hidden" name="c" value="demande">
    <?php if ($statut): ?><input type="hidden" name="statut" value="<?= e($statut) ?>"><?php endif; ?>
    <label for="q" class="sr-only">Rechercher une demande</label>
    <?= icone('recherche') ?>
    <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Rechercher une demande (patient, parcours, commentaire)…" data-filtre=".grille .carte">
</form>

<?php if (!$demandes): ?>
    <p class="vide">Aucune demande trouvée.</p>
<?php else: ?>
<div class="grille">
    <?php foreach ($demandes as $d): $id = (int) $d['idDemande']; ?>
    <article class="carte" data-texte="<?= e(mb_strtolower($d['parcoursTitre'] . ' ' . $d['patientNom'] . ' ' . $d['commentaire'])) ?>">
        <div class="carte-tete">
            <span class="avatar"><?= e(initiales($d['parcoursTitre'])) ?></span>
            <div class="carte-titre">
                <h2><?= e($d['parcoursTitre']) ?></h2>
                <small>Patient : <?= e($d['patientNom']) ?></small>
            </div>
            <span class="badge <?= $classesStatut[$d['statut']] ?>"><?= DemandeRegroupement::STATUTS[$d['statut']] ?></span>
        </div>
        <p class="ligne"><?= icone('message') ?> <?= e(mb_strimwidth($d['commentaire'], 0, 90, '…')) ?></p>
        <p class="ligne"><?= icone('calendrier') ?> Souhaitée le <?= e(date('d/m/Y', strtotime($d['dateSouhaitee']))) ?></p>
        <?php if ($d['statut'] === 'acceptee' && !empty($d['datePlanifiee'])): ?>
        <p class="ligne"><?= icone('calendrier') ?> <b>Planifiée le <?= e(date('d/m/Y', strtotime($d['datePlanifiee']))) ?></b></p>
        <?php endif; ?>
        <p class="ligne"><?= icone('user') ?> <?= $d['coordinateurNom'] ? 'Coordinateur : ' . e($d['coordinateurNom']) : 'Aucun coordinateur assigné' ?></p>
        <p class="ligne"><?= icone('horloge') ?> Envoyée : <?= e(dateFr($d['dateDemande'], true)) ?></p>

        <div class="carte-pied actions">
            <a class="lien" href="index.php?c=demande&a=edit&id=<?= $id ?>">Modifier <?= icone('fleche') ?></a>
            <?php if ($d['statut'] !== 'acceptee'): ?>
            <form method="post" action="index.php?c=demande&a=accepter&id=<?= $id ?>">
                <button class="btn-mini btn-vert" type="submit">Accepter</button>
            </form>
            <?php endif; ?>
            <?php if ($d['statut'] !== 'refusee'): ?>
            <form method="post" action="index.php?c=demande&a=refuser&id=<?= $id ?>" data-confirmer="Refuser cette demande ?">
                <button class="btn-mini btn-gris" type="submit">Refuser</button>
            </form>
            <?php endif; ?>
            <form method="post" action="index.php?c=demande&a=delete&id=<?= $id ?>" data-confirmer="Supprimer définitivement cette demande ?">
                <button class="btn-mini btn-danger" type="submit">Supprimer</button>
            </form>
        </div>
    </article>
    <?php endforeach; ?>
</div>
<p class="vide" id="aucun-resultat" hidden>Aucune demande ne correspond à la recherche.</p>
<?php endif; ?>
