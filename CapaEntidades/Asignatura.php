<?php
class Asignatura {
    private $id;
    private $nombre;
    private $codigo;
    private $creditos;

    public function __construct($id=null, $nombre='', $codigo='', $creditos=0) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->codigo = $codigo;
        $this->creditos = $creditos;
    }

    public function getId(){ return $this->id; }
    public function setId($id){ $this->id = $id; }

    public function getNombre(){ return $this->nombre; }
    public function setNombre($n){ $this->nombre = $n; }

    public function getCodigo(){ return $this->codigo; }
    public function setCodigo($c){ $this->codigo = $c; }

    public function getCreditos(){ return $this->creditos; }
    public function setCreditos($c){ $this->creditos = $c; }
}
