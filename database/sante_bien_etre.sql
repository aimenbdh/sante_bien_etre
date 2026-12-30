-- =========================================================
--  Base de données : Santé & Bien-être inclusif (Répit Santé)
--  À importer dans phpMyAdmin (XAMPP) : onglet "Importer"
-- =========================================================

DROP DATABASE IF EXISTS sante_bien_etre;
CREATE DATABASE sante_bien_etre CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sante_bien_etre;

-- ---------------------------------------------------------
-- Table utilisateur  (classe Utilisateur)
-- ---------------------------------------------------------
CREATE TABLE utilisateur (
  idUtilisateur   INT AUTO_INCREMENT PRIMARY KEY,
  nom             VARCHAR(50)  NOT NULL,
  prenom          VARCHAR(50)  NOT NULL,
  email           VARCHAR(120) NOT NULL UNIQUE,
  motDePasseHash  VARCHAR(255) NOT NULL,
  telephone       VARCHAR(20)  NULL,
  role            ENUM('patient','medecin','coordinateur','admin') NOT NULL DEFAULT 'patient',
  actif           TINYINT(1)   NOT NULL DEFAULT 1,
  emailVerifie    TINYINT(1)   NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table parcours_soins (classe ParcoursSoins – module d'un autre membre,
-- créée ici uniquement pour la clé étrangère de DemandeRegroupement)
-- ---------------------------------------------------------
CREATE TABLE parcours_soins (
  idParcours    INT AUTO_INCREMENT PRIMARY KEY,
  titre         VARCHAR(100) NOT NULL,
  dateCreation  DATE NOT NULL,
  description   TEXT NULL,
  idPatient     INT NOT NULL,
  idMedecin     INT NULL,
  CONSTRAINT fk_parcours_patient FOREIGN KEY (idPatient) REFERENCES utilisateur(idUtilisateur) ON DELETE CASCADE,
  CONSTRAINT fk_parcours_medecin FOREIGN KEY (idMedecin) REFERENCES utilisateur(idUtilisateur) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table demande_regroupement (classe DemandeRegroupement)
--   ParcoursSoins 1 ---- 0..N DemandeRegroupement   (fait l'objet de)
--   Utilisateur 0..1 ---- 0..N DemandeRegroupement  (coordinateur chargé)
-- ---------------------------------------------------------
CREATE TABLE demande_regroupement (
  idDemande       INT AUTO_INCREMENT PRIMARY KEY,
  dateDemande     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  dateSouhaitee   DATE NOT NULL,
  datePlanifiee   DATE NULL,
  commentaire     VARCHAR(500) NOT NULL,
  statut          ENUM('en_attente','acceptee','refusee') NOT NULL DEFAULT 'en_attente',
  idParcours      INT NOT NULL,
  idCoordinateur  INT NULL,
  CONSTRAINT fk_demande_parcours FOREIGN KEY (idParcours) REFERENCES parcours_soins(idParcours) ON DELETE CASCADE,
  CONSTRAINT fk_demande_coord    FOREIGN KEY (idCoordinateur) REFERENCES utilisateur(idUtilisateur) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Données de test  (mot de passe de tous les comptes : Sante2026!)
-- ---------------------------------------------------------
INSERT INTO utilisateur (nom, prenom, email, motDePasseHash, telephone, role, actif, emailVerifie) VALUES
('Ben Salah', 'Amira',  'amira.bensalah@repit-sante.tn', '$2y$10$1JQc2Ei/hyEve0GpaX.9deqbSnVQJKQhUC9jayTVa/jcsVJiG.4Wu', '22345678', 'medecin',      1, 1),
('Trabelsi',  'Youssef','youssef.trabelsi@gmail.com',    '$2y$10$1JQc2Ei/hyEve0GpaX.9deqbSnVQJKQhUC9jayTVa/jcsVJiG.4Wu', '55123456', 'patient',      1, 1),
('Gharbi',    'Salma',  'salma.gharbi@repit-sante.tn',   '$2y$10$1JQc2Ei/hyEve0GpaX.9deqbSnVQJKQhUC9jayTVa/jcsVJiG.4Wu', '98765432', 'coordinateur', 1, 1),
('Mansouri',  'Karim',  'karim.mansouri@repit-sante.tn', '$2y$10$1JQc2Ei/hyEve0GpaX.9deqbSnVQJKQhUC9jayTVa/jcsVJiG.4Wu', '29876543', 'coordinateur', 1, 0),
('Jaziri',    'Leila',  'leila.jaziri@yahoo.fr',         '$2y$10$1JQc2Ei/hyEve0GpaX.9deqbSnVQJKQhUC9jayTVa/jcsVJiG.4Wu', '50111222', 'patient',      0, 0);

INSERT INTO parcours_soins (titre, dateCreation, description, idPatient, idMedecin) VALUES
('Suivi cardiologique',          '2026-10-02', 'Bilan et suivi après infarctus', 2, 1),
('Rééducation post-opératoire',  '2026-10-15', 'Kinésithérapie du genou',        5, 1),
('Bilan diabète annuel',         '2026-11-03', 'Analyses + consultation',        2, 1);

INSERT INTO demande_regroupement (dateDemande, dateSouhaitee, commentaire, statut, idParcours, idCoordinateur) VALUES
('2026-11-18 10:30:00', '2026-12-05', 'Regrouper l''échographie et la consultation cardiologue le même jour, patient à mobilité réduite.', 'en_attente', 1, 3),
('2026-11-17 14:15:00', '2026-11-28', 'Merci de grouper les 3 séances de kiné sur la même matinée si possible.',                       'acceptee',   2, 4),
('2026-11-16 09:00:00', '2026-12-10', 'Prise de sang et rendez-vous diabétologue ensemble, transport adapté nécessaire.',                'refusee',    3, NULL);
