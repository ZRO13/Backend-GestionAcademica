
<?php
// require_once __DIR__.'/../CapaEntidades/Asignatura.php';
interface IAsignaturaDAO {
    public function crear(Asignatura $a);
    public function listar();
    public function obtenerPorId($id);
    public function actualizar(Asignatura $a);
    public function eliminar($id);
}
