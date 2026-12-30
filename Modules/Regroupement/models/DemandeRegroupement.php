<?php
declare(strict_types=1);

/**
 * Demande de regroupement de rendez-vous.
 *  - ParcoursSoins 1 --- 0..N DemandeRegroupement
 *  - users (coordinateur = responsable de service) 0..1 --- 0..N DemandeRegroupement
 */
final class DemandeRegroupement
{
    public const STATUTS = [
        'en_attente' => 'En attente',
        'acceptee'   => 'Acceptée',
        'refusee'    => 'Refusée',
    ];

    /** Nom complet, ou nom d'utilisateur si le nom est vide */
    public const NOM_SQL = "COALESCE(NULLIF(TRIM(CONCAT_WS(' ', %1\$s.first_name, %1\$s.last_name)), ''), %1\$s.username)";

    private static function db(): PDO
    {
        return Database::getConnection();
    }

    private static function select(): string
    {
        return 'SELECT d.*, p.titre AS parcoursTitre, p.idPatient,
                       ' . sprintf(self::NOM_SQL, 'pat') . ' AS patientNom,
                       ' . sprintf(self::NOM_SQL, 'c') . ' AS coordinateurNom
                  FROM demande_regroupement d
                  JOIN parcours_soins p ON p.idParcours = d.idParcours
                  JOIN users pat        ON pat.id = p.idPatient
                  LEFT JOIN users c     ON c.id = d.idCoordinateur';
    }

    /** $idPatient : limite la liste aux demandes de ce patient (null = toutes) */
    public static function findAll(string $recherche, string $statut, ?int $idPatient): array
    {
        $where = [];
        $params = [];
        if ($recherche !== '') {
            $where[] = "CONCAT_WS(' ', d.commentaire, p.titre, pat.first_name, pat.last_name, pat.username) LIKE :q";
            $params['q'] = '%' . addcslashes($recherche, '%_\\') . '%';
        }
        if (isset(self::STATUTS[$statut])) {
            $where[] = 'd.statut = :statut';
            $params['statut'] = $statut;
        }
        if ($idPatient !== null) {
            $where[] = 'p.idPatient = :patient';
            $params['patient'] = $idPatient;
        }
        $stmt = self::db()->prepare(
            self::select() . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY d.dateDemande DESC, d.idDemande DESC'
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = self::db()->prepare(self::select() . ' WHERE d.idDemande = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function statistiques(?int $idPatient): array
    {
        $stats = ['total' => 0, 'en_attente' => 0, 'acceptee' => 0, 'refusee' => 0];
        $stmt = self::db()->prepare(
            'SELECT d.statut, COUNT(*) AS n
               FROM demande_regroupement d JOIN parcours_soins p ON p.idParcours = d.idParcours'
            . ($idPatient !== null ? ' WHERE p.idPatient = ?' : '') . ' GROUP BY d.statut'
        );
        $stmt->execute($idPatient !== null ? [$idPatient] : []);
        foreach ($stmt as $ligne) {
            $stats[$ligne['statut']] = (int) $ligne['n'];
            $stats['total'] += (int) $ligne['n'];
        }
        return $stats;
    }

    /** Responsables de service actifs : ils jouent le rôle de coordinateur */
    public static function coordinateurs(): array
    {
        return self::db()->query(
            'SELECT u.id, ' . sprintf(self::NOM_SQL, 'u') . " AS nom
               FROM users u WHERE u.role = 'responsable_service' AND u.is_blocked = 0 ORDER BY nom, u.id"
        )->fetchAll();
    }

    public static function ajouter(array $d): void
    {
        self::db()->prepare(
            "INSERT INTO demande_regroupement (dateSouhaitee, commentaire, statut, idParcours, idCoordinateur)
             VALUES (?, ?, 'en_attente', ?, ?)"
        )->execute([$d['dateSouhaitee'], $d['commentaire'], (int) $d['idParcours'], (int) $d['idCoordinateur'] ?: null]);
    }

    /** La date planifiée n'est conservée que si la demande reste acceptée à la même date souhaitée */
    public static function modifier(array $ancienne, array $d): void
    {
        $garder = $d['statut'] === 'acceptee' && $ancienne['statut'] === 'acceptee'
            && $d['dateSouhaitee'] === $ancienne['dateSouhaitee'];
        self::db()->prepare(
            'UPDATE demande_regroupement
                SET dateSouhaitee = ?, datePlanifiee = ?, commentaire = ?, statut = ?, idParcours = ?, idCoordinateur = ?
              WHERE idDemande = ?'
        )->execute([
            $d['dateSouhaitee'], $garder ? $ancienne['datePlanifiee'] : null, $d['commentaire'], $d['statut'],
            (int) $d['idParcours'], (int) $d['idCoordinateur'] ?: null, (int) $ancienne['idDemande'],
        ]);
    }

    public static function changerStatut(int $id, string $statut): void
    {
        self::db()->prepare('UPDATE demande_regroupement SET statut = ?, datePlanifiee = NULL WHERE idDemande = ? AND statut <> ?')
            ->execute([$statut, $id, $statut]);
    }

    public static function supprimer(int $id): void
    {
        self::db()->prepare('DELETE FROM demande_regroupement WHERE idDemande = ?')->execute([$id]);
    }
}
