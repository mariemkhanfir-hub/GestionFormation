CREATE DATABASE gestion_formations;

USE gestion_formations;

CREATE TABLE formations (

    id INT AUTO_INCREMENT PRIMARY KEY,

    titre VARCHAR(255) NOT NULL,

    description TEXT NOT NULL,

    prix DECIMAL(10,2) NOT NULL
);

CREATE TABLE inscriptions (

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(100) NOT NULL,

    prenom VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL,

    formation_id INT NOT NULL,

    statut_paiement ENUM('en_attente', 'paye') DEFAULT 'en_attente',

    date_inscription DATETIME,

    FOREIGN KEY (formation_id)
    REFERENCES formations(id)
);

INSERT INTO formations (titre, description, prix) VALUES

('PHP MVC', 'Formation complète PHP MVC', 350),

('JavaScript', 'Formation JavaScript moderne', 280),

('MySQL', 'Formation base de données MySQL', 300);