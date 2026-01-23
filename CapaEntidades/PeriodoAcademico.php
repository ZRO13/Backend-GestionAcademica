<?php
class PeriodoAcademico {
    private $id;
    private $nombre; // Ej: 2025-1
    private $fecha_inicio;
    private $fecha_fin;

    public function __construct($id=null, $nombre='', $fecha_inicio=null, $fecha_fin=null) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->fecha_inicio = $fecha_inicio;
        $this->fecha_fin = $fecha_fin;
    }

    public function getId(){ return $this->id; }
    public function setId($id){ $this->id = $id; }

    public function getNombre(){ return $this->nombre; }
    public function setNombre($n){ $this->nombre = $n; }

    public function getFechaInicio(){ return $this->fecha_inicio; }
    public function setFechaInicio($f){ $this->fecha_inicio = $f; }

    public function getFechaFin(){ return $this->fecha_fin; }
    public function setFechaFin($f){ $this->fecha_fin = $f; }
}
