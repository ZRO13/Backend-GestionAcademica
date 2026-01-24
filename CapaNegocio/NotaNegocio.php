<?php
require_once __DIR__.'/../CapaDatos/NotaDAO.php';
require_once __DIR__.'/../CapaEntidades/Nota.php';

class NotaNegocio{
    private $dao;
    public function __construct(){ $this->dao=new NotaDAO(); }

    public function crear($matricula_id,$nota,$observacion=''){
        $n = new Nota(null,$matricula_id,$nota,$observacion);
        return $this->dao->crear($n);
    }

    public function listarPorEstudiante($estudiante_id){
        return $this->dao->listarPorEstudiante($estudiante_id);
    }
    
    public function listar() { return $this->dao->listar(); }

    public function obtenerPorId($id) { return $this->dao->obtenerPorId($id); }

    public function eliminar($id) { return $this->dao->eliminar($id); }

    public function actualizar($id,$nota,$observacion=''){
        $n = new Nota($id,null,$nota,$observacion);
        return $this->dao->actualizar($n);
    }
}
