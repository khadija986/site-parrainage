-- Exécuter après ceremonie.sql. Réexécutable sur MariaDB et MySQL.
SET @migration_tirage = IF(
  EXISTS(SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'ceremonie' AND column_name = 'auto_echeance'),
  'SELECT ''Paramètres du tirage déjà installés'' AS migration',
  'ALTER TABLE ceremonie
    ADD COLUMN delai_revelation TINYINT UNSIGNED NOT NULL DEFAULT 3,
    ADD COLUMN delai_paires TINYINT UNSIGNED NOT NULL DEFAULT 5,
    ADD COLUMN son_revelation TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN auto_echeance BIGINT UNSIGNED NULL'
);
PREPARE migration_tirage FROM @migration_tirage;
EXECUTE migration_tirage;
DEALLOCATE PREPARE migration_tirage;
