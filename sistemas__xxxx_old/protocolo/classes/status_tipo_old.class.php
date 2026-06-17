<?php

require_once EPath::classe("errorMessage");

class StatusTipoOld extends EModel {

    var $id_protocolo_status_tipo = null;
    var $nome = null;

    function StatusTipoOld() {
        $this->EModel("#a_status_tipo", "id_protocolo_status_tipo", "nome", "id_protocolo_status_tipo");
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