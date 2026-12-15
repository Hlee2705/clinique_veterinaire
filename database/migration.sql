PRAGMA foreign_keys = OFF;

BEGIN TRANSACTION;

-- Statuts
CREATE TABLE statut (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL
);

INSERT INTO statut (code, libelle) VALUES
    ('draft',     'Brouillon'),
    ('validated', 'Validée'),
    ('delivered', 'Livrée'),
    ('cancelled', 'Annulée');

-- Nouvelle table commande avec le statut actuel (id 1 = draft)
CREATE TABLE commande_new (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER NOT NULL,
    id_animal INTEGER NOT NULL,
    date TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total REAL NOT NULL DEFAULT 0 CHECK (total >= 0),
    id_statut INTEGER NOT NULL DEFAULT 1,

    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id),
    FOREIGN KEY (id_animal) REFERENCES animal(id),
    FOREIGN KEY (id_statut) REFERENCES statut(id)
);

INSERT INTO commande_new (id, id_utilisateur, id_animal, date, total, id_statut)
SELECT id, id_utilisateur, id_animal, date, total, 1
FROM commande;

DROP TABLE commande;
ALTER TABLE commande_new RENAME TO commande;

-- Historique des changements de statut
CREATE TABLE historique_statut (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    id_statut_ancien INTEGER,
    id_statut_nouveau INTEGER NOT NULL,
    date_changement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_commande) REFERENCES commande(id),
    FOREIGN KEY (id_statut_ancien) REFERENCES statut(id),
    FOREIGN KEY (id_statut_nouveau) REFERENCES statut(id)
);

COMMIT;

PRAGMA foreign_keys = ON;