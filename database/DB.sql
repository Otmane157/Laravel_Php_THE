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


-- insertion

-- Admins (3)
INSERT INTO utilisateurs (nom, prenom, email, pwd, role, sexe, is_active, dateNaissance) VALUES
('Alami', 'Mohammed', 'admin1@email.com', 'admin123', 'admin', 'Male', true, '1980-01-15'),
('Benani', 'Fatima', 'admin2@email.com', 'admin456', 'admin', 'Femelle', true, '1982-03-20'),
('Rahmani', 'Khalid', 'admin3@email.com', 'admin789', 'admin', 'Male', true, '1978-11-10'),

-- Enseignants (5)
('Laroui', 'Ahmed', 'laroui@email.com', 'prof123', 'prof', 'Male', true, '1975-04-12'),
('Benjelloun', 'Nadia', 'nadia@email.com', 'prof456', 'prof', 'Femelle', true, '1980-08-25'),
('Zeroual', 'Hassan', 'zeroual@email.com', 'prof789', 'prof', 'Male', true, '1972-12-05'),
('Chraibi', 'Leila', 'chraibi@email.com', 'prof101', 'prof', 'Femelle', true, '1985-06-18'),
('Bennis', 'Karim', 'bennis@email.com', 'prof202', 'prof', 'Male', true, '1978-02-28'),

-- Étudiants (7)
('Idrissi', 'Youssef', 'youssef@email.com', 'etud123', 'etudiant', 'Male', true, '2000-05-10'),
('Saidi', 'Amina', 'amina@email.com', 'etud456', 'etudiant', 'Femelle', true, '2001-07-22'),
('El Fassi', 'Mehdi', 'mehdi@email.com', 'etud789', 'etudiant', 'Male', true, '1999-09-15'),
('Bouazza', 'Sara', 'sara@email.com', 'etud101', 'etudiant', 'Femelle', true, '2002-03-30'),
('Mourad', 'Omar', 'omar@email.com', 'etud202', 'etudiant', 'Male', true, '2000-11-08'),
('Tazi', 'Hanae', 'hanae@email.com', 'etud303', 'etudiant', 'Femelle', true, '2001-01-20'),
('Cherkaoui', 'Ilyas', 'ilyas@email.com', 'etud404', 'etudiant', 'Male', true, '1999-12-05');


