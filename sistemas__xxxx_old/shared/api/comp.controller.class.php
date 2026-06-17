<?php

persiste("Adminid");

class CompController {

    /**
     * @var EModel db
     */
    var $obj = null;
    var $cid = null;
    var $task = null;
    var $sort = null;
    var $limit = null;
    var $offset = null;
    var $Adminid = null;
    var $ui = null;
    var $db = null;
    var $vUpload = array();
    var $vTask = array();
    var $titulo = null;
    var $subtitulo = null;

    function __construct($obj) {
        $this->CompController($obj);
    }

    function CompController($obj) {
        global $database, $Adminid;

        $this->db = $database;
        $this->Adminid = $Adminid;
        $this->obj = $obj;
        $this->task = $_REQUEST['task'];
        $this->cid = $_REQUEST['cid'];

        $this->setListVars();

        $this->getUI();
        if (isset($this->subtitulo)) {
            $this->ui->subtitulo = $this->subtitulo;
        }
        if (isset($this->titulo)) {
            $this->ui->titulo = $this->titulo;
        }
        switch ($this->task) {
            case "novo":
            case "edit": $this->editar();
                break;
            case "salvar": $this->salvar();
                break;
            case "remove": $this->remover();
                break;
            case "flag" : $this->flag();
                break;
            case "lista": $this->listar();
                break;
            case "ordering": $this->ordering();
                break;
            case "ordem": $this->ordem();
                break;
            case "lov": $this->lov();
                break;
            case "imprimir": $this->imprimir();
                break;

            default:
                if (isset($this->vTask[$this->task])) {
                    $funcao = $this->vTask[$this->task];
                    $this->$funcao();
                } else {
//                    $this->grid();
//                    $this->listar();
                    $this->concatenar();
                }
                break;
        }
    }
    
    function concatenar() {
//        debug("Unindo");
    }

    function setTask($task, $funcao) {
        $this->vTask[$task] = $funcao;
    }

    function grid() {
//        $this->showTitulo();
        require_once EPath::compList();
    }

    function flag() {
        $this->obj->flagMass($this->cid, $_REQUEST["valor"], $_REQUEST["campo"]);
        EGridComp::reload();
    }

    function ordering() {
        $this->obj->load($this->cid[0]);
        $this->obj->move($_REQUEST["valor"], $_REQUEST["wordem"]);
        $this->obj->updateOrder($_REQUEST["wordem"]);
        EGridComp::reload();
    }

    function ordem() {
        $auxwordem = array();
        if (count($this->cid)) {
            foreach ($this->cid as $i => $id) {
                $this->obj->_db->setQuery("UPDATE " . $this->obj->_tbl . " SET ordering = " . $_REQUEST["cp_ord"][$i] . " WHERE " . $this->obj->_tbl_key . " = $id");
                $this->obj->_db->query();
                if ($_REQUEST["cp_wordem"][$i])
                    $auxwordem[$_REQUEST["cp_wordem"][$i]] = true;
            }
            if ($auxwordem) {
                foreach ($auxwordem as $sqlord => $xxx) {
                    $this->obj->updateOrder(urldecode($sqlord));
                }
            } else {
                $this->obj->updateOrder();
            }
            EGridComp::reload();
        }
    }

    function setListVars() {
        $page = pega("page", 1);
        $this->limit = pega("rp", 10);
        $this->offset = ($page - 1) * $this->limit;

        $sortname = pega("sortname", $this->obj->_tbl_default_ordem);
        $sortorder = $_REQUEST['sortorder'] . ", " . $this->obj->_tbl_default_ordem . " ";
        
        $this->sort = 'ORDER BY ' . $sortname . ' ' . $sortorder;
    }

    function listar($where = "") {
        $where = $this->setWhere($where);
        $total = $this->obj->selectCount($where);
        $rows = $this->obj->select($where, $this->sort, $this->limit, $this->offset);

        require_once EPath::compList();
    }

    function imprimir() {
        $this->redirect("imprimir", "?option=recurso&task=imprimir");
        die();
    }

    function lov($where = "") {
        $this->listar($where);
    }

