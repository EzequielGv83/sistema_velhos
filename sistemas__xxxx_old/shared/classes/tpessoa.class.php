<?php

require_once EPath::classe("errorMessage");

class TPessoa extends EModel {
    
    var $id_pessoa = null;
    var $id_endereco = null;
    var $nome = null;

    function TPessoa() {
        // ver: EConfig::$dbPrefix
        $this->EModel("#s_teste_pessoa", "id_pessoa", "nome", "id_pessoa");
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
        return true;
    }
}

?>
