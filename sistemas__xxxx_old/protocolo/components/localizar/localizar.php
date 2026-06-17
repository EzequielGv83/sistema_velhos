<?php

$tpl = new ETemplate(EPath::tpl("localizar"));

require_once (EPath::classe("menu"));
$menu = new Menu();
$menu->load($_REQUEST["Itemid"]);
if ($menu->parent) {$menu->load($menu->parent);}
$tpl->secao_titulo = $menu->titulo;

require_once (EPath::classe("protocolo_old"));
require_once (EPath::classe("categoria_old"));
require_once (EPath::classe("subcategoria_old"));
require_once (EPath::classe("status_tipo_old"));


/*
$categoria = new CategoriaOld();
$subcategoria = $categoria->join("inner", new SubCategoriaOld(), "", array("id_protocolo_categoria", "id_protocolo_categoria"));
$rows = $categoria->selectJoin();
//debug($rows);
foreach ($rows as $row) {
    $tpl->categoria_value = $row->id_protocolo_categoria;
    $tpl->categoria_descricao = $row->nome;
    $tpl->parseBlock('categoria');
}
*/
$situacao = new StatusTipoOld();
$rows = $situacao->selectIn(array(1,3,2,4,7,5));
foreach ($rows as $row) {
    $tpl->situacao_value = $row->id_protocolo_status_tipo;
    $tpl->situacao_descricao = $row->nome;
    $tpl->parseBlock('situacao');
}


$search = "";
if (isset($_POST) && is_array($_POST) && $_POST != array()) {
    $searchArray = array();
    if (LIVE == substr($_SERVER["HTTP_REFERER"], 0, strlen(LIVE))) {
//        if($_POST["categoria"]) $searchArray[] = " = ".$_POST["categoria"];
//        if($_POST["subcategoria"]) $searchArray[] = " = ".$_POST["subcategoria"];
        if($_POST["numero"])    $searchArray[] = "numero = ".$_POST["numero"];
        if($_POST["ano"])       $searchArray[] = "ano = ".$_POST["ano"];
        if($_POST["cpf_cnpj"])  $searchArray[] = "cpf_cnpj_interessado = ".$_POST["cpf_cnpj"];
//        if($_POST["nome"]) $searchArray[] = " = ".$_POST["nome"];
        if($_POST["situacao"]) $searchArray[] = "status_atual = ".$_POST["situacao"];
        
        if($_POST["nome"]) {
            if (isset($_POST["exata"]) && $_POST["exata"]) {
                $where .= " AND (nome ILIKE '%" . addslashes($_POST["nome"]) . "%')";
            } else {
                $vetor = explode(" ", $_POST["nome"]);
                foreach ($vetor as $pos => $str) {
                    $vetor[$pos] = "(nome ILIKE '%" . EFormat::toUpper($str) . "%' OR nome ILIKE '%" . EFormat::toLower($str) . "%')";
                }
//              $where .= " AND (" . implode(" AND ", $vetor) . ")";
                $where .= "(" . implode(" AND ", $vetor) . ")";
            }
            $searchArray[] = $where;
        }
        
        if(!empty($searchArray)) $search = " AND " . implode(" AND ",$searchArray);
    } else {
        $tpl->resultado = "Envio apenas através do site.";
        $ok = false;
    }
}

$protocolo = new ProtocoloOld;

$grid = new EGrid();
$grid->setObj( $protocolo );

$categoria = $protocolo->join("inner", new CategoriaOld(), "", array("id_protocolo_categoria", "id_protocolo_categoria"));
$subcategoria = $protocolo->join("inner", new SubCategoriaOld(), "", array("id_protocolo_subcategoria", "id_protocolo_subcategoria"));
$status_tipo = $protocolo->join("inner", new StatusTipoOld(), "", array("status_atual", "id_protocolo_status_tipo"));

$id_operador = "19";
$where = "WHERE operador_atual=" . $id_operador . " AND tipo!=4 AND tipo!=5 AND tipo!=2 AND status_atual IN(1,3) ".$search;
$where = $grid->setWhere($where, array("categoria" => $categoria, "subcategoria" => $subcategoria, "status_tipo" => $status_tipo));

$total = $protocolo->selectCountJoin($where);
$rows = $protocolo->selectJoin($where, $grid->sort, $grid->limit, $grid->offset);
//fbugSQL();
//------------------------------------------------------------------------------


$col = new EGridColunaComp('ID', 'id_protocolo');
$col->setLink("index.php?Itemid=5&option=visualizar&id_protocolo={id_protocolo}", "tick.png", "Fotos");
$col->align = "center";
$col->width = 35;
$grid->add($col);

$col = new EGridColunaComp('Numero', 'numero');
$col->align = "center";
$col->width = 35;
$grid->add($col);

$col = new EGridColunaComp('Ano', 'ano');
$col->align = "center";
$col->width = 30;
$grid->add($col);

$col = new EGridColunaComp('Situação', 'status_tipo->nome');
$col->align = "center";
$col->width = 120;
$grid->add($col);

$col = new EGridColunaComp('CPF | CNPJ', 'cpf_cnpj_interessado');
$col->align = "center";
$col->width = 105;
$grid->add($col);

$col = new EGridColunaComp('Nome', 'nome_interessado');
$col->align = "center";
$col->width = 200;
$grid->add($col);
//------------------------------------------------------------------------------

$grid->is_editavel = false;
$grid->searchGrid = false;
$grid->singleSelect = true;
$grid->searchForm = 'localizar-form';
$grid->autoLista($rows, $total);
$grid->showGrid("grid");

if(!$grid->isResultAdmin) $tpl->show();

?>
