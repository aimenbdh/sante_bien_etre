<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Utilisateur.php';

class UtilisateurController extends Controller
{
    /** Liste + recherche */
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $this->render('utilisateur/index', [
            'utilisateurs' => Utilisateur::findAll($q),
            'q'            => $q,
        ], 'utilisateur');
    }

    /** Formulaire d'ajout + enregistrement */
    public function create(): void
    {
        $data = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'role' => 'patient', 'actif' => 1];
        $erreurs = [];

        if ($this->isPost()) {
            $data = $this->lireFormulaire();
            $erreurs = $this->valider($data, true);
            if (!$erreurs) {
                $u = new Utilisateur($data);
                $u->setMotDePasse($_POST['motDePasse']);
                $u->ajouter();
                $this->flash('succes', 'Utilisateur ajouté avec succès.');
                $this->redirect('utilisateur');
            }
        }
        $this->render('utilisateur/form', ['data' => $data, 'erreurs' => $erreurs, 'mode' => 'create'], 'utilisateur');
    }

    /** Formulaire de modification + mise à jour */
    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $data = Utilisateur::findById($id);
        if (!$data) {
            $this->flash('erreur', 'Utilisateur introuvable.');
            $this->redirect('utilisateur');
        }
        $erreurs = [];

        if ($this->isPost()) {
            $data = array_merge($data, $this->lireFormulaire());
            $erreurs = $this->valider($data, false, $id);
            if (!$erreurs) {
                $u = new Utilisateur($data);
                $u->setIdUtilisateur($id);
                $u->modifierProfil();
                $this->flash('succes', 'Profil modifié avec succès.');
                $this->redirect('utilisateur');
            }
        }
        $this->render('utilisateur/form', ['data' => $data, 'erreurs' => $erreurs, 'mode' => 'edit'], 'utilisateur');
    }

    /** changerMotDePasse() */
    public function password(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if (!$this->isPost() || !Utilisateur::findById($id)) {
            $this->redirect('utilisateur');
        }
        $mdp = (string) ($_POST['motDePasse'] ?? '');
        $conf = (string) ($_POST['confirmation'] ?? '');
        $erreur = self::validerMotDePasse($mdp, $conf);
        if ($erreur) {
            $this->flash('erreur', $erreur);
        } else {
            Utilisateur::changerMotDePasse($id, $mdp);
            $this->flash('succes', 'Mot de passe modifié.');
        }
        $this->redirect('utilisateur', 'edit', ['id' => $id]);
    }

    /** activerCompte() / désactiver */
    public function toggle(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $u = Utilisateur::findById($id);
        if ($this->isPost() && $u) {
            Utilisateur::activerCompte($id, !$u['actif']);
            $this->flash('succes', $u['actif'] ? 'Compte désactivé.' : 'Compte activé.');
        }
        $this->redirect('utilisateur');
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($this->isPost() && Utilisateur::findById($id)) {
            Utilisateur::supprimer($id);
            $this->flash('succes', 'Utilisateur supprimé.');
        }
        $this->redirect('utilisateur');
    }

    /* ================= Contrôle de saisie côté serveur ================= */

    private function lireFormulaire(): array
    {
        return [
            'nom'       => $this->champ('nom'),
            'prenom'    => $this->champ('prenom'),
            'email'     => strtolower($this->champ('email')),
            'telephone' => preg_replace('/\s+/', '', $this->champ('telephone')),
            'role'      => $this->champ('role'),
            'actif'     => isset($_POST['actif']) ? 1 : 0,
        ];
    }

    private function valider(array $d, bool $nouveau, ?int $id = null): array
    {
        $e = [];
        $regexNom = "/^[A-Za-zÀ-ÖØ-öø-ÿ' -]{2,50}$/u";

        if ($d['nom'] === '')                   $e['nom'] = 'Le nom est obligatoire.';
        elseif (!preg_match($regexNom, $d['nom'])) $e['nom'] = 'Le nom doit contenir 2 à 50 lettres.';

        if ($d['prenom'] === '')                   $e['prenom'] = 'Le prénom est obligatoire.';
        elseif (!preg_match($regexNom, $d['prenom'])) $e['prenom'] = 'Le prénom doit contenir 2 à 50 lettres.';

        if ($d['email'] === '')                                    $e['email'] = "L'email est obligatoire.";
        elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL))   $e['email'] = "Format d'email invalide.";
        elseif (Utilisateur::emailExiste($d['email'], $id))        $e['email'] = 'Cet email est déjà utilisé.';

        if ($d['telephone'] !== '' && !preg_match('/^(\+216)?[2-9]\d{7}$/', $d['telephone'])) {
            $e['telephone'] = 'Téléphone invalide (8 chiffres, ex : 22345678).';
        }

        if (!array_key_exists($d['role'], Utilisateur::ROLES)) $e['role'] = 'Veuillez choisir un rôle.';

        if ($nouveau) {
            $err = self::validerMotDePasse((string) ($_POST['motDePasse'] ?? ''), (string) ($_POST['confirmation'] ?? ''));
            if ($err) $e['motDePasse'] = $err;
        }
        return $e;
    }

    private static function validerMotDePasse(string $mdp, string $conf): ?string
    {
        if (strlen($mdp) < 8)                 return 'Le mot de passe doit contenir au moins 8 caractères.';
        if (!preg_match('/[A-Z]/', $mdp))     return 'Le mot de passe doit contenir une majuscule.';
        if (!preg_match('/[a-z]/', $mdp))     return 'Le mot de passe doit contenir une minuscule.';
        if (!preg_match('/\d/', $mdp))        return 'Le mot de passe doit contenir un chiffre.';
        if ($mdp !== $conf)                   return 'Les mots de passe ne correspondent pas.';
        return null;
    }
}
