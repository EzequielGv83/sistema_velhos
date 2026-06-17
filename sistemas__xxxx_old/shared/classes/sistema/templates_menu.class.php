<?php

class TemplatesMenu extends EModel {
  var $template = null;
  var $menu_id = null;

  function TemplatesMenu() {
    $this->EModel('#__templates_menu', 'menu_id', 'template', 'template');
  }

  function check() {
    return true;
  }
}
?>