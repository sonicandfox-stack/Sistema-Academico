DROP DATABASE IF EXISTS cca_bd;
CREATE DATABASE cca_bd;
USE cca_bd;

CREATE TABLE Carrera (
    id_carrera INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE Docente (
    id_docente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100) UNIQUE
);

CREATE TABLE Estudiante (
    id_estudiante INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100) UNIQUE,
    direccion VARCHAR(150),
    id_carrera INT NOT NULL,
    FOREIGN KEY (id_carrera) REFERENCES Carrera(id_carrera)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE Materia (
    id_materia INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    id_carrera INT NOT NULL,
    FOREIGN KEY (id_carrera) REFERENCES Carrera(id_carrera)
        ON DELETE RESTRICT ON UPDATE CASCADE
);
ALTER TABLE Estudiante ADD COLUMN materias_electivas TEXT NULL;
-- Ejemplo: "3,5,7" (IDs de materias electivas)
CREATE TABLE Grupo (
    id_grupo INT AUTO_INCREMENT PRIMARY KEY,
    num_grupo INT NOT NULL,
    ciclo VARCHAR(20) NOT NULL,         
    fecha_inicio DATE,
    fecha_fin DATE,
    id_materia INT NOT NULL,
    id_docente INT NOT NULL,
    FOREIGN KEY (id_materia) REFERENCES Materia(id_materia)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_docente) REFERENCES Docente(id_docente)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    UNIQUE KEY uk_grupo (id_materia, num_grupo, ciclo)
);

-- Tabla de inscripción (solo vincula estudiante con grupo)
CREATE TABLE Inscripcion (
    id_inscripcion INT AUTO_INCREMENT PRIMARY KEY,
    fecha_inscripcion DATE DEFAULT (CURRENT_DATE),
    id_grupo INT NOT NULL,
    id_estudiante INT NOT NULL,
    FOREIGN KEY (id_grupo) REFERENCES Grupo(id_grupo)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_estudiante) REFERENCES Estudiante(id_estudiante)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    UNIQUE KEY uk_inscripcion (id_grupo, id_estudiante)
);

