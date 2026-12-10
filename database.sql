CREATE DATABASE IF NOT EXISTS workspace_iut;

USE workspace_iut;

CREATE USER IF NOT EXISTS 'workspace_user'@'localhost'
IDENTIFIED WITH caching_sha2_password BY 'mdpSOLID!';

GRANT ALL PRIVILEGES ON workspace_iut.*
TO 'workspace_user'@'localhost';

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE espaces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    capacite INT NOT NULL,
    tarif_horaire DECIMAL(10, 2) NOT NULL,
    equipements VARCHAR(255)
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    espace_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    date_reservation DATE NOT NULL,
    duree INT NOT NULL,
    options VARCHAR(255),
    prix_total DECIMAL(10, 2) NOT NULL,

    CONSTRAINT fk_reservation_espace
        FOREIGN KEY (espace_id)
        REFERENCES espaces(id),

    CONSTRAINT fk_reservation_utilisateur
        FOREIGN KEY (utilisateur_id)
        REFERENCES users(id)
);

INSERT INTO espaces (nom, capacite, tarif_horaire, equipements)
VALUES
('R50', 8, 15.00, 'Écran, vidéoprojecteur, tableau blanc'),
('208', 1, 8.00, 'Bureau, chaise, Wi-Fi'),
('R46', 20, 35.00, 'Vidéoprojecteur, microphones, Wi-Fi'),
('R52', 10, 20.00, 'Tables, chaises, tableau blanc, Wi-Fi');
