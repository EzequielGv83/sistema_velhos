<?php

class EGridColuna {

    public $label;
    public $align = "left";
    public $search = true;
    public $ordem = true;
    public $campo = "";
    public $hide = false;
    public $largura = 0;
    public $orderingEdit = true;
    private $funcao = null;
    private $funcaoParametros = array();
    private $funcaoObj = null;
    public $is_link = false;
    public $vLink = array();
    public $is_data = false;
    public $is_image = false;
    public $imagePath = "";
    private $is_ordering = false;
    private $ordering_max = 0;
    private $is_flag = false;
    private $flagStatus = array();
    private $flagAlt = array();
    private $flagImages = array("publish_x.png", "publish_g.png");

    function __construct($label, $campo = "") {
        $this->EGridColuna($label, $campo);
    }

    function __set($var, $value) {
        if ($var == "width") {
            $this->largura = $value;
        }
    }

    function __get($var) {
        switch ($var) {
            case "width":
                $this->ajustaTamanhoColuna();
                return $this->largura;
                break;
        }
    }

    function EGridColuna($label, $campo = "") {
        $this->label = $label;
        $this->campo = $campo;
        /*
          if (strpos($this->campo,'->')) {
          $this->search = false;
          $this->ordem  = false;
          } */
    }

    function getValor($id, $row, $campo, $valor, $dataOrdem = array()) {

        $this->campo = $campo;

        if ($this->funcao) {
            $valor = chamaFuncao($this->funcao, array_merge(array($valor), $this->funcaoParametros));
        }

        if ($this->funcaoObj) {
            $valor = chamaFuncao($this->funcaoObj, array($row));
        }

        if ($this->is_link) {
            $valor = chamaFuncao("EGrid::montaLink", array($this->vLink, $row));
        }

        if ($this->is_flag) {
            $valor = "<a class='flag' alt='" . $this->flagAlt[$valor] . "' href='javascript:clickFlag(\"" . $id . "\",\"" . $this->campo . "\",\"" . $this->flagStatus[$valor] . "\");'><img src='" . EPath::img($this->flagImages[$valor]) . "' title='" . $this->flagAlt[$valor] . "' /></a>";
        }

        if ($this->is_image and $valor) {
            if (EFile::existe('thumb_' . $valor, $this->imagePath)) {
                $valor = '<a href="' . EPath::arquivo($valor, $this->imagePath) . '" class="external"><img src="' . EPath::arquivo('thumb_' . $valor, $this->imagePath) . '" /></a>';
            } elseif (EFile::existe($valor, $this->imagePath)) {
                $valor = '<a href="' . EPath::arquivo($valor, $this->imagePath) . '" class="external"><img src="' . EPath::arquivo($valor, $this->imagePath) . '" /></a>';
            } else {
                $valor = '';
            }
        }

        if ($this->is_ordering) {

            $i = $dataOrdem[0];
            $wordem = urlencode($dataOrdem[1]);
            $wo_isp = $dataOrdem[2];
            $wo_isu = $dataOrdem[3];

            $ret = "<div style='width:20px; float:left;'>";

            if (($i > 0) && (!$wo_isp)) {
                $ret .= "<a class='flag' href='javascript:clickOrdering(\"" . $id . "\",\"" . $wordem . "\",\"-1\");'><img src='" . EPath::img("uparrow.png") . "' width=\"16\" height=\"16\" /></a>";
            }

            $ret .= " </div><div style='width:20px; float:left;'>";

            if (($i + 1 < $this->ordering_max) && (!$wo_isu)) {
                $ret .= "<a class='flag' href='javascript:clickOrdering(\"" . $id . "\",\"" . $wordem . "\",\"1\");'><img src='" . EPath::img("downarrow.png") . "' width=\"16\" height=\"16\" /></a>";
            }

            if ($this->orderingEdit) {
                $ret .= "</div> &nbsp; <input type='text' value='" . $valor . "' size='1' name='cp_ord[]' class='input-ordering'>";
                if ($wordem) {
                    $ret .= "<input type='hidden' value='" . $wordem . "' size='1' name='cp_wordem[]'>";
                }
            }

            $ret .= "<br clear='left'>";
            $valor = $ret;
        }

        $valor = EFormat::htmlButTags($valor);

        return $valor;
    }

    function setOrdering($ordering_max) {
        $this->is_ordering = true;
        $this->search = false;
        $this->ordering_max = $ordering_max;
    }

