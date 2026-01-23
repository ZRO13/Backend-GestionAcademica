
DROP DATABASE IF EXISTS db_gestion_academica;
CREATE DATABASE db_gestion_academica CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_gestion_academica;

CREATE TABLE Rol (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;


CREATE TABLE Usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol_id INT NOT NULL,
    activo BOOLEAN DEFAULT TRUE,
    intentos_fallidos INT DEFAULT 0,
    bloqueado BOOLEAN DEFAULT FALSE,
    fecha_bloqueo TIMESTAMP NULL,
    CONSTRAINT fk_usuario_rol FOREIGN KEY (rol_id) REFERENCES Rol(id) ON UPDATE CASCADE
) ENGINE=InnoDB;


CREATE TABLE Estudiante (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL UNIQUE,
    codigo_estudiante VARCHAR(20) UNIQUE,
    carrera VARCHAR(100),
    semestre INT,
    CONSTRAINT fk_estudiante_usuario 
        FOREIGN KEY (usuario_id) REFERENCES Usuario(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE Docente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL UNIQUE,
    titulo VARCHAR(100),
    CONSTRAINT fk_docente_usuario 
        FOREIGN KEY (usuario_id) REFERENCES Usuario(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;



CREATE TABLE Asignatura (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    codigo VARCHAR(20) UNIQUE,
    creditos INT
) ENGINE=InnoDB;


CREATE TABLE Periodo_Academico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(20) NOT NULL,
    fecha_inicio DATE,
    fecha_fin DATE,
    activo BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;


CREATE TABLE Curso (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asignatura_id INT NOT NULL,
    docente_id INT NOT NULL,
    periodo_id INT NOT NULL,
    CONSTRAINT fk_curso_asignatura FOREIGN KEY (asignatura_id) REFERENCES Asignatura(id),
    CONSTRAINT fk_curso_docente FOREIGN KEY (docente_id) REFERENCES Docente(id),
    CONSTRAINT fk_curso_periodo FOREIGN KEY (periodo_id) REFERENCES Periodo_Academico(id)
) ENGINE=InnoDB;

CREATE TABLE Matricula (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    curso_id INT NOT NULL,
    fecha_matricula DATE,
    CONSTRAINT fk_matricula_estudiante FOREIGN KEY (estudiante_id) REFERENCES Estudiante(id),
    CONSTRAINT fk_matricula_curso FOREIGN KEY (curso_id) REFERENCES Curso(id),
    UNIQUE (estudiante_id, curso_id)
) ENGINE=InnoDB;


CREATE TABLE Nota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula_id INT NOT NULL,
    nota DECIMAL(5,2) NOT NULL,
    observacion VARCHAR(255),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_nota_matricula FOREIGN KEY (matricula_id) REFERENCES Matricula(id)
) ENGINE=InnoDB;
