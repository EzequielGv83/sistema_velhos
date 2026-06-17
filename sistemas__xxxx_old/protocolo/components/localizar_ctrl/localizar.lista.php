<?php

$grid = new EGridComp();
$grid->setObj($this->obj);
$grid->searchGrid = false;
$grid->searchForm = 'cForm';

$col = new EGridColunaComp('ID', 'id_protocolo');
$col->width = 35;
$grid->add($col);

$col = new EGridColunaComp('Numero', 'numero');
$col->width = 35;
$grid->add($col);

$col = new EGridColunaComp('Ano', 'ano');
$col->width = 25;
$grid->add($col);

$col = new EGridColunaComp('Situaчуo', 'status_tipo->nome');
$col->width = 80;
$grid->add($col);

$col = new EGridColunaComp('CPF | CNPJ', 'cpf_cnpj_interessado');
$col->width = 80;
$grid->add($col);

$col = new EGridColunaComp('Nome', 'nome_interessado');
$col->width = 105;
$grid->add($col);

$grid->autoLista($rows, $total);
$grid->showComp();

?>