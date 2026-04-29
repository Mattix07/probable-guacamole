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
    ('Mario',  'Rossi',     '333-1234567', 'mario.rossi@example.com'),
    ('Anna',   'Verdi',     '347-9876543', 'anna.verdi@example.com'),
    ('Luca',   'Bianchi',   '320-1112233', 'luca.bianchi@example.com'),
    ('Sofia',  'Ferrari',   '366-4455667', 'sofia.ferrari@example.com'),
    ('Giulia', 'Romano',    '349-2233445', 'giulia.romano@example.com'),
    ('Marco',  'Gallo',     '328-5566778', 'marco.gallo@example.com'),
    ('Elena',  'Costa',     '335-7788990', 'elena.costa@example.com'),
    ('Davide', 'Fontana',   '340-1122334', 'davide.fontana@example.com'),
    ('Chiara', 'Moretti',   '346-9988776', 'chiara.moretti@example.com'),
    ('Simone', 'Greco',     '331-6677889', 'simone.greco@example.com'),
    ('Alessia','Bruno',     '342-5544332', 'alessia.bruno@example.com'),
    ('Francesco','Lombardi','348-1212121', 'francesco.lombardi@example.com'),
    ('Martina','Barbieri',  '329-3434343', 'martina.barbieri@example.com'),
    ('Andrea', 'Santoro',   '337-5656565', 'andrea.santoro@example.com'),
    ('Valentina','Marino',  '345-7878787', 'valentina.marino@example.com'),
    ('Matteo', 'De Luca',   '338-1010101', 'matteo.deluca@example.com'),
    ('Sara',   'Riva',      '334-2020202', 'sara.riva@example.com'),
    ('Paolo',  'Testa',     '336-3030303', 'paolo.testa@example.com'),
    ('Irene',  'Fabbri',    '339-4040404', 'irene.fabbri@example.com'),
    ('Giorgio','Orlando',   '330-5050505', 'giorgio.orlando@example.com'),
    ('Beatrice','Serra',    '343-6060606', 'beatrice.serra@example.com'),
    ('Stefano','Villa',     '344-7070707', 'stefano.villa@example.com'),
    ('Laura',  'Grassi',    '332-8080808', 'laura.grassi@example.com'),
    ('Riccardo','Pellegrini','341-9090909','riccardo.pellegrini@example.com'),
    ('Federica','Caruso',   '347-1110001', 'federica.caruso@example.com'),
    ('Alberto','Longo',     '320-2220002', 'alberto.longo@example.com'),
    ('Noemi',  'Conti',     '366-3330003', 'noemi.conti@example.com'),
    ('Claudio','Leone',     '349-4440004', 'claudio.leone@example.com'),
    ('Marta',  'Gentile',   '328-5550005', 'marta.gentile@example.com'),
    ('Daniele','Rinaldi',   '335-6660006', 'daniele.rinaldi@example.com'),
    ('Silvia', 'Colombo',   '340-7770007', 'silvia.colombo@example.com'),
    ('Emanuele','Martini',  '346-8880008', 'emanuele.martini@example.com'),
    ('Roberta','Silvestri', '331-9990009', 'roberta.silvestri@example.com'),
    ('Gabriele','Coppola',  '342-1230000', 'gabriele.coppola@example.com'),
    ('Serena', 'Fiore',     '348-2340001', 'serena.fiore@example.com'),
    ('Fabio',  'De Santis', '329-3450002', 'fabio.desantis@example.com'),
    ('Elisa',  'Parisi',    '337-4560003', 'elisa.parisi@example.com'),
    ('Nicola', 'Ferraro',   '345-5670004', 'nicola.ferraro@example.com'),
    ('Arianna','Amato',     '338-6780005', 'arianna.amato@example.com'),
    ('Tommaso','Bellini',   '334-7890006', 'tommaso.bellini@example.com'),
    ('Camilla','Sanna',     '336-8900007', 'camilla.sanna@example.com'),
    ('Pietro', 'Farina',    '339-9010008', 'pietro.farina@example.com'),
    ('Veronica','Ruggiero', '330-0120009', 'veronica.ruggiero@example.com'),
    ('Diego',  'Bianco',    '343-1110000', 'diego.bianco@example.com'),
    ('Caterina','Grillo',   '344-2220001', 'caterina.grillo@example.com'),
    ('Enrico', 'Neri',      '332-3330002', 'enrico.neri@example.com'),
    ('Gloria', 'Piras',     '341-4440003', 'gloria.piras@example.com'),
    ('Samuele','Benedetti', '347-5550004', 'samuele.benedetti@example.com'),
    ('Angela', 'Rossetti',  '320-6660005', 'angela.rossetti@example.com'),
    ('Lorenzo','Palmieri',  '366-7770006', 'lorenzo.palmieri@example.com');