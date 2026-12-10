<section class="hero">
    <div>
        <p class="hero-sur">Gestion des comptes</p>
        <h1>Utilisateurs</h1>
        <p class="hero-sous">Ajoutez, modifiez et activez les comptes des patients et de l'équipe de soins.</p>
    </div>
    <a class="btn btn-rose" href="index.php?c=utilisateur&a=create">+ Nouvel utilisateur</a>
</section>

<form class="recherche" method="get" action="index.php" role="search">
    <input type="hidden" name="c" value="utilisateur">
    <label for="q" class="sr-only">Rechercher un utilisateur</label>
    <?= icone('recherche') ?>
    <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Rechercher un utilisateur (nom, email, rôle)…" data-filtre=".grille .carte">
</form>

<?php if (!$utilisateurs): ?>
    <p class="vide">Aucun utilisateur trouvé.</p>
<?php else: ?>
<div class="grille">
    <?php foreach ($utilisateurs as $u): ?>
    <article class="carte" data-texte="<?= e(strtolower($u['nom'] . ' ' . $u['prenom'] . ' ' . $u['email'] . ' ' . $u['role'])) ?>">
        <div class="carte-tete">
            <span class="avatar"><?= e(initiales($u['prenom'], $u['nom'])) ?></span>
            <div class="carte-titre">
                <h2><?= e($u['prenom'] . ' ' . $u['nom']) ?></h2>
                <small><?= e(Utilisateur::ROLES[$u['role']] ?? $u['role']) ?></small>
            </div>
            <?php if ($u['actif']): ?>
                <span class="badge badge-lu">Actif</span>
            <?php else: ?>
                <span class="badge badge-rose">Inactif</span>
            <?php endif; ?>
        </div>
        <p class="ligne"><?= icone('mail') ?> <?= e($u['email']) ?></p>
        <p class="ligne"><?= icone('tel') ?> <?= e($u['telephone'] ?: 'Non renseigné') ?></p>
        <p class="ligne"><?= icone('user') ?> Email <?= $u['emailVerifie'] ? 'vérifié' : 'non vérifié' ?></p>

        <div class="carte-pied actions">
            <a class="lien" href="index.php?c=utilisateur&a=edit&id=<?= (int) $u['idUtilisateur'] ?>">Modifier <?= icone('fleche') ?></a>
            <form method="post" action="index.php?c=utilisateur&a=toggle&id=<?= (int) $u['idUtilisateur'] ?>">
                <button class="btn-mini <?= $u['actif'] ? 'btn-gris' : 'btn-vert' ?>" type="submit"><?= $u['actif'] ? 'Désactiver' : 'Activer' ?></button>
            </form>
            <form method="post" action="index.php?c=utilisateur&a=delete&id=<?= (int) $u['idUtilisateur'] ?>" data-confirmer="Supprimer <?= e($u['prenom'] . ' ' . $u['nom']) ?> ?">
                <button class="btn-mini btn-danger" type="submit">Supprimer</button>
            </form>
        </div>
    </article>
    <?php endforeach; ?>
</div>
<p class="vide" id="aucun-resultat" hidden>Aucun utilisateur ne correspond à la recherche.</p>
<?php endif; ?>
