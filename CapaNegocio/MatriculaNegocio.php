<?php
require_once __DIR__.'/../CapaDatos/MatriculaDAO.php';
require_once __DIR__.'/../CapaEntidades/Matricula.php';

class MatriculaNegocio {
    private $dao;

    public function __construct(){ $this->dao = new MatriculaDAO(); }

    public function crear($estudiante_id,$curso_id){
        if(empty($estudiante_id) || empty($curso_id)) throw new Exception("Estudiante y curso requeridos");
        $m = new Matricula(null,$estudiante_id,$curso_id);
        return $this->dao->crear($m);
    }

    public function listar(){ return $this->dao->listar(); }

    public function obtenerPorId($id){ return $this->dao->obtenerPorId($id); }

    public function actualizar($id,$estudiante_id,$curso_id){
        $m = new Matricula($id,$estudiante_id,$curso_id);
        return $this->dao->actualizar($m);
    }

    public function eliminar($id){ return $this->dao->eliminar($id); }

    public function listarPorEstudiante($estudiante_id){
        return $this->dao->listarPorEstudiante($estudiante_id);
    }
}
