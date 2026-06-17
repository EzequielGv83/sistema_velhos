<?php

class Grupo extends EModel {
  var $id_grupo = null;
  var $nome = null;

  function Grupo() {
    $this->EModel("#__grupo", "id_grupo", "nome", "nome");
  }

  function check() {
    if ($this->nome == "") {
      $this->setErrorJs("nome", "Nome é de preenchimento obrigatório.");
      return false;
    }
    return true;
  }
}
?>