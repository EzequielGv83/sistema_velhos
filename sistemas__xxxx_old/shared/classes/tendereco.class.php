<?php

require_once EPath::classe("errorMessage");

class TEndereco extends EModel {
    
    var $id_endereco = null;
    var $endereco = null;

    function TEndereco() {
        // ver: EConfig::$dbPrefix
        $this->EModel("#s_teste_endereco", "id_endereco", "endereco", "id_endereco");
    }

    function setErrorJs($campo, $msg) {
        $this->_error .= $msg;
        $this->_errorJs = " setTimeout(\"alert('". ($msg) ."')\", 1000); $('#$campo').focus(); ";
    }

    function check() {
        //$validador = new EValidate();
        if ($this->endereco == "") {
            $this->setErrorJs("endereco", "Endereco é de preenchimento obrigatório.");
            return false;
        }
        return true;
    }
}

?>
