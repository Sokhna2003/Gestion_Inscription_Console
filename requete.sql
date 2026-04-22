-- Creation base de donnée gestion inscription
CREATE DATABASE gestion_inscription

-- utlisation de la base de donnée
USE gestion_inscription

-- création table etudiant
CREATE TABLE etudiant(
    id_etu INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    adresse VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telephone VARCHAR(50) UNIQUE NOT NULL,
    PRIMARY KEY(id_etu)
    );

-- création table formation
    CREATE TABLE formation(
    id_formation INT NOT NULL AUTO_INCREMENT,
    titre VARCHAR(100) NOT NULL,
    description TEXT ,
    PRIMARY KEY(id_formation)
    );

-- création table inscription
CREATE TABLE inscription(
    id_inscription INT NOT NULL AUTO_INCREMENT,
    date_inscription DATE NOT NULL,
    niveau ENUM("Licence 1","Licence 2","Licence 3","Master 1","master 2","Doctorat") DEFAULT "Licence 1",
    id_etu INT NOT NULL,
    id_formation INT NOT NULL,
    PRIMARY KEY(id_inscription),
    FOREIGN KEY(id_etu) REFERENCES etudiant (id_etu),
    FOREIGN KEY(id_formation) REFERENCES formation (id_formation)
);

-- ajout statut dans la table inscription apres la colonne niveau
ALTER TABLE inscription 
ADD statut ENUM('En attente', 'Validée', 'Annulée') NOT NULL DEFAULT 'En attente' AFTER niveau;

-- inserer des etudiants
INSERT INTO etudiant (nom, prenom, adresse, email, telephone) VALUES
('Sarr', 'Moussa', 'Dakar Plateau', 'moussasarr@email.com', '771234567'),
('Diop', 'Aminata', 'Saint-Louis, Sor', 'aminatadiop@email.com', '782345678'),
('Fall', 'Ibrahima', 'Thies, Randoulene', 'ibrahimafall@email.com', '703456789');

-- inserer des formations
INSERT INTO formation (titre, description) VALUES
('Développement Web', 'Apprentissage de HTML, CSS, PHP et MySQL'),
('Analyse de Données', 'Maîtrise de Python, SQL et de la visualisation de données'),
('Cybersécurité', 'Protection des systèmes et réseaux informatiques');

-- insere des inscriptions
INSERT INTO inscription (date_inscription, niveau, id_etu, id_formation) VALUES
('2023-10-01', 'Licence 1', 1, 1),
('2023-10-02', 'Master 1', 2, 2),
('2023-10-03', 'Licence 3', 3, 1);

-- Liste de tout les etudiants
SELECT * FROM `etudiant`

-- Liste de tout les formations
SELECT * FROM `formation`

-- Modifier un etudiant
UPDATE etudiant 
SET adresse = 'Nouvelle adresse, Dakar' 
WHERE id_etu = 1;

-- Modifier plusieurs colonnes en même temps
UPDATE etudiant 
SET email = 'nouveauemail@email.com', 
    telephone = '770000000' 
WHERE id_etu = 1;

-- Afficher chaque étudiant avec le titre de sa formation
SELECT etudiant.nom, etudiant.prenom, formation.titre, inscription.statut
FROM inscription
JOIN etudiant ON inscription.id_etu = etudiant.id_etu
JOIN formation ON inscription.id_formation = formation.id_formation;

-- récupérez les données d'un formulaire et les modifiés
UPDATE etudiant 
SET nom = :nom, 
    prenom = :prenom, 
    adresse = :adresse, 
    email = :email, 
    telephone = :telephone 
WHERE id_etu = :id;

-- supprimer un etudiant (On retire l'étudiant de ses formations avant de la supprimé)
DELETE FROM inscription WHERE id_etu = 1;
DELETE FROM etudiant WHERE id_etu = 1;

-- Compter le nombre totale d'etudiant
SELECT COUNT(*) nombre_etudiant FROM `etudiant`;

-- Recherche les etudiants dont le nom connient "a" et les afficher 
SELECT * FROM `etudiant` WHERE nom LIKE "%a%"

-- Modifier une formation
UPDATE formation 
SET titre = 'Cybersécurité' 
WHERE id_formation = 1;

-- supprimer une formation 
DELETE FROM formation WHERE id_formation = 1;

-- Compter le nombre totale de formation
SELECT COUNT(*) nombre_formation FROM `formation`;