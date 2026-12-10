<?php
$edition = $mode === 'edit';
$action = $edition
    ? 'index.php?c=demande&a=edit&id=' . (int) $data['idDemande']
    : 'index.php?c=demande&a=create';
$scripts = ['validation-demande.js'];
?>
<section class="hero">
    <div>
        <p class="hero-sur"><?= $edition ? 'Modifier la demande #' . (int) $data['idDemande'] : 'Nouvelle demande' ?></p>
        <h1>Demande de regroupement</h1>
        <p class="hero-sous">Indiquez le parcours concerné, la date souhaitée et vos besoins particuliers.</p>
    </div>
    <a class="btn btn-clair" href="index.php?c=demande">← Retour à la liste</a>
</section>

<div class="formulaires">
<form id="form-demande" class="carte form" method="post" action="<?= $action ?>" novalidate data-mode="<?= e($mode) ?>">
    <h2 class="form-titre">Détails de la demande</h2>

    <div class="rangee">
        <div class="champ">
            <label for="idParcours">Parcours de soins *</label>
            <select id="idParcours" name="idParcours" aria-describedby="err-idParcours">
                <option value="">— Choisir un parcours —</option>
                <?php foreach ($parcours as $p): ?>
                    <option value="<?= (int) $p['idParcours'] ?>" <?= (string) $data['idParcours'] === (string) $p['idParcours'] ? 'selected' : '' ?>>
                        <?= e($p['titre'] . ' — ' . $p['patientNom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="erreur" id="err-idParcours" aria-live="polite"><?= erreur($erreurs, 'idParcours') ?></span>
        </div>
        <div class="champ">
            <label for="idCoordinateur">Coordinateur chargé</label>
            <select id="idCoordinateur" name="idCoordinateur" aria-describedby="err-idCoordinateur">
                <option value="">— Non assigné —</option>
                <?php foreach ($coordinateurs as $c): ?>
                    <option value="<?= (int) $c['idUtilisateur'] ?>" <?= (string) $data['idCoordinateur'] === (string) $c['idUtilisateur'] ? 'selected' : '' ?>>
                        <?= e($c['prenom'] . ' ' . $c['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="erreur" id="err-idCoordinateur" aria-live="polite"><?= erreur($erreurs, 'idCoordinateur') ?></span>
        </div>
    </div>

    <div class="rangee">
        <div class="champ">
            <label for="dateSouhaitee">Date souhaitée *</label>
            <input type="date" id="dateSouhaitee" name="dateSouhaitee" value="<?= e($data['dateSouhaitee']) ?>" aria-describedby="err-dateSouhaitee">
            <span class="erreur" id="err-dateSouhaitee" aria-live="polite"><?= erreur($erreurs, 'dateSouhaitee') ?></span>
        </div>
        <?php if ($edition): ?>
        <div class="champ">
            <label for="statut">Statut *</label>
            <select id="statut" name="statut" aria-describedby="err-statut">
                <?php foreach (DemandeRegroupement::STATUTS as $val => $lib): ?>
                    <option value="<?= $val ?>" <?= $data['statut'] === $val ? 'selected' : '' ?>><?= $lib ?></option>
                <?php endforeach; ?>
            </select>
            <span class="erreur" id="err-statut" aria-live="polite"><?= erreur($erreurs, 'statut') ?></span>
        </div>
        <?php endif; ?>
    </div>

    <div class="champ">
        <label for="commentaire">Commentaire / besoins particuliers *</label>
        <textarea id="commentaire" name="commentaire" rows="5" maxlength="500" placeholder="Ex : patient en fauteuil roulant, regrouper la prise de sang et la consultation…" aria-describedby="err-commentaire compteur"><?= e($data['commentaire']) ?></textarea>
        <small class="aide" id="compteur">0 / 500 caractères</small>
        <span class="erreur" id="err-commentaire" aria-live="polite"><?= erreur($erreurs, 'commentaire') ?></span>
    </div>

    <div class="form-actions">
        <a class="btn btn-clair" href="index.php?c=demande">Annuler</a>
        <button class="btn btn-rose" type="submit"><?= $edition ? 'Enregistrer' : 'Envoyer la demande' ?></button>
    </div>
</form>
</div>
