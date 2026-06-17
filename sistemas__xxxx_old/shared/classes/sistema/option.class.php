<?php

class Option extends EModel {
  var $id_option = null;
  var $nome = null;
  var $option = null;

  function Option() {
    $this->EModel("#__option", "id_option", "nome", "nome");
  }

  function check() {
    return true;
  }
}
?>