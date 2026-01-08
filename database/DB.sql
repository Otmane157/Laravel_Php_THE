CREATE TABLE cours (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) NOT NULL UNIQUE,
    titre VARCHAR(255) NOT NULL,
    categorie VARCHAR(100) NOT NULL,
    duree VARCHAR(20) NOT NULL,
    prix VARCHAR(50) NOT NULL,
    note DECIMAL(3,2) DEFAULT 0.00,
    enseignant VARCHAR(100) NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) UNIQUE NOT NULL,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    couleur VARCHAR(50) DEFAULT 'blue',
    statut ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE inscriptions_cours (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cours_id INT NOT NULL,
    etudiant_id INT NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- statut ENUM('inscrit', 'en_attente', 'refusé', 'terminé') DEFAULT 'inscrit',
    -- note_finale DECIMAL(4,2) NULL,
    FOREIGN KEY (cours_id) REFERENCES cours(id) ON DELETE CASCADE,
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE,
    UNIQUE KEY unique_inscription (cours_id, etudiant_id)
);

CREATE TABLE utilisateurs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(30) NOT NULL,
    prenom VARCHAR(30) NOT NULL,
    email VARCHAR(30) NOT NULL,
    pwd VARCHAR(30) NOT NULL,
    role ENUM('admin', 'prof', 'etudiant') NOT NULL,
    sexe ENUM('Male', 'Femelle') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 0,
    dateNaissance DATE NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
);