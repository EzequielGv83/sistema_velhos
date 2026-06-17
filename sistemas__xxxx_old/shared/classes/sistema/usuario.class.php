<?php

class Usuario extends EModel {

    var $id_usuario = null;
    var $nome = null;
    var $login = null;
    var $senha = null;
    var $session_id = null;
    var $ultimo_login = null;
    var $ultimo_acesso = null;
    var $is_admin = null;
    var $is_primeiro_acesso = null;

    function Usuario() {
        $this->EModel("#__usuario", "id_usuario", "nome", "nome");
    }

    function isLogado() {
        if ($_SESSION["usuario_id_usuario"]) {
            $this->loadLogado();
            return (session_id() == $this->session_id);
        }
        return false;
    }

    function loadLogado() {
        $this->load($_SESSION["usuario_id_usuario"]);
    }

    function login() {
		$senha = md5($this->senha);
        $this->loadBy("login", $this->login);
        if ($senha == $this->senha) {
            $_SESSION["usuario_id_usuario"] = $this->id_usuario;
            $this->session_id = session_id();
            $this->ultimo_login = @date("Y-m-d H:i:s");
            $this->ultimo_acesso = @date("Y-m-d H:i:s");
            $this->store();
            return true;
        }
        return false;
    }
    
    function inatividade() {
        if (@strtotime(@date("Y-m-d H:i:s")) - @strtotime($this->ultimo_acesso) > EConfig::$sessionLifeAdmin) {
            $this->logout();
        } else {
            $this->ultimo_acesso = @date("Y-m-d H:i:s");
            $this->store();
        }
    }

    function storeLogin() {
        $this->session_id = session_id();
        $ret = $this->store();
        $_SESSION["usuario_id_usuario"] = $this->id_usuario;
        return $ret;
    }

    function logout() {
        if (isset($_SESSION["usuario_id_usuario"])) {
            $this->load($_SESSION["usuario_id_usuario"]);
            $this->session_id = "";
            $this->store();
        }
        unset($_SESSION["usuario_id_usuario"]);
    }

    function setPermissao() {
        global $db;
        $db->setQuery("SELECT DISTINCT o.option, gp.acesso, t.task FROM #__usuario u
                     INNER JOIN #__usuario_grupo ug ON u.id_usuario = ug.id_usuario
                     INNER JOIN #__grupo_permissao gp ON ug.id_grupo = gp.id_grupo
                     INNER JOIN #__option o ON gp.id_option = o.id_option
                     LEFT JOIN #__grupo_permissao_task gpt ON gp.id_grupo_permissao = gpt.id_grupo_permissao AND gp.acesso = 0
                     LEFT JOIN #__task t ON gpt.id_task = t.id_task
                     WHERE u.id_usuario = " . $_SESSION["usuario_id_usuario"]);
        $rows = $db->loadAssocList();
        $_SESSION["usuario_permissao"] = array();
        foreach ($rows as $i => $row) {
            if ($row["acesso"]) {
                $_SESSION["usuario_permissao"][$row["option"]][] = "";
            } else {
                $tasks = explode("/", $row["task"]);
                foreach ($tasks as $tk) {
                    $_SESSION["usuario_permissao"][$row["option"]][] = $tk;
                }
            }
        }
        $_SESSION["usuario_permissao"]["admin"][] = "";
    }

    function isPermitido($optionPermissao, $taskPermissao) {
        global $usuario;
        return ((isset($_SESSION["usuario_permissao"][$optionPermissao]) && ($_SESSION["usuario_permissao"][$optionPermissao][0] == "" || in_array($taskPermissao, $_SESSION["usuario_permissao"][$optionPermissao]) || $taskPermissao == "")) || $optionPermissao == "" || $usuario->is_admin == 1);
    }

    function check() {
        if ($this->nome == "") {
            $this->setErrorJs("nome", "Nome é de preenchimento obrigatório.");
            return false;
        }
        if ($this->login == "") {
            $this->setErrorJs("login", "Login é de preenchimento obrigatório.");
            return false;
        }
        if ($this->id_usuario == "" && $this->senha == "") {
            $this->setErrorJs("senha", "Senha é de preenchimento obrigatório.");
            return false;
        }
        return true;
    }

}

?>