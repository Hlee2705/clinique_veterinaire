-- =========================================
-- MIGRATION 04 : SUPPRESSION LOGIQUE
-- =========================================

-- Ajouter deleted_at aux utilisateurs
ALTER TABLE utilisateur
ADD COLUMN deleted_at TEXT DEFAULT NULL;

-- Ajouter deleted_at aux animaux
ALTER TABLE animal
ADD COLUMN deleted_at TEXT DEFAULT NULL;