<?php

class EadminToolbarItem {

    function padrao($alt, $image, $task, $href='', $tipo="") {
        /**
         * E - envia para nova janela (relatórios)
         * F - envia para mesma janela ao invés de enviar para o grid
         */
        global $usuario;
        $tk = explode("=", $task);
        if ($usuario->isPermitido(EMain::$option, $tk[0])) {
            echo '<li>
               <a class="toolbar" href="' . $href . '" ' . (($tipo) ? 'rel="' . (($tipo == 'E') ? 'relatorio' : (($tipo == 'F') ? 'form' : '')) . '"' : '') . '>
                  <img src="' . EConfig::$liveAdmin . '/images/' . $image . '" name="' . $task . '" title="' . $alt . '" alt="' . $alt . '" align="middle" border="0" />
               <br />' . $alt . '</a>
            </li>';
        }
    }

    function custom($task='', $icon='', $iconOver='', $alt='', $tipo="") {
        EadminToolbarItem::padrao($alt, ($iconOver ? $iconOver : $icon), $task, '', $tipo);
    }

    function addNew($task='novo', $alt='Novo') {
        EadminToolbarItem::padrao($alt, 'bt-novo.png', $task);
    }

    function publishList($task='publish', $alt='Publicar') {
        EadminToolbarItem::padrao($alt, 'bt-publicado.png', $task);
    }

    function unpublishList($task='unpublish', $alt='Despublicar') {
        EadminToolbarItem::padrao($alt, 'bt-despublicado.png', $task);
    }

    function editList($task='edit', $alt='Editar') {
        EadminToolbarItem::padrao($alt, 'bt-editar.png', $task);
    }

    function deleteList($msg='', $task='remove', $alt='Deletar') {
        EadminToolbarItem::padrao($alt, 'bt-excluir.png', $task);
    }

    function view($task='visualizar', $alt='Visualizar') {
        EadminToolbarItem::padrao($alt, 'bt-visualizar.png', $task);
    }

    function imprimir($task='imprimir', $alt='Imprimir', $link = "") {
        //$alt, $image, $task, $href='', $tipo=""
        EadminToolbarItem::padrao($alt, 'bt-salvar.png', 'cancel', $link, 'E');
    }

    function save($task='salvar', $alt='Salvar') {
        EadminToolbarItem::padrao($alt, 'bt-salvar.png', $task);
    }

    function saveInsert($task='salvar_novo', $alt='Salvar e Inserir Novo') {
        EadminToolbarItem::padrao($alt, 'bt-salvar-inserir.png', $task);
    }

    function saveLink($task='salvar_link', $alt='Salvar e Avançar') {
        EadminToolbarItem::padrao($alt, 'bt-salvar-link.png', $task);
    }

    function cancel($task='cancel', $alt='Cancelar') {
        EadminToolbarItem::padrao($alt, 'bt-cancelar.png', $task);
    }

    function back($alt='Voltar', $href='javascript:window.history.back();') {
        EadminToolbarItem::padrao($alt, 'bt-voltar.png', 'cancel', $href);
    }

}

class EAdminToolbar {

    function padraoImprimir($link = "") {
       
        EadminToolbarItem::imprimir('imprimir', 'Imprimir', $link);
    }

    function novo() {
        EAdminToolbar::salvar();
    }

    function editar() {
        EAdminToolbar::novo();
    }

    function salvar() {
        EadminToolbarItem::save("salvar");
        EadminToolbarItem::cancel();
    }

    function salvarSemCancelar() {
        EadminToolbarItem::save("salvar");
    }

    function voltar($href="") {
        EadminToolbarItem::back('Voltar', $href);
    }

    function padraoSemNovo() {
        EadminToolbarItem::editList();
        EadminToolbarItem::deleteList();
    }

    function salvarComVoltar($href) {
        EadminToolbarItem::save("salvar");
        EadminToolbarItem::back('Voltar', $href);
    }

