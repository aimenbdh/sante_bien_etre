<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Métier avancé : planification intelligente des demandes de regroupement
 *
 *  1. Score de priorité (0 à 100) = échéance (40) + attente (30) + besoins particuliers (30)
 *  2. Proposition : premier jour ouvré possible à partir de la date souhaitée,
 *     avec le coordinateur le moins chargé (capacité limitée par jour)
 *  3. Validation d'une proposition, ou de toutes en une seule fois
 */
class Planification
{
    /** Nombre maximal de demandes acceptées par coordinateur et par jour */
    public const CAPACITE_JOUR = 3;
    /** Nombre maximal de jours ouvrés explorés pour trouver une place */
    private const HORIZON = 60;

    public const NIVEAUX = ['haute' => 'Haute', 'moyenne' => 'Moyenne', 'normale' => 'Normale'];

    /** Besoins repérés dans le commentaire (10 points chacun, 30 au maximum) */
    private const BESOINS = [
        'Mobilité réduite'  => '/mobilité réduite|fauteuil|béquille|handicap/iu',
        'Transport adapté'  => '/transport|ambulance/iu',
        'Urgence signalée'  => '/(?<!pas )(?<!non )\burgen(t|te|ce)\b/iu',
        'Douleur signalée'  => '/douleur|douloureu/iu',
        'Patient fragile'   => '/\bâgée?\b|enceinte|grossesse/iu',
    ];

    private static function db(): PDO { return Database::getConnection(); }

    /** La colonne datePlanifiee existe-t-elle ? (sinon : importer la migration) */
    public static function estInstallee(): bool
    {
        return (bool) self::db()->query("SHOW COLUMNS FROM demande_regroupement LIKE 'datePlanifiee'")->fetch();
    }

    /* ================= 1. Score de priorité ================= */

    /** @return array{score:int, niveau:string, raisons:array<string,int>} */
    public static function calculerPriorite(array $demande, DateTimeImmutable $aujourdhui): array
    {
        $raisons = [];

        // Échéance : plus la date souhaitée est proche, plus le score est élevé
        $souhaitee = new DateTimeImmutable($demande['dateSouhaitee']);
        $jours = (int) $aujourdhui->diff($souhaitee)->format('%r%a');
        if ($jours < 0)       $raisons['Date souhaitée dépassée'] = 40;
        elseif ($jours <= 3)  $raisons['Échéance dans 3 jours ou moins'] = 35;
        elseif ($jours <= 7)  $raisons['Échéance dans la semaine'] = 25;
        elseif ($jours <= 14) $raisons['Échéance dans 2 semaines'] = 15;
        elseif ($jours <= 30) $raisons['Échéance dans le mois'] = 5;

        // Attente : 2 points par jour depuis l'envoi
        $envoyee = (new DateTimeImmutable($demande['dateDemande']))->setTime(0, 0);
        $attente = max(0, (int) $envoyee->diff($aujourdhui)->format('%r%a'));
        if ($attente > 0) {
            $raisons['En attente depuis ' . $attente . ' jour' . ($attente > 1 ? 's' : '')] = min(30, $attente * 2);
        }

        // Besoins particuliers écrits dans le commentaire
        $reste = 30;
        foreach (self::BESOINS as $libelle => $motif) {
            if ($reste > 0 && preg_match($motif, $demande['commentaire'])) {
                $raisons[$libelle] = 10;
                $reste -= 10;
            }
        }

        $score = array_sum($raisons);
        $niveau = $score >= 60 ? 'haute' : ($score >= 35 ? 'moyenne' : 'normale');
        return ['score' => $score, 'niveau' => $niveau, 'raisons' => $raisons];
    }

    /* ================= 2. Propositions ================= */

    /** Demandes en attente, de la plus prioritaire à la moins prioritaire, avec date et coordinateur proposés */
    public static function propositions(): array
    {
        $aujourdhui = new DateTimeImmutable('today');
        $demandes = self::db()->query(
            "SELECT d.*, p.titre AS parcoursTitre, CONCAT(u.prenom, ' ', u.nom) AS patientNom
               FROM demande_regroupement d
               JOIN parcours_soins p ON p.idParcours = d.idParcours
               JOIN utilisateur u    ON u.idUtilisateur = p.idPatient
              WHERE d.statut = 'en_attente'"
        )->fetchAll();

        foreach ($demandes as &$d) {
            $d += self::calculerPriorite($d, $aujourdhui);
        }
        unset($d);
        usort($demandes, fn($a, $b) =>
            [$b['score'], $a['dateSouhaitee'], $a['idDemande']] <=> [$a['score'], $b['dateSouhaitee'], $b['idDemande']]);

        $coordinateurs = array_column(self::coordinateurs(), null, 'idUtilisateur');
        $charge = self::charge();
        foreach ($demandes as &$d) {
            $d['proposition'] = self::chercherPlace($d, $coordinateurs, $charge, $aujourdhui);
            if ($d['proposition']) {
                // La place est réservée : la demande suivante en tient compte
                $id = $d['proposition']['idCoordinateur'];
                $jour = $d['proposition']['date'];
                $charge[$id][$jour] = ($charge[$id][$jour] ?? 0) + 1;
            }
        }
        unset($d);
        return $demandes;
    }

