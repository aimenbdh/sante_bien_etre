<section class="hero">
    <div>
        <p class="hero-sur">Prendre soin, ensemble</p>
        <h1>Santé &amp; Bien-être inclusif</h1>
        <p class="hero-sous">Un espace simple et accessible pour gérer les comptes et regrouper les rendez-vous de soins.</p>
    </div>
    <a class="btn btn-rose" href="index.php?c=demande&a=create">+ Nouvelle demande</a>
</section>

<div class="grille">
    <article class="carte">
        <div class="carte-tete">
            <span class="avatar">UT</span>
            <div class="carte-titre">
                <h2>Utilisateurs</h2>
                <small>Gestion des comptes</small>
            </div>
            <span class="badge badge-lu"><?= (int) $statsUsers['total'] ?></span>
        </div>
        <p class="ligne"><?= icone('user') ?> <?= (int) $statsUsers['actifs'] ?> comptes actifs · <?= (int) $statsUsers['inactifs'] ?> inactifs</p>
        <p class="ligne"><?= icone('horloge') ?> Patients, médecins, coordinateurs</p>
        <div class="carte-pied"><a class="lien" href="index.php?c=utilisateur">Gérer les utilisateurs <?= icone('fleche') ?></a></div>
    </article>

    <article class="carte">
        <div class="carte-tete">
            <span class="avatar">DR</span>
            <div class="carte-titre">
                <h2>Demandes de regroupement</h2>
                <small>Parcours de soins</small>
            </div>
            <span class="badge badge-rose"><?= (int) $statsDemandes['en_attente'] ?> en attente</span>
        </div>
        <p class="ligne"><?= icone('message') ?> <?= (int) $statsDemandes['total'] ?> demandes au total</p>
        <p class="ligne"><?= icone('horloge') ?> <?= (int) $statsDemandes['acceptee'] ?> acceptées · <?= (int) $statsDemandes['refusee'] ?> refusées</p>
        <div class="carte-pied"><a class="lien" href="index.php?c=demande">Voir les demandes <?= icone('fleche') ?></a></div>
    </article>

    <article class="carte">
        <div class="carte-tete">
            <span class="avatar">RS</span>
            <div class="carte-titre">
                <h2>Équipe Répit Santé</h2>
                <small>Assistance</small>
            </div>
            <span class="badge badge-lu">Inclusif</span>
        </div>
        <p class="ligne"><?= icone('message') ?> Texte agrandissable, contraste élevé et navigation au clavier.</p>
        <p class="ligne"><?= icone('horloge') ?> Disponible 7j/7</p>
        <div class="carte-pied"><a class="lien" href="index.php?c=utilisateur&a=create">Créer un compte <?= icone('fleche') ?></a></div>
    </article>
</div>
