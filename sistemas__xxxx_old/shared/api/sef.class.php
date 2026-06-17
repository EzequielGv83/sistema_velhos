<?php

class ESef {
   private static $separadorSef = ',,';
   private static $separadorParametro = '&';
   private static $separadorValor = '=';
   private static $separadorArquivo = '?';
   private static $separadorId = '+';
   private static $extencaoSef = '.html';
   private static $valorConstante = 29;

   public function __construct() {

   }

   private function texto2Sef($texto) {
      return preg_replace("/[\\ \\_]/i", "-", strtolower(preg_replace("/[^A-Za-z0-9\\040\\.\\-\\_]/i","", EFormat::removeAcentos($texto))));
   }

   public function url2sef($url, $urlAmigavel = "") {
      require_once EPath::classe("sef");
      require_once EPath::classe("sef_estrutura");

      $objSef = new Sef();
      $objSefEstrutura = new SefEstrutura();

      $param = explode(ESef::$separadorArquivo, $url);
      $urlNova = explode('/',$param[0]);
      $urlNova = $urlNova[count($urlNova)-1];
      $param = explode(ESef::$separadorParametro, $param[1]);
      sort($param);
      $estrutura = array();
      $ids = array();
      for($i = 0;$i < count($param);$i++) {
         $param[$i] = explode(ESef::$separadorValor, $param[$i]);
         if(in_array($param[$i][0], EConfig::estruturaSEF())) {
            $estrutura[] = implode(ESef::$separadorValor, $param[$i]);
         } else {
            $ids[] = implode(ESef::$separadorValor, $param[$i]);
         }
         $parametro[$param[$i][0]] = $param[$i][1];
      }
      $objSefEstrutura->loadBy("url_parametro", implode(ESef::$separadorParametro, $estrutura));
      if($objSefEstrutura->id_sef_estrutura) {
         $urlNova .= '/'.$objSefEstrutura->url_sef;
      } else {
         $url = explode('/',$url);
         return EPath::live($url[count($url)-1]);
      }

      if($ids != array()) {
         $objSef->loadBy("url_parametro", implode(ESef::$separadorParametro, $ids));
         if(!$objSef->id_sef) {
            $objSef->url_parametro = implode(ESef::$separadorParametro, $ids);
            $objSef->store();
         }
         $urlNova .= ESef::$separadorId.dechex($objSef->id_sef*ESef::$valorConstante);
      }
      if($urlAmigavel == "") {
         if(file_exists(EPath::sef($parametro["option"]))) {
            require_once(EPath::sef($parametro["option"]));
            $vtNome = explode("_",$parametro["option"]);
            foreach ($vtNome as $pos => $valor) { $vtNome[$pos] = ucwords($valor); }
            $funcaoOption = implode("",$vtNome);
            $urlAmigavel = "strSef".$funcaoOption;
            $urlAmigavel = $urlAmigavel($parametro);
         } else {
            $urlAmigavel = "";
         }
      }
      if($urlAmigavel != "") {
         $urlAmigavel = ESef::texto2sef($urlAmigavel);
         $urlNova .= ESef::$separadorSef.$urlAmigavel.ESef::$extencaoSef;
      }
      return EPath::live($urlNova);
   }

   public function sef2url($url) {
      require_once EPath::classe("sef");
      require_once EPath::classe("sef_estrutura");

      $objSef = new Sef();
      $objSefEstrutura = new SefEstrutura();
      $parametro = "";

      $paramExtra = explode(ESef::$separadorArquivo, $url);
      $paramExtra = (count($paramExtra) > 1)?$paramExtra[count($paramExtra)-1]:"";
      $paramExtra = explode(ESef::$separadorSef, $paramExtra);
      $paramExtra = $paramExtra[0];

      $param = explode(ESef::$separadorSef, $url);
      $param = explode(ESef::$separadorArquivo, $param[0]);
      if(strpos(strtolower($url), ".php")!==false) {
         $param = substr($param[0], strpos(strtolower($url), ".php")+5);
      }
      $param = explode(ESef::$separadorId, $param);
      $ids = (count($param)>1)?$param[1]:"";
      $param = $param[0];

      $objSefEstrutura->loadBy("url_sef", $param);

      if($objSefEstrutura->id_sef_estrutura) {
         $parametro .= $objSefEstrutura->url_parametro;
      }

      if($ids != "") {
         $objSef->load(hexdec($ids)/ESef::$valorConstante);
         if($objSef->id_sef) {
            $parametro .= "&".$objSef->url_parametro;
         }
      }
      $parametro .= "&".$paramExtra;

      $retorno = array();
      $parametro = explode("&", $parametro);

      foreach ($parametro as $param) {
         $param = explode("=", $param);
         if(count($param) > 1) {
            $retorno[$param[0]] = $param[1];
         }
      }

      return $retorno;
   }

   public function isSef($url) {
      if(strpos(strtolower($url), ".php")!==false) {
         return (substr($url, strpos(strtolower($url), ".php")+4, 1) != '?');
      } else {
         return false;
      }
   }

}

?>