<?php
require_once __DIR__.'/../CapaDatos/DocenteDAO.php';
require_once __DIR__.'/../CapaEntidades/Docente.php';

class DocenteNegocio {
    private $dao;

    public function __construct() {
        $this->dao = new DocenteDAO();
    }

    public function crear($usuario_id, $codigo, $departamento) {
        if(empty($usuario_id) || empty($codigo)) throw new Exception("Usuario y código requeridos");
        $d = new Docente(null, $usuario_id, $codigo, $departamento);
        return $this->dao->crear($d);
    }

    public function listar() { return $this->dao->listar(); }

    public function obtenerPorId($id) { return $this->dao->obtenerPorId($id); }

    public function actualizar($id, $usuario_id, $codigo, $departamento) {
        $d = new Docente($id, $usuario_id, $codigo, $departamento);
        return $this->dao->actualizar($d);
    }

    public function eliminar($id) { return $this->dao->eliminar($id); }
}
