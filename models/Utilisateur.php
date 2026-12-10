<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Modèle Utilisateur (diagramme de classes)
 */
class Utilisateur
{
    public const ROLES = [
        'patient'      => 'Patient',
        'medecin'      => 'Médecin',
        'coordinateur' => 'Coordinateur',
        'admin'        => 'Administrateur',
    ];

    private $idUtilisateur;
    private $nom;
    private $prenom;
    private $email;
    private $motDePasseHash;
    private $telephone;
    private $role = 'patient';
    private $actif = 1;
    private $emailVerifie = 0;

    public function __construct(array $data = [])
    {
        foreach ($data as $cle => $valeur) {
            if (property_exists($this, $cle)) {
                $this->$cle = $valeur;
            }
        }
    }

    /* ---------- Getters / Setters ---------- */
    public function getIdUtilisateur() { return $this->idUtilisateur; }
    public function getNom()           { return $this->nom; }
    public function getPrenom()        { return $this->prenom; }
    public function getEmail()         { return $this->email; }
    public function getTelephone()     { return $this->telephone; }
    public function getRole()          { return $this->role; }
    public function isActif()          { return (bool) $this->actif; }
    public function isEmailVerifie()   { return (bool) $this->emailVerifie; }

    public function setIdUtilisateur($id) { $this->idUtilisateur = (int) $id; }
    public function setMotDePasse(string $motDePasseClair): void
    {
        $this->motDePasseHash = password_hash($motDePasseClair, PASSWORD_DEFAULT);
    }

    /* ---------- Accès base de données ---------- */
    private static function db(): PDO { return Database::getConnection(); }

    public static function findAll(string $recherche = ''): array
    {
        $sql = 'SELECT * FROM utilisateur';
        $params = [];
        if ($recherche !== '') {
            $sql .= ' WHERE nom LIKE :q OR prenom LIKE :q OR email LIKE :q OR role LIKE :q';
            $params['q'] = '%' . $recherche . '%';
        }
        $sql .= ' ORDER BY idUtilisateur DESC';
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM utilisateur WHERE idUtilisateur = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function findCoordinateurs(): array
    {
        return self::db()
            ->query("SELECT idUtilisateur, nom, prenom FROM utilisateur WHERE role = 'coordinateur' AND actif = 1 ORDER BY nom")
            ->fetchAll();
    }

    public static function emailExiste(string $email, ?int $exclureId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM utilisateur WHERE email = ?';
        $params = [$email];
        if ($exclureId) {
            $sql .= ' AND idUtilisateur <> ?';
            $params[] = $exclureId;
        }
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function compter(): array
    {
        return self::db()->query(
            'SELECT COUNT(*) AS total, SUM(actif = 1) AS actifs, SUM(actif = 0) AS inactifs FROM utilisateur'
        )->fetch();
    }

    /** + ajouter() */
    public function ajouter(): int
    {
        $stmt = self::db()->prepare(
            'INSERT INTO utilisateur (nom, prenom, email, motDePasseHash, telephone, role, actif, emailVerifie)
             VALUES (:nom, :prenom, :email, :hash, :tel, :role, :actif, :verifie)'
        );
        $stmt->execute([
            'nom'     => $this->nom,
            'prenom'  => $this->prenom,
            'email'   => $this->email,
            'hash'    => $this->motDePasseHash,
            'tel'     => $this->telephone ?: null,
            'role'    => $this->role,
            'actif'   => (int) $this->actif,
            'verifie' => (int) $this->emailVerifie,
        ]);
        return (int) self::db()->lastInsertId();
    }

    /** + modifierProfil() */
    public function modifierProfil(): bool
    {
        $stmt = self::db()->prepare(
            'UPDATE utilisateur SET nom = :nom, prenom = :prenom, email = :email,
             telephone = :tel, role = :role, actif = :actif WHERE idUtilisateur = :id'
        );
        return $stmt->execute([
            'nom'    => $this->nom,
            'prenom' => $this->prenom,
            'email'  => $this->email,
            'tel'    => $this->telephone ?: null,
            'role'   => $this->role,
            'actif'  => (int) $this->actif,
            'id'     => $this->idUtilisateur,
        ]);
    }

    /** + changerMotDePasse() */
    public static function changerMotDePasse(int $id, string $nouveau): bool
    {
        $stmt = self::db()->prepare('UPDATE utilisateur SET motDePasseHash = ? WHERE idUtilisateur = ?');
        return $stmt->execute([password_hash($nouveau, PASSWORD_DEFAULT), $id]);
    }

    /** + activerCompte()  (active ou désactive le compte) */
    public static function activerCompte(int $id, bool $actif = true): bool
    {
        $stmt = self::db()->prepare('UPDATE utilisateur SET actif = ?, emailVerifie = IF(? = 1, 1, emailVerifie) WHERE idUtilisateur = ?');
        return $stmt->execute([(int) $actif, (int) $actif, $id]);
    }

    public static function supprimer(int $id): bool
    {
        $stmt = self::db()->prepare('DELETE FROM utilisateur WHERE idUtilisateur = ?');
        return $stmt->execute([$id]);
    }
}
