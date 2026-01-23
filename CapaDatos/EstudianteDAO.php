<?php
require_once __DIR__ . '/Conexion.php';
require_once __DIR__ . '/../CapaEntidades/Estudiante.php';

class EstudianteDAO {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::getConexion();
    }

    public function crear(Estudiante $estudiante) {
        $sql = "INSERT INTO Estudiante (usuario_id, codigo_estudiante, carrera, semestre) VALUES (?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([
            $estudiante->getUsuarioId(),
            $estudiante->getCodigoEstudiante(),
            $estudiante->getCarrera(),
            $estudiante->getSemestre()
        ]);
    }

    public function listar() {
        $sql = "SELECT * FROM `Estudiante` inner join usuario on estudiante.usuario_id = usuario.id ";
        $stmt = $this->conexion->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM Estudiante WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar(Estudiante $estudiante) {
        $sql = "UPDATE Estudiante SET usuario_id=?, codigo_estudiante=?, carrera=?, semestre=? WHERE id=?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([
            $estudiante->getUsuarioId(),
            $estudiante->getCodigoEstudiante(),
            $estudiante->getCarrera(),
            $estudiante->getSemestre(),
            $estudiante->getId()
        ]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM Estudiante WHERE id=?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$id]);
    }
}
