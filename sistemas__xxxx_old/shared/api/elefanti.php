<?php

if (!is_array($cid)) $cid = array(0);

set_include_path(EConfig::$root.'/includes'.PATH_SEPARATOR.get_include_path());

$caminhoImgPadrao = "/arquivos/";
$caminhoArqPadrao = "/arquivos/";

$componente = $_REQUEST["option"];

$forcaMigalhaAdmin = true;
require_once EAPI_PATH."/path.class.php";
require_once EPath::inc(/*NAME_API.*/ "api/projeto.funcoes.php");
require_once EPath::lib("FirePHPCore/fb.php");
require_once EPath::lib("adodb5/adodb.inc.php");
require_once EPath::api("database.class.php");
require_once EPath::api("funcoes.php");
require_once EPath::api("comp.controller.class.php");
require_once EPath::api("admin.controller.class.php");
require_once EPath::api("comp.form.class.php");
require_once EPath::api("admin.form.class.php");
require_once EPath::api("admin.html.class.php");
require_once EPath::api("admin.toolbar.class.php");
require_once EPath::api("grid.class.php");
require_once EPath::api("grid_comp.class.php");
require_once EPath::api("function.class.php");
require_once EPath::api("function.banners.php");
require_once EPath::api("function.date.class.php");
require_once EPath::api("function.file.class.php");
require_once EPath::api("function.format.class.php");
require_once EPath::api("function.validate.class.php");
require_once EPath::api("model.class.php");
require_once EPath::api("sef.class.php");
require_once EPath::api("template.class.php");
require_once EPath::api("thumbnail.class.php");
require_once EPath::api("main.class.php");

?>