<?php

require_once EPath::classe("errorMessage");

class CategoriaOld extends EModel {

    var $id_protocolo_categoria = null;
    var $nome = null;

    function CategoriaOld() {
        $this->EModel("#a_categoria", "id_protocolo_categoria", "nome", "id_protocolo_categoria");
    }

    function setErrorJs($campo, $msg) {
        $this->_error .= $msg;
        $this->_errorJs = " setTimeout(\"alert('". ($msg) ."')\", 1000); $('#$campo').focus(); ";
    }

    function check() {
        
        return true;
    }

}

?>