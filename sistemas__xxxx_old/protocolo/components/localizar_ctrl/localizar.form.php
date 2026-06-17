<?php
/*
    categoria:    select
    subcategoria: select
    numero:       input
    op_ano:       select
    ano:          input
    cpf_cnpj:     input
    nome:         input
    exata:        checkbox
    situacao:     select
*/

$form = new ECompForm($row);

$categoriaCombo = new CategoriaOld();
$field = new EHtmlCombo("Categoria","id_protocolo_categoria");
$field->value = $categoriaCombo->id_protocolo_categoria;
$field->options = $categoriaCombo->selectAssoc();
$form->add($field);

$subcategoriaCombo = new SubCategoriaOld();
$field = new EHtmlCombo("Subcategoria","id_protocolo_subcategoria");
//$field->value = $subcategoriaCombo->id_protocolo_subcategoria;
//$field->options = $subcategoriaCombo->selectAssoc();
$form->add($field);

$field = new EHtmlInput("Número","numero");
$form->add($field);

$field = new EHtmlInput("Ano","ano");
$form->add($field);

$field = new EHtmlInput("CPF | CNPJ","cpf_cnpj");
$form->add($field);

$field = new EHtmlInput("Nome","nome");
$form->add($field);

$situacaoCombo = new StatusTipoOld();
$field = new EHtmlCombo("Situação","status_atual");
$field->value = $situacaoCombo->id_protocolo_status_tipo;
$field->options = $situacaoCombo->selectAssoc();
$form->add($field);

$form->show();

?>