    private static function chercherPlace(array $demande, array $coordinateurs, array $charge, DateTimeImmutable $aujourdhui): ?array
    {
        // Un coordinateur déjà choisi (et toujours actif) est conservé
        $choisi = (int) $demande['idCoordinateur'];
        if (isset($coordinateurs[$choisi])) {
            $coordinateurs = [$choisi => $coordinateurs[$choisi]];
        }

        $demain = $aujourdhui->modify('+1 day');
        $jour = max($demain, new DateTimeImmutable($demande['dateSouhaitee']));
        $jour = self::jourOuvre($jour);

        for ($i = 0; $i < self::HORIZON; $i++) {
            $date = $jour->format('Y-m-d');
            $meilleur = null;
            foreach ($coordinateurs as $id => $c) {
                $duJour = $charge[$id][$date] ?? 0;
                if ($duJour >= self::CAPACITE_JOUR) continue;
                // Le moins chargé ce jour-là, puis le moins chargé au total
                $cle = [$duJour, array_sum($charge[$id] ?? []), $id];
                if ($meilleur === null || $cle < $meilleur) $meilleur = $cle;
            }
            if ($meilleur) {
                $c = $coordinateurs[$meilleur[2]];
                return [
                    'date'            => $date,
                    'idCoordinateur'  => (int) $c['idUtilisateur'],
                    'coordinateurNom' => $c['prenom'] . ' ' . $c['nom'],
                    'decalee'         => $date !== $demande['dateSouhaitee'],
                ];
            }
            $jour = self::jourOuvre($jour->modify('+1 day'));
        }
        return null;
    }

    /** Renvoie le jour lui-même, ou le lundi suivant si c'est un week-end */
    private static function jourOuvre(DateTimeImmutable $jour): DateTimeImmutable
    {
        while ((int) $jour->format('N') > 5) {
            $jour = $jour->modify('+1 day');
        }
        return $jour;
    }

    /* ================= Charge des coordinateurs ================= */

    private static function coordinateurs(): array
    {
        return self::db()->query(
            "SELECT idUtilisateur, nom, prenom FROM utilisateur WHERE role = 'coordinateur' AND actif = 1 ORDER BY nom, prenom"
        )->fetchAll();
    }

    /** Demandes acceptées à venir : [idCoordinateur => ['2026-01-15' => 2, …]] */
    private static function charge(): array
    {
        $charge = [];
        $lignes = self::db()->query(
            "SELECT idCoordinateur, COALESCE(datePlanifiee, dateSouhaitee) AS jour, COUNT(*) AS n
               FROM demande_regroupement
              WHERE statut = 'acceptee' AND idCoordinateur IS NOT NULL
                AND COALESCE(datePlanifiee, dateSouhaitee) >= CURDATE()
              GROUP BY idCoordinateur, jour"
        );
        foreach ($lignes as $l) {
            $charge[$l['idCoordinateur']][$l['jour']] = (int) $l['n'];
        }
        return $charge;
    }

    /** Tableau de charge des prochains jours ouvrés */
    public static function tableauCharge(int $nbJours = 5): array
    {
        $jours = [];
        $jour = new DateTimeImmutable('today');
        while (count($jours) < $nbJours) {
            $jour = self::jourOuvre($jour->modify('+1 day'));
            $jours[] = $jour->format('Y-m-d');
        }
        $charge = self::charge();
        $lignes = [];
        foreach (self::coordinateurs() as $c) {
            $sienne = $charge[$c['idUtilisateur']] ?? [];
            $lignes[] = [
                'nom'   => $c['prenom'] . ' ' . $c['nom'],
                'jours' => array_map(fn($j) => $sienne[$j] ?? 0, $jours),
                'total' => array_sum($sienne),
            ];
        }
        return ['jours' => $jours, 'lignes' => $lignes];
    }

    /* ================= 3. Validation ================= */

    /**
     * Valide la proposition affichée à l'écran.
     * Renvoie false si elle a changé entre-temps (place prise, demande déjà traitée…).
     */
    public static function planifier(int $idDemande, string $date, int $idCoordinateur): bool
    {
        return self::transaction(function () use ($idDemande, $date, $idCoordinateur) {
            foreach (self::propositions() as $d) {
                if ((int) $d['idDemande'] !== $idDemande) continue;
                $p = $d['proposition'];
                if (!$p || $p['date'] !== $date || $p['idCoordinateur'] !== $idCoordinateur) return false;
                self::enregistrer($idDemande, $p);
                return true;
            }
            return false;
        });
    }

    /** Valide toutes les propositions ; renvoie le nombre de demandes planifiées */
    public static function planifierTout(): int
    {
        return self::transaction(function () {
            $n = 0;
            foreach (self::propositions() as $d) {
                if ($d['proposition']) {
                    self::enregistrer((int) $d['idDemande'], $d['proposition']);
                    $n++;
                }
            }
            return $n;
        });
    }

    private static function enregistrer(int $idDemande, array $proposition): void
    {
        self::db()->prepare(
            "UPDATE demande_regroupement SET statut = 'acceptee', datePlanifiee = ?, idCoordinateur = ?
              WHERE idDemande = ? AND statut = 'en_attente'"
        )->execute([$proposition['date'], $proposition['idCoordinateur'], $idDemande]);
    }

    /** Tout est enregistré, ou rien ; le verrou évite de dépasser la capacité si deux personnes valident ensemble */
    private static function transaction(callable $action)
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $db->query('SELECT idDemande FROM demande_regroupement FOR UPDATE')->fetchAll();
            $resultat = $action();
            $db->commit();
            return $resultat;
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }
}
