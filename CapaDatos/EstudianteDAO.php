<?php
require_once __DIR__ . '/Conexion.php';
require_once __DIR__ . '/../CapaEntidades/Estudiante.php';

class EstudianteDAO
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Conexion::getConexion();
    }

    public function crear(Estudiante $estudiante)
    {
        $sql = "CALL sp_estudiante_crear(?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            $estudiante->getUsuarioId(),
            $estudiante->getCodigoEstudiante(),
            $estudiante->getCarrera(),
            $estudiante->getSemestre()
        ]);
    }
    public function listarPaginado($limit, $offset)
    {
        $sql = "        SELECT 
            estudiante.id,
            estudiante.usuario_id,
            usuario.nombre,
            estudiante.codigo_estudiante,
            estudiante.carrera,
            estudiante.semestre
        FROM estudiante
        INNER JOIN usuario 
            ON estudiante.usuario_id = usuario.id
     LIMIT :limit OFFSET :offset";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function listar()
    {
        $sql = "        SELECT 
            estudiante.id,
            estudiante.usuario_id,
            usuario.nombre,
            estudiante.codigo_estudiante,
            estudiante.carrera,
            estudiante.semestre
        FROM estudiante
        INNER JOIN usuario 
            ON estudiante.usuario_id = usuario.id;";
        $stmt = $this->conexion->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT * FROM Estudiante WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar(Estudiante $estudiante)
    {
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

    public function eliminar($id)
    {
        $sql = "DELETE FROM Estudiante WHERE id=?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$id]);
    }
}
