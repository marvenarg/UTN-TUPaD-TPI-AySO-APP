-- Base de datos del Sistema de Notas
CREATE DATABASE IF NOT EXISTS notasdb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE notasdb;

-- Tabla principal
CREATE TABLE IF NOT EXISTS notas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  alumno VARCHAR(120) NOT NULL,
  materia VARCHAR(120) NOT NULL,
  nota DECIMAL(5,2) NOT NULL,
  fecha DATE NOT NULL,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Ejemplo de datos iniciales
INSERT INTO notas (alumno, materia, nota, fecha)
VALUES
('Juan Pérez', 'Matemática', 8.50, '2025-03-10'),
('Ana López', 'Lengua', 9.00, '2025-03-11'),
('Carlos Díaz', 'Historia', 7.75, '2025-03-12');
