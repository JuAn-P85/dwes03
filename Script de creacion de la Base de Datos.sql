CREATE DATABASE IF NOT EXISTS 2627_dwes03;
USE 2627_dwes03;

CREATE TABLE residentes (
    id                  BIGINT UNSIGNED   PRIMARY KEY NOT NULL AUTO_INCREMENT,
    nombre              VARCHAR(40)       NOT NULL,
    apellidos           VARCHAR(80)       NOT NULL,
    habitacion          VARCHAR(6)        NOT NULL,
    fecha_ingreso       DATE              NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE visitas (
    id            BIGINT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT,
    residente_id  BIGINT UNSIGNED NOT NULL,
    solicitante   VARCHAR(120) NOT NULL,
    fecha         DATE         NOT NULL,
    inicio        TIME         NOT NULL,
    fin           TIME         NOT NULL,
    observaciones VARCHAR(200) NOT NULL DEFAULT '',
    CONSTRAINT uq_visitas_residente_fecha
        UNIQUE (residente_id, fecha),
    CONSTRAINT fk_visitas_residente
        FOREIGN KEY (residente_id) REFERENCES residentes (id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuarios (
    id        BIGINT       NOT NULL AUTO_INCREMENT,
    login     VARCHAR(45)  NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,
    rol       ENUM('ADMIN', 'STAFF') NOT NULL DEFAULT 'STAFF',
    PRIMARY KEY (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;


INSERT INTO residentes
    (id, nombre, apellidos, habitacion, fecha_ingreso)
VALUES
(1, 'Remedios', 'Alcántara Vives', '101', '2023-03-14'),
(2, 'Anselmo', 'Bermúdez Gallego', '102', '2024-01-09'),
(3, 'Práxedes', 'Cifuentes Oliva', '103', '2022-11-02'),
(4, 'Consuelo', 'Esquivel Ramos', '104', '2025-06-21'),
(5, 'Ovidio', 'Fandiño Cortés', '105', '2021-09-30'),
(6, 'Herminia', 'Grimaldos Peña', '106', '2024-05-17'),
(7, 'Nicomedes', 'Hurtado Cabezas', '107', '2023-08-08');

INSERT INTO visitas
    (residente_id, solicitante, fecha, inicio, fin, observaciones)
VALUES
(3, 'Lucía Alcántara Ruiz', '2026-10-02', '18:15', '19:15', ''),
(5, 'Tomás Bermúdez Soto', '2026-09-23', '11:15', '12:30', ''),
(7, 'Tomás Bermúdez Soto', '2026-09-23', '10:30', '11:15', 'Trae la merienda'),
(7, 'Marina Cifuentes Lara', '2026-09-13', '10:45', '11:30', 'Trae la merienda'),
(6, 'Santiago Ruiz Valbuena', '2026-09-25', '18:00', '19:15', ''),
(1, 'Lucía Alcántara Ruiz', '2026-09-17', '18:15', '19:30', 'Trae la merienda'),
(6, 'Marina Cifuentes Lara', '2026-09-26', '10:30', '11:30', ''),
(5, 'Tomás Bermúdez Soto', '2026-10-02', '11:15', '12:15', ''),
(2, 'Santiago Ruiz Valbuena', '2026-09-13', '10:45', '11:30', ''),
(1, 'Lucía Alcántara Ruiz', '2026-09-29', '11:15', '12:30', ''),
(5, 'Tomás Bermúdez Soto', '2026-09-26', '10:30', '11:30', ''),
(4, 'Marina Cifuentes Lara', '2026-09-09', '10:30', '11:45', 'Trae la merienda'),
(2, 'Santiago Ruiz Valbuena', '2026-09-25', '17:30', '18:15', 'Trae la merienda'),
(1, 'Santiago Ruiz Valbuena', '2026-09-13', '10:45', '11:30', 'Trae la merienda'),
(7, 'Lucía Alcántara Ruiz', '2026-09-11', '11:00', '12:15', 'Trae la merienda'),
(7, 'Marina Cifuentes Lara', '2026-09-10', '18:15', '19:30', ''),
(3, 'Lucía Alcántara Ruiz', '2026-09-15', '11:15', '12:00', ''),
(6, 'Tomás Bermúdez Soto', '2026-09-13', '11:15', '12:30', ''),
(1, 'Lucía Alcántara Ruiz', '2026-09-11', '10:30', '11:30', 'Trae la merienda'),
(2, 'Lucía Alcántara Ruiz', '2026-09-24', '10:30', '11:45', ''),
(2, 'Tomás Bermúdez Soto', '2026-09-18', '17:45', '19:00', 'Trae la merienda'),
(7, 'Marina Cifuentes Lara', '2026-09-12', '10:30', '11:30', 'Trae la merienda'),
(3, 'Marina Cifuentes Lara', '2026-09-25', '11:00', '12:00', 'Trae la merienda'),
(1, 'Santiago Ruiz Valbuena', '2026-09-22', '11:15', '12:00', ''),
(1, 'Santiago Ruiz Valbuena', '2026-10-03', '10:30', '11:15', ''),
(4, 'Tomás Bermúdez Soto', '2026-09-11', '10:45', '11:45', ''),
(5, 'Santiago Ruiz Valbuena', '2026-09-11', '11:15', '12:15', ''),
(5, 'Santiago Ruiz Valbuena', '2026-09-12', '10:30', '11:30', ''),
(3, 'Lucía Alcántara Ruiz', '2026-09-30', '18:00', '19:15', 'Trae la merienda'),
(7, 'Tomás Bermúdez Soto', '2026-09-14', '11:15', '12:15', ''),
(2, 'Lucía Alcántara Ruiz', '2026-09-21', '11:00', '11:45', ''),
(2, 'Santiago Ruiz Valbuena', '2026-09-22', '17:30', '18:15', ''),
(4, 'Marina Cifuentes Lara', '2026-09-18', '11:00', '12:15', 'Salida larga'),
(6, 'Tomás Bermúdez Soto', '2026-09-24', '12:30', '17:30', 'Comida fuera');

INSERT INTO usuarios
    (id, login, password, rol)
VALUES
(1, 'admin',  SHA2(CONCAT(REVERSE('admin'),  '_dwes03_salt_', REVERSE('123')), 256), 'ADMIN'),
(2, 'maria',  SHA2(CONCAT(REVERSE('maria'),  '_dwes03_salt_', REVERSE('abc')), 256), 'ADMIN'),
(3, 'juan',   SHA2(CONCAT(REVERSE('juan'),   '_dwes03_salt_', REVERSE('123')), 256), 'STAFF'),
(4, 'ana',    SHA2(CONCAT(REVERSE('ana'),    '_dwes03_salt_', REVERSE('abc')), 256), 'STAFF'),
(5, 'carlos', SHA2(CONCAT(REVERSE('carlos'), '_dwes03_salt_', REVERSE('123')), 256), 'STAFF');