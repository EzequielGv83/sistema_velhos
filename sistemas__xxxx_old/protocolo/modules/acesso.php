<?php

$tpl = new ETemplate(EPath::tpl("acesso"));

/* Modelo PAGINA
$tpl->acesso_login = ESef::url2sef("index.php?Itemid=8&option=acesso&task=login");
$tpl->acesso_senha = ESef::url2sef("index.php?Itemid=8&option=acesso&task=senha");
$tpl->acesso_cadastro = ESef::url2sef("index.php?Itemid=9&option=cliente");
*/

$tpl->show();

?>