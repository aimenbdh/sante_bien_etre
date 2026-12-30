<?php
$classes = ['haute' => 'rg-rose', 'moyenne' => 'rg-turquoise', 'normale' => 'rg-gris'];
$nb = count(array_filter($propositions, static fn (array $d): bool => $d['proposition'] !== null));
?>
<link rel="stylesheet" href="<?= e(assetUrl('Modules/Regroupement/assets/regroupement.css')) ?>">
<script src="<?= e(assetUrl('Modules/Regroupement/assets/regroupement.js')) ?>" defer></script>
<div class="module-regroupement">
    <div class="rg-barre">
        <p>Les demandes en attente, classées par priorité, avec une date et un coordinateur proposés.</p>
        <?php if ($nb > 0): ?>
        <form method="post" action="<?= e(url('planification-tout')) ?>" data-confirmer="Accepter et planifier <?= $nb ?> demande(s) selon les propositions affichées ?">
            <?= csrfField() ?>
            <button class="rg-btn" type="submit">Tout planifier (<?= $nb ?>)</button>
        </form>
        <?php endif; ?>
    </div>

    <section class="rg-carte rg-charge">
        <h2>Charge des coordinateurs</h2>
        <?php if ($charge['lignes'] === []): ?>
            <p>Aucun responsable de service actif : aucune date ne peut être proposée.</p>
        <?php else: ?>
        <div class="rg-defile">
        <table>
            <thead><tr>
                <th scope="col">Coordinateur</th>
                <?php foreach ($charge['jours'] as $j): ?><th scope="col"><?= date('d/m', strtotime($j)) ?></th><?php endforeach; ?>
                <th scope="col">Total à venir</th>
            </tr></thead>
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
        <small>Demandes acceptées pour les 5 prochains jours ouvrés. Maximum <?= Planification::CAPACITE_JOUR ?> par coordinateur et par jour.</small>
        <?php endif; ?>
    </section>

    <?php if ($propositions === []): ?>
        <p class="rg-vide">Aucune demande en attente : tout est planifié.</p>
    <?php else: ?>
    <div class="rg-grille">
        <?php foreach ($propositions as $d): $id = (int) $d['idDemande']; $p = $d['proposition']; ?>
        <article class="rg-carte">
            <header>
                <span class="rg-score" title="Score de priorité sur 100"><?= $d['score'] ?></span>
                <div><h2><?= e($d['parcoursTitre']) ?></h2><small>Patient : <?= e($d['patientNom']) ?></small></div>
                <span class="rg-badge <?= $classes[$d['niveau']] ?>"><?= e(Planification::NIVEAUX[$d['niveau']]) ?></span>
            </header>
            <p><?= e(mb_strimwidth($d['commentaire'], 0, 120, '…')) ?></p>
            <dl>
                <dt>Souhaitée le</dt><dd><?= e(dateFr($d['dateSouhaitee'])) ?></dd>
                <?php foreach ($d['raisons'] as $raison => $points): ?>
                <dt><?= e($raison) ?></dt><dd><b>+<?= $points ?></b></dd>
                <?php endforeach; ?>
            </dl>
            <div class="rg-proposition">
                <?php if ($p !== null): ?>
                    <b>Proposition : <?= e(dateFr($p['date'])) ?></b><span>avec <?= e($p['coordinateurNom']) ?></span>
                    <?php if ($p['decalee']): ?><small>Date souhaitée non disponible (passée, week-end ou complet)</small><?php endif; ?>
                <?php else: ?>
                    <b>Aucune place trouvée</b><span>Vérifiez les responsables de service actifs.</span>
                <?php endif; ?>
            </div>
            <footer>
                <a class="rg-btn rg-mini rg-btn-clair" href="<?= e(url('demande-regroupement-edit', ['id' => $id])) ?>">Modifier</a>
                <?php if ($p !== null): ?>
                <form method="post" action="<?= e(url('planification-valider')) ?>">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="date" value="<?= e($p['date']) ?>">
                    <input type="hidden" name="idCoordinateur" value="<?= $p['idCoordinateur'] ?>">
                    <button class="rg-btn rg-mini rg-btn-vert" type="submit">Valider la proposition</button>
                </form>
                <?php endif; ?>
            </footer>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
