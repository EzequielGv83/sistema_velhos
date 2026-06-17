<?php

require_once (EPath::classe("protocolo_old"));
require_once (EPath::classe("categoria_old"));
require_once (EPath::classe("subcategoria_old"));
require_once (EPath::classe("status_tipo_old"));

class CaixaEntradaController extends CompController {

    function CaixaEntradaController(&$obj) {
        $this->CompController(&$obj);
    }

    function concatenar() {
        $this->editar();
        $this->listar();
    }

    function listar($where = "") {

        $search = "";
        if (isset($_POST) && is_array($_POST) && $_POST != array()) {
            $searchArray = array();
            if (LIVE == substr($_SERVER["HTTP_REFERER"], 0, strlen(LIVE))) {
                $procurado = new ProtocoloOld();
                $procurado->bind($_POST);
                $search = (($search = $procurado->camposFiltrados()) ? ' AND ' . $search : '');
            } else {
                die("Envio apenas através do site.");
                $tpl->resultado = "Envio apenas através do site.";
                $ok = false;
            }
        }

        $categoriaAlias = $this->obj->join("inner", new CategoriaOld(), "", array("id_protocolo_categoria", "id_protocolo_categoria"));
        $subcategoriaAlias = $this->obj->join("inner", new SubCategoriaOld(), "", array("id_protocolo_subcategoria", "id_protocolo_subcategoria"));
        $status_tipoAlias = $this->obj->join("inner", new StatusTipoOld(), "", array("status_atual", "id_protocolo_status_tipo"));

        $id_operador = "19";
        $where = "WHERE operador_atual=" . $id_operador . " AND tipo!=4 AND tipo!=5 AND tipo!=2 AND status_atual IN(1,3) ".$search;
        $where = $this->setWhere($where);

        $total = $this->obj->selectCountJoin($where);
        $rows = $this->obj->selectJoin($where, $this->sort, $this->limit, $this->offset);

        
//        fbugSQL();
        
        require EPath::compList();
    }

}

new CaixaEntradaController(new ProtocoloOld());
?>