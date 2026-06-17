<?php

require_once EPath::classe("errorMessage");

class ClassePadrao extends EModel {
    
    var $id_primarykey = null;
    var $descricao = null;
    var $publicado = null;
    var $ordering = null;

    function ClassePadrao() {
        // ver: EConfig::$dbPrefix
        $this->EModel("#p_nometabela", "id_primarykey", "descricao", "ordering");
    }

    function setErrorJs($campo, $msg) {
        $this->_error .= $msg;
        $this->_errorJs = " setTimeout(\"alert('". ($msg) ."')\", 1000); $('#$campo').focus(); ";
    }

    function check() {
        //$validador = new EValidate();
        if ($this->descricao == "") {
            $this->setErrorJs("descricao", "Descrição é de preenchimento obrigatório.");
            return false;
        }
        return true;
    }
}

?>
