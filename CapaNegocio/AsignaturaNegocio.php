<?php
require_once __DIR__.'/../CapaDatos/AsignaturaDAO.php';
require_once __DIR__.'/../CapaDatos/interfaces/IAsignaturaDAO.php';
require_once __DIR__.'/../CapaEntidades/Asignatura.php';

class AsignaturaNegocio {
    private IAsignaturaDAO $dao;

    public function __construct(){ $this->dao = new AsignaturaDAO(); }

    public function crear($nombre, $codigo, $creditos){
        if(empty($nombre) || empty($codigo)) throw new Exception("Nombre y código requeridos");
        $a = new Asignatura(null,$nombre,$codigo,$creditos);
        return $this->dao->crear($a);
    }

    public function listar(){ return $this->dao->listar(); }
//  AQUI DEBO DE HACER LA TRANSFORMACION DE ENTIDAD A DTO PARA NO EXPONER DETALLES DE MAS


    public function obtenerPorId($id){ return $this->dao->obtenerPorId($id); }

    public function actualizar($id,$nombre,$codigo,$creditos){
        $a = new Asignatura($id,$nombre,$codigo,$creditos);
        return $this->dao->actualizar($a);
    }

    public function eliminar($id){ return $this->dao->eliminar($id); }
}
