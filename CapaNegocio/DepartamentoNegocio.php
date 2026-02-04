<?php
require_once __DIR__.'/../CapaDatos/DepartamentoDAO.php';
require_once __DIR__.'/../CapaEntidades/Departamento.php';

class DepartamentoNegocio {
    private $dao;

    public function __construct() {
        $this->dao = new DepartamentoDAO();
    }

    public function crear($nombre, $id_facultad) {
        if(empty($nombre) || empty($id_facultad)) throw new Exception("Nombre y Facultad son requeridos");
        $d = new Departamento(null, $nombre, $id_facultad);
        return $this->dao->crear($d);
    }

    public function listar() { return $this->dao->listar(); }

    public function obtenerPorId($id) { return $this->dao->obtenerPorId($id); }

    public function actualizar($id, $nombre, $id_facultad) {
        $d = new Departamento($id, $nombre, $id_facultad);
        return $this->dao->actualizar($d);
    }

    public function eliminar($id) { return $this->dao->eliminar($id); }

    public function listarPorFacultad($id_facultad) { return $this->dao->listarPorFacultad($id_facultad); }
}
