<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Planification.php';

/** Métier avancé : planification intelligente des demandes */
class PlanificationController extends Controller
{
    public function index(): void
    {
        $installee = Planification::estInstallee();
        $this->render('planification/index', [
            'installee'    => $installee,
            'propositions' => $installee ? Planification::propositions() : [],
            'charge'       => $installee ? Planification::tableauCharge() : [],
        ], 'planification');
    }

    /** Valide une proposition */
    public function planifier(): void
    {
        if ($this->isPost() && Planification::estInstallee()) {
            $ok = Planification::planifier(
                (int) ($_GET['id'] ?? 0),
                $this->champ('date'),
                (int) $this->champ('idCoordinateur')
            );
            $ok ? $this->flash('succes', 'Demande planifiée et acceptée.')
                : $this->flash('erreur', 'La proposition a changé entre-temps. Vérifiez la nouvelle proposition.');
        }
        $this->redirect('planification');
    }

    /** Valide toutes les propositions */
    public function tout(): void
    {
        if ($this->isPost() && Planification::estInstallee()) {
            $n = Planification::planifierTout();
            $n > 0 ? $this->flash('succes', $n . ($n > 1 ? ' demandes planifiées et acceptées.' : ' demande planifiée et acceptée.'))
                   : $this->flash('erreur', 'Aucune demande à planifier.');
        }
        $this->redirect('planification');
    }
}
