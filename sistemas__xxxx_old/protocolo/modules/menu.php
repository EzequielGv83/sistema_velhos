<?php

$tpl = new ETemplate(EPath::tpl("menu"));

/* Modelo PAGINA*/
require_once(EPath::classe("menu"));
$menu = new Menu();

$rows = $menu->select("WHERE parent = 0 and publicado = 1");

for ($i = 0; $i < count($rows); $i++) {
  $subRows = $menu->select("WHERE parent = '".$rows[$i]->id_menu."' AND publicado = 1");
  $tpl->externo = "";
	if(count($subRows) == 1) {

      $titulo = $subRows[0]->titulo;
      $link = "index.php?".$subRows[0]->link."&Itemid=".$subRows[0]->id_menu."&id=";

      $option = explode("option=", $rows[$i]->link);
      $option = explode("&", $option[count($option)-1]);
      $option = $option[count($option)-1];

      $id = "id_".$option;

      $tpl->tipo = ($_REQUEST["option"] == $option) ? "menos" : "mais";
      $tpl->selecionado = ($_REQUEST["option"] == $option)?"selected":"";
//*
      require_once(EPath::classe($option));

      $vtOption = explode("_",$option);
      foreach ($vtOption as $pos => $option) {
      	$vtOption[$pos] = EFormat::capital($option);
      }
      $option = implode("",$vtOption);

      $obj = new $option();
      $where = "WHERE publicado = 1";
      if ($option == "ServicoTuristicoCategoria") { $where .= " AND id_servico_turistico_categoria_pai IS NULL"; }
      $subRows = $obj->select($where,"ORDER BY acessos DESC, ordering ASC, nome ASC",4);
//*
      $tpl->ultimo = "";
      for ($j = 0; $j < count($subRows); $j++) {
           $tpl->nome = $subRows[$j]->nome;
         $tpl->link = ESef::url2sef($link.$subRows[$j]->$id);
         $tpl->parseBlock("submenu");
      }
      $tpl->nome = $titulo;
      $tpl->link = ESef::url2sef("index.php?".$rows[$i]->link."&Itemid=".$rows[$i]->id_menu);
      $tpl->ultimo = 'class="ultimo"';
      $tpl->parseBlock("submenu");

      $tpl->parseBlock("tem_submenu");
      $tpl->link = "#";
	} else {
	   $tpl->tipo = "bullet";
      if(substr($rows[$i]->link, 0, 4) == "http") {
         $tpl->externo = "ext";
   	   $tpl->link = $rows[$i]->link;
      } else {
      	$tpl->link = ESef::url2sef("index.php?".$rows[$i]->link."&Itemid=".$rows[$i]->id_menu);
      }
	}
	$tpl->nome = $rows[$i]->titulo;
	$tpl->parseBlock("menu");
}
/**/

$tpl->show();

?>