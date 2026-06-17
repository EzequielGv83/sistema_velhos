<?php

// Tipo de Retorno
define("GET_ROOT", "0");
define("GET_LIVE", "1");

class EPath {

    private static $pathComponents = "/components/";
    private static $pathTpl = "/templates/";
    private static $pathCss = "/templates/css/";
    private static $pathJs = "/templates/js/";
    private static $pathImages = "/images/";
    private static $pathFlash = "/images/media/";
    private static $pathIncludes = "/includes/";
    private static $pathEapiProject = "/includes/api/";
    private static $pathSef = "/sef/";
    public static $option = "";

    public function __construct() {
        
    }

    private function ini() {
        global $option;
        EPath::$option = $option;
    }

    // ======================================================================
    public function root($arq) {
        return EConfig::$root . "/" . $arq;
    }

    public function rootAdmin($arq) {
        return EConfig::$rootAdmin . "/" . $arq;
    }

    public function live($arq) {
        return EConfig::$live . "/" . $arq;
    }

    public function liveAdmin($arq) {
        return EConfig::$liveAdmin . "/" . $arq;
    }

    // ======================================================================
    // ======================================================================
    public function flash($arq) {
        $paths[] = "/images/media/" . $arq;
        return EPath::verifica($paths, GET_LIVE);
    }

    public function css($arq) {
        $arq .= ".css";
        $paths[] = "/templates/css/" . $arq;
        return EPath::verifica($paths, GET_LIVE);
    }

    public function img($arq) {
        $paths[] = "/images/" . $arq;
        return EPath::verifica($paths, GET_LIVE);
    }

    public function arquivo($arquivo = "", $pasta = "") {
        EPath::ini();
        if ($pasta == "") {
            $pasta = EPath::$option;
        }
        $paths[] = "/arquivos/" . $pasta . "/" . $arquivo;
        return EConfig::$live . "/arquivos/" . $pasta . "/" . $arquivo;
    }

    public function arquivoRoot($arquivo = "", $pasta = "") {
        EPath::ini();

        if ($pasta == "") {
            $pasta = EPath::$option;
        }

        return EConfig::$root . "/arquivos/" . $pasta . "/" . $arquivo;
    }

    public function classe($arq = "") {
        EPath::ini();
        if ($arq == "") {
            $arq = EPath::$option;
        }
        $arq .= ".class.php";
        $paths[] = "/classes/" . $arq;
        $projeto = EPath::verifica($paths, GET_ROOT);
        if ($projeto) {
            return $projeto;
        } else {
            return EPath::apiClass($arq);
        }
    }

    public function apiClass($arq) {
        //$paths[] = ROOT. EPath::$pathEapiProject . "/classes/". $arq;
        $paths[] = ROOT_SHARED . "/classes/sistema/" . $arq;
        //$paths[] = EAPI_PATH . "/classes/" . $arq;
        return EPath::verificaApi($paths);
    }

    public function inc($arq) {
        $paths[] = "/includes/" . $arq;
        $paths[] = "/includes/lib/" . $arq;
        return EPath::verifica($paths, GET_ROOT);
    }

    public function modulo($arq) {
        $paths[] = "/modules/" . $arq;
        return EPath::verifica($paths, GET_ROOT);
    }

    public function component($arq, $isAdmin = false) {
        EPath::ini();

        if ($isAdmin) {
            $paths[] = "/components/" . $arq . "/admin." . $arq . ".php";
        } else {
            $paths[] = "/components/" . $arq . "/" . $arq . ".php";
        }

        return EPath::verifica($paths, GET_ROOT);
    }

    public function js($arq) {
        $arq .= ".js";
        $paths[] = "/templates/js/" . $arq;
        $projeto = EPath::verifica($paths, GET_LIVE);
        if ($projeto) {
            return $projeto;
        } else {
            return EPath::apiJs($arq);
        }
    }

    private function apiJs($arq) {
        return EAPI_LIVE . "/js/" . $arq;
    }

    public function api($arq) {
        $paths[] = ROOT . EPath::$pathEapiProject . $arq;
        $paths[] = EAPI_PATH . "/" . $arq;
        return EPath::verificaApi($paths);
    }

