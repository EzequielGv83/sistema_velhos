<?php

class Sef extends EModel {
  var $id_sef = null;
  var $url_parametro = null;

  function Sef() {
    $this->EModel('#__sef', 'id_sef', 'url_parametro', 'id_sef');
  }

  function check() {
    return true;
  }
}
?>