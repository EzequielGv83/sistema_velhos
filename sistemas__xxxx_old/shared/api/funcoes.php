<?php

function chamaFuncao($funcao,$parametros=array()) {
   $vParams = array();
   foreach ($parametros as $m => $param) {
      $vParams[] = '$parametros['.$m.']';
   }
   $valor = "";
   eval('$valor = '.$funcao."(".implode(",",$vParams).");");
   return $valor;
}

function ajaxEcho($str){
	echo ajaxEchoReturn($str);
}

$echo_global = "";
function ajaxEchoReturn($str){
	global $echo_global;
	$str = str_replace("'",'"',$str);
	$str = str_replace(array("\n","\r"),"'+".'"\n"'."+'",$str);
	$echo_global .= $str;
	return " $('#resultArea').html('$echo_global'); ";
}

function debugRet($variavel, $descricao = "", $cor="red", $fundo="#EAE6E9"){
   return '<fieldset style="color: '.$cor.'; border: '.$cor.' 2px solid; background: '.$fundo.'; font-family: Verdana; font-size:12px; text-align:left;">
           <legend><b><font color="'.$cor.'">DEBUG '.$descricao.'</font></b></legend>
   	     <pre>'.print_r($variavel,true).'</pre>
           </fieldset>';
}

function debug($variavel, $descricao = "", $cor="red", $fundo="#EAE6E9"){
	if(isset($GLOBALS["adminAjax"])){
		ajaxEcho(debugRet($variavel, $descricao, $cor, $fundo));
	}
	else
		echo(debugRet($variavel, $descricao, $cor, $fundo));
}

function alertaComRedirecinamento($msg = "", $link = "", $tempo = 100) {
    echo "<script>setTimeout(\"alert('{$msg}')\", '{$tempo}');window.location.href='{$link}'</script>";
}

function debugExit($variavel, $descricao = "", $cor="orange", $fundo="#EAE6E9"){
   debug($variavel,"EXIT ".$descricao,$cor,$fundo);
   exit;
}

function fbugSQL()
{  global $db;
   fbug($db->getQuery());
}

function debugSQL($descricao = "", $cor="blue", $fundo="#F1F1F1")
{
   global $db;
   debug($db->getQuery(),"SQL ".$descricao, $cor,$fundo);
}

function mostraErro($mensagem) {
   echo "<script> alert('$mensagem'); history.go(-1); </script>\n";
}

function dump($var,$cor="green") {
   echo "<fieldset style='color: $cor; border: $cor 2px solid; background: #EAE6E9; font-family: Verdana; font-size:12px; text-align:left;'>";
   echo "<legend><b><font color='$cor'>DUMP</font></b></legend>";
   echo "<pre>";
   ob_start();
   var_dump($var);
   $dump = ob_get_contents();
   ob_end_clean();
   echo str_replace("=>\n "," =>",htmlentities($dump));
   echo "</pre>";
   echo "</fieldset>";
}

if (!function_exists('property_exists')) {
  function property_exists($class, $property) {
    if (is_object($class))
      $class = get_class($class);

    return array_key_exists($property, get_class_vars($class));
  }
}

function persiste($var,$tela="") {
   global $option;
   if ($tela == "") $tela = $option;
   
   if (isset($_REQUEST[$var])) {
      return $_SESSION[$tela."_vars"][$var] = $_REQUEST[$var];
   } elseif (isset($_SESSION[$tela."_vars"][$var])) {
      return $GLOBALS[$var] = $_POST[$var] = $_GET[$var] = $_REQUEST[$var] = $_SESSION[$tela."_vars"][$var];
   }
}

function manipulaVar($var, $valor){
   return $GLOBALS[$var] = $_POST[$var] = $_GET[$var] = $_REQUEST[$var] = $valor;
}

function pega($var, $default = "") {
   static $noHtmlFilter 	= null;
   
	if (isset($_REQUEST[$var])) {
		$default = $_REQUEST[$var];
		if (is_string($default)) {
			$default = trim($default);
			if (is_null( $noHtmlFilter )) {
				$noHtmlFilter = new InputFilter();
			}
			$default = $noHtmlFilter->process($default);
			if (empty($default) && is_numeric($default)) {
				$default = intval($default);
			}
			if (!get_magic_quotes_gpc()) {
				$default = addslashes($default);
			}
		}
	}
   return $default;
}

//--------------------------------------------------------------------
// Funções de criptografia e manipulação de bits
//--------------------------------------------------------------------
function strToBit($str, $separador = " ") {
   $binario = "";
   for($i=0; $i < strlen($str); $i++) {
      for($bit=7; $bit >= 0; $bit--) {
         $binario .= ((ord($str[$i]) & (1 << $bit)) != 0?1:0);
      }
      $binario .=  $separador;
   }
   return $binario;
}

// criptografia por inserção de bits
function criptografa($str, $arrChave, $criptografa = true) {
   $strDest = "";
   $temp = $posBit = $posChave = $posBitChave = 0;
   for($i=0; $i < strlen($str) - (($criptografa)?0:1); $i++) {
      for($bit=7; $bit >= (($criptografa || $i < strlen($str)-2)?0:(8-ord($str[strlen($str)-1]))%8); $bit--) {
         $original = ((ord($str[$i]) & (1 << $bit)) != 0?1:0);
         if($criptografa) {
            $temp |= ($original << (7-$posBit%8));
            $posBit++;
            if(!($posBit%8)) {
               $strDest .= chr($temp);
               $posBit = $temp = 0;
            }
            if($arrChave[$posChave] == ++$posBitChave) {
               $posChave = ($posChave+1)%count($arrChave);
               $posBitChave = 0;
               $temp |= (mt_rand(0,1) << (7-$posBit%8));
               $posBit++;
            }
         } else {
            if(($arrChave[$posChave]+1) == ++$posBitChave) {
               $posChave = ($posChave+1)%count($arrChave);
               $posBitChave = 0;
            } else {
               $temp |= ($original << (7-$posBit%8));
               $posBit++;
            }
         }
         if($posBit && !($posBit%8)) {
            $strDest .= chr($temp);
            $posBit = $temp = 0;
         }
      }
   }
   if($posBit) $strDest .= chr($temp);
   if($criptografa) $strDest .= chr($posBit);
   return $strDest;
}
//--------------------------------------------------------------------

?>