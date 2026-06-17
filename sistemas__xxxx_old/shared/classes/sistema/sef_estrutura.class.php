<?php

class SefEstrutura extends EModel {
  var $id_sef_estrutura = null;
  var $url_parametro = null;
  var $url_sef = null;

  function SefEstrutura() {
    $this->EModel('#__sef_estrutura', 'id_sef_estrutura', 'url_sef', 'id_sef_estrutura');
  }

  function check() {
    return true;
  }
}
?>