<?php

$tpl = new ETemplate(EPath::tpl("contato"));

require_once(EPath::classe());
require_once (EPath::classe("menu"));
//require_once EPath::classe("institucional");

$menu = new Menu();
$menu->load($_REQUEST["Itemid"]);
if ($menu->parent) {$menu->load($menu->parent);}
$tpl->secao_titulo = $menu->titulo;
/*
$institucional = new Institucional();
$institucional->load(1);
$vt_texto = explode("\n", trim($institucional->contato));
for ($i = 0; $i < count($vt_texto); $i++) {
    $tpl->class = ($i == count($vt_texto) - 1 ? 'ultimo' : '');
    $tpl->texto = trim($vt_texto[$i]);
    $tpl->parseBlock('paragrafo');
}
*/
$ok = false;
if (isset($_POST) && is_array($_POST) && $_POST != array()) {
    $tpl->resultado = $tpl->erro_nome = $tpl->erro_email = $tpl->erro_mensagem = "";
    if (LIVE == substr($_SERVER["HTTP_REFERER"], 0, strlen(LIVE))) {
        if (!$_POST["mensagem"]) {
            $tpl->resultado = "Campo Mensagem é de preenchimento obrigatório.";
            $tpl->erro_mensagem = "text-erro";
        } elseif (!$_POST["nome"]) {
            $tpl->resultado = "Campo Nome é de preenchimento obrigatório.";
            $tpl->erro_nome = "text-erro";
        } elseif (!$_POST["email"]) {
            $tpl->resultado = "Campo Email é de preenchimento obrigatório.";
            $tpl->erro_email = "text-erro";
        } elseif ($_POST["email"] && !EValidate::email($_POST["email"])) {
            $tpl->resultado = "Email inválido.";
            $tpl->erro_email = "text-erro";
        } else {
            $contato = new Contato();
            $contato->bind($_POST);
            if ($contato->check() && $contato->store()) {
                $ok = true;
                $tpl->resultado = "Mensagem enviada com sucesso!";
                $msg = "Nome: " . $_POST["nome"] . " <br />Email: " . $_POST["email"] . " <br />Mensagem: " . $_POST["mensagem"];

                //foreach (EConfig::$mailFrom as $destinatario) {
                    $destinatario = (is_array(EConfig::$mailFrom) ? EConfig::$mailFrom[0] : EConfig::$mailFrom);
                    EFunction::mandaEmailFormatado($destinatario, "Mensagem enviada pelo site", $msg, $_POST["nome"], $_POST["email"]);
                //}
                EFunction::mandaEmailFormatado($_POST["email"], "Mensagem enviada à Prefeitura Municipal do Rio Grande", "Você enviou os seguintes dados: <br />" . $msg);
            } else {
                $tpl->resultado = "Ocorreu algum problema na gravação de sua pergunta.";
            }
        }
    } else {
        $tpl->resultado = "Envio apenas através do site.";
        $ok = false;
    }
}

$tpl->resultado_class = $tpl->resultado != "" ? "show" : "hidden";
$tpl->resultado_class .= $ok ? " sucesso" : " erro";

$tpl->url = ESef::url2sef("index.php?Itemid=25&option=contato");

if (!$ok) {
    $tpl->nome = $_POST["nome"];
    $tpl->email = $_POST["email"];
    $tpl->mensagem = $_POST["mensagem"];
}

$tpl->show();

?>