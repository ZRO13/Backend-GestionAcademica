<?php
require_once __DIR__.'/../CapaDatos/CursoDAO.php';
require_once __DIR__.'/../CapaEntidades/Curso.php';

class CursoNegocio {
    private $dao;

    public function __construct(){ $this->dao = new CursoDAO(); }

    public function crear($asignatura_id,$docente_id,$periodo_id){
        if(empty($asignatura_id) || empty($docente_id) || empty($periodo_id)) throw new Exception("Todos los campos requeridos");
        $c = new Curso(null,$asignatura_id,$docente_id,$periodo_id);
        return $this->dao->crear($c);
    }

    public function listar(){ return $this->dao->listar(); }

    public function obtenerPorId($id){ return $this->dao->obtenerPorId($id); }

    public function actualizar($id,$asignatura_id,$docente_id,$periodo_id){
        $c = new Curso($id,$asignatura_id,$docente_id,$periodo_id);
        return $this->dao->actualizar($c);
    }

    public function eliminar($id){ return $this->dao->eliminar($id); }
}
