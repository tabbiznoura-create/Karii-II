
CREATE DATABASE IF NOT EXISTS kari;


USE kari;


CREATE TABLE client (
    id_client INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL


    -- ----------------------------------------
    telephone VARCHAR(10) NOT NULL UNIQUE,
    email VARCHAR(100)
);

CREATE TABLE voiture (
    immatriculation VARCHAR(20) PRIMARY KEY,
    marque VARCHAR(50) NOT NULL

    -- ----------------------------------------
    modele VARCHAR(50) NOT NULL,
    prix_jour DECIMAL(8,2) NOT NULL,
    CHECK (pri_jour BETWEEN 20000 AND 80000)
);

CREATE TABLE reservation (
    id_reservation INT PRIMARY KEY AUTO_INCREMENT,
    date_debut DATE NOT NULL,
    date_retour DATE NOT NULL,
    id_client INT NOT NULL,
    immatriculation VARCHAR(20) NOT NULL,
    -- ---
    prix_jour DECIMAL(8,2) NOT NULL,
    caution DECIMAL(10,2) NOT NULL DEFAULT 0,
    status SUM(
        'en-attente',
        'confirmee',
        'en_cours',
        'terminee',
        'annulee',
    ) NOT NULL DEFAULT 'en_attente',
-- ----------
    UNIQUE (id_client, date_emprunt),

    CHECK (date_retour >= date_emprunt),
    -- ----
    CHECK (prix_jour BETWEEN 20000 AND 80000),
    CHECK (caution BETWEEN 0 AND 500000),
-- ------
    FOREIGN KEY (id_client)
        REFERENCES client(id_client),

    FOREIGN KEY (immatriculation)
        REFERENCES voiture(immatriculation)
);

CREATE TABLE paiement (
    id_paiement INT PRIMARY KEY AUTO_INCREMENT,
    montant DECIMAL(10,2) NOT NULL CHECK (montant >= 0),
    mode_paiement ENUM('especes', 'carte', 'virement') NOT NULL,
    id_reservation INT NOT NULL,
    -- ---
    date_paiement DATE NOT NULL,
    -- ---

    FOREIGN KEY (id_reservation)
        REFERENCES reservation(id_reservation)
);

CREATE TABLE entretien (
    id_entretien INT PRIMARY KEY AUTO_INCREMENT,
    date_prevue DATE NOT NULL,
    date_realisation DATE,
    cout DECIMAL(10,2) CHECK (cout >= 0),
    immatriculation VARCHAR(20) NOT NULL,

    CHECK (
        date_realisation IS NULL
        OR date_realisation >= date_prevue
    ),

    FOREIGN KEY (immatriculation)
        REFERENCES voiture(immatriculation)
);
