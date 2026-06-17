<?php

class EFormat {

   function int($valor) {
      return str_replace("-","",$valor);
   }

   function substrTexto($texto,$limite=400) {
      $texto = strip_tags($texto);
      if (strlen($texto)>$limite) {
         $texto = substr($texto,0,$limite);
         $texto = substr($texto,0,strrpos($texto," ")).'...';
      }
      return $texto;
   }
   
   function toLower($string) {
      $retorno = strtr($string,'ÀÁÂÃÄÅÇÈÉÊËÌÍÎÏÑÒÓÔÕÖØÙÚÛÜİ',
                               'àáâãäåçèéêëìíîïñòóôõöøùúûüı');
      return strtolower($retorno);
   }
   
   function toUpper($string) {
      $retorno = strtr($string,'àáâãäåçèéêëìíîïñòóôõöøùúûüı',
                               'ÀÁÂÃÄÅÇÈÉÊËÌÍÎÏÑÒÓÔÕÖØÙÚÛÜİ');
      return strtoupper($retorno);
   }
   
   function toSef($texto) {
      return preg_replace("/[\\ \\_]/i", "-", strtolower(preg_replace("/[^A-Za-z0-9\\040\\.\\-\\_]/i","", EFormat::removeAcentos($texto))));
   }

   function removeAcentos($texto) {
      $texto = eregi_replace("[áàãâä]","a",$texto);
      $texto = eregi_replace("[éèêë]" ,"e",$texto);
      $texto = eregi_replace("[íìîï]" ,"i",$texto);
      $texto = eregi_replace("[óòôõö]","o",$texto);
      $texto = eregi_replace("[úùûü]" ,"u",$texto);
      $texto = eregi_replace("[ñ]"    ,"n",$texto);
      $texto = eregi_replace("[ç]"    ,"c",$texto);
      $texto = eregi_replace("[ÁÀÃÂÄ]","A",$texto);
      $texto = eregi_replace("[ÉÈÊË]" ,"E",$texto);
      $texto = eregi_replace("[ÍÌÎÏÏ]","I",$texto);
      $texto = eregi_replace("[ÓÒÔÕÖ]","O",$texto);
      $texto = eregi_replace("[ÚÙÛÜ]" ,"U",$texto);
      $texto = eregi_replace("[Ñ]"    ,"N",$texto);
      $texto = eregi_replace("[Ç]"    ,"C",$texto);
      $texto = eregi_replace("[Ç]"    ,"C",$texto);
      $texto = eregi_replace("[Ç]"    ,"C",$texto);
      $texto = eregi_replace("[?²¹º³ª]","",$texto);
      
      return addslashes($texto);
   }
   
   /* ucwords, considerando acentos */
   function capital($palavra){
      $palavra = trim($palavra);
   
      if(($tamanho = strlen($palavra))==0){
         return "";
      }
   
      $com_acento_min = "àáâãäåçèéêëìíîïñòóôõöøùúûü";
      $com_acento_mai = "ÀÁÂÃÄÅÇÈÉÊËÌÍÎÏÑÒÓÔÕÖØÙÚÛÜİ";
   
      $palavraFinal = strtoupper(strtr(substr($palavra,0,1),$com_acento_min,$com_acento_mai));
   
      for($pos=1;$pos<$tamanho;$pos++){
         if (substr($palavra,$pos-1,1)==" ") {
            $palavraFinal .= strtoupper(strtr(substr($palavra,$pos,1),$com_acento_min,$com_acento_mai));   
         } else {
            $palavraFinal .= substr($palavra,$pos,1);   
         }
      }
   
      return $palavraFinal;
   }

   /* ucWords, deixando algumas palavras minúsculas */
   function nome($nome,$ficam_minusculas=0) {
      if ( !is_null($nome) ) {
         
         if ( $ficam_minusculas==0 ) { $ficam_minusculos = array("de","del","do","dos","da","das","a","as","e","o","os","que","para","em","no","na","nos","nas"); }
         $aspas = array("'","`","'");
         $nome = explode(" ", EFormat::toLower(stripslashes($nome)));
         
         foreach( $nome as $palavra ) {
            
            if ( !in_array($palavra, $ficam_minusculos) ) {
               $palavra[0] = EFormat::toUpper($palavra[0]);
               if( isset($palavra[1]) and in_array($palavra[1], $aspas ) ){
                  if( isset($palavra[2]) ) { 
                     $palavra[2] = EFormat::toUpper($palavra[2]); 
                  }
               }
            }
            $retorno[] = $palavra;
         }
         return implode(" ",$retorno);
         
      } else {
         return null;
      }
   }
   