    function ajustaTamanhoColuna() {
        if (!($this->largura)) {
            if ($this->is_flag) {
                $this->largura = 65;
            } elseif ($this->is_ordering) {
                $this->largura = 90;
            } elseif ($this->is_image) {
                $this->largura = 100;
            } elseif ($this->is_link) {
                $this->largura = 90;
            } elseif ($this->is_data) {
                $this->largura = 70;
            } else {
                $this->largura = 180;
            }
        }
    }

    function setFuncao($parametrosAdicionais = array()) {
        $vetParametros = func_get_args();
        $funcao = $vetParametros[0];
        array_shift($vetParametros);

        $this->funcao = $funcao;
        $this->funcaoParametros = $vetParametros;
    }

    function setFuncaoObj($funcao) {
        $this->funcaoObj = $funcao;
    }

    function setImage($imagePath = "") {
        $this->imagePath = $imagePath;
        $this->is_image = true;
        $this->search = false;
    }

    function setData() {
        $this->is_data = true;
        $this->search = false;
        $this->setFuncao("EDate::inverte");
    }

    function setLink($link, $img = "", $alt = "", $externo = false, $isSef = false) {
        $this->is_link = true;
        $this->search = false;
        $this->align = 'center';

        $this->vLink = array($link, $img, $alt, $externo, $isSef);
    }

    function setFlag($vStatus = "", $vImages = array("publish_x.png", "publish_g.png"), $vAlt = array()) {

        $this->is_flag = true;
        $this->search = false;
        $this->align = "center";
        if ($vStatus == "") {
            $vStatus = array(0 => 1, 1 => 0);
        }
        $this->flagImages = $vImages;
        $this->flagStatus = $vStatus;
        $this->flagAlt = $vAlt;
    }

}

class EGrid {

    public $campos = array();
    public $dados = array();
    public $rows = array();
    public $id = null;
    public $obj = null;
    public $campoOrdemPadrao = "";
    public $ordemPadrao = "asc";
    public $campoWordem = "";
    public $wordem = "asc";
    public $wordemData = array();
    public $is_ordering = false;
    public $is_editavel = true;
    public $url = "";
    public $totalItens = 0;
    public $isResultComp = false;
    public $limit = null;
    public $offset = null;
    public $sort = null;
    public $searchGrid = true;
    public $searchForm = null;
    public $singleSelect = false;

    function EGrid($campos = array(), $dados = array(), $url = "") {
        $this->campos = $campos;
        $this->dados = $dados;
        $this->url = $url;
        $this->setUrlAdmin();
    }

    function setListVars() {
        $page = pega("page", 1);
        $this->limit = pega("rp", 10);
        $this->offset = ($page - 1) * $this->limit;
        $sortname = pega("sortname", $this->obj->_tbl_default_ordem);
        $sortorder = $_REQUEST['sortorder'] . ", " . $this->obj->_tbl_default_ordem . " ";
        $this->sort = 'ORDER BY ' . $sortname . ' ' . $sortorder;
    }
    
    function setWhere($where="", $vAlias=array()) {

        if (pega("query")) {
            $where .= $where ? " AND " : " WHERE ";
            $filtro = explode(" ", pega("query"));
            $vtFiltro = array();
            for ($i = 0; $i < count($filtro); $i++) {
                array_push($vtFiltro, "(" . pega("qtype") . " LIKE '%" . $filtro[$i] . "%')");
            }
            $where .= implode(" AND ", $vtFiltro);
        }
        if (count($vAlias)) {
            if (!eregi("->", $_REQUEST['sortname'])) {
                $this->sort = str_replace($_REQUEST['sortname'] . " ", $this->obj->_tbl_alias . "." . $_REQUEST['sortname'] . " ", $this->sort);
            }
            if (pega("qtype") && !eregi("->", pega("qtype"))) {
                $where = str_replace(pega("qtype") . " ", $this->obj->_tbl_alias . "." . pega("qtype") . " ", $where);
            }
            foreach ($vAlias as $find => $replace) {
                $this->sort = str_replace($find . '->', $replace . '.', $this->sort);
                $where = str_replace($find . '->', $replace . '.', $where);
                $this->sort = str_replace(", " . $this->obj->_tbl_default_ordem, ", " . $this->obj->_tbl_alias . "." . $this->obj->_tbl_default_ordem, $this->sort);
            }
        }
        return $where;
    }

