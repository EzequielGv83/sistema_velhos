<?php

$id_protocolo = persiste('id_protocolo');
$id_protocolo = 170870;

if ($id_protocolo) {
    $tpl = new ETemplate(EPath::tpl("visualizar"));

    require_once (EPath::classe("protocolo_old"));
    require_once (EPath::classe("movimentacao_old"));
    require_once (EPath::classe("sistema_operador_old"));
    require_once (EPath::classe("status_tipo_old"));

    $prot = new ProtocoloOld();
    $prot->load($id_protocolo);

    if ($prot->id_protocolo) {
        $tpl->texto_protocolo = $prot->texto;
//        echo $prot->texto . "<br>";

        $movimentacao = new MovimentacaoOld();
        $sistema_operador = $movimentacao->join("inner", new SistemaOperadorOld(), "", array("id_operador", "id_operador"));
        $status_tipo = $movimentacao->join("inner", new StatusTipoOld(), "", array("id_protocolo_status_tipo", "id_protocolo_status_tipo"));

        $total = $movimentacao->selectCountJoin("WHERE id_protocolo = {$prot->id_protocolo}");
        if ($total) {
            $rows = $movimentacao->selectJoin("WHERE id_protocolo = {$prot->id_protocolo}");
            foreach ($rows as $row) {
                $tpl->funcionario = $row->sistema_operador->nome;
                $tpl->data_recebimento = $row->data_movimentacao;
                $tpl->data_visualizacao = $row->data_visualizacao;
                $tpl->data_resposta = $row->data_resposta;
                $tpl->texto_movimentacao = $row->texto;
                $tpl->parseBlock("movimentacao");
//                echo "Funcionario: " . $row->sistema_operador->nome . " ---- Data Recebimento: " . $row->data_movimentacao . " ---- Visualizacao: " . $row->data_visualizacao . " ---- Data Resposta: " . $row->data_resposta . " ---- Texto: " . $row->texto . "<br><br><br>";
            }
        }
    } else
        echo "Protocolo nao encontrado";

    $tpl->show();
}else
    debug("PROTOCOLO INDEFINIDO");
?>
