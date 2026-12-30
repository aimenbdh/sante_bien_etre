-- Module Regroupement & Planification : ajoute 2 tables, ne modifie aucune donnée existante.
SET NAMES utf8mb4;
USE `repit_sante_final`;

CREATE TABLE IF NOT EXISTS `parcours_soins` (
    `idParcours` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `titre` VARCHAR(100) NOT NULL,
    `dateCreation` DATE NOT NULL,
    `description` TEXT NULL,
    `idPatient` INT UNSIGNED NOT NULL,
    `idMedecin` INT UNSIGNED NULL,
    PRIMARY KEY (`idParcours`),
    KEY `idx_parcours_patient` (`idPatient`),
    KEY `idx_parcours_medecin` (`idMedecin`),
    CONSTRAINT `fk_parcours_patient`
        FOREIGN KEY (`idPatient`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_parcours_medecin`
        FOREIGN KEY (`idMedecin`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `demande_regroupement` (
    `idDemande` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `dateDemande` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `dateSouhaitee` DATE NOT NULL,
    `datePlanifiee` DATE NULL,
    `commentaire` VARCHAR(500) NOT NULL,
    `statut` ENUM('en_attente', 'acceptee', 'refusee') NOT NULL DEFAULT 'en_attente',
    `idParcours` INT UNSIGNED NOT NULL,
    `idCoordinateur` INT UNSIGNED NULL,
    PRIMARY KEY (`idDemande`),
    KEY `idx_demande_parcours` (`idParcours`),
    KEY `idx_demande_coordinateur` (`idCoordinateur`),
    KEY `idx_demande_statut` (`statut`),
    CONSTRAINT `fk_regroupement_parcours`
        FOREIGN KEY (`idParcours`) REFERENCES `parcours_soins` (`idParcours`) ON DELETE CASCADE,
    CONSTRAINT `fk_regroupement_coordinateur`
        FOREIGN KEY (`idCoordinateur`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
