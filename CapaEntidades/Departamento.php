<?php
class Departamento {
    private $id;
    private $nombre;
    private $id_facultad;

    public function __construct($id = null, $nombre = null, $id_facultad = null) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->id_facultad = $id_facultad;
    }

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getIdFacultad() { return $this->id_facultad; }

    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setIdFacultad($id_facultad) { $this->id_facultad = $id_facultad; }
}
