<?php
declare(strict_types=1);

/**
 * Demandes de regroupement.
 *  - Patient (user) : ses propres demandes, modifiables tant qu'elles sont en attente.
 *  - Responsable de service (coordinateur) et administrateur : toutes les demandes.
 */
final class RegroupementController
{
    public const GESTIONNAIRES = ['admin', 'responsable_service'];

    public function index(): void
    {
        [$idPatient, $gestion] = $this->acces();
        $q = searchQuery();
        $statut = requestText($_GET, 'statut');
        if (!isset(DemandeRegroupement::STATUTS[$statut])) {
            $statut = '';
        }
        $this->vue('demande/index', $gestion ? 'Demandes de regroupement' : 'Mes demandes de regroupement', [
            'demandes' => DemandeRegroupement::findAll($q, $statut, $idPatient),
            'stats' => DemandeRegroupement::statistiques($idPatient),
            'q' => $q,
            'statut' => $statut,
            'gestion' => $gestion,
        ]);
    }

    public function form(bool $edition): void
    {
        [$idPatient, $gestion] = $this->acces();
        $demande = $edition ? $this->demandeModifiable($idPatient) : null;
        $data = $demande ?? ['idParcours' => '', 'idCoordinateur' => '', 'dateSouhaitee' => '', 'commentaire' => '', 'statut' => 'en_attente'];
        $parcours = ParcoursSoins::findAll($idPatient);
        $coordinateurs = $gestion ? DemandeRegroupement::coordinateurs() : [];
        $erreurs = [];

        if (isPost()) {
            foreach (['idParcours', 'dateSouhaitee', 'commentaire'] as $champ) {
                $data[$champ] = trim(requestText($_POST, $champ));
            }
            // Coordinateur et statut : réservés aux gestionnaires, même si le formulaire est falsifié
            if ($gestion) {
                $data['idCoordinateur'] = requestText($_POST, 'idCoordinateur');
                if ($edition) {
                    $data['statut'] = requestText($_POST, 'statut');
                }
            }
            $erreurs = $this->valider($data, $demande, $parcours, $coordinateurs, $gestion);
            if ($erreurs === []) {
                $demande ? DemandeRegroupement::modifier($demande, $data) : DemandeRegroupement::ajouter($data);
                flash($demande ? 'Demande modifiée.' : 'Demande de regroupement envoyée.');
                redirect('demandes-regroupement');
            }
        }
        $this->vue('demande/form', $edition ? 'Modifier la demande' : 'Nouvelle demande de regroupement', [
            'valeurs' => $data,
            'erreurs' => $erreurs,
            'edition' => $edition,
            'gestion' => $gestion,
            'parcours' => $parcours,
            'coordinateurs' => $coordinateurs,
        ]);
    }

    public function changerStatut(string $statut): void
    {
        $this->exigerGestion();
        $id = (int) requestText($_POST, 'id');
        if (DemandeRegroupement::findById($id) === null) {
            errorPage(404, 'Demande introuvable.');
        }
        DemandeRegroupement::changerStatut($id, $statut);
        flash($statut === 'acceptee' ? 'Demande acceptée.' : 'Demande refusée.');
        redirect('demandes-regroupement');
    }

    public function supprimer(): void
    {
        [$idPatient] = $this->acces();
        $demande = $this->demandeModifiable($idPatient, (int) requestText($_POST, 'id'));
        DemandeRegroupement::supprimer((int) $demande['idDemande']);
        flash('Demande supprimée.');
        redirect('demandes-regroupement');
    }

