CREATE DATABASE IF NOT EXISTS proyectophp
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE proyectophp;

DROP TABLE IF EXISTS song;
DROP TABLE IF EXISTS album;
DROP TABLE IF EXISTS artist;
DROP TABLE IF EXISTS degree;
DROP TABLE IF EXISTS user;

CREATE TABLE user (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(180) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_user_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE degree (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE artist (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  country VARCHAR(80) NOT NULL,
  debut_year SMALLINT UNSIGNED NOT NULL,
  bio TEXT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE album (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  artist_id INT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  release_year SMALLINT UNSIGNED NOT NULL,
  genre VARCHAR(80) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_album_artist (artist_id),
  CONSTRAINT fk_album_artist
    FOREIGN KEY (artist_id) REFERENCES artist (id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE song (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  album_id INT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  duration_sec SMALLINT UNSIGNED NOT NULL,
  track_number TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  KEY idx_song_album (album_id),
  CONSTRAINT fk_song_album
    FOREIGN KEY (album_id) REFERENCES album (id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO user (id, name, email, phone, password) VALUES
(1, 'Administrador Harmonia', 'admin@harmonia.mx', '7771000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(2, 'Integrante 1', 'integrante1@harmonia.mx', '7771000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(3, 'Integrante 2', 'integrante2@harmonia.mx', '7771000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO degree (id, name, description) VALUES
(1, 'Pop', 'Estilo comercial con estructuras memorables y produccion contemporanea.'),
(2, 'Hip Hop', 'Ritmos urbanos, flow y narrativa lirica.'),
(3, 'Rock', 'Guitarras, energia en vivo y herencia de las decadas clasicas.'),
(4, 'Indie', 'Sonidos independientes con atmosfera intima.'),
(5, 'Latina', 'Pop y balada en espanol con identidad regional.');

INSERT INTO artist (id, name, country, debut_year, bio) VALUES
(1, 'Mandarinas', 'Mexico', 2022, 'Proyecto emergente de pop experimental.'),
(2, 'Travis Scott', 'Estados Unidos', 2013, 'Artista de hip hop y trap con produccion atmosferica.'),
(3, 'Kenia OS', 'Mexico', 2018, 'Cantante de pop urbano y musica en espanol.'),
(4, 'Leon Larregui', 'Mexico', 2001, 'Voz de Zoé y solista de pop psicodelico.'),
(5, 'Kevin Kaarl', 'Mexico', 2019, 'Folk indie con letras intimistas.'),
(6, 'Timbiriche', 'Mexico', 1982, 'Agrupacion historica del pop en espanol.'),
(7, 'Sabrina Carpenter', 'Estados Unidos', 2014, 'Pop contemporaneo con singles globales.'),
(8, 'A$AP Rocky', 'Estados Unidos', 2011, 'Rapero y productor de la escena neoyorquina.'),
(9, 'Billy Idol', 'Reino Unido', 1976, 'Icono del rock y new wave.'),
(10, 'Darviin', 'Mexico', 2021, 'Artista independiente de escena digital.');

INSERT INTO album (id, artist_id, title, release_year, genre) VALUES
(1, 1, 'Mandarinas', 2024, 'Pop'),
(2, 2, 'UTOPIA', 2023, 'Hip Hop'),
(3, 3, 'Morir de Amor', 2024, 'Latina'),
(4, 4, 'Voluma', 2016, 'Indie'),
(5, 5, 'Hasta el Fin Del Mundo', 2020, 'Indie'),
(6, 6, 'Timbiriche VII', 1987, 'Latina'),
(7, 7, 'Short n Sweet', 2024, 'Pop'),
(8, 8, 'TESTING', 2018, 'Hip Hop'),
(9, 9, 'Rebel Yell', 1983, 'Rock'),
(10, 10, 'Mi dios', 2023, 'Indie');

INSERT INTO song (id, album_id, title, duration_sec, track_number) VALUES
(1, 1, 'Mandarinas', 210, 1),
(2, 2, 'MY EYES', 251, 1),
(3, 3, 'Morir de Amor', 198, 1),
(4, 4, 'Brillas', 236, 1),
(5, 5, 'Toda Esta Ciudad', 224, 1),
(6, 6, 'Con Todos Menos Conmigo', 215, 1),
(7, 7, 'Espresso', 175, 1),
(8, 8, 'I Smoked Away My Brain', 193, 1),
(9, 9, 'Eyes Without A Face', 296, 1),
(10, 10, 'Mi dios', 188, 1);
