<?php

class UsuarioGrupo extends EModel {
  var $id_usuario_grupo = null;
  var $id_grupo = null;
  var $id_usuario = null;

  function UsuarioGrupo() {
    $this->EModel("#__usuario_grupo", "id_usuario_grupo", "id_usuario_grupo", "id_usuario_grupo");
  }

  function check() {
    if ($this->id_grupo == "") {
      $this->setErrorJs("id_grupo", "Grupo é de preenchimento obrigatório.");
      return false;
    }
    return true;
  }
}
?>