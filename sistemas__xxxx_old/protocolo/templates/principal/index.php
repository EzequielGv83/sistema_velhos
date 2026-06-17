<?php

$tpl = new ETemplate(EPath::tpl("principal"));

$texto = $description = $title = "";
if (file_exists(EPath::sef($_REQUEST["option"]))) {
	require_once (EPath::sef($_REQUEST["option"]));
	$vtNome = explode("_",$_REQUEST["option"]);
	foreach ($vtNome as $pos => $valor) { $vtNome[$pos] = ucwords($valor); }
	$funcaoOption = implode("",$vtNome);
	$funcao = "strSef".$funcaoOption;
	$texto = $funcao($_REQUEST);
	$funcao = "strSef".$funcaoOption."Description";
	$description = $funcao($_REQUEST);
	$funcao = "strSef".$funcaoOption."Title";
	$title = $funcao($_REQUEST);
}
require_once (EPath::classe("menu"));
$menu = new Menu();
$menu->load($_REQUEST["Itemid"]);
if ($menu->parent) { $menu->load($menu->parent); }
$tpl->title = EConfig::$siteName . ($menu->titulo ? " > " . $menu->titulo : "") . ($title ? $title : "");
$tpl->copyright = EConfig::$clientName;
$tpl->keywords = implode(", ", EConfig::$siteKeywords);
$tpl->classification = implode("; ", EConfig::$siteKeywords);
$tpl->description = $description;
if ($arq_css = EPath::css($_REQUEST["option"])) {
	$tpl->arq_css = $arq_css;
	$tpl->parseBlock("tem_arq_css");
}
if ($arq_js = EPath::js($_REQUEST["option"])) {
	$tpl->arq_js = $arq_js;
	$tpl->parseBlock("tem_arq_js");
}
/*
require_once(EPath::classe("pessoa"));
$pessoa = new Pessoa();
if( $pessoa->isLogado() ) {
	$pessoa->loadLogado();
	$pessoa->inatividade();
}
*/
$tpl->mod_propaganda = EMain::getModulo("propaganda", true);
$tpl->mod_barra = EMain::getModulo("barra", true);
$tpl->mod_cabecalho = EMain::getModulo("cabecalho", true);
$tpl->mod_menu = EMain::getModulo("menu", true);
$tpl->mod_lateral = EMain::getModulo("lateral", true);
$tpl->mod_esquerda = EMain::getModulo("esquerda", true);
$tpl->mod_rodape = EMain::getModulo("rodape", true);
$tpl->mod_login = EMain::getModulo("login", true);

/* Modelo ELEFANTI
if($_REQUEST["id"]) {
  require_once(EPath::sef($_REQUEST["option"]));
  $funcao = "strSef".ucwords($_REQUEST["option"]);
  $texto = $funcao($_REQUEST);
} else {
   $texto = "";
}
if ($_REQUEST["task"] != "logar") { $tpl->mod_acesso = EMain::getModulo("acesso",true); }
require_once(EPath::classe("menu"));
$menu = new Menu();
$menu->load($_REQUEST["Itemid"]);
if ($menu->parent) $menu->load($menu->parent);
$tpl->title = EConfig::$siteName . ($menu->titulo ? (" > ".$menu->titulo.($texto ? " - ".$texto : "")) : "" );
$arquivo_option = EConfig::$sitePrefix.".".$_REQUEST["option"];
if ($tpl->arq_js = EPath::js($arquivo_option)) { $tpl->parseBlock("tem_arq_js"); }
if ($tpl->arq_css = EPath::css($arquivo_option)) { $tpl->parseBlock("tem_arq_css"); }
$tpl->mod_cabecalho = EMain::getModulo("cabecalho",true);
$tpl->mod_login = EMain::getModulo("login",true);
$tpl->mod_menu_lateral = EMain::getModulo("menu",true);
//$tpl->mod_menu_superior = EMain::getModulo("menu_superior",true);
//$tpl->mod_rodape = EMain::getModulo("rodape",true);
if ($_REQUEST["option"] == "home") { $tpl->mod_oferta = EMain::getModulo("oferta",true); }
/*
require_once (EPath::classe("institucional"));
$institucional = new Institucional();
$institucional->load(1);*
$tpl->description = substr(trim($institucional->bem_vindo),0,200);
*/

//////////////////////////////////////////////////////////////////////////////////////////////////////////

