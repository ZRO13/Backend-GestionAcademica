<?php
class Matricula {
    private $id;
    private $estudiante_id;
    private $curso_id;
    private $fecha_matricula;

    public function __construct($id=null, $estudiante_id=null, $curso_id=null, $fecha_matricula=null) {
        $this->id = $id;
        $this->estudiante_id = $estudiante_id;
        $this->curso_id = $curso_id;
        $this->fecha_matricula = $fecha_matricula;
    }

    public function getId(){ return $this->id; }
    public function setId($id){ $this->id = $id; }

    public function getEstudianteId(){ return $this->estudiante_id; }
    public function setEstudianteId($eid){ $this->estudiante_id = $eid; }

    public function getCursoId(){ return $this->curso_id; }
    public function setCursoId($cid){ $this->curso_id = $cid; }

    public function getFechaMatricula(){ return $this->fecha_matricula; }
    public function setFechaMatricula($f){ $this->fecha_matricula = $f; }
}
