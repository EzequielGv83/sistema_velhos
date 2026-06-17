<?php

class Menu extends EModel {
  var $id_menu = null;
  var $titulo = null;
  var $link = null;
  var $html_id = null;
  var $publicado = null;
  var $parent = null;
  var $ordering = null;

  function Menu() {
    $this->EModel("#__menu", "id_menu", "titulo", "parent, ordering");
  }

  function check() {
    if ($this->titulo == "") {
      $this->setErrorJs("titulo", "Título é de preenchimento obrigatório.");
      return false;
    }
    return true;
  }
}
?>