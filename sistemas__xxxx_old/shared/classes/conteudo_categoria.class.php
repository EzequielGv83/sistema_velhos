<?php

class ConteudoCategoria extends EModel {
  var $id_conteudo_categoria = null;
  var $nome = null;

  function ConteudoCategoria() {
    $this->EModel('#__conteudo_categoria', 'id_conteudo_categoria', 'nome', 'nome');
  }

  function check() {
    return true;
  }
}
?>