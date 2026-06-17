<?php

$tpl = new ETemplate(EPath::tpl("cabecalho"));

/* Modelo PAGINA
require EPath::classe("banner");

$tplBanner = new ETemplate(EPath::tpl("banner"));

$banner = new Banner();
$rows = $banner->select(" WHERE publicado = 1 ");

$selecionado = rand(0,6);

for ($i=0; $i < 7; $i++) {

	$row = $rows[$i];

	$tplBanner->imagem = $row->imagem;
	if($row->link) {
	   $tplBanner->link = $row->link;
	   $tplBanner->parseBlock("tem_link");
	   $tplBanner->parseBlock("tem_link2");
	}
	$tplBanner->legenda = ($row->legenda)?$row->legenda:$row->titulo;
	//$tplBanner->titulo = ($row->titulo)?$row->titulo:$row->legenda;

	$tpl->indice = $i+1;
	$tpl->class  = ($i == $selecionado ? "selected" : "");
	$tpl->banner = $tplBanner->getContent();
	$tpl->parseBlock("cabecalho_foto");

	$tpl->pos_indice = $i+1;
	$tpl->pos_class = ($i == $selecionado ? "selected" : "");
	$tpl->parseBlock("cabecalho_pos");
}
*/

$tpl->show();

?>