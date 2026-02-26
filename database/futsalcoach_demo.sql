DROP DATABASE IF EXISTS futsalcoach_demo;
CREATE DATABASE futsalcoach_demo;
USE futsalcoach_demo;

/* TABLE COACH*/
CREATE TABLE coach (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100),
  email VARCHAR(150),
  mot_de_passe VARCHAR(255),
  date_creation DATETIME
);

INSERT INTO coach (nom, email, mot_de_passe, date_creation) VALUES
('Coach Demo', 'coach@test.com', '123456', NOW());

/*TABLE JOUEUR*/
CREATE TABLE joueur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom_complet VARCHAR(150),
  numero INT,
  poste VARCHAR(50),
  coach_id INT,
  FOREIGN KEY (coach_id) REFERENCES coach(id) ON DELETE CASCADE
);

INSERT INTO joueur (nom_complet, numero, poste, coach_id) VALUES
('Ahmed Benali', 7, 'Pivot', 1),
('Youssef Amrani', 10, 'Ailier', 1),
('Karim El Fassi', 1, 'Gardien', 1),
('Hassan', 8, 'Ailier', 1),
('Oussama', 9, 'Pivot', 1);

/* TABLE NOTES */
CREATE TABLE notes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  joueur_id INT,
  contenu TEXT,
  date DATETIME,
  FOREIGN KEY (joueur_id) REFERENCES joueur(id) ON DELETE CASCADE
);

INSERT INTO notes (joueur_id, contenu, date) VALUES
(1, 'Travail à améliorer sur les tirs au but.', NOW()),
(3, 'Bonne performance défensive.', NOW());

