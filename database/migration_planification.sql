-- =========================================================
--  Métier avancé "Planification intelligente"
--  À importer si la base sante_bien_etre existe déjà.
--  Ajoute une colonne ; aucune donnée n'est supprimée.
-- =========================================================
USE sante_bien_etre;

ALTER TABLE demande_regroupement
  ADD COLUMN IF NOT EXISTS datePlanifiee DATE NULL AFTER dateSouhaitee;
