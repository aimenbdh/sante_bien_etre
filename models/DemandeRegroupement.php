<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Modèle DemandeRegroupement (diagramme de classes)
 *  - ParcoursSoins 1 --- 0..N DemandeRegroupement
 *  - Utilisateur (coordinateur chargé) 0..1 --- 0..N DemandeRegroupement
 */
class DemandeRegroupement
{
    public const STATUTS = [
        'en_attente' => 'En attente',
        'acceptee'   => 'Acceptée',
        'refusee'    => 'Refusée',
    ];

    private $idDemande;
    private $dateDemande;
    private $dateSouhaitee;
    private $commentaire;
    private $statut = 'en_attente';
    private $idParcours;
    private $idCoordinateur;

    public function __construct(array $data = [])
    {
        foreach ($data as $cle => $valeur) {
            if (property_exists($this, $cle)) {
                $this->$cle = $valeur;
            }
        }
    }

    public function getIdDemande()     { return $this->idDemande; }
    public function getDateDemande()   { return $this->dateDemande; }
    public function getDateSouhaitee() { return $this->dateSouhaitee; }
    public function getCommentaire()   { return $this->commentaire; }
    public function getStatut()        { return $this->statut; }
    public function setIdDemande($id)  { $this->idDemande = (int) $id; }

    private static function db(): PDO { return Database::getConnection(); }

    private const SELECT = 'SELECT d.*, p.titre AS parcoursTitre,
              CONCAT(pat.prenom, " ", pat.nom) AS patientNom,
              CONCAT(c.prenom, " ", c.nom)     AS coordinateurNom
         FROM demande_regroupement d
         JOIN parcours_soins p   ON p.idParcours = d.idParcours
         JOIN utilisateur pat    ON pat.idUtilisateur = p.idPatient
         LEFT JOIN utilisateur c ON c.idUtilisateur = d.idCoordinateur';

    public static function findAll(string $recherche = '', string $statut = ''): array
    {
        $where = [];
        $params = [];
        if ($recherche !== '') {
            $where[] = '(d.commentaire LIKE :q OR p.titre LIKE :q OR pat.nom LIKE :q OR pat.prenom LIKE :q)';
            $params['q'] = '%' . $recherche . '%';
        }
        if (isset(self::STATUTS[$statut])) {
            $where[] = 'd.statut = :s';
            $params['s'] = $statut;
        }
        $sql = self::SELECT . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY d.dateDemande DESC';
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = self::db()->prepare(self::SELECT . ' WHERE d.idDemande = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Liste des parcours de soins pour la liste déroulante */
    public static function listeParcours(): array
    {
        return self::db()->query(
            'SELECT p.idParcours, p.titre, CONCAT(u.prenom, " ", u.nom) AS patientNom
               FROM parcours_soins p JOIN utilisateur u ON u.idUtilisateur = p.idPatient
              ORDER BY p.titre'
        )->fetchAll();
    }

    public static function parcoursExiste(int $id): bool
    {
        $stmt = self::db()->prepare('SELECT COUNT(*) FROM parcours_soins WHERE idParcours = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function statistiques(): array
    {
        $stats = ['total' => 0, 'en_attente' => 0, 'acceptee' => 0, 'refusee' => 0];
        foreach (self::db()->query('SELECT statut, COUNT(*) n FROM demande_regroupement GROUP BY statut') as $l) {
            $stats[$l['statut']] = (int) $l['n'];
            $stats['total'] += (int) $l['n'];
        }
        return $stats;
    }

    /** + ajouter() */
    public function ajouter(): int
    {
        $stmt = self::db()->prepare(
            "INSERT INTO demande_regroupement (dateDemande, dateSouhaitee, commentaire, statut, idParcours, idCoordinateur)
             VALUES (NOW(), :date, :commentaire, 'en_attente', :parcours, :coord)"
        );
        $stmt->execute([
            'date'        => $this->dateSouhaitee,
            'commentaire' => $this->commentaire,
            'parcours'    => $this->idParcours,
            'coord'       => $this->idCoordinateur ?: null,
        ]);
        return (int) self::db()->lastInsertId();
    }

    /** + modifier() */
    public function modifier(): bool
    {
        $stmt = self::db()->prepare(
            'UPDATE demande_regroupement SET dateSouhaitee = :date, commentaire = :commentaire,
             statut = :statut, idParcours = :parcours, idCoordinateur = :coord WHERE idDemande = :id'
        );
        return $stmt->execute([
            'date'        => $this->dateSouhaitee,
            'commentaire' => $this->commentaire,
            'statut'      => $this->statut,
            'parcours'    => $this->idParcours,
            'coord'       => $this->idCoordinateur ?: null,
            'id'          => $this->idDemande,
        ]);
    }

    /** + supprimer() */
    public static function supprimer(int $id): bool
    {
        $stmt = self::db()->prepare('DELETE FROM demande_regroupement WHERE idDemande = ?');
        return $stmt->execute([$id]);
    }

    /** + accepter() */
    public static function accepter(int $id): bool
    {
        return self::changerStatut($id, 'acceptee');
    }

    /** + refuser() */
    public static function refuser(int $id): bool
    {
        return self::changerStatut($id, 'refusee');
    }

    private static function changerStatut(int $id, string $statut): bool
    {
        $stmt = self::db()->prepare('UPDATE demande_regroupement SET statut = ? WHERE idDemande = ?');
        return $stmt->execute([$statut, $id]);
    }
}
