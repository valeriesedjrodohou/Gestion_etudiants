-- =============================================
--  BASE DE DONNÉES : gestion_etudiants
--  À importer dans phpMyAdmin ou via MySQL CLI
-- =============================================

CREATE DATABASE IF NOT EXISTS gestion_etudiants2
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE gestion_etudiants;

-- Table filieres
CREATE TABLE IF NOT EXISTS filieres (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Table etudiants
CREATE TABLE IF NOT EXISTS etudiants (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nom        VARCHAR(100) NOT NULL,
    prenom     VARCHAR(100) NOT NULL,
    filiere_id INT NOT NULL,
    FOREIGN KEY (filiere_id) REFERENCES filieres(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Données de test : filières
INSERT INTO filieres (nom) VALUES
    ('Informatique'),
    ('Génie Civil'),
    ('Électronique'),
    ('Gestion'),
    ('Réseaux & Télécoms');

-- Données de test : étudiants
INSERT INTO etudiants (nom, prenom, filiere_id) VALUES
    ('Ahounou',  'Koffi',   1),
    ('Bello',    'Faridah', 2),
    ('Codjo',    'Marcel',  1),
    ('Dossou',   'Inès',    4),
    ('Ezinlo',   'Patrick', 5);
