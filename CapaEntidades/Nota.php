<?php
class Nota {
    private $id;
    private $matricula_id;
    private $nota;
    private $observacion;

    public function __construct($id=null,$matricula_id=null,$nota=0,$observacion=''){
        $this->id=$id;
        $this->matricula_id=$matricula_id;
        $this->nota=$nota;
        $this->observacion=$observacion;
    }

    public function getId(){return $this->id;}
    public function setId($id){$this->id=$id;}
    public function getMatriculaId(){return $this->matricula_id;}
    public function setMatriculaId($mid){$this->matricula_id=$mid;}
    public function getNota(){return $this->nota;}
    public function setNota($n){$this->nota=$n;}
    public function getObservacion(){return $this->observacion;}
    public function setObservacion($o){$this->observacion=$o;}
}
