<?php $classes = ['en_attente' => 'rg-rose', 'acceptee' => 'rg-turquoise', 'refusee' => 'rg-gris']; ?>
<link rel="stylesheet" href="<?= e(assetUrl('Modules/Regroupement/assets/regroupement.css')) ?>">
<script src="<?= e(assetUrl('Modules/Regroupement/assets/regroupement.js')) ?>" defer></script>
<div class="module-regroupement">
    <div class="rg-barre">
        <nav class="rg-filtres" aria-label="Filtrer par statut">
            <a href="<?= e(url('demandes-regroupement')) ?>"<?= $statut === '' ? ' class="actif" aria-current="true"' : '' ?>>Toutes <b><?= $stats['total'] ?></b></a>
            <?php foreach (DemandeRegroupement::STATUTS as $val => $lib): ?>
                <a href="<?= e(url('demandes-regroupement', ['statut' => $val])) ?>"<?= $statut === $val ? ' class="actif" aria-current="true"' : '' ?>><?= e($lib) ?> <b><?= $stats[$val] ?></b></a>
            <?php endforeach; ?>
        </nav>
        <div class="rg-actions">
            <?php if ($gestion): ?>
                <a class="rg-btn rg-btn-clair" href="<?= e(url('parcours-new')) ?>">+ Nouveau parcours</a>
            <?php endif; ?>
            <a class="rg-btn" href="<?= e(url('demande-regroupement-new')) ?>">+ Nouvelle demande</a>
        </div>
    </div>

    <form class="rg-recherche" method="get" action="index.php" role="search">
        <input type="hidden" name="action" value="demandes-regroupement">
        <?php if ($statut !== ''): ?><input type="hidden" name="statut" value="<?= e($statut) ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= e($q) ?>" maxlength="150" aria-label="Rechercher une demande" placeholder="Rechercher par patient, parcours ou commentaire…">
        <button class="rg-btn rg-btn-clair" type="submit">Rechercher</button>
    </form>

    <?php if ($demandes === []): ?>
        <p class="rg-vide">Aucune demande trouvée.</p>
    <?php else: ?>
    <div class="rg-grille">
        <?php foreach ($demandes as $d): $id = (int) $d['idDemande']; ?>
        <article class="rg-carte">
            <header>
                <div><h2><?= e($d['parcoursTitre']) ?></h2><small>Patient : <?= e($d['patientNom']) ?></small></div>
                <span class="rg-badge <?= $classes[$d['statut']] ?>"><?= e(DemandeRegroupement::STATUTS[$d['statut']]) ?></span>
            </header>
            <p><?= e(mb_strimwidth($d['commentaire'], 0, 120, '…')) ?></p>
            <dl>
                <dt>Souhaitée le</dt><dd><?= e(dateFr($d['dateSouhaitee'])) ?></dd>
                <?php if ($d['statut'] === 'acceptee' && $d['datePlanifiee'] !== null): ?>
                    <dt>Planifiée le</dt><dd><b><?= e(dateFr($d['datePlanifiee'])) ?></b></dd>
                <?php endif; ?>
                <dt>Coordinateur</dt><dd><?= e($d['coordinateurNom'] ?? 'Non assigné') ?></dd>
                <dt>Envoyée le</dt><dd><?= e(dateFr($d['dateDemande'])) ?></dd>
            </dl>
            <?php if ($gestion || $d['statut'] === 'en_attente'): ?>
            <footer>
                <a class="rg-btn rg-mini rg-btn-clair" href="<?= e(url('demande-regroupement-edit', ['id' => $id])) ?>">Modifier</a>
                <?php if ($gestion && $d['statut'] !== 'acceptee'): ?>
                <form method="post" action="<?= e(url('demande-regroupement-accepter')) ?>">
                    <?= csrfField() ?><input type="hidden" name="id" value="<?= $id ?>">
                    <button class="rg-btn rg-mini rg-btn-vert" type="submit">Accepter</button>
                </form>
                <?php endif; ?>
                <?php if ($gestion && $d['statut'] !== 'refusee'): ?>
                <form method="post" action="<?= e(url('demande-regroupement-refuser')) ?>" data-confirmer="Refuser cette demande ?">
                    <?= csrfField() ?><input type="hidden" name="id" value="<?= $id ?>">
                    <button class="rg-btn rg-mini rg-btn-clair" type="submit">Refuser</button>
                </form>
                <?php endif; ?>
                <form method="post" action="<?= e(url('demande-regroupement-delete')) ?>" data-confirmer="Supprimer définitivement cette demande ?">
                    <?= csrfField() ?><input type="hidden" name="id" value="<?= $id ?>">
                    <button class="rg-btn rg-mini rg-btn-danger" type="submit">Supprimer</button>
                </form>
            </footer>
            <?php endif; ?>
        </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
