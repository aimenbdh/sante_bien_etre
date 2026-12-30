-- Données de démonstration du module Regroupement (local uniquement).
-- À importer après regroupement_migration.sql.
SET NAMES utf8mb4;
USE `repit_sante_final`;

-- Second coordinateur de démonstration (même mot de passe que service@repitsante.tn)
INSERT IGNORE INTO `users` (`username`, `first_name`, `last_name`, `email`, `password`, `role`, `email_verified_at`)
SELECT 'service_karim', 'Karim', 'Mansouri', 'karim.service@repitsante.tn', `password`, 'responsable_service', NOW()
  FROM `users` WHERE `email` = 'service@repitsante.tn';

INSERT INTO `parcours_soins` (`titre`, `dateCreation`, `description`, `idPatient`, `idMedecin`)
SELECT x.titre, CURDATE(), x.description, p.id, (SELECT id FROM users WHERE email = 'medecin@repitsante.tn')
  FROM (SELECT 'Suivi cardiologique' AS titre, 'Bilan et suivi après infarctus' AS description, 'patient@repitsante.tn' AS email
        UNION ALL SELECT 'Bilan diabète annuel', 'Analyses et consultation', 'patient@repitsante.tn'
        UNION ALL SELECT 'Rééducation post-opératoire', 'Kinésithérapie du genou', 'leila@repitsante.tn') x
  JOIN `users` p ON p.email = x.email COLLATE utf8mb4_unicode_ci
 WHERE NOT EXISTS (SELECT 1 FROM `parcours_soins`);

INSERT INTO `demande_regroupement` (`dateDemande`, `dateSouhaitee`, `commentaire`, `statut`, `idParcours`, `idCoordinateur`)
SELECT DATE_SUB(NOW(), INTERVAL x.envoi DAY), DATE_ADD(CURDATE(), INTERVAL x.souhait DAY), x.commentaire, x.statut, p.idParcours,
       IF(x.statut = 'refusee', NULL, (SELECT id FROM users WHERE email = 'service@repitsante.tn'))
  FROM (SELECT 42 AS envoi, -25 AS souhait, 'en_attente' AS statut, 'Suivi cardiologique' AS titre,
               'Regrouper l’échographie et la consultation cardiologue le même jour, patient à mobilité réduite.' AS commentaire
        UNION ALL SELECT 43, -32, 'acceptee', 'Rééducation post-opératoire', 'Merci de grouper les 3 séances de kiné sur la même matinée si possible.'
        UNION ALL SELECT 44, -20, 'refusee', 'Bilan diabète annuel', 'Prise de sang et rendez-vous diabétologue ensemble, transport adapté nécessaire.') x
  JOIN `parcours_soins` p ON p.titre = x.titre COLLATE utf8mb4_unicode_ci
 WHERE NOT EXISTS (SELECT 1 FROM `demande_regroupement`);
