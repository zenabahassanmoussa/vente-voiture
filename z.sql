-- Créer la base de données
CREATE DATABASE IF NOT EXISTS automarket;
USE automarket;

-- Table véhicules
CREATE TABLE voitures (
  id INT AUTO_INCREMENT PRIMARY KEY,
  modele VARCHAR(100),
  prix DECIMAL(10, 2),
  image TEXT,
  categorie ENUM('Neuf', 'Occasion', 'Électrique') NOT NULL
);

-- Table utilisateurs clients
CREATE TABLE clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100),
  email VARCHAR(100),
  mot_de_passe VARCHAR(255)
);

-- Table messages envoyés par les clients
CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100),
  email VARCHAR(100),
  message TEXT,
  reponse TEXT DEFAULT NULL,
  date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des achats (optionnel)
CREATE TABLE achats (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_client INT,
  id_voiture INT,
  date_achat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_client) REFERENCES clients(id),
  FOREIGN KEY (id_voiture) REFERENCES voitures(id)
);

-- Table des administrateurs (si tu veux un login admin)
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50),
  mot_de_passe VARCHAR(255)
);
CREATE TABLE reponses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message_id INT,
    admin_id INT,
    contenu TEXT,
    date_reponse DATETIME,
    FOREIGN KEY (message_id) REFERENCES messages(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS achats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    voiture_id INT,
    date_achat DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id),
    FOREIGN KEY (voiture_id) REFERENCES voitures(id)
);


-- Insertion des voitures (exemples, tu peux adapter et compléter selon ton JS)
INSERT INTO voitures (marque, modele, prix, categorie_id, image) VALUES
('Peugeot', '208', 18000000, 1, 'images/lam5.jpeg'),
('Renault', 'Captur', 20000000, 1, 'images/9elec.jpeg'),
('Volkswagen', 'Golf 8', 2500000, 1, 'images/12ele.jpeg'),
('Toyota', 'Yaris 2023', 19000000, 1, 'images/7elec.jpeg'),
('Citroën', 'C3', 17000000, 1, 'images/10elec.jpeg'),
('Ford', 'Puma', 21000000, 1, 'images/12ele.jpeg'),
('Dacia', 'Duster', 16000000, 1, 'images/occ.jpeg'),
('Hyundai', 'i20', 1850000000, 1, 'images/occa9.jpeg'),
('Nissan', 'Micra', 17500000, 1, 'images/u7.jpeg'),
('Kia', 'Rio', 17900000, 1, 'images/u13.jpeg'),

('Audi', 'A3 2016', 14000000, 2, 'images/u9.jpeg'),
('BMW', 'Série 1 2017', 15000000, 2, 'images/u12.jpeg'),
('Ford', 'Fiesta 2018', 95000000, 2, 'images/u14.jpeg'),
('Opel', 'Corsa 2015', 78000000, 2, 'images/kiyaocc.jpeg'),
('Renault', 'Clio 2014', 82000000, 2, 'images/2.jpeg'),
('Fiat', 'Panda 2013', 60000000, 2, 'images/sans-titre.jpeg'),
('Seat', 'Ibiza 2016', 88000000, 2, 'images/images.jpeg'),
('Skoda', 'Fabia 2017', 92000000, 2, 'images/automark-6.jpg'),
('Mazda', '2 2015', 85000000, 2, 'images/automark-62.jpeg'),
('Chevrolet', 'Spark 2012', 54000000, 2, 'images/z.jpeg'),

('BMW', 'Model 3', 38000000, 3, 'images/u7.jpeg'),
('Kia', 'ZOE', 22000000, 3, 'images/u6.jpeg'),
('Peugeot', 'e-208', 24000000, 3, 'images/u4.jpeg'),
('Nissan', 'Leaf', 21000000, 3, 'images/u3.jpeg'),
('Hyundai', 'Kona Electric', 29000000, 3, 'images/sans-titre.jpeg'),
('Lamborghini', 'e-Niro', 27500000, 3, 'images/lam10.jpeg'),
('BMW', 'i3', 26000000, 3, 'images/lam11.jpeg'),
('Volkswagen', 'ID.3', 32000000, 3, 'images/lam13.jpeg'),
('Mini', 'Cooper SE', 31000000, 3, 'images/kiyaocca.jpeg'),
('Dacia', 'Spring', 16000000, 3, 'images/kiyaoccaa.jpeg'),
('Tesla', 'Model 3', 38000000, 3, 'images/12ele.jpeg'),
('Renault', 'ZOE', 22000000, 3, 'images/13elec.jpeg'),
('Peugeot', 'e-208', 24000000, 3, 'images/1elec.jpeg');
