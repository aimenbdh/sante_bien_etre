<?php $action = $edition ? url('demande-regroupement-edit', ['id' => (int) $valeurs['idDemande']]) : url('demande-regroupement-new'); ?>
<link rel="stylesheet" href="<?= e(assetUrl('Modules/Regroupement/assets/regroupement.css')) ?>">
<script src="<?= e(assetUrl('Modules/Regroupement/assets/regroupement.js')) ?>" defer></script>
<div class="module-regroupement">
<?php if ($parcours === []): ?>
    <p class="rg-vide">
        <?php if ($gestion): ?>
            Aucun parcours de soins. <a href="<?= e(url('parcours-new')) ?>">Créez d’abord un parcours</a>.
        <?php else: ?>
            Vous n’avez pas encore de parcours de soins. Demandez sa création au service depuis la <a href="<?= e(url('messages')) ?>">messagerie</a>.
        <?php endif; ?>
    </p>
<?php else: ?>
<form class="rg-carte rg-form" method="post" action="<?= e($action) ?>" novalidate>
    <?= csrfField() ?>
    <?php showErrors($erreurs); ?>

    <label for="idParcours">Parcours de soins *</label>
    <select id="idParcours" name="idParcours" required>
        <option value="">— Choisir un parcours —</option>
        <?php foreach ($parcours as $p): ?>
            <option value="<?= (int) $p['idParcours'] ?>"<?= (string) $valeurs['idParcours'] === (string) $p['idParcours'] ? ' selected' : '' ?>><?= e($p['titre'] . ($gestion ? ' — ' . $p['patientNom'] : '')) ?></option>
        <?php endforeach; ?>
    </select>

    <?php if ($gestion): ?>
    <label for="idCoordinateur">Coordinateur</label>
    <select id="idCoordinateur" name="idCoordinateur">
        <option value="">— Non assigné —</option>
        <?php foreach ($coordinateurs as $c): ?>
            <option value="<?= (int) $c['id'] ?>"<?= (string) $valeurs['idCoordinateur'] === (string) $c['id'] ? ' selected' : '' ?>><?= e($c['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <?php endif; ?>

    <label for="dateSouhaitee">Date souhaitée *</label>
    <input type="date" id="dateSouhaitee" name="dateSouhaitee" value="<?= e($valeurs['dateSouhaitee']) ?>"<?= $edition ? '' : ' min="' . date('Y-m-d') . '"' ?> max="<?= date('Y-m-d', strtotime('+1 year')) ?>" required>

    <?php if ($gestion && $edition): ?>
    <label for="statut">Statut *</label>
    <select id="statut" name="statut" required>
        <?php foreach (DemandeRegroupement::STATUTS as $val => $lib): ?>
            <option value="<?= $val ?>"<?= $valeurs['statut'] === $val ? ' selected' : '' ?>><?= e($lib) ?></option>
        <?php endforeach; ?>
    </select>
    <?php endif; ?>

    <label for="commentaire">Commentaire / besoins particuliers *</label>
    <textarea id="commentaire" name="commentaire" rows="5" minlength="10" maxlength="500" required placeholder="Ex : patient en fauteuil roulant, regrouper la prise de sang et la consultation…"><?= e($valeurs['commentaire']) ?></textarea>

    <div class="rg-actions">
        <button class="rg-btn" type="submit"><?= $edition ? 'Enregistrer' : 'Envoyer la demande' ?></button>
        <a class="rg-btn rg-btn-clair" href="<?= e(url('demandes-regroupement')) ?>">Annuler</a>
    </div>
</form>
<?php endif; ?>
</div>
