DROP DATABASE IF EXISTS db_gestion_academica;
CREATE DATABASE db_gestion_academica CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_gestion_academica;





CREATE PROCEDURE sp_usuario_autenticar(IN p_email VARCHAR(100), IN p_password VARCHAR(255))
BEGIN
    DECLARE v_id INT;
    DECLARE v_pass_db VARCHAR(255);
    DECLARE v_bloqueado BOOLEAN;
    DECLARE v_intentos INT;
    SELECT id, password, bloqueado, intentos_fallidos INTO v_id, v_pass_db, v_bloqueado, v_intentos FROM Usuario WHERE email = p_email;
    IF v_id IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Usuario no encontrado';
    ELSEIF v_bloqueado = TRUE THEN SIGNAL SQLSTATE '45001' SET MESSAGE_TEXT = 'Cuenta bloqueada';
    ELSEIF v_pass_db <> p_password THEN
        UPDATE Usuario SET intentos_fallidos = intentos_fallidos + 1 WHERE id = v_id;
        IF (v_intentos + 1) >= 3 THEN UPDATE Usuario SET bloqueado = TRUE, fecha_bloqueo = NOW() WHERE id = v_id; END IF;
        SIGNAL SQLSTATE '45002' SET MESSAGE_TEXT = 'Clave incorrecta';
    ELSE
        UPDATE Usuario SET intentos_fallidos = 0, fecha_bloqueo = NULL WHERE id = v_id;
        SELECT * FROM Usuario WHERE id = v_id;
    END IF;
END 
