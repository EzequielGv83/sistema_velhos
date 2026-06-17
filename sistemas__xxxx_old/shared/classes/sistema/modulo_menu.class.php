<?php

class ModuloMenu extends EModel {
  var $id_modulo_menu = null;
  var $id_modulo = null;
  var $id_menu = null;

  function ModuloMenu() {
    $this->EModel('#__modulo_menu', 'id_modulo_menu', 'id_menu', 'id_modulo');
  }

  function check() {
    if ($this->id_modulo == "") {
      $this->setErrorJs("id_modulo", "Módulo é de preenchimento obrigatório.");
      return false;
    }
    return true;
  }
}
?>