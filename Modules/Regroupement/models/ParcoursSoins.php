<?php
declare(strict_types=1);

/** Parcours de soins d'un patient : l'objet d'une demande de regroupement. */
final class ParcoursSoins
{
    private static function db(): PDO
    {
        return Database::getConnection();
    }

    /** $idPatient : limite la liste aux parcours de ce patient (null = tous) */
    public static function findAll(?int $idPatient): array
    {
        $stmt = self::db()->prepare(
            'SELECT p.idParcours, p.titre, ' . sprintf(DemandeRegroupement::NOM_SQL, 'u') . ' AS patientNom
               FROM parcours_soins p JOIN users u ON u.id = p.idPatient'
            . ($idPatient !== null ? ' WHERE p.idPatient = ?' : '') . ' ORDER BY p.titre, patientNom'
        );
        $stmt->execute($idPatient !== null ? [$idPatient] : []);
        return $stmt->fetchAll();
    }

    /** Comptes actifs d'un rôle : 'user' (patients) ou 'medecin' */
    public static function comptes(string $role): array
    {
        $stmt = self::db()->prepare(
            'SELECT u.id, ' . sprintf(DemandeRegroupement::NOM_SQL, 'u') . ' AS nom
               FROM users u WHERE u.role = ? AND u.is_blocked = 0 ORDER BY nom, u.id'
        );
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }

    public static function ajouter(array $d): void
    {
        self::db()->prepare(
            'INSERT INTO parcours_soins (titre, dateCreation, description, idPatient, idMedecin) VALUES (?, CURDATE(), ?, ?, ?)'
        )->execute([$d['titre'], $d['description'] !== '' ? $d['description'] : null, (int) $d['idPatient'], (int) $d['idMedecin'] ?: null]);
    }
}
