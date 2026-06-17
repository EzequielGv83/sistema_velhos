<?php

class GrupoPermissaoTask extends EModel {
  var $id_grupo_permissao_task = null;
  var $id_grupo_permissao = null;
  var $id_task = null;

  function GrupoPermissaoTask() {
    $this->EModel("#__grupo_permissao_task", "id_grupo_permissao_task", "id_grupo_permissao_task", "id_grupo_permissao_task");
  }

  function check() {
    return true;
  }
}
?>