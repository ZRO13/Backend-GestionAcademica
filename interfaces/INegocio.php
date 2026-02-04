<?php

/**
 * Interfaz de la Capa de Negocio para Estudiante
 */
interface INegocio {

    /**
     * Crear un nuevo estudiante.
     */
    public function crear($usuario_id, $codigo, $carrera, $semestre);

    /**
     * Listar todos los estudiantes.
     */
    public function listar();

    /**
     * Obtener un estudiante por ID.
     */
    public function obtenerPorId($id);

    /**
     * Actualizar los datos de un estudiante.
     */
    public function actualizar($id, $usuario_id, $codigo, $carrera, $semestre);

    /**
     * Eliminar un estudiante.
     */
    public function eliminar($id);
}
