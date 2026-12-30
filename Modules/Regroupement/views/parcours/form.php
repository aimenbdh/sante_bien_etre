<link rel="stylesheet" href="<?= e(assetUrl('Modules/Regroupement/assets/regroupement.css')) ?>">
<script src="<?= e(assetUrl('Modules/Regroupement/assets/regroupement.js')) ?>" defer></script>
<div class="module-regroupement">
<form class="rg-carte rg-form" method="post" action="<?= e(url('parcours-new')) ?>" novalidate>
    <?= csrfField() ?>
    <?php showErrors($erreurs); ?>
    <label for="titre">Titre *</label>
    <input type="text" id="titre" name="titre" value="<?= e($valeurs['titre']) ?>" minlength="3" maxlength="100" required placeholder="Ex : Suivi cardiologique">
    <label for="idPatient">Patient *</label>
    <select id="idPatient" name="idPatient" required>
        <option value="">— Choisir un patient —</option>
        <?php foreach ($patients as $p): ?>
            <option value="<?= (int) $p['id'] ?>"<?= $valeurs['idPatient'] === (string) $p['id'] ? ' selected' : '' ?>><?= e($p['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <label for="idMedecin">Médecin</label>
    <select id="idMedecin" name="idMedecin">
        <option value="">— Aucun —</option>
        <?php foreach ($medecins as $m): ?>
            <option value="<?= (int) $m['id'] ?>"<?= $valeurs['idMedecin'] === (string) $m['id'] ? ' selected' : '' ?>>Dr <?= e($m['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" maxlength="1000"><?= e($valeurs['description']) ?></textarea>
    <div class="rg-actions">
        <button class="rg-btn" type="submit">Créer le parcours</button>
        <a class="rg-btn rg-btn-clair" href="<?= e(url('demandes-regroupement')) ?>">Annuler</a>
    </div>
</form>
</div>
