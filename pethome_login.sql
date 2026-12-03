CREATE DATABASE IF NOT EXISTS login_db CHARACTER SET utf8mb4;
USE pethome_login;

CREATE TABLE usuarios (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  `contraseña` VARCHAR(100) NOT NULL,
  rol ENUM('propietario','veterinario','fundacion','adoptante','administrador') NOT NULL DEFAULT 'propietario'
);

CREATE TABLE datos_personales (
  id INT(11) AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  apellido VARCHAR(50) NOT NULL,
  correo VARCHAR(100) NOT NULL,
  telefono VARCHAR(20) NOT NULL
);
