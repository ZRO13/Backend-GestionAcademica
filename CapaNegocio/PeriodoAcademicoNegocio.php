<?php
require_once __DIR__.'/../CapaDatos/PeriodoAcademicoDAO.php';
require_once __DIR__.'/../CapaEntidades/PeriodoAcademico.php';

class PeriodoAcademicoNegocio {
    private $dao;

    public function __construct(){ $this->dao = new PeriodoAcademicoDAO(); }

    public function crear($nombre,$fecha_inicio,$fecha_fin){
        if(empty($nombre) || empty($fecha_inicio) || empty($fecha_fin)) throw new Exception("Todos los campos requeridos");
        $p = new PeriodoAcademico(null,$nombre,$fecha_inicio,$fecha_fin);
        return $this->dao->crear($p);
    }

    public function listar(){ return $this->dao->listar(); }

    public function obtenerPorId($id){ return $this->dao->obtenerPorId($id); }

    public function actualizar($id,$nombre,$fecha_inicio,$fecha_fin){
        $p = new PeriodoAcademico($id,$nombre,$fecha_inicio,$fecha_fin);
        return $this->dao->actualizar($p);
    }

    public function eliminar($id){ return $this->dao->eliminar($id); }
}
