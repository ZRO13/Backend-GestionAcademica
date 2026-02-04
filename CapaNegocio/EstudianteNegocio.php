<?php
require_once __DIR__ . '/../CapaDatos/EstudianteDAO.php';
require_once __DIR__ . '/../CapaEntidades/Estudiante.php';

class EstudianteNegocio
{
    private $dao;

    public function __construct()
    {
        $this->dao = new EstudianteDAO();
    }
    public function listarPaginado(Pagination $pagination)
    {
        return $this->dao->listarPaginado(
            $pagination->getLimit(),
            $pagination->getOffset()
        );
    }
    public function crear($usuario_id, $codigo, $carrera, $semestre)
    {
        if (empty($usuario_id) || empty($codigo)) {
            throw new Exception("Usuario y código son requeridos");
        }
        $estudiante = new Estudiante(null, $usuario_id, $codigo, $carrera, $semestre);
        return $this->dao->crear($estudiante);
    }

    public function listar()
    {
        return $this->dao->listar();
    }

    public function obtenerPorId($id)
    {
        return $this->dao->obtenerPorId($id);
    }

    public function actualizar($id, $usuario_id, $codigo, $carrera, $semestre)
    {
        $estudiante = new Estudiante($id, $usuario_id, $codigo, $carrera, $semestre);
        return $this->dao->actualizar($estudiante);
    }

    public function eliminar($id)
    {
        return $this->dao->eliminar($id);
    }
}
