<?php

class GrupoPermissao extends EModel {
  var $id_grupo_permissao = null;
  var $id_grupo = null;
  var $id_option = null;
  var $acesso = null;

  function GrupoPermissao() {
    $this->EModel("#__grupo_permissao", "id_grupo_permissao", "id_grupo_permissao", "id_grupo_permissao");
  }

  function check() {
    return true;
  }
}
?>