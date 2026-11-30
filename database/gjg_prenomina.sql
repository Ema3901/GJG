-- ==========================================================================
--  GJG Soluciones Empresariales - Prenómina y Vacantes
--  MySQL (XAMPP).  phpMyAdmin -> Importar -> este archivo -> Continuar
-- ==========================================================================

DROP DATABASE IF EXISTS gjg_prenomina;
CREATE DATABASE gjg_prenomina CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gjg_prenomina;

-- Usuarios administrativos
CREATE TABLE usuarios (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  nombre   VARCHAR(100) NOT NULL,
  usuario  VARCHAR(50)  NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Personal operativo
CREATE TABLE empleados (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  numero   VARCHAR(20)   NOT NULL UNIQUE,
  nombre   VARCHAR(150)  NOT NULL,
  puesto   VARCHAR(80)   NOT NULL,
  planta   VARCHAR(100)  NULL,
  salario  DECIMAL(10,2) NOT NULL,
  activo   TINYINT(1)    NOT NULL DEFAULT 1
);

-- Semanas de pago
CREATE TABLE periodos (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  inicio  DATE NOT NULL UNIQUE,
  fin     DATE NOT NULL,
  cerrado TINYINT(1) NOT NULL DEFAULT 0,
  tiempo_ms DECIMAL(10,3) NULL COMMENT 'Tiempo del cálculo en WebAssembly'
);

-- Captura (incidencias) + resultado del cálculo, una fila por empleado y semana
CREATE TABLE prenomina (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  periodo_id   INT NOT NULL,
  empleado_id  INT NOT NULL,
  -- captura
  dias         DECIMAL(3,1)  NOT NULL DEFAULT 6,
  faltas       DECIMAL(3,1)  NOT NULL DEFAULT 0,
  retardos     INT           NOT NULL DEFAULT 0,
  horas_extra  DECIMAL(5,2)  NOT NULL DEFAULT 0,
  domingos     INT           NOT NULL DEFAULT 0,
  festivos     INT           NOT NULL DEFAULT 0,
  deducciones  DECIMAL(10,2) NOT NULL DEFAULT 0,
  -- resultado (lo llena el módulo WebAssembly)
  dias_pagados DECIMAL(3,1)  NULL,
  extras       DECIMAL(10,2) NULL,
  bonos        DECIMAL(10,2) NULL,
  percepciones DECIMAL(10,2) NULL,
  neto         DECIMAL(10,2) NULL,
  UNIQUE KEY (periodo_id, empleado_id),
  FOREIGN KEY (periodo_id)  REFERENCES periodos(id)  ON DELETE CASCADE,
  FOREIGN KEY (empleado_id) REFERENCES empleados(id) ON DELETE CASCADE
);

-- Vacantes publicadas en el sitio
CREATE TABLE vacantes (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  titulo      VARCHAR(120) NOT NULL,
  planta      VARCHAR(100) NULL,
  turno       VARCHAR(50)  NULL,
  sueldo      VARCHAR(80)  NULL,
  descripcion TEXT NOT NULL,
  imagen      VARCHAR(50)  NOT NULL DEFAULT 'inspeccion.jpg',
  activa      TINYINT(1)   NOT NULL DEFAULT 1
);

-- Candidatos que se postulan
CREATE TABLE postulaciones (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  vacante_id INT NOT NULL,
  nombre     VARCHAR(150) NOT NULL,
  telefono   VARCHAR(20)  NOT NULL,
  mensaje    TEXT NULL,
  fecha      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (vacante_id) REFERENCES vacantes(id) ON DELETE CASCADE
);

-- ==========================================================================
--  Datos de ejemplo
-- ==========================================================================

-- Usuario: admin  /  Contraseña: admin123
INSERT INTO usuarios (nombre, usuario, password) VALUES
('Administrador', 'admin', '$2y$10$lrLMes/tGdgulQN1qv5dNOblj48GpysvEIPQTI0uBlv5VLQTXX56e');

INSERT INTO empleados (numero, nombre, puesto, planta, salario) VALUES
('GJG-001', 'Juan Pérez López',     'Inspector de calidad',  'Planta Norte', 315.04),
('GJG-002', 'María González Ruiz',  'Operador de sorteo',    'Planta Norte', 315.04),
('GJG-003', 'Carlos Hernández Soto','Operador de retrabajo', 'Planta Sur',   330.00),
('GJG-004', 'Ana Martínez Cruz',    'Líder de línea',        'Planta Sur',   420.00),
('GJG-005', 'Luis Ramírez Torres',  'Operador de sorteo',    'Parque Colonial', 315.04);

INSERT INTO periodos (inicio, fin) VALUES ('2026-11-02', '2026-11-08');

INSERT INTO prenomina (periodo_id, empleado_id, dias, faltas, retardos, horas_extra, domingos, festivos, deducciones) VALUES
(1, 1, 6, 0, 0, 4,  0, 0, 0),
(1, 2, 5, 1, 1, 0,  0, 0, 200),
(1, 3, 6, 0, 0, 12, 1, 0, 0),
(1, 4, 6, 0, 3, 2,  0, 0, 0),
(1, 5, 4, 2, 0, 0,  0, 0, 0);

INSERT INTO vacantes (titulo, planta, turno, sueldo, descripcion, imagen) VALUES
('Inspector de calidad', 'Planta Norte', 'Primer turno', '$2,200 semanales',
 'Inspección visual de piezas industriales y llenado de reportes de calidad. Secundaria terminada, disponibilidad inmediata.', 'inspeccion.jpg'),
('Operador de retrabajo', 'Planta Sur', 'Segundo turno', '$2,300 semanales',
 'Retrabajo de componentes con imperfecciones conforme a instrucciones de trabajo. Mayor de 18 años.', 'retrabajo.jpg'),
('Operador de sorteo', 'Varias plantas', 'Rotativo', '$2,200 semanales',
 'Filtrado y sorteo de material en plantas cliente de la región. Disponibilidad para rolar turnos.', 'sorteo.jpg');
