<?php
/**
 * Front controller (routeur MVC)
 * URL : index.php?c=<contrôleur>&a=<action>&id=<id>
 */
session_start();

$routes = [
    'accueil'     => 'AccueilController',
    'utilisateur' => 'UtilisateurController',
    'demande'     => 'DemandeRegroupementController',
    'planification' => 'PlanificationController',
];

$c = $_GET['c'] ?? 'accueil';
$a = $_GET['a'] ?? 'index';

if (!isset($routes[$c])) {
    $c = 'accueil';
}
$classe = $routes[$c];
require_once __DIR__ . '/controllers/' . $classe . '.php';

$controleur = new $classe();
if (!preg_match('/^[a-zA-Z]+$/', $a) || !method_exists($controleur, $a)) {
    $a = 'index';
}
$controleur->$a();