    function padrao() {
        EadminToolbarItem::addNew("novo");
        EadminToolbarItem::editList();
        EadminToolbarItem::deleteList();
    }

    function padraoSemEditar() {
        EadminToolbarItem::addNew("novo");
        EadminToolbarItem::deleteList();
    }

    function padraoComVoltar($href) {
        EadminToolbarItem::addNew("novo");
        EadminToolbarItem::editList();
        EadminToolbarItem::deleteList();
        EadminToolbarItem::back('Voltar', $href);
    }

    function padraoComPublicado() {
        EadminToolbarItem::publishList("publicado=1");
        EadminToolbarItem::unpublishList("publicado=0");
        EadminToolbarItem::addNew("novo");
        EadminToolbarItem::editList();
        EadminToolbarItem::deleteList();
    }

    function padraoComPublicadoOrdem() {
        EadminToolbarItem::publishList("publicado=1");
        EadminToolbarItem::unpublishList("publicado=0");
        EadminToolbarItem::addNew("novo");
        EadminToolbarItem::custom("ordem", "bt-salva_ordem.png", "bt-salva_ordem.png", "Ordem");
        EadminToolbarItem::editList();
        EadminToolbarItem::deleteList();
    }

    function padraoComPublicadoOrdemSemRemover() {
        EadminToolbarItem::publishList("publicado=1");
        EadminToolbarItem::unpublishList("publicado=0");
        EadminToolbarItem::addNew("novo");
        EadminToolbarItem::custom("ordem", "bt-salva_ordem.png", "bt-salva_ordem.png", "Ordem");
        EadminToolbarItem::editList();
        //EadminToolbarItem::deleteList();
    }

    function padraoComOrdem() {
        EadminToolbarItem::addNew("novo");
        EadminToolbarItem::custom("ordem", "bt-salva_ordem.png", "bt-salva_ordem.png", "Ordem");
        EadminToolbarItem::editList();
        EadminToolbarItem::deleteList();
    }

    function padraoComPublicadoVoltarOrdem($href) {
        EadminToolbarItem::publishList("publicado=1");
        EadminToolbarItem::unpublishList("publicado=0");
        EadminToolbarItem::addNew("novo");
        EadminToolbarItem::custom("ordem", "bt-salva_ordem.png", "bt-salva_ordem.png", "Ordem");
        EadminToolbarItem::editList();
        EadminToolbarItem::deleteList();
        EadminToolbarItem::back('Voltar', $href);
    }

    function padraoComPublicadoVoltar($href) {
        EadminToolbarItem::publishList("publicado=1");
        EadminToolbarItem::unpublishList("publicado=0");
        EadminToolbarItem::addNew("novo");
        EadminToolbarItem::editList();
        EadminToolbarItem::deleteList();
        EadminToolbarItem::back('Voltar', $href);
    }

    function publicadoVoltar($href) {
        EadminToolbarItem::publishList("publicado=1");
        EadminToolbarItem::unpublishList("publicado=0");
        EadminToolbarItem::back('Voltar', $href);
    }

    function remover() {
        EadminToolbarItem::deleteList();
    }

    function removerComVoltar($href) {
        EadminToolbarItem::deleteList();
        EadminToolbarItem::back('Voltar', $href);
    }

    function removerComPublicadoVoltar($href) {
        EadminToolbarItem::publishList("publicado=1");
        EadminToolbarItem::unpublishList("publicado=0");
        EadminToolbarItem::deleteList();
        EadminToolbarItem::back('Voltar', $href);
    }

    function removerComPublicado() {
        EadminToolbarItem::publishList("publicado=1");
        EadminToolbarItem::unpublishList("publicado=0");
        EadminToolbarItem::deleteList();
    }

    function padraoComVoltarSemNovo($href) {
        EadminToolbarItem::editList();
        EadminToolbarItem::deleteList();
        EadminToolbarItem::back('Voltar', $href);
    }

}

?>