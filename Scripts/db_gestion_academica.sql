-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-02-2026 a las 23:58:48
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `db_gestion_academica`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_docentes_completo` ()   BEGIN
    SELECT 
        d.id AS docente_id,
        u.nombre AS nombre_usuario,
        u.email AS email_usuario,
        d.codigo_docente,
        dep.nombre AS nombre_departamento,
        GROUP_CONCAT(t.nombre SEPARATOR ', ') AS titulos
    FROM docente d
    INNER JOIN usuario u ON d.usuario_id = u.id
    INNER JOIN departamentos dep ON d.id_departamento = dep.id_departamento
    LEFT JOIN docente_titulo dt ON d.id = dt.id_docente
    LEFT JOIN titulos t ON dt.id_titulo = t.id_titulo
    GROUP BY d.id, u.nombre, u.email, d.codigo_docente, dep.nombre
    ORDER BY d.id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_estudiante_crear` (IN `p_usuario_id` INT, IN `p_codigo_estudiante` VARCHAR(20), IN `p_carrera` VARCHAR(100), IN `p_semestre` INT)   BEGIN
    IF EXISTS (
        SELECT 1 FROM estudiante WHERE usuario_id = p_usuario_id
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El usuario ya está registrado como estudiante';
    END IF;

    INSERT INTO estudiante (
        usuario_id,
        codigo_estudiante,
        carrera,
        semestre
    )
    VALUES (
        p_usuario_id,
        p_codigo_estudiante,
        p_carrera,
        p_semestre
    );
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_usuario_autenticar` (IN `p_email` VARCHAR(100), IN `p_password` VARCHAR(255))   BEGIN
    DECLARE v_id INT;
    DECLARE v_pass_db VARCHAR(255);
    DECLARE v_bloqueado BOOLEAN;
    DECLARE v_intentos INT;

    SELECT id, password, bloqueado, intentos_fallidos
    INTO v_id, v_pass_db, v_bloqueado, v_intentos
    FROM Usuario
    WHERE email = p_email
    LIMIT 1;

    IF v_id IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Usuario no encontrado';
    ELSEIF v_bloqueado = TRUE THEN
        SIGNAL SQLSTATE '45001' SET MESSAGE_TEXT = 'Cuenta bloqueada';
    ELSEIF v_pass_db <> p_password THEN
        UPDATE Usuario
        SET intentos_fallidos = intentos_fallidos + 1
        WHERE id = v_id;

        IF (v_intentos + 1) >= 3 THEN
            UPDATE Usuario
            SET bloqueado = TRUE, fecha_bloqueo = NOW()
            WHERE id = v_id;
        END IF;

        SIGNAL SQLSTATE '45002' SET MESSAGE_TEXT = 'Clave incorrecta';
    ELSE
        UPDATE Usuario
        SET intentos_fallidos = 0, fecha_bloqueo = NULL
        WHERE id = v_id;

        SELECT * FROM Usuario WHERE id = v_id;
    END IF;

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_usuario_desbloquear` (IN `p_id` INT)   BEGIN

    UPDATE Usuario
    SET
        bloqueado = 0,
        intentos_fallidos = 0,
        fecha_bloqueo = NULL
    WHERE id = p_id;

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_usuario_listar` ()   BEGIN
    SELECT * FROM Usuario;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_usuario_obtener_uno` (IN `p_id` INT)   BEGIN

    SELECT * 
    FROM Usuario
    WHERE id = p_id;

END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignatura`
--

CREATE TABLE `asignatura` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `codigo` varchar(20) DEFAULT NULL,
  `creditos` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asignatura`
--

INSERT INTO `asignatura` (`id`, `nombre`, `codigo`, `creditos`) VALUES
(1, 'Programacion Orientada a Objetos', '123', 4),
(2, 'Ingenieria de Requerimientos', '21', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `curso`
--

CREATE TABLE `curso` (
  `id` int(11) NOT NULL,
  `asignatura_id` int(11) NOT NULL,
  `docente_id` int(11) NOT NULL,
  `periodo_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `curso`
--

INSERT INTO `curso` (`id`, `asignatura_id`, `docente_id`, `periodo_id`) VALUES
(4, 1, 1, 1),
(5, 1, 2, 1),
(6, 2, 1, 2),
(7, 1, 1, 2),
(8, 2, 2, 1),
(9, 1, 2, 4),
(10, 2, 1, 1),
(11, 2, 2, 2),
(12, 2, 2, 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departamentos`
--

CREATE TABLE `departamentos` (
  `id_departamento` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `id_facultad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `departamentos`
--

INSERT INTO `departamentos` (`id_departamento`, `nombre`, `id_facultad`) VALUES
(1, 'Sistemas de informacion', 1),
(2, 'Docencia', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `docente`
--

CREATE TABLE `docente` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `codigo_docente` varchar(50) NOT NULL,
  `id_departamento` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `docente`
--

INSERT INTO `docente` (`id`, `usuario_id`, `codigo_docente`, `id_departamento`) VALUES
(1, 2, '1', 2),
(2, 3, '2', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `docente_titulo`
--

CREATE TABLE `docente_titulo` (
  `id_docente` int(11) NOT NULL,
  `id_titulo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `docente_titulo`
--

INSERT INTO `docente_titulo` (`id_docente`, `id_titulo`) VALUES
(1, 1),
(1, 2),
(2, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante`
--

CREATE TABLE `estudiante` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `codigo_estudiante` varchar(20) DEFAULT NULL,
  `carrera` varchar(100) DEFAULT NULL,
  `semestre` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estudiante`
--

INSERT INTO `estudiante` (`id`, `usuario_id`, `codigo_estudiante`, `carrera`, `semestre`) VALUES
(3, 1, 'EST002', 'Sistemas de la informacion', 6),
(6, 3, 'EST012', 'Ingeniería de Software', 4),
(7, 9, 'efq2f23', 'Ingenieria en Mecatronica', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facultades`
--

CREATE TABLE `facultades` (
  `id_facultad` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `facultades`
--

INSERT INTO `facultades` (`id_facultad`, `nombre`) VALUES
(1, 'Facultad de Matematicas'),
(2, 'Facultad de Jurisprudencia');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `matricula`
--

CREATE TABLE `matricula` (
  `id` int(11) NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `fecha_matricula` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `matricula`
--

INSERT INTO `matricula` (`id`, `estudiante_id`, `curso_id`, `fecha_matricula`) VALUES
(2, 3, 6, '2026-02-02'),
(3, 6, 6, NULL),
(4, 7, 10, NULL),
(5, 7, 4, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nota`
--

CREATE TABLE `nota` (
  `id` int(11) NOT NULL,
  `matricula_id` int(11) NOT NULL,
  `nota` decimal(4,2) NOT NULL CHECK (`nota` >= 0 and `nota` <= 10),
  `observacion` varchar(255) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `nota`
--

INSERT INTO `nota` (`id`, `matricula_id`, `nota`, `observacion`, `fecha_registro`) VALUES
(3, 2, 10.00, 'Excelencia', '2026-02-09 22:46:41'),
(6, 3, 8.00, 'Excelencia', '2026-02-04 22:03:12'),
(8, 4, 9.00, 'Excelencia', '2026-02-04 22:23:22'),
(9, 5, 8.00, 'Regular', '2026-02-04 22:45:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodo_academico`
--

CREATE TABLE `periodo_academico` (
  `id` int(11) NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `periodo_academico`
--

INSERT INTO `periodo_academico` (`id`, `nombre`, `fecha_inicio`, `fecha_fin`, `activo`) VALUES
(1, '2025 C1', '2030-02-03', '2026-02-15', 1),
(2, '2025 C2', '2025-10-01', '2026-02-15', 1),
(4, '2025 C2', '2025-10-01', '2026-02-15', 1),
(5, '2022 C1', '2022-01-04', '2022-07-04', 1),
(6, '2023 C2', '2026-05-04', '2026-02-15', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id`, `nombre`) VALUES
(1, 'ADMIN'),
(3, 'DOCENTE'),
(2, 'ESTUDIANTE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `titulos`
--

CREATE TABLE `titulos` (
  `id_titulo` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `titulos`
--

INSERT INTO `titulos` (`id_titulo`, `nombre`) VALUES
(1, 'Ingeniero en Sistemas'),
(2, 'Magíster en Software'),
(3, 'PhD en Computación');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol_id` int(11) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `intentos_fallidos` int(11) DEFAULT 0,
  `bloqueado` tinyint(1) DEFAULT 0,
  `fecha_bloqueo` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `nombre`, `email`, `password`, `rol_id`, `activo`, `intentos_fallidos`, `bloqueado`, `fecha_bloqueo`) VALUES
(1, 'Julio', 'julio@gmail.com', '1234', 2, 1, 0, 0, NULL),
(2, 'Johan', 'johan@gmail.com', '1234', 2, 1, 0, 0, NULL),
(3, 'Pepe', 'pepe@gmail.com', '1234', 2, 1, 0, 0, NULL),
(9, 'Carlos', 'carlos@gmail.com', '1234', 2, 1, 0, 0, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignatura`
--
ALTER TABLE `asignatura`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `curso`
--
ALTER TABLE `curso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_curso_asignatura` (`asignatura_id`),
  ADD KEY `fk_curso_docente` (`docente_id`),
  ADD KEY `fk_curso_periodo` (`periodo_id`);

--
-- Indices de la tabla `departamentos`
--
ALTER TABLE `departamentos`
  ADD PRIMARY KEY (`id_departamento`),
  ADD KEY `id_facultad` (`id_facultad`);

--
-- Indices de la tabla `docente`
--
ALTER TABLE `docente`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_docente_usuario` (`usuario_id`),
  ADD KEY `fk_docente_departamento` (`id_departamento`);

--
-- Indices de la tabla `docente_titulo`
--
ALTER TABLE `docente_titulo`
  ADD PRIMARY KEY (`id_docente`,`id_titulo`),
  ADD KEY `fk_dt_titulo` (`id_titulo`);

--
-- Indices de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`),
  ADD UNIQUE KEY `codigo_estudiante` (`codigo_estudiante`);

--
-- Indices de la tabla `facultades`
--
ALTER TABLE `facultades`
  ADD PRIMARY KEY (`id_facultad`);

--
-- Indices de la tabla `matricula`
--
ALTER TABLE `matricula`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `estudiante_id` (`estudiante_id`,`curso_id`),
  ADD KEY `idx_matricula_estudiante` (`estudiante_id`),
  ADD KEY `idx_matricula_curso` (`curso_id`);

--
-- Indices de la tabla `nota`
--
ALTER TABLE `nota`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_nota_matricula` (`matricula_id`);

--
-- Indices de la tabla `periodo_academico`
--
ALTER TABLE `periodo_academico`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `titulos`
--
ALTER TABLE `titulos`
  ADD PRIMARY KEY (`id_titulo`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_usuario_rol` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignatura`
--
ALTER TABLE `asignatura`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `curso`
--
ALTER TABLE `curso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `departamentos`
--
ALTER TABLE `departamentos`
  MODIFY `id_departamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `docente`
--
ALTER TABLE `docente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `facultades`
--
ALTER TABLE `facultades`
  MODIFY `id_facultad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `matricula`
--
ALTER TABLE `matricula`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `nota`
--
ALTER TABLE `nota`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `periodo_academico`
--
ALTER TABLE `periodo_academico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `titulos`
--
ALTER TABLE `titulos`
  MODIFY `id_titulo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `curso`
--
ALTER TABLE `curso`
  ADD CONSTRAINT `fk_curso_asignatura` FOREIGN KEY (`asignatura_id`) REFERENCES `asignatura` (`id`),
  ADD CONSTRAINT `fk_curso_docente` FOREIGN KEY (`docente_id`) REFERENCES `docente` (`id`),
  ADD CONSTRAINT `fk_curso_periodo` FOREIGN KEY (`periodo_id`) REFERENCES `periodo_academico` (`id`);

--
-- Filtros para la tabla `departamentos`
--
ALTER TABLE `departamentos`
  ADD CONSTRAINT `departamentos_ibfk_1` FOREIGN KEY (`id_facultad`) REFERENCES `facultades` (`id_facultad`);

--
-- Filtros para la tabla `docente`
--
ALTER TABLE `docente`
  ADD CONSTRAINT `fk_docente_departamento` FOREIGN KEY (`id_departamento`) REFERENCES `departamentos` (`id_departamento`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_docente_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `docente_titulo`
--
ALTER TABLE `docente_titulo`
  ADD CONSTRAINT `fk_dt_docente` FOREIGN KEY (`id_docente`) REFERENCES `docente` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_dt_titulo` FOREIGN KEY (`id_titulo`) REFERENCES `titulos` (`id_titulo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD CONSTRAINT `fk_estudiante_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `matricula`
--
ALTER TABLE `matricula`
  ADD CONSTRAINT `fk_matricula_curso` FOREIGN KEY (`curso_id`) REFERENCES `curso` (`id`),
  ADD CONSTRAINT `fk_matricula_estudiante` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiante` (`id`);

--
-- Filtros para la tabla `nota`
--
ALTER TABLE `nota`
  ADD CONSTRAINT `fk_nota_matricula` FOREIGN KEY (`matricula_id`) REFERENCES `matricula` (`id`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`rol_id`) REFERENCES `rol` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
