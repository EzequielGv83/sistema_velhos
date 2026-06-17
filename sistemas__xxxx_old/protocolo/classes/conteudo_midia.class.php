<?php

class ConteudoMidia extends EModel {
  var $id_conteudo_midia = null;
  var $id_conteudo = null;
  var $tipo = null;
  var $arquivo = null;

  function ConteudoMidia() {
    $this->EModel('#__conteudo', 'id_conteudo', 'titulo', 'ordering');
  }

  function check() {
    if ($this->tipo == "") {
      $this->setErrorJs("tipo", "Tipo é de preenchimento obrigatório.");
      return false;
    }
    if ($this->arquivo == "") {
      $this->setErrorJs("arquivo", "Arquivo é de preenchimento obrigatório.");
      return false;
    }
    return true;
  }
}
?>