<?php
require_once __DIR__ . '/Conexion.php';
require_once __DIR__ . '/../CapaEntidades/Curso.php';

class CursoDAO
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Conexion::getConexion();
    }

    public function crear(Curso $c)
    {
        $sql = "INSERT INTO Curso(asignatura_id, docente_id, periodo_id) VALUES(?,?,?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$c->getAsignaturaId(), $c->getDocenteId(), $c->getPeriodoAcademicoId()]);
    }

    public function listar()
    {
        return $this->conexion->query(
"SELECT 
            c.id,
            a.id AS asignatura_id,
            a.nombre AS asignatura_nombre,
            d.id AS docente_id,
            u.nombre AS docente_nombre,
            p.id AS periodo_id,
            p.nombre AS periodo_nombre
        FROM Curso c
        INNER JOIN Asignatura a ON c.asignatura_id = a.id
        INNER JOIN Docente d ON c.docente_id = d.id
        INNER JOIN Usuario u ON d.usuario_id = u.id
        INNER JOIN periodo_academico p ON c.periodo_id = p.id;"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id)
    {
        $stmt = $this->conexion->prepare("SELECT * FROM Curso WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar(Curso $c)
    {
        $stmt = $this->conexion->prepare("UPDATE Curso SET asignatura_id=?, docente_id=?, periodo_academico_id=? WHERE id=?");
        return $stmt->execute([$c->getAsignaturaId(), $c->getDocenteId(), $c->getPeriodoAcademicoId(), $c->getId()]);
    }

    public function eliminar($id)
    {
        $stmt = $this->conexion->prepare("DELETE FROM Curso WHERE id=?");
        return $stmt->execute([$id]);
    }
}
