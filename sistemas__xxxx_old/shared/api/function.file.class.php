<?php

class EFile {
   
   function tamanho($arquivo) {
      $tamanho = filesize(EPath::root($arquivo));
      return round($tamanho/1024)." kb";
   }

   function getTamanho($arquivo){
      $tamanho = filesize($arquivo);
      $u=0;
      $unidade = array('b', 'Kb', 'Mb','Gb');
      while(($tamanho > 1024) && ($u < 4) ){
         $tamanho = $tamanho / 1024;
         $u++;
      }
      return round($tamanho)." ".$unidade[$u];
   }
   
   function extensao($arquivo) {
      return substr($arquivo,strrpos($arquivo,'.'));
   }
   
   function existe($arquivo, $diretorio='') {
      return file_exists(EPath::arquivoRoot($arquivo,$diretorio));
   }
   
   function likeArray($arquivo, $arq)
   {
	   $find = false;
           for($i=0; $i < count($arq) && !$find; $i++) {
	         $find = (strpos(strtolower($arquivo), $arq[$i]) !== false);
	   }
       return $find;
   }

   function procuraExtensao($dir, $arq) {
	if(!is_array($arq)) $arq = array($arq);
	$vArquivos = scandir($dir);
	$arqs = array();
	foreach ($vArquivos as $arquivo) {
		 //echo $dir.'/'.$arquivo." - ".(in_array($arquivo, $arq)?"sim":"nao")."<br />";
		 if(is_dir($dir.'/'.$arquivo) && $arquivo != "." && $arquivo != "..") {
			$arqs = array_merge($arqs, EFile::procuraExtensao($dir.'/'.$arquivo, $arq));
		 } elseif ($arquivo != "." && $arquivo != ".." && EFile::likeArray($arquivo, $arq)) {
            $arqs[] = $dir.'/'.$arquivo;
         }
    }
	return $arqs;
   }

   function removeDir($diretorio) {
      $vArquivos = scandir($diretorio);
      
      foreach ($vArquivos as $arquivo) {
         if (is_dir($diretorio."/".$arquivo)) {
            if ($arquivo!="." && $arquivo!="..") {
               EFile::removeDir($diretorio."/".$arquivo);
            }
         } else {
            @unlink($diretorio."/".$arquivo);
         }
      }
     @rmdir($diretorio);
   }

   function remove($diretorio, $nomeArquivo) {
      $vArquivos = scandir($diretorio);
   
      foreach ($vArquivos as $arquivo) {
         if ($nomeArquivo!="" and $diretorio!="" and !(strpos($arquivo, $nomeArquivo)===false)) {
            @unlink($diretorio.$arquivo);
         }
      }
   }
}

?>