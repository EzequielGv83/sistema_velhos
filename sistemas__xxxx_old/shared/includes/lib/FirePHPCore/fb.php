<?php

require_once dirname(__FILE__) . '/FirePHP.class.php';

//function fb() {
//
//  $instance = FirePHP::getInstance(true);
//  
//  $args = func_get_args();
//  return call_user_func_array(array($instance,'fb'),$args);
//      
//  return true;
//}

function fbug($var, $descricao = "", $tipo = "") {
    $firephp = FirePHP::getInstance(true);
    $firephp->setEnabled(true);
    switch ($tipo) {
        case "log":
            $firephp->log($var, $descricao);
            break;
        case "error":
            $firephp->error($var, $descricao);
            break;
        default :
            $firephp->info($var, $descricao);
    }
}

?>