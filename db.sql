-- DDL per il database my_bosco
-- Usato da new_index.php

CREATE DATABASE IF NOT EXISTS my_bosco
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE my_bosco;

CREATE TABLE IF NOT EXISTS contatti (
    id        INT          NOT NULL AUTO_INCREMENT,
    nome      VARCHAR(50)  NOT NULL,
    cognome   VARCHAR(50)  NOT NULL,
    telefono  VARCHAR(20)  DEFAULT NULL,
    email     VARCHAR(100) DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dati di esempio
INSERT INTO contatti (nome, cognome, telefono, email) VALUES
    ('Mario',  'Rossi',   '333-1234567', 'mario.rossi@example.com'),
    ('Anna',   'Verdi',   '347-9876543', 'anna.verdi@example.com'),
    ('Luca',   'Bianchi', '320-1112233', 'luca.bianchi@example.com'),
    ('Sofia',  'Ferrari', '366-4455667', 'sofia.ferrari@example.com');
