<?php

$tpl = new ETemplate(EPath::tpl("barra"));

/* Modelo PAGINA
require_once EPath::classe("barra");
$barra = new Barra();

$tpl->link_home = ESef::url2sef("index.php?Itemid=1&option=home");
$rows = $barra->select("WHERE publicado_combo = 1", "ORDER BY titulo, titulo_reduzido, ordering");
foreach($rows as $row) {
	$tpl->titulo = ($row->titulo)?$row->titulo:$row->titulo_reduzido;
	$tpl->link = $row->link;
	$tpl->parseBlock("servicos_combo");
}

$cores = array(0=>"verde", 1=>"laranja", 2=>"azul", 3=>"branco");
$rows = $barra->select("WHERE publicado_botao = 1", "ORDER BY RANDOM()", 4);
foreach ($rows as $row) {
	$tpl->titulo = ($row->titulo_reduzido) ? $row->titulo_reduzido : $row->titulo;
	$tpl->link = $row->link;
	while (!isset($cores[$i = rand(0,3)]));
	$tpl->cor = $cores[$i];
	unset($cores[$i]);
	$tpl->parseBlock("servicos_botoes");
}
*/

$tpl->show();

?>