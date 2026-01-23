<?php
require_once __DIR__.'/../CapaDatos/AsignaturaDAO.php';
require_once __DIR__.'/../CapaEntidades/Asignatura.php';

class AsignaturaNegocio {
    private $dao;

    public function __construct(){ $this->dao = new AsignaturaDAO(); }

    public function crear($nombre, $codigo, $creditos){
        if(empty($nombre) || empty($codigo)) throw new Exception("Nombre y código requeridos");
        $a = new Asignatura(null,$nombre,$codigo,$creditos);
        return $this->dao->crear($a);
    }

    public function listar(){ return $this->dao->listar(); }

    public function obtenerPorId($id){ return $this->dao->obtenerPorId($id); }

    public function actualizar($id,$nombre,$codigo,$creditos){
        $a = new Asignatura($id,$nombre,$codigo,$creditos);
        return $this->dao->actualizar($a);
    }

    public function eliminar($id){ return $this->dao->eliminar($id); }
}
