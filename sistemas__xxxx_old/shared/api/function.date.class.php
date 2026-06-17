<?php

class EDate {

   function valida($dataDMY) {
      return EValidate::data($dataDMY);
   }

   function validaYMD($dataYMD) {
      return EValidate::dataYMD($dataYMD);
   }
      
   function inverte($texto, $sem_ano=false, $separador="/", $com_hora=true){
      return EDate::format($texto, !$sem_ano, $separador, $com_hora);
   }
   
   function diaExtenso($data,$feira=false){
      if(eregi("-",$data)) {
         $aux = explode("-",$data);
      } else {
         $aux = explode("/",$data);
      }
      
      $mes = $aux[1];
      if (strlen($aux[0])>2) {
         $dia = $aux[2];
         $ano = $aux[0];
      } else {
         $dia = $aux[0];
         $ano = $aux[2];
      }
   
      if($feira) {
         $comp = "-feira";
      } else {
         $comp = "";
      }
   
      switch (date("w",mktime(0,0,0,$mes,$dia,$ano))) {
         case 0: return "Domingo";       break;
         case 1: return "Segunda".$comp; break;
         case 2: return "Terça"  .$comp; break;
         case 3: return "Quarta" .$comp; break;
         case 4: return "Quinta" .$comp; break;
         case 5: return "Sexta"  .$comp; break;
         case 6: return "Sábado";        break;
      }
   }
   
   function mesExtenso($mes){
      
      if ($mes[0]=="0") $mes = $mes[1];
            
      $vMes[0]  = "Janeiro";
      $vMes[1]  = "Janeiro";
      $vMes[2]  = "Fevereiro";
      $vMes[3]  = "Março";
      $vMes[4]  = "Abril";
      $vMes[5]  = "Maio";
      $vMes[6]  = "Junho";
      $vMes[7]  = "Julho";
      $vMes[8]  = "Agosto";
      $vMes[9]  = "Setembro";
      $vMes[10] = "Outubro";
      $vMes[11] = "Novembro";
      $vMes[12] = "Dezembro";
      
      return $vMes[$mes];
   }   
   
   function dataExtenso($data){
      $mes_extenso = array(0,"Janeiro","Fevereiro","Março","Abril","Maio","Junho","Julho","Agosto","Setembro","Outubro","Novembro","Dezembro");
   
      $temp = explode("/",$data);
      if ($temp[1][0]==0) {
         $temp[1] = $temp[1][1];
      }
      return $temp[0]." de ".$mes_extenso[$temp[1]]." de ".$temp[2];
   }
   
   function formatHora($hora,$com_min=true){
      $aux = explode(":",$hora);
      if ($com_min) {
        $str = $aux[0]."h ";
        if($aux[1]>0) $str.= $aux[1]."min";
      } else {
        $str = $aux[0]."h";
        if($aux[1]>0) $str.= $aux[1];
      }
      return $str;
   }
   
   function getData($timestamp) {
      return substr($timestamp,0,10);
   }
   
   function getHora($timestamp) {
      return substr($timestamp,11,5);
   }
   
   function format($dataOuTimestamp, $comAno=true, $separadorData="/", $comHora=true) {
      if ($dataOuTimestamp) {
         
         if (strpos($dataOuTimestamp,"-") == 4) { // é YYYY-MM-DD
			$data = explode("-", $dataOuTimestamp);
            $arrayFormat = array("d","m");
            if ($comAno) {
               $arrayFormat[] = "Y";
            }            
         } else {
			$data = explode("/", $dataOuTimestamp);
			$temp = $data[0];
			$data[0] = $data[2];
			$data[2] = $temp;
			
            $arrayFormat = array("Y","m","d");
            $separadorData = "-";
         }
         
         $stringFormat = implode($separadorData, $arrayFormat);
         $temp = array();
         if (strlen($dataOuTimestamp) > 10 && $comHora) {
			$temp = explode(":", substr($dataOuTimestamp, 11));
            $stringFormat .= " H:i:s";
         } 
                  
         return @date($stringFormat, mktime($temp[0], $temp[1], $temp[2], $data[1], $data[2], $data[0]));
         
      } else return "";
   }
   
}

?>