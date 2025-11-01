USE portfolio_db;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE skills;
TRUNCATE TABLE educations;
TRUNCATE TABLE experiences;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO users (lastname, firstname, email, phone, picture) VALUES
('MONNIN', 'Mathis', 'mathis.monnin@epitech.eu', '06 12 34 56 78', 'https://i.pravatar.cc/300?img=12'),
('PUCHE', 'Kilian', 'kilian.puche@epitech.eu', '06 98 76 54 32', 'https://i.pravatar.cc/300?img=15');

INSERT INTO experiences (user_id, name, description, startdate, enddate) VALUES
(1, 'Stage Administrateur Systèmes', 'Stage au sein du service informatique dune entreprise de comptabilité ou jai pu découvrir le metier dadminintrateur systèmes', '2024-06-01', '2024-08-31'),
(1, 'Projet Personnel - RoadSafe', 'Création dun projet de détection de somnolence au volant via un modèle de reconnaissance faciale', '2025-06-01', '2025-06-20');

INSERT INTO educations (user_id, name, description, startdate, enddate) VALUES
(1, 'Baccalauréat Professionnel', 'Baccalauréat Professionel Systèmes Numériques a sète - Mention très bien', '2024-09-01', '2025-07-01'),
(1, 'Epitech Montpellier', 'Bachelor Développement Web, actuellement étudiant', '2025-09-15', null);

INSERT INTO skills (user_id, name, level) VALUES
(1, 'HTML/CSS', 'Intermédiaire'),
(1, 'JavaScript', 'Débutant'),
(1, 'PHP', 'Débutant'),
(1, 'Python', 'Expert');


INSERT INTO experiences (user_id, name, description, startdate, enddate) VALUES
(2, 'Développeur Junior - TechCorp', 'Développement de features pour une application SaaS B2B', '2024-03-01', '2024-08-31'),
(2, 'Stage Développeur Backend', 'Refonte de l\'API REST d\'une plateforme de gestion', '2023-06-01', '2023-08-31'),
(2, 'Projet Personnel - Todo App', 'Application de gestion de tâches avec authentification JWT', '2023-11-01', '2024-02-15');

INSERT INTO educations (user_id, name, description, startdate, enddate) VALUES
(2, 'Epitech Montpellier', 'Programme Tech Foundation - Spécialisation Full-Stack', '2024-09-01', NULL),
(2, 'DUT Informatique', 'IUT de Montpellier - Diplôme Universitaire de Technologie', '2022-09-01', '2024-06-30'),
(2, 'Baccalauréat Général', 'Spécialité Mathématiques et Physique - Mention Très Bien', '2020-09-01', '2023-06-30');

INSERT INTO skills (user_id, name, level) VALUES
(2, 'HTML/CSS', 'expert'),
(2, 'JavaScript', 'expert'),
(2, 'PHP', 'proficient'),
(2, 'SQL', 'proficient');