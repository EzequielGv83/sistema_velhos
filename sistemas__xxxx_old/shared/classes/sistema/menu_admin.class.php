<?php

class MenuAdmin extends EModel {
  var $id_menu_admin = null;
  var $titulo = null;
  var $subtitulo = null;
  var $link = null;
  var $icone = null;
  var $is_painel = null;
  var $parent = null;
  var $ordering = null;

  function MenuAdmin() {
    $this->EModel('#__menu_admin', 'id_menu_admin', 'titulo', 'parent, ordering');
  }
}
?>