    function setUrlAdmin($taskResult = "lista") {
        $this->isResultAdmin = (EMain::$task == $taskResult);
        $this->url = LIVE . "/index_ajax.php?option=" . $_REQUEST['option'] . "&task=" . $taskResult;
    }

    function setObj($obj) {
        $this->obj = $obj;
        $this->id = $this->obj->_tbl_key;
        $auxOrd = explode(",", $this->obj->_tbl_default_ordem);
        $auxOrd = explode(" ", $auxOrd[0]);
        $this->ordemPadrao(strtolower($auxOrd[0]), (isset($auxOrd[1])) ? strtolower($auxOrd[1]) : "asc");
        $this->setListVars();
    }

    function autoLista($rows, $total) {

        $this->rows = $rows;
        $cam = $this->id;

        if (count($rows)) {
            foreach ($rows as $i => $row) {

                $this->dados[$i]["id"] = $row->$cam;
                foreach ($this->campos as $field => $objGridColuna) {
                    $this->dados[$i][$field] = $this->trataCampo($row, $field);
                }

                if ($this->campoWordem) {
                    $this->wordemData[$i] = $this->trataCampo($row, $this->campoWordem);
                }
            }
            $this->totalItens = $total;
        }
    }

    function trataCampo(&$row, $field) {
        $aux = explode("->", $field);
        if (count($aux) > 1) {
            $obj = $aux[0];
            $campo = $aux[1];
            $obj2 = $row->$obj;
            return $obj2->$campo;
        }
        return $row->$field;
    }

    function add($col) {
        $this->campos[$col->campo] = $col;
    }

    function ordemPadrao($campo, $ordem = "asc") {
        $this->campoOrdemPadrao = $campo;
        $this->ordemPadrao = $ordem;
    }

    function ordering($wordem = "asc") {
        $this->ordemPadrao = "asc";
        $this->campoOrdemPadrao = "ordering";
        $this->is_ordering = true;
        $this->wordem = $wordem;
        $this->campoWordem = $this->obj->_wordem;
    }

    function reload() {
        echo "egrid.populate();";
    }

    function showXML() {
        global $search;
        
        header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . "GMT");
        header("Cache-Control: no-cache, must-revalidate");
        header("Pragma: no-cache");
        header("Content-type: text/xml");
        $xml = "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
        $xml .= "<rows>";
        $xml .= "<page>" . $_REQUEST['page'] . "</page>";
        $xml .= "<total>" . $this->totalItens . "</total>";

        if ($this->is_ordering) {
            $this->campos[$this->campoOrdemPadrao]->setOrdering($this->totalItens);
        }

        foreach ($this->dados as $i => $linha) {

            $xml .= "<row id=\"" . $linha['id'] . "\"> \n";

            foreach ($linha as $campo => $valor) {
                if ($campo != 'id') {

                    $wo_isp = $wo_isu = true;

                    if ($this->campoWordem) {
                        $valWordem = $this->campoWordem . "='" . $this->wordemData[$i] . "'";

                        if ($this->verificaWordem($i, '>')) {
                            $wo_isu = false;
                        }
                        if ($this->verificaWordem($i, '<')) {
                            $wo_isp = false;
                        }
                    } else {
                        $wo_isp = $wo_isu = false;
                        $valWordem = "";
                    }
                    $xml .= "<cell><![CDATA[" . $this->campos[$campo]->getValor($linha['id'], $this->rows[$i], $campo, $valor, array($i, $valWordem, $wo_isp, $wo_isu)) . "]]></cell> \n";
                }
            }
            $xml .= "</row>";
        }

