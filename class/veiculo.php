<?php
class Veiculo {
    public $id;
    public $modelo;
    public $ano_fabricacao;
    public $valor_tabela;

    public function __construct($id, $modelo, $ano_fabricacao, $valor_tabela) {
        $this->id = $id;
        $this->modelo = $modelo;
        $this->ano_fabricacao = $ano_fabricacao;
        $this->valor_tabela = $valor_tabela;
    }

    public function getId() {
        return $this->id;
    }

    public function getModelo() {
        return $this->modelo;
    }

    public function getAnoFabricacao() {
        return $this->ano_fabricacao;
    }

    public function getValorTabela() {
        return $this->valor_tabela;
    }
}
?>