   /*manter esta função?*/
   function nomePadrao($formato, $nomeDesformat) {
      $nomeFormat = trim(EFormat::removeAcentos($nomeDesformat));
   
      switch ($formato) {
         case "html":
         case "css":
            $nomeFormat = str_replace(",","",$nomeFormat);
            $nomeFormat = str_replace(" ","_",$nomeFormat);
            $nomeFormat = strtolower($nomeFormat);
         break;
         case "nome":
            $nomeFormat = str_replace("_"," ",$nomeFormat);
            $nomeFormat = EFormat::nome($nomeFormat);
            break;
         case "class":
            $nomeFormat = str_replace("_"," ",$nomeFormat);
            $nomeFormat = EFormat::capital($nomeFormat);
            $nomeFormat = str_replace(" ","",$nomeFormat);
            break;
         case "var":
         case "function":
         case "method":
            $nomeFormat = str_replace("_"," ",$nomeFormat);
            $nomeFormat = EFormat::capital($nomeFormat);
            $nomeFormat[0] = strtolower($nomeFormat[0]);
            $nomeFormat = str_replace(" ","",$nomeFormat);
            break;
      }
      return $nomeFormat;
   }
   
   function html($nome,$prefixo="bt-") {
      return $prefixo.EFormat::nomePadrao('html', $nome);
   }
   
   function css($nome,$prefixo="bt-") {
      return $prefixo.EFormat::nomePadrao('css', $nome);
   }

   function moeda($valor,$casas="2") {
      return $valor ? "R$ ".number_format($valor, $casas, ",", ".") : "";
   }
   
  function zerofill($valor,$caracteres) {
    return str_pad($valor, $caracteres, "0", STR_PAD_LEFT);
  }
   
  function cep($valor) {
    if (strpos($valor,"-") != -1) { $valor = str_replace("-","",$valor); }
    $resultado = substr($valor,0,5)."-".substr($valor,5,3);
    return $resultado;
  }
  
  function fone($valor,$comDDD=true, $divisor=".") {
    $valor = str_replace(array(".","-","(",")"," "), "", $valor);
    if (strlen($valor) == 10) {
      $resultado = substr($valor,2,4).$divisor.substr($valor,4,4);
      if ($comDDD) { $resultado = "(".substr($valor,0,2).") ".$resultado; }
      return $resultado;
    } else {
      return $valor;
    }
  }
   
   function moedaToNumber($valor,$casas="2") {
      return trim(str_replace(array("R$",".", ","), array("","", "."), $valor));
   }
   
   function numero($valor,$casas="0",$mostrar_zero=true) {
     $resultado = ($valor ? number_format($valor, $casas, ",", ".") : "");
     if (!$mostrar_zero) {
       $zeros = ",";
       for ($i=0; $i < $casas; $i++){ $zeros .= "0"; }
       $resultado = str_replace($zeros,"",$resultado);
     }
     return $resultado;
   }
   
   function flashVars($vetor, $comFlashEncode = false) {
      $str = "";   
      foreach ($vetor as $i => $v) {
         $str .= "&$i=".($comFlashEncode? EFormat::flashEncode($v) : $v);
      }
      return $str;
   }

   function flashEncode($string){
      $string = rawurlencode(utf8_encode($string));
   
      $string = str_replace("%C2%96", "-", $string);
      $string = str_replace("%C2%91", "%27", $string);
      $string = str_replace("%C2%92", "%27", $string);
      $string = str_replace("%C2%82", "%27", $string);
      $string = str_replace("%C2%93", "%22", $string);
      $string = str_replace("%C2%94", "%22", $string);
      $string = str_replace("%C2%84", "%22", $string);
      $string = str_replace("%C2%8B", "%C2%AB", $string);
      $string = str_replace("%C2%9B", "%C2%BB", $string);
   
      return $string;
   }
      
   function htmlButTags($str) {
     $caracteres = get_html_translation_table(HTML_ENTITIES);
     $remover = get_html_translation_table(HTML_SPECIALCHARS);
     $caracteres = array_diff($caracteres, $remover);
     $str = strtr($str, $caracteres);
     return $str;
   }
   
}

?>