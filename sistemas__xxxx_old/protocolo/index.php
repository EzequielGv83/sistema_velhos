<?php

session_start();
define('_VALID_MOS', 1);

require_once 'configuration.php';
require_once EAPI;
require_once ROOT_SHARED . '/includes/kernel.php';

require_once EPath::classe("usuario");
$usuario = new Usuario();

//-------------------------------------------------------------------------
// Logica necessaria para a logica do login
if (isset($_POST["acesso"]) || isset($_GET["acesso"]))
	$acesso = (isset($_POST["acesso"])) ? $_POST["acesso"] : $_GET["acesso"];
else
	$acesso = false;

if ($acesso !== false) 
	if($acesso == "logout")
		$usuario->logout();
	elseif($acesso == "login") {
		$usuario->bind($_POST);
		$ok = $usuario->login();
		if($ok === false)
			$msg_login = "Login ou usuário inválidos";
	}
//-------------------------------------------------------------------------
$usuario->logout();
if ($usuario->isLogado()) {

	/*
    if ($_REQUEST["Itemid"] != 10000) {

        if (ESef::isSef($_SERVER["REQUEST_URI"])) {
            $_REQUEST = $_GET = ESef::sef2url($_SERVER["REQUEST_URI"]);

            if (!isset($_REQUEST["Itemid"])) {
                $requestUri = (strpos($_SERVER["REQUEST_URI"],"index.php")!==false) ? substr($_SERVER["REQUEST_URI"],0,strpos($_SERVER["REQUEST_URI"],"index.php")) : $_SERVER["REQUEST_URI"];
                $url = ESef::url2sef("http://" . $_SERVER["HTTP_HOST"] . $requestUri . "index.php?Itemid=1&option=home");
                header("Location:" . $url);
                exit();
            }
            if ($_POST["formsef"]) {
                $resets = explode(",", $_POST["reset"]);
                foreach ($resets as $reset) {
                    unset($_GET[$reset]);
                }
                unset($_POST["reset"]);
                unset($_POST["formsef"]);
                $parametros = array();
                foreach ($_POST as $chave => $valor) {
                    if ($chave && $valor) {
                        $_GET[$chave] = $valor;
                    } else {
                        unset($_GET[$chave]);
                    }
                }
                foreach ($_GET as $chave => $valor) {
                    $parametros[] = "$chave=$valor";
                }
                $url = ESef::url2sef("index.php?" . implode("&", $parametros));
                header("Location:" . $url);
                exit();
            }
        } else {

            if ($_GET["is_grid"] == true) {
                //fbug("UEPA is_grid","protocolo/index.php");
            } else {
                if (!isset($_REQUEST["Itemid"]) && !isset($_REQUEST["itemId"]) && !isset($_REQUEST["sair"])) {
                    $url = ESef::url2sef("http://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"] . "index.php?Itemid=1&option=home");
                    header("Location:" . $url);
                    exit();
                } else {
                    $url = ESef::url2sef($_SERVER["REQUEST_URI"]);
                    if ($url != ("http://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"])) {
                        exit($url);
                        header("Location:" . $url);
                        exit();
                    }
                }
            }
        }
    }
    EMain::init();

    if ($path = EPath::component(EMain::getComponent())) {
        ob_start();
        require_once ($path);
        $_OPTION['buffer'] = ob_get_contents();
        ob_end_clean();
    } else {
        echo "<h2>Componente '" . EMain::getComponent() . "' em '" . EPath::component(EMain::getComponent()) . "' não encontrado</h2>";
        exit();
    }

    if (EMain::getTemplate() != "") {
        require_once EPath::tplStruct(EMain::getTemplate());
    } else {
        $url = ESef::url2sef("http://" . $_SERVER["HTTP_HOST"]);
        header("Location:" . $url);
        exit();
    }
	*/
} else
	require_once EPath::tplStruct("login");

?>