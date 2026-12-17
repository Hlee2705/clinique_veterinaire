-- Activer les clés étrangères
PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- 1. Créer un animal de test sans propriétaire
INSERT INTO animal (nom, id_race, dtn, poids)
VALUES ('TEST_SUPPRESSION_COMMANDE_2026', 1, NULL, 10.5);

-- 2. Créer une commande associée à cet animal
-- L'utilisateur 3 correspond à Jean.
-- Aucun enregistrement n'est ajouté dans propriete.
INSERT INTO commande (id_utilisateur, id_animal, total, id_statut)
SELECT 3, id, 0, 1
FROM animal
WHERE nom = 'TEST_SUPPRESSION_COMMANDE_2026';

-- 3. Supprimer logiquement l'animal
UPDATE animal
SET deleted_at = CURRENT_TIMESTAMP
WHERE nom = 'TEST_SUPPRESSION_COMMANDE_2026';

COMMIT;

-- Créer un animal de test sans association ni commande
INSERT INTO animal (nom, id_race, dtn, poids)
VALUES ('TEST_SUPPRESSION_AUTORISEE_2026', 1, NULL, 8.5);

-- Effectuer une suppression logique
UPDATE animal
SET deleted_at = CURRENT_TIMESTAMP
WHERE nom = 'TEST_SUPPRESSION_AUTORISEE_2026';