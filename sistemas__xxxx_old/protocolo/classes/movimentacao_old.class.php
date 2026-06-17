<?php

require_once EPath::classe("errorMessage");

class MovimentacaoOld extends EModel {
    
    var $id_protocolo_movimentacao = null;
    var $id_protocolo  = null;
    var $id_operador  = null;
    var $data_movimentacao  = null;
    var $data_visualizacao  = null;
    var $data_resposta = null;
    var $texto  = null;
    var $id_protocolo_status_tipo  = null;
    var $redirecionado  = null;
    var $prazo_atendimento  = null;

    function MovimentacaoOld() {
        $this->EModel("#a_movimentacao", "id_protocolo_movimentacao", "id_protocolo_movimentacao", "id_protocolo_movimentacao");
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