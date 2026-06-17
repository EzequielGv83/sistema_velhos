<?php

require_once EPath::classe("errorMessage");

class SistemaOperadorOld extends EModel {

    var $id_operador = null;
    var $nome = null;
    var $senha = null;
    var $visivel = null;
    var $email = null;
    var $fone1 = null;
    var $fone2 = null;
    var $fone_pessoal = null;
    var $id_unidade = null;
    var $id_pessoa = null;
    var $id_secretaria = null;
    var $login = null;
    var $data_ultima_alteracao = null;
    var $matricula = null;
    var $id_ponto = null;
    var $batida_online = null;
    var $horas_extras = null;
    var $banco_horas = null;
    var $cnh = null;
    var $cargo = null;
    var $insalubridade = null;
    var $menu_barra = null;
    var $id_operador_criacao = null;
    var $login_externo_status = null;
    var $login_externo_data = null;

    function SistemaOperadorOld() {
        $this->EModel("#p_sistema_operador", "id_operador", "id_operador", "id_operador");
    }

    function setErrorJs($campo, $msg) {
        $this->_error .= $msg;
        $this->_errorJs = " setTimeout(\"alert('" . ($msg) . "')\", 1000); $('#$campo').focus(); ";
    }

    function check() {

        return true;
    }

}

?>