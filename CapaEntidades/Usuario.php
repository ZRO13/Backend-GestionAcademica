<?php
class Usuario implements JsonSerializable {

    private $id;
    private $nombre;
    private $email;
    private $password;
    private $rol_id;
    private $activo;

    public function __construct($id = null, $nombre = '', $email = '', $password = '', $rol_id = null, $activo = 1) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->password = $password;
        $this->rol_id = $rol_id;
        $this->activo = $activo;
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getNombre() { return $this->nombre; }
    public function setNombre($n) { $this->nombre = $n; }

    public function getEmail() { return $this->email; }
    public function setEmail($e) { $this->email = $e; }

    public function getPassword() { return $this->password; }
    public function setPassword($p) { $this->password = $p; }

    public function getRolId() { return $this->rol_id; }
    public function setRolId($r) { $this->rol_id = $r; }

    public function getActivo() { return $this->activo; }
    public function setActivo($a) { $this->activo = $a; }

    public function jsonSerialize(): mixed {
        return [
            "id" => $this->id,
            "nombre" => $this->nombre,
            "email" => $this->email,
            "rol_id" => $this->rol_id,
            "activo" => $this->activo
        ];
    }
}
