<?php

require_once EPath::classe("errorMessage");

class Pessoa extends EModel {

    var $id_pessoa = null;
    var $id_usuario = null;
    var $nome = null;
    var $cpf_cnpj = null;
	
    var $session_id = null;
    var $ultimo_acesso = null;
    var $pedido_nova_senha = null;
	
    var $identidade = null;
    var $orgao_emissor = null;
    var $cnh = null;
	
    var $telefone = null;
    var $email = null;
	
    var $uf = null;
    var $cidade = null;
    var $bairro = null;
    var $cep = null;
    var $logradouro = null;
    var $numero = null;
    var $complemento = null;

    function Pessoa() {
        $this->EModel("#p_pessoa", "id_pessoa", "nome", "nome");
    }

    function setErrorJs($campo, $msg) {
        $this->_error .= $msg;
        $this->_errorJs = " setTimeout(\"alert('" . ($msg) . "')\", 1000); $('#$campo').focus(); ";
    }

    function check() {
        $validador = new EValidate();

        if ($this->nome == "") {
            $this->setErrorJs("nome", "Nome é de preenchimento obrigatório.");
            return false;
        }
		if ($this->cpf_cnpj == "") {
			$this->setErrorJs("cpf_cnpj", "CPF/CNPJ é de preenchimento obrigatório.");
			return false;
        } else if (!$validador->cpf($this->cpf_cnpj) && !$validador->cnpj($this->cpf_cnpj)) {
			$this->setErrorJs("cpf_cnpj", "CPF/CNPJ inválido.");
			return false;
        }
        if (trim($this->email) == "") {
            $this->setErrorJs("email", "Email é de preenchimento obrigatório.");
            return false;
        } else if (!$validador->email($this->email)) {
			$this->setErrorJs("email", "E-mail inválido.");
			return false;
		}
/*		
        if ($this->identidade == "") {
            $this->setErrorJs("rg", "RG é de preenchimento obrigatório.");
            return false;
        }
        if (((int) $this->identidade) == 0) {
            $this->setErrorJs("rg", "RG não pode ser zero.");
            return false;
        }
*/

        return true;
    }
	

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
