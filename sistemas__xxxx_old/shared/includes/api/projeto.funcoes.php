<?php

class EProject {   
   function paginacao($total, $paginacao, $paginaAtual, $url, $show = 10) {
      $totalPaginas = ceil($total/$paginacao);
      if ($totalPaginas>1) {
         $tpl = new ETemplate(EPath::tpl("paginacao"));
      
         if($paginaAtual != 1) {
            $tpl->link = ESef::url2sef($url."&pag=".($paginaAtual-1));
            $tpl->parseBlock("tem_anterior");
         }
         if($paginaAtual!=$totalPaginas) {
            $tpl->link = ESef::url2sef($url."&pag=".($paginaAtual+1));
            $tpl->parseBlock("tem_proximo");
         }
         
         $metade = ceil($show/2);
         
         $inicio = (($paginaAtual < $metade || !$show)?1:(($paginaAtual > ($totalPaginas - $metade))?((($totalPaginas - $show) > 0)?($totalPaginas - $show + 1):1):($paginaAtual - $metade + 1)));
         $fim = ((($show + $inicio - 1) > $totalPaginas || !$show)?$totalPaginas:($show + $inicio - 1));
         for($i=$inicio;$i<=$fim;$i++) {
            $tpl->link = ESef::url2sef($url."&pag=".$i);
            $tpl->pagina = $i;
            
            $tpl->parseBlock(($paginaAtual==$i)?"pagina_atual":"paginas");

            $tpl->parseBlock("bloco_pagina");
         }
         return $tpl->getContent();
      }
      else {
         return "";
      }
   }
}

?>