/* Modelo PAGINA
$texto = $description = $title = "";
if (file_exists(EPath::sef($_REQUEST["option"]))) {
  require_once (EPath::sef($_REQUEST["option"]));
  $vtNome = explode("_",$_REQUEST["option"]);
  foreach ($vtNome as $pos => $valor) { $vtNome[$pos] = ucwords($valor); }
  $funcaoOption = implode("",$vtNome);
  $funcao = "strSef".$funcaoOption;
  $texto = $funcao($_REQUEST);
  $funcao = "strSef".$funcaoOption."Description";
  $description = $funcao($_REQUEST);
  $funcao = "strSef".$funcaoOption."Title";
  $title = $funcao($_REQUEST);
}
if ($description == "") {
    require_once EPath::classe("noticia");
    $noticia = new Noticia();
    $rows = $noticia->select("WHERE ordem != 0 AND publicado = 1", "ORDER BY ordem ASC", 1);
    if (count($rows)) {
        $row = $rows[0];
        $description = trim($row->texto);
        if ($description != "") {
            $vt_texto = explode("<br />", nl2br($description));
            $description = $vt_texto[0];
        } else {
            $description = EConfig::$siteName;
        }
    }
}
require_once (EPath::classe("menu"));
$menu = new Menu();
$menu->load($_REQUEST["Itemid"]);
if ($menu->parent) { $menu->load($menu->parent); }
$tpl->title = EConfig::$siteName . ($menu->titulo ? " > " . $menu->titulo : "") . ($title ? $title : "");
$tpl->copyright = EConfig::$clientName;
$tpl->keywords = implode(", ", EConfig::$siteKeywords);
$tpl->classification = implode("; ", EConfig::$siteKeywords);
$tpl->description = $description;
if ($arq_css = EPath::css($_REQUEST["option"])) {
    $tpl->arq_css = $arq_css;
    $tpl->parseBlock("tem_arq_css");
}
if ($arq_js = EPath::js($_REQUEST["option"])) {
    $tpl->arq_js = $arq_js;
    $tpl->parseBlock("tem_arq_js");
}
$tpl->data = EDate::diaExtenso(date("d/m/Y"), true) . "<br/>" . EDate::dataExtenso(date("d/m/Y"),true);
require_once(EPath::classe("aviso"));
$aviso = new Aviso();
$rows = $aviso->select("WHERE tipo = 1 AND publicado = 1 AND dt_inicial <= now() AND dt_final >= now()");
if (count($rows)) {
    foreach ($rows as $row) {
        $tpl->aviso = $row->mensagem;
        $tpl->parseBlock("avisos");
    }
    $tpl->parseBlock("tem_avisos");
}
$rows = $aviso->select("WHERE tipo = 0 AND publicado = 1 AND dt_inicial <= now() AND dt_final >= now()");
if (count($rows)) {
    foreach ($rows as $row) {
        $tpl->aviso = $row->mensagem;
        $tpl->parseBlock("avisos_pauta");
    }
    $tpl->parseBlock("tem_avisos_pauta");
}
require_once(EPath::classe("pessoa"));
$pessoa = new Pessoa();
if( $pessoa->isLogado() ) { $pessoa->loadLogado(); $pessoa->inatividade();
//    if($_REQUEST["Itemid"] == 38 || $_REQUEST["Itemid"] == 39 || $_REQUEST["Itemid"] == 40) {
        $menu = array(0 => array(0 => "Meus dados", 1 => "index.php?Itemid=39&option=cadastro" ),
                      1 => array(0 => "Requisições", 1 => "index.php?Itemid=40&option=requisicao"),
                      2 => array(0 => "Acompanhamentos", 1 => "index.php?Itemid=46&option=acompanhamento")
                );
        for($i = 0; $i < count($menu); $i++) {
            $pos = strpos($menu[$i][1], "Itemid=") + 7;
            if( $_REQUEST["Itemid"] == substr($menu[$i][1],$pos,2) )
                $tpl->pessoa_menu_nome = "". $menu[$i][0] ."";
            else
                $tpl->pessoa_menu_nome = $menu[$i][0];

            $tpl->pessoa_menu_link = ESef::url2sef( $menu[$i][1] );
            $tpl->parseBlock("item_menu");
        }
        $tpl->parseBlock("pessoa_menu");
//    }
}
$tpl->mod_painel_eletronico = EMain::getModulo("p_eletronico", true);
$tpl->mod_propaganda = EMain::getModulo("propaganda", true);
$tpl->mod_barra = EMain::getModulo("barra", true);
$tpl->mod_cabecalho = EMain::getModulo("cabecalho", true);
$tpl->mod_menu = EMain::getModulo("menu", true);
$tpl->mod_lateral = EMain::getModulo("lateral", true);
$tpl->mod_esquerda = EMain::getModulo("esquerda", true);
$tpl->mod_rodape = EMain::getModulo("rodape", true);
$tpl->mod_login = EMain::getModulo("login", true);
*/


$tpl->show();

?>