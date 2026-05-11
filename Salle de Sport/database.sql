CREATE DATABASE IF NOT EXISTS salle_de_sport;
USE salle_de_sport;

CREATE TABLE IF NOT EXISTS membres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    telephone VARCHAR(20),
    date_naissance DATE,
    photo VARCHAR(255),
    qr_code VARCHAR(255),
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS abonnements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    duree_mois INT NOT NULL
);

CREATE TABLE IF NOT EXISTS membres_abonnements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    membre_id INT NOT NULL,
    abonnement_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    statut ENUM('actif', 'expire', 'annule') DEFAULT 'actif',
    FOREIGN KEY (membre_id) REFERENCES membres(id) ON DELETE CASCADE,
    FOREIGN KEY (abonnement_id) REFERENCES abonnements(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    capacite_max INT NOT NULL
);

CREATE TABLE IF NOT EXISTS seances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cours_id INT NOT NULL,
    coach_nom VARCHAR(100),
    jour_semaine ENUM('Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche') NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    FOREIGN KEY (cours_id) REFERENCES cours(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS inscriptions_cours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seance_id INT NOT NULL,
    membre_id INT NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seance_id) REFERENCES seances(id) ON DELETE CASCADE,
    FOREIGN KEY (membre_id) REFERENCES membres(id) ON DELETE CASCADE
);

-- Insertion de données de test pour les abonnements
INSERT INTO abonnements (nom, prix, duree_mois) VALUES 
('Mensuel Standard', 300.00, 1),
('Trimestriel', 800.00, 3),
('Annuel Premium', 2500.00, 12);

-- Insertion de quelques cours
INSERT INTO cours (nom, description, capacite_max) VALUES 
('Yoga', 'Cours de yoga pour débutants et intermédiaires', 20),
('Crossfit', 'Entraînement de haute intensité', 15),
('Boxe', 'Techniques de boxe et cardio', 12);
