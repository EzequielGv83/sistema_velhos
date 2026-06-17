<?php

require_once EPath::classe("errorMessage");

class Secretaria extends EModel {

    var $id_secretaria = null;
    var $id_operador_responsavel = null;
    var $nome = null;
    var $sigla = null;
    var $email = null;
    var $endereco = null;
    var $telefone1 = null;
    var $telefone2 = null;
    var $mapa = null;
    var $responsavel_nome = null;
    var $responsavel_email = null;
    var $logotipo = null;
    var $publicado = null;
    var $ordering = null;

    function Secretaria() {
        $this->EModel("#p_secretaria", "id_secretaria", "nome", "ordering");
    }

    function setErrorJs($campo, $msg) {
        $this->_error .= $msg;
        $this->_errorJs = " setTimeout(\"alert('". ($msg) ."')\", 1000); $('#$campo').focus(); ";
    }

    function check() {
        //$validador = new EValidate();
        if ($this->nome == "") {
            $this->setErrorJs("nome", "Nome é de preenchimento obrigatório.");
            return false;
        }
        if ($this->sigla == "") {
            $this->setErrorJs("sigla", "Sigla é de preenchimento obrigatório.");
            return false;
        }
        return true;
    }

}

?>