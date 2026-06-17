<?php
//$tpl_caixa->titulo = "Caixa De entrada P2";

//$tpl_caixa->texto = "Bla Bla Bla"; 

// Monta Grid

$grid = new EGridComp();
$grid->setObj($this->obj);
$grid->searchGrid = false;
$grid->searchForm = 'cForm';

$col = new EGridColunaComp('ID', 'id_protocolo');
$col->width = 35;
$grid->add($col);

$col = new EGridColunaComp('Ano', 'ano');
$col->width = 25;
$grid->add($col);

$col = new EGridColunaComp('Numero', 'numero');
$col->width = 35;
$grid->add($col);

$col = new EGridColunaComp('Movimentaчуo Data', 'data_ultima_movimentacao');
$col->setData();
$col->width = 105;
$grid->add($col);

$col = new EGridColunaComp('Categoria', 'categoria->nome');
$col->width = 150;
$grid->add($col);

$col = new EGridColunaComp('Subcategoria', 'subcategoria->nome');
$col->width = 200;
$grid->add($col);

$col = new EGridColunaComp('Status', 'status_tipo->nome');
$col->width = 80;
$grid->add($col);

$grid->autoLista($rows, $total);
$grid->showComp();

//$tpl_caixa->grid = $grid->showComp("grid",$tpl_caixa);
//
//$tpl_caixa->show();
?>