<?php

class ErrorMessage{
    var $campo = null;
    var $msg = null;
    
    public function ErrorMessage($campo = "", $msg = "Valor Invalido"){
        $this->campo = $campo; 
        $this->msg = $msg;
    }
    
}
?>
