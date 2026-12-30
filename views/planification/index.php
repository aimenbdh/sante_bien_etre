<?php
$classesNiveau = ['haute' => 'badge-rose', 'moyenne' => 'badge-lu', 'normale' => 'badge-gris'];
$nbPlanifiables = count(array_filter($propositions, fn($d) => $d['proposition']));
$scripts = [];
?>
<section class="hero">
    <div>
        <p class="hero-sur">Aide à la décision</p>
        <h1>Planification intelligente</h1>
        <p class="hero-sous">Les demandes en attente, classées par priorité, avec une date et un coordinateur proposés.</p>
    </div>
    <?php if ($nbPlanifiables > 0): ?>
    <form method="post" action="index.php?c=planification&a=tout" data-confirmer="Accepter et planifier <?= $nbPlanifiables ?> demande(s) selon les propositions affichées ?">
        <button class="btn btn-rose" type="submit">Tout planifier (<?= $nbPlanifiables ?>)</button>
    </form>
    <?php endif; ?>
</section>

<?php if (!$installee): ?>
    <p class="vide">La base de données doit être mise à jour : importez <b>database/migration_planification.sql</b>
        dans phpMyAdmin, puis rechargez cette page. Vos données sont conservées.</p>
<?php else: ?>

<section class="carte charge">
    <h2 class="form-titre">Charge des coordinateurs</h2>
    <?php if (!$charge['lignes']): ?>
        <p>Aucun coordinateur actif. <a class="lien" href="index.php?c=utilisateur&a=create">Créer un compte coordinateur</a></p>
    <?php else: ?>
    <div class="table-defile">
    <table>
        <thead>
            <tr>
                <th scope="col">Coordinateur</th>
                <?php foreach ($charge['jours'] as $j): ?><th scope="col"><?= date('d/m', strtotime($j)) ?></th><?php endforeach; ?>
                <th scope="col">Total à venir</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($charge['lignes'] as $l): ?>
            <tr>
                <th scope="row"><?= e($l['nom']) ?></th>
                <?php foreach ($l['jours'] as $n): $complet = $n >= Planification::CAPACITE_JOUR; ?>
                <td class="<?= $complet ? 'complet' : ($n > 0 ? 'occupe' : '') ?>"><?= $n ?> / <?= Planification::CAPACITE_JOUR ?><?= $complet ? ' complet' : '' ?></td>
                <?php endforeach; ?>
                <td><b><?= $l['total'] ?></b></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <p class="aide">Demandes acceptées pour les 5 prochains jours ouvrés. Maximum <?= Planification::CAPACITE_JOUR ?> par coordinateur et par jour.</p>
    <?php endif; ?>
</section>

<?php if (!$propositions): ?>
    <p class="vide">Aucune demande en attente : tout est planifié.</p>
<?php else: ?>
<div class="grille">
    <?php foreach ($propositions as $d): $id = (int) $d['idDemande']; $p = $d['proposition']; ?>
    <article class="carte">
        <div class="carte-tete">
            <span class="avatar" title="Score de priorité sur 100"><span class="sr-only">Score de priorité : </span><?= $d['score'] ?></span>
            <div class="carte-titre">
                <h2><?= e($d['parcoursTitre']) ?></h2>
                <small>Patient : <?= e($d['patientNom']) ?></small>
            </div>
            <span class="badge <?= $classesNiveau[$d['niveau']] ?>"><?= Planification::NIVEAUX[$d['niveau']] ?></span>
        </div>
        <p class="ligne"><?= icone('message') ?> <?= e(mb_strimwidth($d['commentaire'], 0, 90, '…')) ?></p>
        <p class="ligne"><?= icone('calendrier') ?> Souhaitée le <?= date('d/m/Y', strtotime($d['dateSouhaitee'])) ?></p>

        <?php if ($d['raisons']): ?>
        <ul class="raisons" aria-label="Détail du score">
            <?php foreach ($d['raisons'] as $raison => $points): ?>
            <li><span><?= e($raison) ?></span> <b>+<?= $points ?></b></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <?php if ($p): ?>
        <div class="proposition">
            <b>Proposition : <?= date('d/m/Y', strtotime($p['date'])) ?></b>
            <span>avec <?= e($p['coordinateurNom']) ?></span>
            <?php if ($p['decalee']): ?><small>Date souhaitée non disponible (passée, week-end ou complet)</small><?php endif; ?>
        </div>
        <?php else: ?>
        <div class="proposition"><b>Aucune place trouvée</b><span>Vérifiez les coordinateurs actifs.</span></div>
        <?php endif; ?>

        <div class="carte-pied actions">
            <a class="lien" href="index.php?c=demande&a=edit&id=<?= $id ?>">Modifier <?= icone('fleche') ?></a>
            <?php if ($p): ?>
            <form method="post" action="index.php?c=planification&a=planifier&id=<?= $id ?>">
                <input type="hidden" name="date" value="<?= e($p['date']) ?>">
                <input type="hidden" name="idCoordinateur" value="<?= $p['idCoordinateur'] ?>">
                <button class="btn-mini btn-vert" type="submit">Valider la proposition</button>
            </form>
            <?php endif; ?>
        </div>
    </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php endif; ?>
