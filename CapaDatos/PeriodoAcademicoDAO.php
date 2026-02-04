<?php
require_once __DIR__.'/Conexion.php';
require_once __DIR__.'/../CapaEntidades/PeriodoAcademico.php';

class PeriodoAcademicoDAO {
    private $conexion;

    public function __construct(){ $this->conexion = Conexion::getConexion(); }

    public function crear(PeriodoAcademico $p){
        $sql = "INSERT INTO periodo_academico(nombre,fecha_inicio,fecha_fin) VALUES(?,?,?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$p->getNombre(), $p->getFechaInicio(), $p->getFechaFin()]);
    }

    public function listar(){
        $sql = "SELECT * FROM periodo_academico";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id){
        $stmt = $this->conexion->prepare("SELECT * FROM periodo_academico WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar(PeriodoAcademico $p){
        $stmt = $this->conexion->prepare("UPDATE periodo_academico SET nombre=?, fecha_inicio=?, fecha_fin=? WHERE id=?");
        return $stmt->execute([$p->getNombre(), $p->getFechaInicio(), $p->getFechaFin(), $p->getId()]);
    }

    public function eliminar($id){
        $stmt = $this->conexion->prepare("DELETE FROM periodo_academico WHERE id=?");
        return $stmt->execute([$id]);
    }
}
