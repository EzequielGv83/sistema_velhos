<?php

$tpl = new ETemplate(EPath::tpl("publicidade"));

/* Modelo PAGINA
require_once (EPath::classe("banner"));
$banner = new Banner();

$rows = $banner->select("WHERE publicado = 1","ORDER BY ordering",4);

for ($i=0; $i < count($rows); $i++) {
  $tpl->link = $rows[$i]->url;
  $tpl->titulo = $rows[$i]->titulo;
  $tpl->imagem = $rows[$i]->imagem;
  $tpl->parseBlock("publicidade");
}
*/

$tpl->show();

?>