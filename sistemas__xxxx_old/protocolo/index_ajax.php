<?php

$adminAjax = true;
$index = "ajax";
ob_start("trataEcho");

function trataEcho($content) {
    //fbug($content,"protocolo/index_ajax.php");
    if ((eregi("Fatal error", $content)) || (eregi("Warning", $content)) || (eregi("Catchable fatal error", $content))) {
        if (isset($_REQUEST["is_grid"])) {
            if (($p = strpos($content, "<?xml")) !== false) {
                fb(strip_tags(substr($content, 0, $p)), FirePHP::ERROR);
                return substr($content, $p);
            } else {
                fb(strip_tags($content), FirePHP::ERROR);
            }
        } else {
            return ajaxEchoReturn($content);
        }
    }
    else
        return $content;
}

if (!count($_FILES)) {
    foreach ($_GET as $key => $val) {
        if (is_array($val)) {
            foreach ($val as $i => $v)
                $_REQUEST[$key][$i] = $_GET[$key][$i] = utf8_decode($v);
        } else {
            $_REQUEST[$key] = $_GET[$key] = utf8_decode($val);
        }
    }
    foreach ($_POST as $key => $val) {
        if (is_array($val)) {
            foreach ($val as $i => $v)
                $_REQUEST[$key][$i] = $_POST[$key][$i] = utf8_decode($v);
        } else {
            $_REQUEST[$key] = $_POST[$key] = utf8_decode($val);
        }
    }
}

require_once "index.php";
?>