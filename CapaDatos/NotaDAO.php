<?php
require_once __DIR__.'/Conexion.php';
require_once __DIR__.'/../CapaEntidades/Nota.php';

class NotaDAO{
    private $conexion;
    public function __construct(){ $this->conexion=Conexion::getConexion(); }

    public function crear(Nota $n){
        $sql="INSERT INTO Nota(matricula_id,nota,observacion,fecha_registro) VALUES(?,?,?,NOW())";
        $stmt=$this->conexion->prepare($sql);
        return $stmt->execute([$n->getMatriculaId(),$n->getNota(),$n->getObservacion()]);
    }

    public function listarPorEstudiante($estudiante_id){
        $sql="SELECT n.*, c.id as curso_id, c.asignatura_id
              FROM Nota n
              JOIN Matricula m ON n.matricula_id = m.id
              JOIN Curso c ON m.curso_id=c.id
              WHERE m.estudiante_id=?";
        $stmt=$this->conexion->prepare($sql);
        $stmt->execute([$estudiante_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizar(Nota $n){
        $sql="UPDATE Nota SET nota=?,observacion=? WHERE id=?";
        $stmt=$this->conexion->prepare($sql);
        return $stmt->execute([$n->getNota(),$n->getObservacion(),$n->getId()]);
    }
    
     public function listar() {
        $sql = "SELECT * FROM Nota";
        $stmt = $this->conexion->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM Nota WHERE id=?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
        public function eliminar($id) {
        $sql = "DELETE FROM Nota WHERE id=?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$id]);
    }

}
