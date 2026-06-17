<?php

//require_once EPath::classe("errorMessage");

class Pessoa extends EModel {

    var $id_pessoa = null;
    var $nome = null;
    var $cargo = null;
//    var $registro = null;
    var $data_admissao = null;
	
    var $matricula = null;
    var $identidade = null;
    var $identidade_orgao = null;
    var $identidade_emissao = null;
    var $cpf = null;
//    var $tipo_sangue = null;
    var $data_nascimento = null;
    var $nacionalidade = null;
//    var $estado_civil = null;
    
//    var $pai = null;
//    var $mae = null;
    
    var $imagem = null;
    var $notcropped = null;

    function Pessoa() {
        $this->EModel("#c_pessoa", "id_pessoa", "nome", "nome");
    }
/*
    function setErrorJs($campo, $msg) {
        $this->_error .= $msg;
        $this->_errorJs = " setTimeout(\"alert('" . ($msg) . "')\", 1000); $('#$campo').focus(); ";
    }
*/
    function check() {
        return true;
    }
    
    function checkCracha() {
        $validador = new EValidate();

        if ($this->nome == "") {
            $this->setErrorJs("nome", "Nome é de preenchimento obrigatório.");
            return false;
        }
        if ($this->cargo == "") {
            $this->setErrorJs("cargo", "Cargo é de preenchimento obrigatório.");
            return false;
        }
//        if ($this->registro == "") {
//            $this->setErrorJs("registro", "Registro é de preenchimento obrigatório.");
//            return false;
//        }
        if ($this->data_admissao == "") {
            $this->setErrorJs("data_admissao", "Data de Admissão é de preenchimento obrigatório.");
            return false;
        }
        if ($this->matricula == "") {
            $this->setErrorJs("matricula", "Matricula é de preenchimento obrigatório.");
            return false;
        }
        if ($this->identidade == "") {
            $this->setErrorJs("identidade", "RG é de preenchimento obrigatório.");
            return false;
        }
        if ($this->identidade_emissao == "") {
            $this->setErrorJs("identidade_emissao", "Data de Emissão do RG é de preenchimento obrigatório.");
            return false;
        }
        if ($this->cpf == "") {
            $this->setErrorJs("cpf_cnpj", "CPF/CNPJ é de preenchimento obrigatório.");
            return false;
        } else if (!$validador->cpf($this->cpf) && !$validador->cnpj($this->cpf)) {
            $this->setErrorJs("cpf_cnpj", "CPF/CNPJ inválido.");
            return false;
        }
//        if ($this->tipo_sangue == "") {
//            $this->setErrorJs("tipo_sangue", "Tipo Sanguíneo é de preenchimento obrigatório.");
//            return false;
//        }
        if ($this->data_nascimento == "") {
            $this->setErrorJs("data_nascimento", "Data de Nascimento é de preenchimento obrigatório.");
            return false;
        }
        if ($this->nacionalidade == "") {
            $this->setErrorJs("nacionalidade", "Nacionalidade é de preenchimento obrigatório.");
            return false;
        }
//        if ($this->estado_civil == "") {
//            $this->setErrorJs("estado_civil", "Estado Civil é de preenchimento obrigatório.");
//            return false;
//        }

        return true;
    }
	
/*
    function isLogado() {
        if ($_SESSION["pessoa_id_pessoa"]) {
            $this->loadLogado();
            return (session_id() == $this->session_id);
        }
        return false;
    }

    function loadLogado() {
        $this->load($_SESSION["pessoa_id_pessoa"]);
    }

    function login() {
        $senha = md5($this->senha);
        $this->loadBy("cpf_cnpj", $this->cpf_cnpj);
        if ($senha == $this->senha) {
            $_SESSION["pessoa_id_pessoa"] = $this->id_pessoa;
            $this->session_id = session_id();
            $this->ultimo_acesso = @date("Y-m-d H:i:s");
            $this->pedido_nova_senha = '';
            $this->store();
            return true;
        }
        return false;
    }

    function isCadastrado($chk_cpf) {
        $this->loadBy("cpf_cnpj", $chk_cpf);
        if ($this->id_pessoa)
            return true;
        return false;
    }

    function inatividade() {
        //if (strtotime(date("Y-m-d H:i:s")) - strtotime($this->ultimo_acesso) > EConfig::$sessionLife) {
        // $this->logout();
        //} else {
        //$this->ultimo_acesso = date("Y-m-d H:i:s");
        //$this->store();
        // }
    }

    function storePessoa() {
        $this->session_id = session_id();
        $this->senha = md5($this->senha);
        $_SESSION["pessoa_id_pessoa"] = $this->id_pessoa;
        return $this->store();
    }
	
*/
    function logout() {
        if (isset($_SESSION["pessoa_id_pessoa"])) {
            $this->load($_SESSION["pessoa_id_pessoa"]);
            $this->session_id = "";
            $this->store();
        }
        unset($_SESSION["pessoa_id_pessoa"]);
    }
	

}

?>
