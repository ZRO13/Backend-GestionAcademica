<?php
class Estudiante {
    private $id;
    private $usuario_id;
    private $codigo_estudiante;
    private $carrera;
    private $semestre;

    public function __construct($id = null, $usuario_id = null, $codigo_estudiante = '', $carrera = '', $semestre = 1) {
        $this->id = $id;
        $this->usuario_id = $usuario_id;
        $this->codigo_estudiante = $codigo_estudiante;
        $this->carrera = $carrera;
        $this->semestre = $semestre;
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }
    public function getUsuarioId() { return $this->usuario_id; }
    public function setUsuarioId($uid) { $this->usuario_id = $uid; }
    public function getCodigoEstudiante() { return $this->codigo_estudiante; }
    public function setCodigoEstudiante($c) { $this->codigo_estudiante = $c; }
    public function getCarrera() { return $this->carrera; }
    public function setCarrera($c) { $this->carrera = $c; }
    public function getSemestre() { return $this->semestre; }
    public function setSemestre($s) { $this->semestre = $s; }
}
