<?php
declare(strict_types=1);

/** Métier avancé : planification intelligente (responsable de service et administrateur). */
final class PlanificationController
{
    public function index(): void
    {
        $this->exigerGestion();
        render('planification/index', 'Planification intelligente', [
            'propositions' => Planification::propositions(),
            'charge' => Planification::tableauCharge(),
            'section' => 'regroupement',
            'rsCurrent' => 'planification',
        ], 'admin');
    }

    /** Valide la proposition affichée pour une demande */
    public function valider(): void
    {
        $this->exigerGestion();
        $ok = Planification::planifier(
            (int) requestText($_POST, 'id'),
            requestText($_POST, 'date'),
            (int) requestText($_POST, 'idCoordinateur')
        );
        flash($ok ? 'Demande planifiée et acceptée.' : 'La proposition a changé entre-temps. Vérifiez la nouvelle proposition.');
        redirect('planification');
    }

    /** Valide toutes les propositions */
    public function tout(): void
    {
        $this->exigerGestion();
        $n = Planification::planifierTout();
        flash($n === 0 ? 'Aucune demande à planifier.' : ($n . ($n > 1 ? ' demandes planifiées et acceptées.' : ' demande planifiée et acceptée.')));
        redirect('planification');
    }

    private function exigerGestion(): void
    {
        if (!in_array(AuthController::requireAuth()->getRole(), RegroupementController::GESTIONNAIRES, true)) {
            errorPage(403, 'Accès réservé au responsable de service ou à l’administrateur.');
        }
    }
}
