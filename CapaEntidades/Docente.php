<?php
class Docente {
    private $id;
    private $usuario_id;
    private $codigo_docente;
    private $departamento;

    public function __construct($id=null, $usuario_id=null, $codigo_docente='', $departamento='') {
        $this->id = $id;
        $this->usuario_id = $usuario_id;
        $this->codigo_docente = $codigo_docente;
        $this->departamento = $departamento;
    }

    public function getId(){ return $this->id; }
    public function setId($id){ $this->id = $id; }

    public function getUsuarioId(){ return $this->usuario_id; }
    public function setUsuarioId($uid){ $this->usuario_id = $uid; }

    public function getCodigoDocente(){ return $this->codigo_docente; }
    public function setCodigoDocente($c){ $this->codigo_docente = $c; }

    public function getDepartamento(){ return $this->departamento; }
    public function setDepartamento($d){ $this->departamento = $d; }
}
