<?php
require_once __DIR__.'/Conexion.php';
require_once __DIR__.'/../CapaEntidades/Curso.php';

class CursoDAO {
    private $conexion;

    public function __construct(){ $this->conexion = Conexion::getConexion(); }

    public function crear(Curso $c){
        $sql = "INSERT INTO Curso(asignatura_id, docente_id, periodo_academico_id) VALUES(?,?,?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$c->getAsignaturaId(), $c->getDocenteId(), $c->getPeriodoAcademicoId()]);
    }

    public function listar(){ 
        return $this->conexion->query("SELECT * FROM Curso")->fetchAll(PDO::FETCH_ASSOC); 
    }

    public function obtenerPorId($id){
        $stmt = $this->conexion->prepare("SELECT * FROM Curso WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar(Curso $c){
        $stmt = $this->conexion->prepare("UPDATE Curso SET asignatura_id=?, docente_id=?, periodo_academico_id=? WHERE id=?");
        return $stmt->execute([$c->getAsignaturaId(), $c->getDocenteId(), $c->getPeriodoAcademicoId(), $c->getId()]);
    }

    public function eliminar($id){
        $stmt = $this->conexion->prepare("DELETE FROM Curso WHERE id=?");
        return $stmt->execute([$id]);
    }
}
