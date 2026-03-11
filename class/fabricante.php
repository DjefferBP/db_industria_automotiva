<?php
class Fabricante {
    public $id;
    public $nome;
    public $pais_origem;

    public function __construct($id, $nome, $pais_origem) {
        $this->id = $id;
        $this->nome = $nome;
        $this->pais_origem = $pais_origem;
    }

    public function getId() {
        return $this->id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getPaisOrigem() {
        return $this->pais_origem;
    }
}
?>