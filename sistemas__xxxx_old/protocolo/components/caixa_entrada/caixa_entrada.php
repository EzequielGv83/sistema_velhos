<?php

$tpl = new ETemplate(EPath::tpl("caixa_entrada"));

require_once (EPath::classe("menu"));
$menu = new Menu();
$menu->load($_REQUEST["Itemid"]);
if ($menu->parent) {$menu->load($menu->parent);}
$tpl->secao_titulo = $menu->titulo;

require_once (EPath::classe("protocolo_old"));
require_once (EPath::classe("categoria_old"));
require_once (EPath::classe("subcategoria_old"));
require_once (EPath::classe("status_tipo_old"));

$situacao = new StatusTipoOld();
$rows = $situacao->selectIn( array(1,3) );
foreach ($rows as $row) {
    $tpl->situacao_value = $row->id_protocolo_status_tipo;
    $tpl->situacao_descricao = $row->nome;
    $tpl->parseBlock('situacao');
}

$protocolo = new ProtocoloOld;

$grid = new EGrid();
$grid->setObj( $protocolo );

$categoria = $protocolo->join("inner", new CategoriaOld(), "", array("id_protocolo_categoria", "id_protocolo_categoria"));
$subcategoria = $protocolo->join("inner", new SubCategoriaOld(), "", array("id_protocolo_subcategoria", "id_protocolo_subcategoria"));
$status_tipo = $protocolo->join("inner", new StatusTipoOld(), "", array("status_atual", "id_protocolo_status_tipo"));

$id_operador = "19";
$where = "WHERE operador_atual=" . $id_operador . " AND tipo!=4 AND tipo!=5 AND tipo!=2 AND status_atual IN(1,3) ".($_POST["situacao"]?'AND status_atual = '.$_POST["situacao"]:'');
$where = $grid->setWhere($where, array("categoria" => $categoria, "subcategoria" => $subcategoria, "status_tipo" => $status_tipo));

$total = $protocolo->selectCountJoin($where);
$rows = $protocolo->selectJoin($where, $grid->sort, $grid->limit, $grid->offset);

//------------------------------------------------------------------------------

$col = new EGridColunaComp('ID', 'id_protocolo');
$col->width = 35;
$grid->add($col);

$col = new EGridColunaComp('Numero', 'numero');
$col->width = 35;
$grid->add($col);

$col = new EGridColunaComp('Ano', 'ano');
$col->width = 25;
$grid->add($col);

$col = new EGridColunaComp('Categoria', 'categoria->nome');
$col->width = 150;
$grid->add($col);

$col = new EGridColunaComp('Subcategoria', 'subcategoria->nome');
$col->width = 200;
$grid->add($col);

$col = new EGridColunaComp('Movimentação Data', 'data_ultima_movimentacao');
$col->setData();
$col->width = 105;
$grid->add($col);

$col = new EGridColunaComp('Status', 'status_tipo->nome');
$col->width = 80;
$grid->add($col);
//------------------------------------------------------------------------------

$grid->is_editavel = false;
$grid->searchGrid = false;
$grid->searchForm = 'entrada-form';
$grid->autoLista($rows, $total);
$grid->showGrid("grid");

if(!$grid->isResultAdmin) $tpl->show();

?>
