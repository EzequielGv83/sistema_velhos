<?php

class OptionTask extends EModel {
  var $id_task = null;
  var $id_option = null;

  function OptionTask() {
    $this->EModel("#__option_task", "id_task", "id_task", "id_task");
  }

  function check() {
    return true;
  }
}
?>