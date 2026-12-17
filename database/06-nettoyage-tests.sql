PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- Supprimer uniquement la commande créée pour le test.
DELETE FROM commande
WHERE id_animal = (
    SELECT id
    FROM animal
    WHERE nom = 'TEST_SUPPRESSION_COMMANDE_2026'
);

-- Supprimer l'animal de test.
DELETE FROM animal
WHERE nom = 'TEST_SUPPRESSION_COMMANDE_2026'
  AND deleted_at IS NOT NULL
  AND NOT EXISTS (
      SELECT 1
      FROM propriete
      WHERE propriete.id_animal = animal.id
  )
  AND NOT EXISTS (
      SELECT 1
      FROM commande
      WHERE commande.id_animal = animal.id
  );

COMMIT;