CREATE TABLE adherents(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50),
    email VARCHAR(50) UNIQUE,
    telephone VARCHAR(50),
    date_inscription DATE,
    statut VARCHAR(50)
);

CREATE TABLE ouvrages(
    id SERIAL PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    auteur VARCHAR(100),
    isbn VARCHAR(100) UNIQUE,
    annee_publication SMALLINT,
    nomber_exemplaires INTEGER CHECK (nomber_exemplaires >= 0)
);

CREATE TABLE categories(
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE prets(
    id SERIAL PRIMARY KEY,
    date_sortie DATE NOT NULL,
    date_reteur_prevue DATE NOT NULL,
    date_reteur_realle DATE,
    id_adherents INTEGER REFERENCES adherents(id) ON DELETE RESTRICT,
    id_ouvrages INTEGER NOT NULL REFERENCES ouvrages(id) ON DELETE RESTRICT
);

CREATE TABLE ouvrage_categorie(
    id_ouvrage INTEGER REFERENCES ouvrages(id) ON DELETE CASCADE,
    id_categorie INTEGER REFERENCES categories(id) ON DELETE CASCADE,
    PRIMARY KEY (id_ouvrage, id_categorie)
);

CREATE TABLE utilisateurs(
    id SERIAL PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    Email VARCHAR(100) UNIQUE,
    password VARCHAR(255) NOT NULL
);