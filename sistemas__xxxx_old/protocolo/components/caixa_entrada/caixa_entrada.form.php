<?php

$form = new ECompForm($row);

$categoriaCombo = new CategoriaOld();
$field = new EHtmlCombo("Categoria","id_protocolo_categoria");
$field->value = $categoriaCombo->id_protocolo_categoria;
$field->options = $categoriaCombo->selectAssoc();
$form->add($field);

$field = new EHtmlInput("ID Protocolo","id_protocolo");
$form->add($field);

$field = new EHtmlInput("ID Operador","id_operador");
$form->add($field);

$row->senha = "";
$field = new EHtmlInput("Ano","ano");
$form->add($field);

$form->show();

?>
