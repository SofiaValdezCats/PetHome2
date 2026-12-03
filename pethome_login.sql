CREATE DATABASE IF NOT EXISTS pethome_login CHARACTER SET utf8mb4;
USE pethome_login;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  `contraseña` VARCHAR(100) NOT NULL,
  rol ENUM('propietario','veterinario','fundacion','adoptante','administrador') NOT NULL DEFAULT 'propietario'
);

CREATE TABLE IF NOT EXISTS datos_personales (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  apellido VARCHAR(50) NOT NULL,
  correo VARCHAR(100) NOT NULL,
  telefono VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS mascotas (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT(11) NOT NULL,
  nombre VARCHAR(50) NOT NULL,
  especie ENUM('perro','gato','ave','conejo','otro') NOT NULL,
  raza VARCHAR(50),
  sexo ENUM('macho','hembra','desconocido') NOT NULL DEFAULT 'desconocido',
  fecha_nacimiento DATE NULL,
  microchip VARCHAR(20) NULL UNIQUE,
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS vacunas (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  id_mascota INT(11) NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  fecha_aplicacion DATE NOT NULL,
  proxima_dosis DATE NULL,
  lote VARCHAR(100) NULL,
  veterinaria VARCHAR(100) NULL,
  FOREIGN KEY (id_mascota) REFERENCES mascotas(id) ON DELETE CASCADE
);

INSERT IGNORE INTO vacunas (id_mascota, nombre, fecha_aplicacion, proxima_dosis, lote, veterinaria) VALUES
(1,'Rabia','2026-03-10','2027-03-10','L-100','Clínica Bosa'),
(1,'Parvovirus','2025-09-01','2026-09-01','L-200','Clínica Bosa'),
(1,'Moquillo','2026-11-20','2026-12-20','L-300','Veterinaria Felices');