-- Tabla para registrar TODAS las calificaciones individuales
CREATE TABLE Calificacion (
    id_calificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_inscripcion INT NOT NULL,
    nombre_actividad VARCHAR(100) NOT NULL,   
    nota DECIMAL(5,2) NOT NULL CHECK (nota >= 0 AND nota <= 10),  
    fecha_registro DATE DEFAULT (CURRENT_DATE),
    FOREIGN KEY (id_inscripcion) REFERENCES Inscripcion(id_inscripcion)
        ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE VIEW Vista_Promedio_Inscripcion AS
SELECT 
    i.id_inscripcion,
    e.nombre AS estudiante,
    e.apellido,
    m.nombre AS materia,
    g.num_grupo,
    g.ciclo,

    AVG(c.nota) AS promedio,
    COUNT(c.id_calificacion) AS total_notas
FROM Inscripcion i
JOIN Estudiante e ON i.id_estudiante = e.id_estudiante
JOIN Grupo g ON i.id_grupo = g.id_grupo
JOIN Materia m ON g.id_materia = m.id_materia
LEFT JOIN Calificacion c ON i.id_inscripcion = c.id_inscripcion
GROUP BY i.id_inscripcion, e.nombre, e.apellido, m.nombre, g.num_grupo, g.ciclo;

/* Carreras */
INSERT INTO Carrera (nombre) VALUES
('Ingeniería en Sistemas'),
('Administración de Empresas'),
('Contaduría Pública');

/* Docentes */
INSERT INTO Docente (nombre, apellido, telefono, email) VALUES
('Carlos', 'López', '12345678', 'carlos@uca.edu'),
('María', 'Gómez', '87654321', 'maria@uca.edu'),
('Luis', 'Martínez', '78945612', 'luis@uca.edu');

/* Estudiantes */
INSERT INTO Estudiante (nombre, apellido, telefono, email, direccion, id_carrera) VALUES
('Miguel', 'Herrera', '11112222', 'migue@mail.com', 'Izalco', 1),
('Luis', 'Henrique', '22223333', 'luis@mail.com', 'Izalco', 1),
('Marlon', 'Garay', '33334444', 'marlon@mail.com', 'Izalco', 2),
('Josue', 'Sion', '44445555', 'sion@mail.com', 'Izalco', 3);

/* Materias */
INSERT INTO Materia (nombre, id_carrera) VALUES
('Base de Datos', 1),
('Programación', 1),
('Contabilidad I', 3),
('Administración I', 2);

/* Grupos */
INSERT INTO Grupo (num_grupo, ciclo, fecha_inicio, fecha_fin, id_materia, id_docente) VALUES
(1, '2025-01', '2025-01-10', '2025-06-10', 1, 1),
(2, '2025-01', '2025-01-10', '2025-06-10', 2, 2),
(3, '2025-01', '2025-01-10', '2025-06-10', 3, 3),
(4, '2025-01', '2025-01-10', '2025-06-10', 4, 1);

/* Inscripciones */
INSERT INTO Inscripcion (id_grupo, id_estudiante) VALUES
(1, 1),   
(2, 2),   
(3, 3),   
(4, 4),    
(1, 2);  

-- Registrar varias notas para la inscripción de Ana en Base de Datos
INSERT INTO Calificacion (id_inscripcion, nombre_actividad, nota) VALUES
(1, 'Examen Parcial I', 8.5),
(1, 'Tarea 1', 9.0),
(1, 'Proyecto', 7.5),
(1, 'Examen Final', 8.0);

SELECT e.nombre, e.apellido, c.nombre AS carrera
FROM Estudiante e
INNER JOIN Carrera c ON e.id_carrera = c.id_carrera;

SELECT * FROM Vista_Promedio_Inscripcion;

SELECT e.nombre, e.apellido, g.num_grupo, g.ciclo
FROM Inscripcion i
JOIN Estudiante e ON i.id_estudiante = e.id_estudiante
JOIN Grupo g ON i.id_grupo = g.id_grupo
WHERE g.id_materia = 1;


ALTER TABLE Docente 
ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT '123456';

-- Actualiza las contraseñas de los docentes que ya tienes
UPDATE Docente SET password = '123456' WHERE email = 'carlos@uca.edu';
UPDATE Docente SET password = '123456' WHERE email = 'maria@uca.edu';
UPDATE Docente SET password = '123456' WHERE email = 'luis@uca.edu';

-- Crea el Director (si no existe)
INSERT INTO Docente (nombre, apellido, telefono, email, password) 
VALUES ('Admin', 'Director', '00000000', 'director@uca.edu', 'admin123')
ON DUPLICATE KEY UPDATE password = 'admin123';   

-- 🔒 Evitar doble inscripción en misma materia y ciclo
DROP TRIGGER IF EXISTS trg_no_doble_inscripcion;

DELIMITER $$

CREATE TRIGGER trg_no_doble_inscripcion
BEFORE INSERT ON Inscripcion
FOR EACH ROW
BEGIN
    DECLARE v_materia INT;
    DECLARE v_ciclo VARCHAR(20);
    DECLARE existe INT;

    -- Obtener materia y ciclo del grupo nuevo
    SELECT id_materia, ciclo 
    INTO v_materia, v_ciclo
    FROM Grupo
    WHERE id_grupo = NEW.id_grupo;

    -- Verificar si ya existe inscripción en esa materia y ciclo
    SELECT COUNT(*) INTO existe
    FROM Inscripcion i
    JOIN Grupo g ON i.id_grupo = g.id_grupo
    WHERE i.id_estudiante = NEW.id_estudiante
    AND g.id_materia = v_materia
    AND g.ciclo = v_ciclo;

    IF existe > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El estudiante ya está inscrito en esta materia en este ciclo';
    END IF;

END$$

DELIMITER ;

CREATE TABLE programacion_backup (
    id INT AUTO_INCREMENT PRIMARY KEY,
    frecuencia VARCHAR(20),
    hora TIME,
    ultimo_respaldo DATETIME
);