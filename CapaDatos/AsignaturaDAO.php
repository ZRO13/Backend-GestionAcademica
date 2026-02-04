<?php
require_once __DIR__.'/Conexion.php';
require_once __DIR__.'/../CapaEntidades/Asignatura.php';
require_once __DIR__.'/interfaces/IAsignaturaDAO.php';

class AsignaturaDAO implements IAsignaturaDAO{
    private $conexion;

    public function __construct() { $this->conexion = Conexion::getConexion(); }

    public function crear(Asignatura $a){
        $sql = "INSERT INTO Asignatura(nombre,codigo,creditos) VALUES(?,?,?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$a->getNombre(), $a->getCodigo(), $a->getCreditos()]);
    }

    public function listar(){
        $sql = "SELECT * FROM Asignatura";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id){
        $stmt = $this->conexion->prepare("SELECT * FROM Asignatura WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar(Asignatura $a){
        $stmt = $this->conexion->prepare("UPDATE Asignatura SET nombre=?, codigo=?, creditos=? WHERE id=?");
        return $stmt->execute([$a->getNombre(), $a->getCodigo(), $a->getCreditos(), $a->getId()]);
    }

    public function eliminar($id){
        $stmt = $this->conexion->prepare("DELETE FROM Asignatura WHERE id=?");
        return $stmt->execute([$id]);
    }
}
