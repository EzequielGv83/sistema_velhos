<?php

class Modulo extends EModel {
  var $id_modulo = null;
  var $titulo = null;
  var $posicao = null;
  var $ordering = null;
  var $is_admin = null;
  var $publicado = null;
  var $arquivo = null;

  function Modulo() {
    $this->EModel('#__modulo', 'id_modulo', 'titulo', 'posicao, ordering');
  }

  function check() {
    if ($this->titulo == "") {
      $this->setErrorJs("titulo", "Título é de preenchimento obrigatório.");
      return false;
    }
    if ($this->posicao == "") {
      $this->setErrorJs("posicao", "Posição é de preenchimento obrigatório.");
      return false;
    }
    return true;
  }
}
?>