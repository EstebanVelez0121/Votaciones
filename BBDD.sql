CREATE DATABASE votaciones;
USE votaciones;

CREATE TABLE votantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    ha_votado BOOLEAN DEFAULT FALSE
);

CREATE TABLE candidatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    partido VARCHAR(100),
    votos INT DEFAULT 0
);

CREATE TABLE votos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_votante INT,
    id_candidato INT,
    FOREIGN KEY (id_votante) REFERENCES votantes(id),
    FOREIGN KEY (id_candidato) REFERENCES candidatos(id)
);


INSERT INTO votantes (nombre, correo, ha_votado) VALUES
('Carlos Gómez', 'carlos@gmail.com', 0),
('Laura Martínez', 'laura@gmail.com', 0),
('Pedro Ramírez', 'pedro@gmail.com', 0),
('Ana Torres', 'ana@gmail.com', 0);


INSERT INTO candidatos (nombre, partido, votos) VALUES
('Juan Pérez', 'Partido Azul', 0),
('María Gómez', 'Partido Verde', 0),
('Luis Herrera', 'Partido Rojo', 0);


-- Carlos vota por Juan
INSERT INTO votos (id_votante, id_candidato) VALUES (1, 1);
UPDATE votantes SET ha_votado = 1 WHERE id = 1;
UPDATE candidatos SET votos = votos + 1 WHERE id = 1;

-- Laura vota por María
INSERT INTO votos (id_votante, id_candidato) VALUES (2, 2);
UPDATE votantes SET ha_votado = 1 WHERE id = 2;
UPDATE candidatos SET votos = votos + 1 WHERE id = 2;