    /** Création d'un parcours de soins pour un patient */
    public function parcours(): void
    {
        $this->exigerGestion();
        $data = ['titre' => '', 'description' => '', 'idPatient' => '', 'idMedecin' => ''];
        $patients = ParcoursSoins::comptes('user');
        $medecins = ParcoursSoins::comptes('medecin');
        $erreurs = [];
        if (isPost()) {
            foreach (array_keys($data) as $champ) {
                $data[$champ] = trim(requestText($_POST, $champ));
            }
            $longueur = mb_strlen($data['titre']);
            if ($longueur < 3 || $longueur > 100) {
                $erreurs['titre'] = 'Le titre doit contenir de 3 à 100 caractères.';
            }
            if (mb_strlen($data['description']) > 1000) {
                $erreurs['description'] = 'La description ne doit pas dépasser 1000 caractères.';
            }
            if (!$this->contient($patients, 'id', $data['idPatient'])) {
                $erreurs['idPatient'] = 'Veuillez choisir un patient.';
            }
            if ($data['idMedecin'] !== '' && !$this->contient($medecins, 'id', $data['idMedecin'])) {
                $erreurs['idMedecin'] = 'Médecin invalide.';
            }
            if ($erreurs === []) {
                ParcoursSoins::ajouter($data);
                flash('Parcours de soins créé.');
                redirect('demande-regroupement-new');
            }
        }
        $this->vue('parcours/form', 'Nouveau parcours de soins', ['valeurs' => $data] + compact('erreurs', 'patients', 'medecins'));
    }

    /* ---------------- Droits d'accès ---------------- */

    /** @return array{0: ?int, 1: bool} [patient auquel limiter les données, gestionnaire ?] */
    private function acces(): array
    {
        $compte = AuthController::requireAuth();
        if (in_array($compte->getRole(), self::GESTIONNAIRES, true)) {
            return [null, true];
        }
        if ($compte->getRole() !== 'user') {
            errorPage(403, 'Cette page est réservée aux patients et aux coordinateurs.');
        }
        return [$compte->getId(), false];
    }

    private function exigerGestion(): void
    {
        if (!$this->acces()[1]) {
            errorPage(403, 'Accès réservé au responsable de service ou à l’administrateur.');
        }
    }

    private function demandeModifiable(?int $idPatient, ?int $id = null): array
    {
        $demande = DemandeRegroupement::findById($id ?? (int) requestText($_GET, 'id'));
        if ($demande === null || ($idPatient !== null && (int) $demande['idPatient'] !== $idPatient)) {
            errorPage(404, 'Demande introuvable.');
        }
        if ($idPatient !== null && $demande['statut'] !== 'en_attente') {
            errorPage(409, 'Cette demande a déjà été traitée : elle ne peut plus être modifiée.');
        }
        return $demande;
    }

    /* ---------------- Contrôle de saisie côté serveur ---------------- */

    private function valider(array $d, ?array $ancienne, array $parcours, array $coordinateurs, bool $gestion): array
    {
        $e = [];
        if (!$this->contient($parcours, 'idParcours', (string) $d['idParcours'])) {
            $e['idParcours'] = 'Veuillez choisir un parcours de soins.';
        }
        if ($gestion && $d['idCoordinateur'] !== '' && !$this->contient($coordinateurs, 'id', (string) $d['idCoordinateur'])) {
            $e['idCoordinateur'] = 'Coordinateur invalide.';
        }
        $aujourdhui = date('Y-m-d');
        $dateInchangee = $ancienne !== null && $ancienne['dateSouhaitee'] === $d['dateSouhaitee'];
        if (!valid_date($d['dateSouhaitee'])) {
            $e['dateSouhaitee'] = 'La date souhaitée est obligatoire et doit être valide.';
        } elseif (!$dateInchangee && $d['dateSouhaitee'] < $aujourdhui) {
            $e['dateSouhaitee'] = 'La date souhaitée ne peut pas être dans le passé.';
        } elseif ($d['dateSouhaitee'] > date('Y-m-d', strtotime('+1 year'))) {
            $e['dateSouhaitee'] = 'La date doit être dans moins d’un an.';
        }
        $longueur = mb_strlen($d['commentaire']);
        if ($longueur < 10 || $longueur > 500) {
            $e['commentaire'] = 'Le commentaire doit contenir de 10 à 500 caractères.';
        }
        if (!isset(DemandeRegroupement::STATUTS[$d['statut']])) {
            $e['statut'] = 'Statut invalide.';
        }
        return $e;
    }

    private function contient(array $lignes, string $cle, string $valeur): bool
    {
        return in_array($valeur, array_map('strval', array_column($lignes, $cle)), true);
    }

    private function vue(string $vue, string $titre, array $donnees): void
    {
        render($vue, $titre, $donnees + ['section' => 'regroupement', 'rsCurrent' => 'demandes-regroupement'], 'admin');
    }
}
