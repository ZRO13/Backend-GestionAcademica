<?php
require_once __DIR__.'/Conexion.php';
require_once __DIR__.'/../CapaEntidades/Departamento.php';

class DepartamentoDAO {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::getConexion();
    }

    public function crear(Departamento $d) {
        $sql = "INSERT INTO departamentos(nombre, id_facultad) VALUES(?, ?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$d->getNombre(), $d->getIdFacultad()]);
    }

    public function listar() {
        $sql = "SELECT * FROM departamentos";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->conexion->prepare("SELECT * FROM departamentos WHERE id_departamento=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar(Departamento $d) {
        $stmt = $this->conexion->prepare("UPDATE departamentos SET nombre=?, id_facultad=? WHERE id_departamento=?");
        return $stmt->execute([$d->getNombre(), $d->getIdFacultad(), $d->getId()]);
    }

    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM departamentos WHERE id_departamento=?");
        return $stmt->execute([$id]);
    }

    public function listarPorFacultad($id_facultad) {
        $stmt = $this->conexion->prepare("SELECT * FROM departamentos WHERE id_facultad=?");
        $stmt->execute([$id_facultad]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
