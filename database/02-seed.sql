PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- =========================================
-- 1. RÔLES
-- =========================================

INSERT INTO role (id, libelle) VALUES
(1, 'user'),
(2, 'gestionnaire'),
(3, 'admin'),
(4, 'client');


-- =========================================
-- 2. INFORMATIONS PERSONNELLES
-- =========================================

INSERT INTO utilisateur_info (id, nom, prenom, adresse) VALUES
(1, 'Rakoto', 'Jean', 'Antananarivo'),
(2, 'Rabe', 'Marie', 'Ambohimanarina'),
(3, 'Andria', 'Paul', 'Analamahitsy'),
(4, 'Rasolofonirina', 'Sarah', 'Ivandry');


-- =========================================
-- 3. UTILISATEURS
-- Mot de passe commun : Test1234!
-- =========================================

INSERT INTO utilisateur (id, email, mdp, id_role, id_utilisateur_info) VALUES
(1, 'admin@gmail.com', '$2y$10$pxVYuGImpzICiLLyb53Mse/A8.unkUtQH2blgTPf9Rg5fiY6iBcwK', 3, 1),
(2, 'gestionnaire@gmail.com', '$2y$10$pxVYuGImpzICiLLyb53Mse/A8.unkUtQH2blgTPf9Rg5fiY6iBcwK', 2, 2),
(3, 'jean@gmail.com', '$2y$10$pxVYuGImpzICiLLyb53Mse/A8.unkUtQH2blgTPf9Rg5fiY6iBcwK', 1, 3),
(4, 'sarah@gmail.com', '$2y$10$pxVYuGImpzICiLLyb53Mse/A8.unkUtQH2blgTPf9Rg5fiY6iBcwK', 1, 4);


-- =========================================
-- 4. ESPÈCES
-- =========================================

INSERT INTO espece (id, libelle) VALUES
(1, 'Chien'),
(2, 'Chat'),
(3, 'Lapin');


-- =========================================
-- 5. RACES
-- =========================================

INSERT INTO race (id, libelle, id_espece) VALUES
(1, 'Labrador', 1),
(2, 'Berger allemand', 1),
(3, 'Caniche', 1),
(4, 'Siamois', 2),
(5, 'Persan', 2),
(6, 'Angora', 3);


-- =========================================
-- 6. ANIMAUX
-- =========================================

INSERT INTO animal (id, nom, id_race, dtn, poids) VALUES
(1, 'Max', 1, '2022-05-10', 25.5),
(2, 'Rex', 2, '2021-08-15', 32.0),
(3, 'Minou', 4, '2023-02-20', 4.5),
(4, 'Luna', 5, '2022-11-12', 3.8),
(5, 'Bunny', 6, '2024-01-05', 2.2);


-- =========================================
-- 7. PROPRIÉTÉS
-- Association entre utilisateurs et animaux
-- =========================================

INSERT INTO propriete (id, id_utilisateur, id_animal) VALUES
(1, 3, 1),
(2, 3, 2),
(3, 4, 3),
(4, 4, 4),
(5, 3, 5);


-- =========================================
-- 8. CATÉGORIES
-- =========================================
INSERT INTO nature (id, libelle) VALUES
(1, 'Produit'),
(2, 'Service');

INSERT INTO categorie (id, libelle, id_nature) VALUES
(1, 'Alimentation', 1),
(2, 'Hygiène', 1),
(3, 'Médicaments', 1),
(4, 'Accessoires', 1);

INSERT INTO categorie (libelle, id_nature) VALUES
('Consultation', 2),
('Vaccination', 2),
('Toilettage', 2);


-- =========================================
-- 9. PRODUITS
-- =========================================

INSERT INTO produit (id, nom_produit, id_categorie, prix) VALUES
(1, 'Croquettes pour chien', 1, 25.00),
(2, 'Shampoing vétérinaire', 2, 12.00),
(3, 'Antiparasitaire', 3, 18.00),
(4, 'Jouet pour animaux', 4, 8.00),
(5, 'Friandises pour chat', 1, 6.00);

INSERT INTO produit (nom_produit, id_categorie, prix)
SELECT
    'Consultation générale',
    c.id,
    0
FROM categorie c
INNER JOIN nature n ON n.id = c.id_nature
WHERE c.libelle = 'Consultation'
AND n.libelle = 'Service';

INSERT INTO produit (nom_produit, id_categorie, prix)
SELECT
    'Vaccination standard',
    c.id,
    0
FROM categorie c
INNER JOIN nature n ON n.id = c.id_nature
WHERE c.libelle = 'Vaccination'
AND n.libelle = 'Service';

INSERT INTO produit (nom_produit, id_categorie, prix)
SELECT
    'Toilettage',
    c.id,
    0
FROM categorie c
INNER JOIN nature n ON n.id = c.id_nature
WHERE c.libelle = 'Toilettage'
AND n.libelle = 'Service';


-- =========================================
-- 10. COMMANDES
-- =========================================

INSERT INTO commande (id, id_utilisateur, id_animal, date, total) VALUES
(1, 3, 1, '2026-12-01 10:30:00', 86.00),
(2, 4, 3, '2026-12-02 14:15:00', 43.00),
(3, 3, 2, '2026-12-03 09:00:00', 14.00);


-- =========================================
-- 11. LIGNES DE COMMANDE
-- =========================================

INSERT INTO ligne_commande
(id, id_commande, quantite, prix_unitaire, id_produit)
VALUES
(1, 1, 2, 25.00, 1),
(2, 1, 3, 12.00, 2),

(3, 2, 1, 18.00, 3),
(4, 2, 1, 25.00, 1),

(5, 3, 1, 8.00, 4),
(6, 3, 1, 6.00, 5);

INSERT INTO commande (id, id_utilisateur, id_animal, date, total)
VALUES (4, 4, 4, '2026-12-04 11:00:00', 0);


COMMIT;