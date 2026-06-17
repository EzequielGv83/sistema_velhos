<?php

$tpl = new ETemplate(EPath::tpl("home"));

require_once (EPath::classe("menu"));
$menu = new Menu();
$menu->load($_REQUEST["Itemid"]);
if ($menu->parent) {$menu->load($menu->parent);}
$tpl->secao_titulo = $menu->titulo;

$tpl->conteudo = "Pagina inicial do inicio do começo do principio";

$tpl->show();

?>
