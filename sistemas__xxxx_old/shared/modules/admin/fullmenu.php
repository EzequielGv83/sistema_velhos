<?php

include_once EPath::classe("menu_admin");

echo montaMenu(0, 1);

function montaMenu($parent, $nivel) {
   global $usuario;
   
   $menuAdmin = new MenuAdmin();
   $rows = $menuAdmin->select("where parent = ".$parent);   
   $retorno = "";
   $totalPermitido = 0;
   
   if (count($rows)) {
      $retorno .= "<ul".(($parent ==0)?" class='sf-menu'":"").">";
      foreach ($rows as $row) {
         $optionPermissao = explode("option=", $row->link);
         $optionPermissao = explode("&", $optionPermissao[1]);
         if($usuario->isPermitido($optionPermissao[0], "")) {
            $totalPermitido++;
            $link = $row->link ? " href='index.php?".$row->link."&Adminid=".$row->id_menu_admin."'" : "";
            $titulo = $row->titulo;
            $icone = (($row->icone and $row->parent)?"<img src='".EPath::img("menu/".$row->icone)."' alt=''>&nbsp;&nbsp;&nbsp;":"");
            
            $retorno .= "<li><a class='nivel-$nivel'".$link.">$icone"."$titulo</a>";
            $retorno .= montaMenu($row->id_menu_admin, $nivel+1);
            $retorno .= "</li>";
         }
      }
      $retorno .= "</ul>";
   }
   return ($totalPermitido == 0 && count($rows) > 0)?"":$retorno;
}

?>