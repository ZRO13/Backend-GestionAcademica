<?php
require_once __DIR__.'/Conexion.php';
require_once __DIR__.'/../CapaEntidades/Docente.php';

class DocenteDAO {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::getConexion();
    }

    public function crear(Docente $d) {
        $sql = "INSERT INTO Docente(usuario_id, codigo_docente, departamento) VALUES(?,?,?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([
            $d->getUsuarioId(),
            $d->getCodigoDocente(),
            $d->getDepartamento()
            ]);
            }
            
   public function listar() {
    $sql = "CALL sp_docentes_completo()";
    $stmt = $this->conexion->prepare($sql);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 public function actualizar(Docente $d) {
        $sql = "UPDATE Docente SET usuario_id=?, codigo_docente=?, departamento=? WHERE id=?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([
            $d->getUsuarioId(),
            $d->getCodigoDocente(),
            $d->getDepartamento(),
            $d->getId()
        ]);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM Docente WHERE id=?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   

    public function eliminar($id) {
        $sql = "DELETE FROM Docente WHERE id=?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$id]);
    }
}
