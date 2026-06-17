<?php

class EFunction {

    function mandaEmail($remetente, $destinatario, $titulo, $body) {
        $headers = "MIME-Version: 1.0\n";
        $headers .= "Content-Type: text/html; charset=iso-8859-1\n";
        $headers .= "From: <$remetente>\n";
        $headers .= "Return-Path: <$remetente>\n";
        return mail($destinatario, $titulo, $body, $headers);
    }

    function mandaEmailFormatado($destinatario, $titulo, $body, $nome = "", $remetente = "", $header = "", $tpl = "email") {
        $tpl = new ETemplate(EPath::tpl($tpl));

        $mailFrom = (is_array(EConfig::$mailFrom) ? EConfig::$mailFrom[0] : EConfig::$mailFrom);

        $tpl->site_titulo = EConfig::$siteName;
        $tpl->corpo = nl2br($body);
        $tpl->email = $mailFrom;

        $nome = ($nome == '') ? EConfig::$mailName : $nome;
        $remetente = ($remetente == '') ? $mailFrom : $remetente;

        if ($header == "") {
            $header = "Message-Id: <" . date('YmdHis') . "." . md5(microtime()) . "." . strtoupper($mailFrom) . "> \r\n";
            $header .= "From: $nome <$mailFrom> \r\n";
            $header .= "Reply-To: $nome <$remetente> \r\n";
            $header .= "MIME-Version: 1.0\r\n";
            $header .= "Content-type: text/html; charset=iso-8859-1\r\n";
            $header .= "Date: " . date('D, d M Y H:i:s O') . " \r\n";
        }

        return mail($destinatario, $titulo, $tpl->getContent(), $header);
    }

    function diferencaHoras($data1, $data2) {
        $data1 = explode(" ", $data1);
        $vetdata1 = explode("-", $data1[0]);
        $data1[1] = ($data1[1]) ? $data1[1] : "0:0:0";
        $vethora1 = explode(":", $data1[1]);

        $data2 = explode(" ", $data2);
        $vetdata2 = explode("-", $data2[0]);
        $data2[1] = ($data2[1]) ? $data2[1] : "0:0:0";
        $vethora2 = explode(":", $data2[1]);

        $data_inicial = mktime($vethora1[0], $vethora1[1], $vethora1[2], $vetdata1[1], $vetdata1[2], $vetdata1[0]); // converte tudo em segundos
        $data_final = mktime($vethora2[0], $vethora2[1], $vethora2[2], $vetdata2[1], $vetdata2[2], $vetdata2[0]);
        $tempo_unix = $data_final - $data_inicial; // Acha a diferença em segundos
        $nro_horas = floor($tempo_unix / (60 * 60)); // Converte em horas 60(minutos) 60(segundos)
        return $nro_horas;
    }

    function diferencaDias($data1, $data2) {
        $vetdata1 = explode("-", $data1);
        $vetdata2 = explode("-", $data2);
        // mes             dia          ano
        $data_inicial = mktime(null, null, null, $vetdata1[1], $vetdata1[2], $vetdata1[0]); // converte tudo em segundos
        $data_final = mktime(null, null, null, $vetdata2[1], $vetdata2[2], $vetdata2[0]);
        $tempo_unix = $data_final - $data_inicial; // Acha a diferença em segundos
        $nro_dias = floor($tempo_unix / (24 * 60 * 60)); // Converte em dias 24(horas) 60(minutos) 60(segundos)
        return $nro_dias;
    }

    function diferencaAnos($data, $dataBase = '') {
        if ($dataBase == '')
            $dataBase = date("Y-m-d");

        $data = explode("-", $data);
        $dataBase = explode("-", $dataBase);

        $anos = $dataBase[0] - $data[0];

        if ($dataBase[1] < $data[1] || ($dataBase[1] == $data[1] && $dataBase[2] < $data[2])) {
            $anos--;
        }
        return $anos;
    }

    function objectToArray($object) {
        if (is_object($object)) {
            return get_object_vars($object);
        } elseif (is_array($object)) {
            $arr = array();
            for ($i = 0; $i < count($object); $i++) {
                $arr[] = (is_object($object[$i]) ? get_object_vars($object[$i]) : $object[$i]);
            }
            return $arr;
        } else {
            return false;
        }
    }

    function array_walk_key($array, $funcao) {
        $ret = array();
        foreach ($array as $ind => $valor) {
            $iind = $funcao($ind);
            $ret[$iind] = $valor;
        }
        return $ret;
    }

    function repopularForm($vetor = array()) {
        global $tpl;
        if (!count($vetor))
            $vetor = $_POST;
        foreach ($vetor as $chave => $valor) {
            if (!is_array($valor)) {
                $tpl->$chave = $valor;
            }
        }
    }

    function gerarSenha($tamanho = 8, $numeros = true, $maiusculas = false, $simbolos = false) {
        $lmin = "abcdefghijklmnopqrstuvwxyz";
        $lmai = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $num = "1234567890";
        $simb = "!@#$%*-";
        $retorno = "";
        $caracteres = "";

        $caracteres .= $lmin;
        if ($maiusculas) {
            $caracteres .= $lmai;
        }
        if ($numeros) {
            $caracteres .= $num;
        }
        if ($simbolos) {
            $caracteres .= $simb;
        }

        $len = strlen($caracteres);
        for ($n = 1; $n <= $tamanho; $n++) {
            $rand = mt_rand(1, $len);
            $retorno .= $caracteres[$rand - 1];
        }

        return $retorno;
    }

}

?>