<?php

require_once EPath::classe("errorMessage");

class SubCategoriaOld extends EModel {

    var $id_protocolo_subcategoria = null;
    var $id_protocolo_categoria = null;
    var $nome = null;
    var $ordem = null;
    var $cancelado = null;
    var $destinatario = null;

    function SubCategoriaOld() {
        $this->EModel("#a_subcategoria", "id_protocolo_subcategoria", "id_protocolo_subcategoria", "id_protocolo_subcategoria");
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