    function setWhere($where = "", $vAlias = array()) {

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

    function editar() {

        $this->obj->load($this->cid[0]);
//        $this->obj->load(55097);
        $row = $this->obj;
//        $this->showTitulo();
        require_once EPath::compForm();
    }

    function salvar() {

        if (!isset($_POST['publicado'])) {
            $_POST['publicado'] = 0;
        }

        $this->obj->bind($_POST);

        if (isset($_POST['data'])) {
            $this->obj->data = EDate::inverte($_POST['data']);
        }

        if (isset($_POST['data_nascimento'])) {
            $this->obj->data_nascimento = EDate::inverte($_POST['data_nascimento']);
        }

        if (count($this->vUpload) && count($_FILES)) {
            foreach ($this->vUpload as $campo => $funcao) {
                $this->upload($campo, $funcao);
            }
        }

        $this->beforeCheck();

        if ($this->obj->check() and $this->obj->store()) {
            if (property_exists($this->obj, 'ordering')) {
                $this->obj->updateOrder($this->obj->_wordem ? ($this->obj->_wordem . ' = ' . pega($this->obj->_wordem)) : '');
            }

            $this->afterStore();

            $this->redirectJs("grid");
        } else {
            $this->obj->showErrorJs();
        }
    }

    function redirectJs($task, $linkExtra = "", $linkCompleto = "") {
        if ($linkCompleto) {
            echo "document.location.href='$linkCompleto'; ";
        } else {
            echo "document.location.href='index.php?option=" . $_REQUEST['option'] . "&task=" . ($task ? $task : $this->task) . $linkExtra . "'; ";
        }
    }

    function beforeCheck() {
        return true;
    }

    function afterStore() {
        return true;
    }

    function remover() {
        global $database;
        if (!count($this->cid)) {
            mostraErro("Selecione pelo menos um registro para remover.");
            exit;
        }

        $vetUpload = array();
        if (count($this->vUpload)) {
            $linhas = $this->obj->selectIn($this->cid);
            foreach ($linhas as $linha) {
                foreach ($this->vUpload as $campo => $funcao) {
                    array_push($vetUpload, $linha->$campo);
                }
            }
        }

        if ($this->obj->deleteMass($this->cid)) {
            if (count($vetUpload)) {
                for ($i = 0; $i < count($vetUpload); $i++) {
                    EFile::remove(EPath::arquivoRoot(), $vetUpload[$i]);
                }
            }

            EGridComp::reload();
        } else {
            $erroRemover = "Erro ao tentar remover o(s) item(s) selecionado(s).";
            if (strpos($database->getErrorMsg(), "foreign key constraint fails") != -1) {
                $erroRemover = "Não é possível remover registros com dependências.";
            }
            ajaxEcho("<script type='text/javascript'>alert('" . utf8_encode($erroRemover) . "');</script>");
        }
    }

    function redirect($task, $linkExtra) {
        header('Location: ' . $_SESSION["PHP_SELF"] . '?option=' . $_REQUEST['option'] . '&task=' . ($task ? $task : $this->task) . $linkExtra);
    }

    function redirectSub($task, $linkExtra) {
        header('Location: ' . $_SESSION["PHP_SELF"] . '?option=' . $_REQUEST['option'] . '&task=' . ($task ? $task : $this->task) . $linkExtra);
    }

    //--- USER INTERFACE -------------------------------------

    function getUI() {
        require_once (EPath::classe("menu_admin"));
        $menuAdmin = new MenuAdmin($this->db);
        $menuAdmin->load($this->Adminid);
        $this->ui = $menuAdmin;
    }

    function showTitulo($return = false) {
        $html = '<script type="text/javascript">
            		
         		   ' . ($this->ui->icone ? '$("#icone").attr("src","' . EPath::img($this->ui->icone) . '");' : '') . '
         		   
                  $("#titulo").html("' . $this->ui->titulo . '");
                  $("#subtitulo").html("' . $this->ui->subtitulo . '");
                  
               </script>';

        if ($return)
            return $html; else
            echo $html;
    }

    //--------------------------------------------------------
    //--- UPLOAD ---------------------------------------------

    function setUpload($campo = 'imagem', $funcao = 'adicionarImagem') {
        $this->vUpload[$campo] = $funcao;
    }

    function adicionarImagem($nome) {

        if (file_exists($_FILES[$nome]['tmp_name'])) {

            $nomeArquivo = uniqid() . ".jpg";

            $th = new dThumbMaker($_FILES[$nome]['tmp_name']);
            $th->resizeMaxSize(90, 90);
            $th->build(EPath::arquivoRoot('thumb_' . $nomeArquivo), "jpeg");

            $th = new dThumbMaker($_FILES[$nome]['tmp_name']);
            $th->build(EPath::arquivoRoot($nomeArquivo), "jpeg");

            return $nomeArquivo;
        }
    }

    function adicionarArquivo($nome) {

        if (file_exists($_FILES[$nome]["tmp_name"])) {

            $nomeArquivo = EFormat::nomePadrao('html', $_FILES[$nome]["name"]);

            if (file_exists(EPath::arquivoRoot($nomeArquivo))) {
                $nomeArquivo = time() . EFile::extensao($nomeArquivo);
            }

            if (move_uploaded_file($_FILES[$nome]['tmp_name'], EPath::arquivoRoot($nomeArquivo))) {
                return $nomeArquivo;
            }
        }
    }

    function upload($campo = 'imagem', $funcao = 'adicionarImagem', $obj = null, $pasta = "") {

        $obj = ($obj == null ? $this->obj : $obj);
        $id = $obj->_tbl_key;

        if ($obj->$id) {

            if ($_POST[$campo . "_remove"]) {

                EFile::remove(EPath::arquivoRoot("", $pasta), $_POST[$campo . "_anterior"]);
                $nomeArquivo = $this->$funcao($campo . '_principal');
                if (!$nomeArquivo) {
                    $nomeArquivo = '';
                }
            } else {
                $nomeArquivo = $_POST[$campo . "_anterior"];
            }
        } else {
            $nomeArquivo = $this->$funcao($campo . "_principal");
        }

        return $obj->$campo = $nomeArquivo;
    }

    //--------------------------------------------------------
}

?>