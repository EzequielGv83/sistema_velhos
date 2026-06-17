<?php

class Conteudo extends EModel {
  var $id_conteudo = null;
  var $id_conteudo_categoria = null;
  var $titulo = null;
  var $texto = null;
  var $data = null;
  var $publicado = null;
  var $ordering = null;

  function Conteudo() {
    $this->EModel('#__conteudo', 'id_conteudo', 'titulo', 'ordering');
  }

  function check() {
    if ($this->titulo == "") {
      $this->setErrorJs("titulo", "Título é de preenchimento obrigatório.");
      return false;
    }
    if ($this->texto == "") {
      $this->setErrorJs("texto", "Texto é de preenchimento obrigatório.");
      return false;
    }
    return true;
  }
}
?>