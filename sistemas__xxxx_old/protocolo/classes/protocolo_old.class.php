<?php

require_once EPath::classe("errorMessage");

class ProtocoloOld extends EModel {

    var $id_protocolo = null;
    var $id_protocolo_subcategoria = null;
    var $id_operador = null;
    var $id_interessado = null;
    var $ano = null;
    var $numero = null;
    var $assunto = null;
    var $texto = null;
    var $id_protocolo_categoria = null;
    
    var $cpf_cnpj_interessado = null;
    var $nome_interessado = null;
    
    var $data_abertura = null;
    var $data_ultima_movimentacao = null;
    var $operador_atual = null;
    var $status_atual = null;
    var $id_requerente = null;
    var $cpf_cnpj_requerente = null;
    var $nome_requerente = null;
    var $tipo = null;
    var $prazo_atendimento = null;
    var $id_dependente = null;

    function ProtocoloOld() {
        $this->EModel("#a_protocolo", "id_protocolo", "id_protocolo", "id_protocolo");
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