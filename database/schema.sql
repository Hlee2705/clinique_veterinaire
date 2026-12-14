PRAGMA foreign_keys = ON;

-- Rôles
CREATE TABLE role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

-- Informations personnelles des utilisateurs
CREATE TABLE utilisateur_info (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    adresse TEXT
);

-- Utilisateurs
CREATE TABLE utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    mdp TEXT NOT NULL,
    id_role INTEGER NOT NULL,
    id_utilisateur_info INTEGER NOT NULL UNIQUE,

    FOREIGN KEY (id_role) REFERENCES role(id),
    FOREIGN KEY (id_utilisateur_info) REFERENCES utilisateur_info(id)
);

-- Espèces
CREATE TABLE espece (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

-- Races
CREATE TABLE race (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL,
    id_espece INTEGER NOT NULL,

    FOREIGN KEY (id_espece) REFERENCES espece(id),
    UNIQUE (libelle, id_espece)
);

-- Animaux
CREATE TABLE animal (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    id_race INTEGER NOT NULL,
    dtn TEXT,
    poids REAL NOT NULL CHECK (poids > 0),

    FOREIGN KEY (id_race) REFERENCES race(id)
);

-- Propriétés : association entre utilisateurs et animaux
CREATE TABLE propriete (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER NOT NULL,
    id_animal INTEGER NOT NULL,

    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id),
    FOREIGN KEY (id_animal) REFERENCES animal(id),
    UNIQUE (id_utilisateur, id_animal)
);

-- Catégories
CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL,
    id_nature INTEGER NOT NULL,
    FOREIGN KEY (id_nature) REFERENCES nature(id)
);

-- Produits
CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_produit TEXT NOT NULL,
    id_categorie INTEGER NOT NULL,
    prix REAL NOT NULL CHECK (prix >= 0),

    FOREIGN KEY (id_categorie) REFERENCES categorie(id)
);

-- Commandes
CREATE TABLE commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER NOT NULL,
    id_animal INTEGER NOT NULL,
    date TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total REAL NOT NULL DEFAULT 0 CHECK (total >= 0),

    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id),
    FOREIGN KEY (id_animal) REFERENCES animal(id)
);

-- Lignes de commande
CREATE TABLE ligne_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
		quantite INTEGER NOT NULL DEFAULT 1 CHECK (quantite >= 1),
    prix_unitaire REAL NOT NULL CHECK (prix_unitaire >= 0),
    id_produit INTEGER NOT NULL,

    FOREIGN KEY (id_commande) REFERENCES commande(id),
    FOREIGN KEY (id_produit) REFERENCES produit(id)
);

CREATE TABLE nature (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);