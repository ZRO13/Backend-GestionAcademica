<?php
require_once __DIR__.'/Conexion.php';
require_once __DIR__.'/../CapaEntidades/Matricula.php';

class MatriculaDAO {
    private $conexion;

    public function __construct(){ $this->conexion = Conexion::getConexion(); }

    public function crear(Matricula $m){
        $sql = "INSERT INTO Matricula(estudiante_id,curso_id,fecha_matricula) VALUES(?,?,NOW())";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$m->getEstudianteId(), $m->getCursoId()]);
    }

    public function listar(){
        $sql = "SELECT * FROM Matricula";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id){
        $stmt = $this->conexion->prepare("SELECT * FROM Matricula WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar(Matricula $m){
        $stmt = $this->conexion->prepare("UPDATE Matricula SET estudiante_id=?, curso_id=? WHERE id=?");
        return $stmt->execute([$m->getEstudianteId(), $m->getCursoId(), $m->getId()]);
    }

    public function eliminar($id){
        $stmt = $this->conexion->prepare("DELETE FROM Matricula WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function listarPorEstudiante($estudiante_id){
        $sql = "SELECT * FROM Matricula WHERE estudiante_id=?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$estudiante_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
