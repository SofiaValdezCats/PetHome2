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
  nombre VARCHAR(100) NOT NULL,
  especie VARCHAR(30) NOT NULL,
  raza VARCHAR(100) NULL,
  sexo VARCHAR(20) NOT NULL DEFAULT 'desconocido',
  fecha_nacimiento DATE NULL,
  microchip VARCHAR(50) NULL UNIQUE,
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS vacunas (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  id_mascota INT(11) NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  fecha_aplicacion DATE NOT NULL,
  proxima_dosis DATE NULL,
  lote VARCHAR(50) NULL,
  veterinaria VARCHAR(100) NULL,
  FOREIGN KEY (id_mascota) REFERENCES mascotas(id) ON DELETE CASCADE
);

-- Datos de prueba iniciales (usuario: lina / contraseña: Lina1234!)
INSERT IGNORE INTO usuarios (id, usuario, `contraseña`, rol) VALUES
  (1, 'lina', '$2y$10$Zx9/nVravOW71j//cd5EnO/DUlMKi/8d3u6/OtRtwVHVve57WZHdu', 'propietario');

INSERT IGNORE INTO datos_personales (id, nombre, apellido, correo, telefono) VALUES
  (1, 'Lina', 'Gómez', 'lina@pethome.co', '3001234567');

INSERT IGNORE INTO mascotas (id, id_usuario, nombre, especie, raza, sexo, fecha_nacimiento, microchip) VALUES
  (1, 1, 'Luna', 'perro', 'Criollo', 'hembra', '2023-05-14', 'MC-001'),
  (2, 1, 'Milo', 'gato', 'Siamés', 'macho', '2024-02-20', 'MC-002');

INSERT IGNORE INTO vacunas (id, id_mascota, nombre, fecha_aplicacion, proxima_dosis, lote, veterinaria) VALUES
  (1, 1, 'Rabia', '2026-03-10', '2027-03-10', 'L-100', 'Clínica Bosa'),
  (2, 1, 'Parvovirus', '2025-09-01', '2026-09-01', 'L-200', 'Clínica Bosa'),
  (3, 1, 'Moquillo', '2026-11-20', '2026-12-20', 'L-300', 'Veterinaria Felices'),
  (4, 2, 'Triple Felina', '2026-06-15', '2027-06-15', 'L-400', 'Clínica Bosa');
