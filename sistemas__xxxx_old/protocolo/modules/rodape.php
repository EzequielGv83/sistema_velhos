<?php

$tpl = new ETemplate(EPath::tpl("rodape"));

/* Modelo PAGINA
$tpl->link_contato = ESef::url2sef("index.php?option=contato&Itemid=25");
$tpl->rodape_endereco = "Largo Engenheiro João Fernandes Moreira, S/N";
$tpl->rodape_cep = "96200-900";
$tpl->rodape_telefone = "(53) 3233.8400";
*/

$tpl->show();

?>