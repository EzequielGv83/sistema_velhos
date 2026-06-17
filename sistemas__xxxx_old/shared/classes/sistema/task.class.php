<?php

class Task extends EModel {
  var $id_task = null;
  var $nome = null;
  var $task = null;

  function Task() {
    $this->EModel("#__task", "id_task", "nome", "nome");
  }

  function check() {
    return true;
  }
}
?>