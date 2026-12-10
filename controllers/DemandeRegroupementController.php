<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/DemandeRegroupement.php';
require_once __DIR__ . '/../models/Utilisateur.php';

class DemandeRegroupementController extends Controller
{
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $statut = $_GET['statut'] ?? '';
        $this->render('demande/index', [
            'demandes' => DemandeRegroupement::findAll($q, $statut),
            'stats'    => DemandeRegroupement::statistiques(),
            'q'        => $q,
            'statut'   => $statut,
        ], 'demande');
    }

    public function create(): void
    {
        $data = ['idParcours' => '', 'idCoordinateur' => '', 'dateSouhaitee' => '', 'commentaire' => '', 'statut' => 'en_attente'];
        $erreurs = [];

        if ($this->isPost()) {
            $data = $this->lireFormulaire();
            $erreurs = $this->valider($data, true);
            if (!$erreurs) {
                (new DemandeRegroupement($data))->ajouter();
                $this->flash('succes', 'Demande de regroupement envoyée.');
                $this->redirect('demande');
            }
        }
        $this->afficherFormulaire($data, $erreurs, 'create');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $data = DemandeRegroupement::findById($id);
        if (!$data) {
            $this->flash('erreur', 'Demande introuvable.');
            $this->redirect('demande');
        }
        $erreurs = [];

        if ($this->isPost()) {
            $data = array_merge($data, $this->lireFormulaire());
            $erreurs = $this->valider($data, false);
            if (!$erreurs) {
                $d = new DemandeRegroupement($data);
                $d->setIdDemande($id);
                $d->modifier();
                $this->flash('succes', 'Demande modifiée avec succès.');
                $this->redirect('demande');
            }
        }
        $this->afficherFormulaire($data, $erreurs, 'edit');
    }

    public function accepter(): void
    {
        $this->changerStatut('accepter', 'Demande acceptée.');
    }

    public function refuser(): void
    {
        $this->changerStatut('refuser', 'Demande refusée.');
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($this->isPost() && DemandeRegroupement::findById($id)) {
            DemandeRegroupement::supprimer($id);
            $this->flash('succes', 'Demande supprimée.');
        }
        $this->redirect('demande');
    }

    /* ---------------------------------------------------------------- */

    private function changerStatut(string $methode, string $message): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($this->isPost() && DemandeRegroupement::findById($id)) {
            DemandeRegroupement::$methode($id);
            $this->flash('succes', $message);
        }
        $this->redirect('demande');
    }

    private function afficherFormulaire(array $data, array $erreurs, string $mode): void
    {
        $this->render('demande/form', [
            'data'          => $data,
            'erreurs'       => $erreurs,
            'mode'          => $mode,
            'parcours'      => DemandeRegroupement::listeParcours(),
            'coordinateurs' => Utilisateur::findCoordinateurs(),
        ], 'demande');
    }

    private function lireFormulaire(): array
    {
        return [
            'idParcours'     => $this->champ('idParcours'),
            'idCoordinateur' => $this->champ('idCoordinateur'),
            'dateSouhaitee'  => $this->champ('dateSouhaitee'),
            'commentaire'    => $this->champ('commentaire'),
            'statut'         => $this->champ('statut') ?: 'en_attente',
        ];
    }

    /* ================= Contrôle de saisie côté serveur ================= */
    private function valider(array $d, bool $nouveau): array
    {
        $e = [];

        if (!ctype_digit($d['idParcours']) || !DemandeRegroupement::parcoursExiste((int) $d['idParcours'])) {
            $e['idParcours'] = 'Veuillez choisir un parcours de soins.';
        }

        if ($d['idCoordinateur'] !== '' && !ctype_digit($d['idCoordinateur'])) {
            $e['idCoordinateur'] = 'Coordinateur invalide.';
        }

        $date = DateTime::createFromFormat('Y-m-d', $d['dateSouhaitee']);
        $aujourdhui = new DateTime('today');
        if ($d['dateSouhaitee'] === '') {
            $e['dateSouhaitee'] = 'La date souhaitée est obligatoire.';
        } elseif (!$date || $date->format('Y-m-d') !== $d['dateSouhaitee']) {
            $e['dateSouhaitee'] = 'Date invalide.';
        } elseif ($nouveau && $date < $aujourdhui) {
            $e['dateSouhaitee'] = 'La date souhaitée ne peut pas être dans le passé.';
        } elseif ($date > (clone $aujourdhui)->modify('+1 year')) {
            $e['dateSouhaitee'] = 'La date doit être dans moins d\'un an.';
        }

        $len = mb_strlen($d['commentaire']);
        if ($len === 0)        $e['commentaire'] = 'Le commentaire est obligatoire.';
        elseif ($len < 10)     $e['commentaire'] = 'Le commentaire doit contenir au moins 10 caractères.';
        elseif ($len > 500)    $e['commentaire'] = 'Le commentaire ne doit pas dépasser 500 caractères.';

        if (!array_key_exists($d['statut'], DemandeRegroupement::STATUTS)) $e['statut'] = 'Statut invalide.';

        return $e;
    }
}
