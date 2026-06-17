<?php

$tpl = new ETemplate(EPath::tpl("propaganda"));

/* Modelo PAGINA
$tpl->propaganda_imagem = EPath::img("propaganda/prop_1.jpg");
//$tpl->propaganda_link = ESef::url2sef("index.php?Itemid=34&option=conteudo");
$tpl->propaganda_link = ESef::url2sef("index.php?Itemid=18&option=secretaria&task=lista&menu=28", "smf" );
$tpl->propaganda_fecha = EPath::img("fancybox/fancy_closebox.png");
$tpl->parseBlock("banner");
*/

if (!isset($_SESSION["visualizar_banner"]) || $_SESSION["visualizar_banner"] == 1) {
    $tpl->show();
    $_SESSION["visualizar_banner"] = 0;
}

?>