-- 
INSERT INTO categories (code, nom, description, couleur, status) VALUES
('PROG', 'Programmation', 'Cours de programmation et développement logiciel', 'Bleu', 'active'),
('WEB', 'Développement Web', 'Cours de développement web frontend et backend', 'Vert', 'active'),
('DATA', 'Science des Données', 'Cours de data science et analyse de données', 'Rouge', 'active'),
('AI', 'Intelligence Artificielle', 'Cours de machine learning et IA', 'Violet', 'active'),
('NETWORK', 'Réseaux', 'Cours de réseaux et sécurité informatique', 'Orange', 'active'),
('DB', 'Bases de Données', 'Cours de gestion de bases de données', 'Jaune', 'active'),
('MOBILE', 'Développement Mobile', 'Cours de développement d\'applications mobiles', 'Rose', 'active'),
('DESIGN', 'Design UI/UX', 'Cours de design d\'interface utilisateur', 'Turquoise', 'active'),
('MARKET', 'Marketing Digital', 'Cours de marketing en ligne', 'Marron', 'active'),
('BUSINESS', 'Business', 'Cours de gestion et entrepreneuriat', 'Gris', 'active'),
('LANG', 'Langues', 'Cours de langues étrangères', 'Noir', 'active'),
('MATH', 'Mathématiques', 'Cours de mathématiques avancées', 'Bleu foncé', 'active'),
('PHYSICS', 'Physique', 'Cours de physique fondamentale', 'Vert foncé', 'active'),
('ART', 'Arts', 'Cours d\'arts créatifs', 'Rouge foncé', 'active'),
('MUSIC', 'Musique', 'Cours de théorie et pratique musicale', 'Or', 'active');
--
-- Note: Les ID d'enseignants (4 à 8) de la table utilisateurs
INSERT INTO cours (code, titre, categorie, duree, prix, note, enseignantId, description) VALUES
('PROG101', 'Python pour débutants', 'Programmation', '30 heures', 299.99, 4, 4, 'Apprenez les bases de Python pour la programmation'),
('WEB201', 'HTML5 & CSS3 Avancé', 'Développement Web', '40 heures', 399.99, 5, 5, 'Maîtrisez les technologies web modernes'),
('DATA301', 'Machine Learning Fundamentals', 'Science des Données', '50 heures', 599.99, 4, 6, 'Introduction au machine learning et aux algorithmes'),
('AI401', 'Deep Learning avec TensorFlow', 'Intelligence Artificielle', '60 heures', 799.99, 5, 4, 'Cours avancé sur les réseaux neuronaux'),
('NET501', 'Sécurité Réseau', 'Réseaux', '35 heures', 449.99, 4, 5, 'Protégez vos infrastructures réseau'),
('DB601', 'MySQL Avancé', 'Bases de Données', '45 heures', 549.99, 4, 6, 'Optimisation et administration de bases MySQL'),
('MOB701', 'Développement iOS avec Swift', 'Développement Mobile', '55 heures', 699.99, 5, 7, 'Créez des applications iOS professionnelles'),
('DES801', 'UI/UX Design Principles', 'Design UI/UX', '25 heures', 349.99, 4, 8, 'Principes fondamentaux du design d\'interface'),
('MAR901', 'SEO Avancé', 'Marketing Digital', '20 heures', 249.99, 3, 4, 'Techniques avancées de référencement naturel'),
('BUS1001', 'Startup Management', 'Business', '30 heures', 399.99, 4, 5, 'Gérez efficacement votre startup'),
('LAN1101', 'Anglais Business', 'Langues', '40 heures', 299.99, 5, 6, 'Anglais professionnel pour le monde des affaires'),
('MAT1201', 'Algèbre Linéaire', 'Mathématiques', '50 heures', 499.99, 4, 7, 'Concepts fondamentaux d\'algèbre linéaire'),
('PHY1301', 'Mécanique Quantique', 'Physique', '60 heures', 599.99, 5, 8, 'Introduction à la mécanique quantique'),
('ART1401', 'Dessin Numérique', 'Arts', '25 heures', 199.99, 4, 4, 'Apprenez le dessin sur tablette graphique'),
('MUS1501', 'Théorie Musicale', 'Musique', '30 heures', 299.99, 5, 5, 'Bases de la théorie et composition musicale');

--
-- Note: Étudiants ID 9-15, Cours ID 1-15
INSERT INTO inscriptions (coursId, etudiantId, dateInscription) VALUES
-- Cours 1 (Python)
(1, 9, '2024-01-10'),
(1, 10, '2024-01-11'),
(1, 11, '2024-01-12'),
(1, 12, '2024-01-13'),

-- Cours 2 (HTML/CSS)
(2, 10, '2024-01-15'),
(2, 12, '2024-01-16'),
(2, 14, '2024-01-17'),

-- Cours 3 (Machine Learning)
(3, 9, '2024-01-20'),
(3, 11, '2024-01-21'),
(3, 13, '2024-01-22'),

-- Cours 4 (Deep Learning)
(4, 10, '2024-02-01'),
(4, 14, '2024-02-02'),

-- Cours 5 (Sécurité Réseau)
(5, 12, '2024-02-05'),
(5, 15, '2024-02-06'),

-- Cours 6 (MySQL)
(6, 11, '2024-02-10'),
(6, 13, '2024-02-11'),

-- Cours 7 (iOS)
(7, 10, '2024-02-15'),
(7, 14, '2024-02-16'),

-- Cours 8 (UI/UX)
(8, 9, '2024-02-20'),
(8, 12, '2024-02-21'),

-- Cours 9 (SEO)
(9, 11, '2024-03-01'),
(9, 13, '2024-03-02'),

-- Cours 10 (Business)
(10, 10, '2024-03-05'),
(10, 14, '2024-03-06'),

-- Cours 11 (Anglais)
(11, 9, '2024-03-10'),
(11, 15, '2024-03-11'),

-- Cours 12 (Algèbre)
(12, 11, '2024-03-15'),
(12, 13, '2024-03-16'),

-- Cours 13 (Physique)
(13, 10, '2024-03-20'),
(13, 14, '2024-03-21'),

-- Cours 14 (Dessin)
(14, 12, '2024-04-01'),
(14, 15, '2024-04-02'),

-- Cours 15 (Musique)
(15, 9, '2024-04-05'),
(15, 11, '2024-04-06');