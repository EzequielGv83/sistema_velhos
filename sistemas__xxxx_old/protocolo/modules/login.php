<?php

$tpl = new ETemplate( EPath::tpl("login") );

/* Modelo PAGINA
require_once EPath::classe("pessoa");
require_once EPath::classe("endereco");
$pessoa = new Pessoa();

if ( $pessoa->isLogado() ) {
    $pessoa->loadLogado();
    $pessoa->inatividade();
    $tpl->nome = $pessoa->nome;
    $tpl->parseBlock("logado");
}
else {
    $tpl->parseBlock("deslogado");
}

if ( isset($_POST["cpf_cnpj"]) && isset($_POST["senha"]) && !(isset($_POST["nome"]) && isset($_POST["email"]) && isset($_POST["telefone"])) ) {
    $tpl->erro_login = " text-erro";
}


foreach($_REQUEST as $chave => $valor){
    $parametros[] = $chave.'='.$valor;
}
$tpl->url = ESef::url2sef( "index.php?". implode('&',$parametros) );

$tpl->url_cadastro = ESef::url2sef( "index.php?Itemid=39&option=cadastro" );
$tpl->url_esqueci_senha = ESef::url2sef("index.php?Itemid=44&option=esqueci_senha");
*/

$tpl->show();

?>
