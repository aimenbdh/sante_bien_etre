<?php
$edition = $mode === 'edit';
$action = $edition
    ? 'index.php?c=utilisateur&a=edit&id=' . (int) $data['idUtilisateur']
    : 'index.php?c=utilisateur&a=create';
$scripts = ['validation-utilisateur.js'];
?>
<section class="hero">
    <div>
        <p class="hero-sur"><?= $edition ? 'Modifier le profil' : 'Créer un compte' ?></p>
        <h1><?= $edition ? e($data['prenom'] . ' ' . $data['nom']) : 'Nouvel utilisateur' ?></h1>
        <p class="hero-sous">Les champs marqués <span aria-hidden="true">*</span> sont obligatoires.</p>
    </div>
    <a class="btn btn-clair" href="index.php?c=utilisateur">← Retour à la liste</a>
</section>

<div class="formulaires">
<form id="form-utilisateur" class="carte form" method="post" action="<?= $action ?>" novalidate data-mode="<?= e($mode) ?>">
    <h2 class="form-titre">Informations personnelles</h2>

    <div class="rangee">
        <div class="champ">
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" value="<?= e($data['nom']) ?>" autocomplete="family-name" aria-describedby="err-nom">
            <span class="erreur" id="err-nom" aria-live="polite"><?= erreur($erreurs, 'nom') ?></span>
        </div>
        <div class="champ">
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" value="<?= e($data['prenom']) ?>" autocomplete="given-name" aria-describedby="err-prenom">
            <span class="erreur" id="err-prenom" aria-live="polite"><?= erreur($erreurs, 'prenom') ?></span>
        </div>
    </div>

    <div class="rangee">
        <div class="champ">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= e($data['email']) ?>" autocomplete="email" aria-describedby="err-email">
            <span class="erreur" id="err-email" aria-live="polite"><?= erreur($erreurs, 'email') ?></span>
        </div>
        <div class="champ">
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone" value="<?= e($data['telephone']) ?>" placeholder="ex : 22 345 678" autocomplete="tel" aria-describedby="err-telephone">
            <span class="erreur" id="err-telephone" aria-live="polite"><?= erreur($erreurs, 'telephone') ?></span>
        </div>
    </div>

    <div class="rangee">
        <div class="champ">
            <label for="role">Rôle *</label>
            <select id="role" name="role" aria-describedby="err-role">
                <option value="">— Choisir un rôle —</option>
                <?php foreach (Utilisateur::ROLES as $val => $lib): ?>
                    <option value="<?= $val ?>" <?= $data['role'] === $val ? 'selected' : '' ?>><?= $lib ?></option>
                <?php endforeach; ?>
            </select>
            <span class="erreur" id="err-role" aria-live="polite"><?= erreur($erreurs, 'role') ?></span>
        </div>
        <div class="champ champ-check">
            <label><input type="checkbox" name="actif" value="1" <?= !empty($data['actif']) ? 'checked' : '' ?>> Compte actif</label>
        </div>
    </div>

    <?php if (!$edition): ?>
    <h2 class="form-titre">Sécurité</h2>
    <div class="rangee">
        <div class="champ">
            <label for="motDePasse">Mot de passe *</label>
            <input type="password" id="motDePasse" name="motDePasse" autocomplete="new-password" aria-describedby="err-motDePasse aide-mdp">
            <div class="force" aria-hidden="true"><span id="force-barre"></span></div>
            <small id="aide-mdp" class="aide">8 caractères min., une majuscule, une minuscule et un chiffre.</small>
            <span class="erreur" id="err-motDePasse" aria-live="polite"><?= erreur($erreurs, 'motDePasse') ?></span>
        </div>
        <div class="champ">
            <label for="confirmation">Confirmer le mot de passe *</label>
            <input type="password" id="confirmation" name="confirmation" autocomplete="new-password" aria-describedby="err-confirmation">
            <span class="erreur" id="err-confirmation" aria-live="polite"></span>
        </div>
    </div>
    <?php endif; ?>

    <div class="form-actions">
        <a class="btn btn-clair" href="index.php?c=utilisateur">Annuler</a>
        <button class="btn btn-rose" type="submit"><?= $edition ? 'Enregistrer les modifications' : 'Créer le compte' ?></button>
    </div>
</form>

<?php if ($edition): ?>
<form id="form-mdp" class="carte form" method="post" action="index.php?c=utilisateur&a=password&id=<?= (int) $data['idUtilisateur'] ?>" novalidate>
    <h2 class="form-titre">Changer le mot de passe</h2>
    <div class="champ">
        <label for="motDePasse">Nouveau mot de passe *</label>
        <input type="password" id="motDePasse" name="motDePasse" autocomplete="new-password" aria-describedby="err-motDePasse aide-mdp">
        <div class="force" aria-hidden="true"><span id="force-barre"></span></div>
        <small id="aide-mdp" class="aide">8 caractères min., une majuscule, une minuscule et un chiffre.</small>
        <span class="erreur" id="err-motDePasse" aria-live="polite"></span>
    </div>
    <div class="champ">
        <label for="confirmation">Confirmer *</label>
        <input type="password" id="confirmation" name="confirmation" autocomplete="new-password" aria-describedby="err-confirmation">
        <span class="erreur" id="err-confirmation" aria-live="polite"></span>
    </div>
    <div class="form-actions">
        <button class="btn btn-rose" type="submit">Changer le mot de passe</button>
    </div>
</form>
<?php endif; ?>
</div>
