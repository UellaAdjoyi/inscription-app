-- Base de données pour l'application d'inscription
CREATE DATABASE IF NOT EXISTS inscription_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE inscription_db;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    date_naissance DATE,
    mot_de_passe VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion de données de test
INSERT INTO users (nom, prenom, email, telephone, date_naissance, mot_de_passe) VALUES
('Dupont', 'Marie', 'marie.dupont@example.com', '0601020304', '1995-03-15', '$2y$10$example_hash'),
('Martin', 'Pierre', 'pierre.martin@example.com', '0605060708', '1990-07-22', '$2y$10$example_hash');