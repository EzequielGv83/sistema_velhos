<?php

require_once EPath::classe("errorMessage");

class Contato extends EModel {

    var $id_contato = null;
    var $nome = null;
    var $email = null;
    var $mensagem = null;
    var $data = null;

    function Contato() {
        $this->EModel("#s_contato", "id_contato", "nome", "data DESC");
    }

    function setErrorJs($campo, $msg) {
        $this->_error .= $msg;
        $this->_errorJs = " setTimeout(\"alert('" . ($msg) . "')\", 1000); $('#$campo').focus(); ";
    }

    function check() {
        //$validador = new EValidate();
        
        return true;
    }

}

?>