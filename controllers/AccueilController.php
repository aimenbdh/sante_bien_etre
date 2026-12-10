<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Utilisateur.php';
require_once __DIR__ . '/../models/DemandeRegroupement.php';

class AccueilController extends Controller
{
    public function index(): void
    {
        $this->render('accueil', [
            'statsUsers'    => Utilisateur::compter(),
            'statsDemandes' => DemandeRegroupement::statistiques(),
        ], 'accueil');
    }
}
