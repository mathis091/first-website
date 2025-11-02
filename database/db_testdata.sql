SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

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
(2, 'Stage à la Mairie de Montpellier - Service Réseaux et Télécommunications', 'Configuration Switch HP, Configuration borne Wifi Cisco, Maintenance', '2024-02-26', '2024-05-03'),
(2, 'Stage à la Mairie de Montpellier - Service Réseaux et Télécommunications', 'Configuration Switch HP, Installation/Configuration Coeur de réseau, Configuration Fire-Wall PaloAlto', '2024-09-30', '2024-11-22'),
(2, 'Projet Personnel - RoadSafe', 'Création dun projet de détection de somnolence au volant via un modèle de reconnaissance faciale', '2025-06-01', '2025-06-20');

INSERT INTO educations (user_id, name, description, startdate, enddate) VALUES
(2, 'Baccalauréat Professionnel', 'Baccalauréat Professionel Systèmes Numériques - Lycée Irène et Frédéric Joliot-Curie  - Mention bien', '2024-09-01', '2025-07-01'),
(2, 'Epitech Montpellier', 'Bachelor Développement Web, actuellement étudiant', '2025-09-15', null);

INSERT INTO skills (user_id, name, level) VALUES
(2, 'HTML/CSS', 'Intermédiaire'),
(2, 'JavaScript', 'Débutant'),
(2, 'PHP', 'Débutant'),
(2, 'SQL', 'Intermédiaire');