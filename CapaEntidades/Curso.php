<?php
class Curso {
    private $id;
    private $asignatura_id;
    private $docente_id;
    private $periodo_academico_id;

    public function __construct($id=null, $asignatura_id=null, $docente_id=null, $periodo_academico_id=null) {
        $this->id = $id;
        $this->asignatura_id = $asignatura_id;
        $this->docente_id = $docente_id;
        $this->periodo_academico_id = $periodo_academico_id;
    }

    public function getId(){ return $this->id; }
    public function setId($id){ $this->id = $id; }

    public function getAsignaturaId(){ return $this->asignatura_id; }
    public function setAsignaturaId($aid){ $this->asignatura_id = $aid; }

    public function getDocenteId(){ return $this->docente_id; }
    public function setDocenteId($did){ $this->docente_id = $did; }

    public function getPeriodoAcademicoId(){ return $this->periodo_academico_id; }
    public function setPeriodoAcademicoId($pid){ $this->periodo_academico_id = $pid; }
}
