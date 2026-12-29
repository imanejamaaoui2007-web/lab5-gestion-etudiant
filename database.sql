CREATE DATABASE IF NOT EXISTS gestion_etudiants
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestion_etudiants;

CREATE TABLE IF NOT EXISTS students (
  id        INT           NOT NULL AUTO_INCREMENT,
  code      VARCHAR(20)   NOT NULL,
  firstname VARCHAR(50)   NOT NULL,
  lastname  VARCHAR(50)   NOT NULL,
  email     VARCHAR(100)  NOT NULL,
  program   VARCHAR(50)   NOT NULL,
  grade     DECIMAL(4,2)  NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_students_code  (code),
  UNIQUE KEY uq_students_email (email),
  CONSTRAINT chk_students_grade CHECK (grade BETWEEN 0 AND 20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO students (code, firstname, lastname, email, program, grade) VALUES
('ET001', 'Amine',   'Alami',    'amine@example.com',   'GI',    15.50),
('ET002', 'Salma',   'Bennani',  'salma@example.com',   'GI',     8.50),
('ET003', 'Youssef', 'Amrani',   'youssef@example.com', 'ISITW', 13.00),
('ET004', 'Sara',    'Idrissi',  'sara@example.com',    'ISITW', 16.00),
('ET005', 'Omar',    'Mansouri', 'omar@example.com',    'GI',     7.00),
('ET006', 'Imane',   'Berrada',  'imane@example.com',   'ISITW', 13.50);