        $xml .= "</rows>";        
        echo $xml;
    }

    function verificaWordem($i, $sinal) {

        $valorWordem = $this->wordemData[$i];

        while ($i >= 0 and $i < count($this->dados)) {

            ($sinal == '>') ? $i++ : $i--;

            if ($this->wordemData[$i] == $valorWordem) {
                return true;
            }
        }

        return false;
    }

    function montaLink($vLink, $row) {
        $pos = 0;
        foreach ($row as $indice => $valor) {
            if (!is_object($valor) && strpos($vLink['0'], '{' . $indice . '}')) {
                $vLink['0'] = str_replace('{' . $indice . '}', str_replace("'", "\\'", $valor), $vLink['0']);
                if (is_array($vLink['1']) && !$valor) {
                    $pos = 1;
                    break;
                }
            } elseif (is_object($valor)) {
                foreach ($valor as $indice2 => $valor2) {
                    if (!is_object($valor2) && strpos($vLink['0'], '{' . $indice . '->' . $indice2 . '}')) {
                        $vLink['0'] = str_replace('{' . $indice . '->' . $indice2 . '}', str_replace("'", "\\'", $valor2), $vLink['0']);
                    }
                }
            }
        }
        if ($vLink['0'] == "http://") {
            return "";
        }
        if ($pos == 1) {
            return '<img src="' . EPath::img($vLink['1'][$pos]) . '" border="0" alt="' . $vLink['2'] . '" />';
        }
        if (is_array($vLink['1'])) {
            $vLink['1'] = $vLink['1'][$pos];
        }
        return '<a href="' . (($vLink['4']) ? ESef::url2sef($vLink['0']) : $vLink['0']) . '" ' . (($vLink['3']) ? 'class="external" ' : '') . ' title="' . $vLink['2'] . '"><img src="' . EPath::img($vLink['1'] ? $vLink['1'] : 'copy_f2.png') . '" border="0" alt="' . $vLink['2'] . '" /></a>';
    }

    function showHTML() {
        $busca = array();
        $campos = array();

        if ($this->is_ordering) {
            $this->campos[$this->campoOrdemPadrao]->setOrdering($this->totalItens);
        }

        foreach ($this->campos as $cp => $obj) {
            $campos[] = "{display: '" . $obj->label . "', name : '" . $cp . "', width : " . $obj->width . ", sortable : " . ((($obj->ordem) and (!($this->is_ordering))) ? ' true ' : ' false ') . ", align: '" . $obj->align . "', hide:" . (($obj->hide) ? ' true ' : ' false ') . "}";

            if ($obj->search) {
                $busca[] = "{display: '" . $obj->label . "', name : '" . $cp . "', isdefault: true}";
            }
        }

        if ($this->campoWordem) {
            $ordenacao = $this->campoWordem . " " . $this->wordem . ", " . $this->campoOrdemPadrao;
        } else {
            $ordenacao = $this->campoOrdemPadrao;
        }

        return '
		<form action="' . LIVE . '/index_ajax.php" method="GET" name="adminForm" id="adminFormList">
			<input type="hidden" name="option" id="option" value="' . $_REQUEST['option'] . '" />
			<input type="hidden" name="Adminid" id="adminid" value="' . $_REQUEST['Adminid'] . '" />
			<input type="hidden" name="task" id="task" value="' . $_REQUEST['task'] . '" />
			<table id="flex1"></table>
		</form>
                <script type="text/javascript">

			var task = "' . $_REQUEST['task'] . '";
                        
			$(document).ready(function(){
                                '.($this->is_editavel ? '' : 'egrid_dbl = undefined;').'
                                $("#flex1").flexigrid({
                                            url: \'' . $this->url . '&task=lista&is_grid=true\',
                                            dataType: \'xml\',
                                            colModel : [' . implode(",", $campos) . '],
                                            '.($this->searchGrid == false ? '' : 'searchitems : [' . implode(",", $busca) . '],').'
                                            sortname: "' . $ordenacao . '",
                                            sortorder: "' . $this->ordemPadrao . '",
                                            usepager: true,
                                            title: false,
                                            useRp: true,
                                            rp: 40,
                                            showTableToggleBtn: true,
                                            height: screen.availHeight - 470,
                                            singleSelect: '.($this->singleSelect?'true':'false').',
                                            '.($this->searchForm == null ? '' : 'onSubmit: addFormData,').'
                                            onSuccess: function(){$(".external").click(function() { window.open($(this).attr("href")); return false; })}
                                });
                        });
            '.($this->searchForm == null ? '' : '
                        function addFormData(){
                                //passing a form object to serializeArray will get the valid data from all the objects, but, if the you pass a non-form object, you have to specify the input elements that the data will come from
                                var dt = $("#'.$this->searchForm.'").serializeArray();
                                $("#flex1").flexOptions({params: dt});
                                return true;
                        }
                        $("#'.$this->searchForm.'").submit(function (){
                                $("#flex1").flexOptions({newp: 1}).flexReload();
                                return false;
                        });').'
                </script>';
    }

    function showAdmin() {
        return $this->show($this->isResultAdmin);
    }
    
    function showGrid($var='grid', $tpl=null) {
        if($tpl===null) global $tpl;
        $tpl->$var = $this->show($this->isResultAdmin);
    }

    function show($result = false) {
        if ($result) {
            $this->showXML();
        } else {
            return $this->showHTML();
        }
    }

}

?>