    public function lib($arq) {
        //return EAPI_PATH . "/" . $arq;
        //if($arq == "phpInputFilter/class.inputfilter.php") die(ROOT_SHARED . "/includes/lib/" . $arq);
        $paths[] = ROOT_SHARED . "/includes/lib/" . $arq;
        return EPath::verificaApi($paths);
    }

    public function adminToolbar($arq = "") {
        EPath::ini();
        $arq = $arq ? $arq : EPath::$option;
        $paths[] = "/components/" . $arq . "/toolbar." . $arq . ".php";
        $paths[] = "/components/_default/toolbar._default.php";
        return EPath::verifica($paths, GET_ROOT);
    }

    public function adminForm($arq = "") {
        EPath::ini();
        $arq = $arq ? $arq : EPath::$option;
        $paths[] = "/components/" . $arq . "/admin." . $arq . ".form.php";
        return EPath::verifica($paths, GET_ROOT);
    }
    
    public function compForm($arq = "") {
        EPath::ini();
        $arq = $arq ? $arq : EPath::$option;
        $paths[] = "/components/" . $arq . "/" . $arq . ".form.php";
        return EPath::verifica($paths, GET_ROOT);
    }

    public function adminList($arq = "") {
        EPath::ini();
        $arq = $arq ? $arq : EPath::$option;
        $paths[] = "/" . NAME_ADMIN . "/components/" . $arq . "/admin." . $arq . ".lista.php";
        return EPath::verifica($paths, GET_ROOT);
    }

    public function compList($arq = "") {
        EPath::ini();
        $arq = $arq ? $arq : EPath::$option;
//        $paths[] = "/" . NAME_SITE . "/components/" . $arq . "/" . $arq . ".lista.php";
        $paths[] = "/components/" . $arq . "/" . $arq . ".lista.php";
        return EPath::verifica($paths, GET_ROOT);        
    }

    public function adminController($arq = "") {
        EPath::ini();
        $arq = $arq ? $arq : EPath::$option;
        $paths[] = "/" . NAME_ADMIN . "/components/" . $arq . "/admin." . $arq . ".php";
        return EPath::verifica($paths, GET_ROOT);
    }

    public function tpl($tpl = "", $paramOption = "") {
        EPath::ini();
        $opt = (($paramOption != "") ? $paramOption : EPath::$option);
        if ($tpl == "")
            $tpl = $opt;
        $arq = $tpl . ".tpl";
        $paths[] = "/templates/components/" . $opt . "/" . $arq;
        $paths[] = "/templates/components/shared/" . $arq;
        $paths[] = "/templates/" . $tpl . "/index.tpl";
        return EPath::verifica($paths, GET_ROOT);
    }

	public function tplStruct($tpl = "") {
		EPath::ini();
		if ($tpl == "")
			$tpl = EPath::$option;
		$paths[] = "/templates/" . $tpl . "/index.php";
		return EPath::verifica($paths, GET_ROOT);
	}

    public function sef($arq) {
        $arq .= ".php";
        $paths[] = "/sef/" . $arq;
        return EPath::verifica($paths, GET_ROOT);
    }

    public function verifica($vet, $tipoRetorno) {
        EPath::ini();
        $pathReturn = false;

        if ($tipoRetorno == GET_ROOT) {
            $site = EConfig::$root;
            $admin = EConfig::$rootAdmin;
            $shared = EConfig::$rootShared;
            $api = EConfig::$rootApi;
        } elseif ($tipoRetorno == GET_LIVE) {
            $site = EConfig::$live;
            $admin = EConfig::$liveAdmin;
            $shared = EConfig::$liveShared;
            $api = EConfig::$liveApi;
        }

        if (is_array($vet)) {
            foreach ($vet as $path) {
                if (file_exists(EConfig::$root . $path)) {
                    $pathReturn = $site . $path;
                    break;
                }
                if (file_exists(EConfig::$rootAdmin . $path)) {
                    $pathReturn = $admin . $path;
                    break;
                }
                if (file_exists(EConfig::$rootShared . $path)) {
                    $pathReturn = $shared . $path;
                    break;
                }
                if (file_exists(EConfig::$rootApi . $path)) {
                    $pathReturn = $api . $path;
                    break;
                }
            }
        }
        return $pathReturn;
    }

    private function verificaApi($vet) {
        if (is_array($vet)) {
            foreach ($vet as $path) {
                if (file_exists($path)) {
                    return $path;
                    break;
                }
            }
        }
    }

}

?>