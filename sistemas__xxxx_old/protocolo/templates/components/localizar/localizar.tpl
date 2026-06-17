<div id="localizar-conteudo">
	
    <div class="titulo-secao"><h1>{secao_titulo}</h1></div>
    <br/><br/>


    <form id="localizar-form">
<!--
categoria:    select
subcategoria: select
numero:       input
op_ano:       select
ano:          input
cpf_cnpj:     input
nome:         input
exata:        checkbox
situacao:     select
-->
        
        <label class="label" for="grid-categoria" title="Categoria">Categoria</label>
        <select class="text" id="grid-categoria" name="categoria">
            <!-- BEGIN categoria -->
            <option value="{categoria_value}">{categoria_descricao}</option>
            <!-- END categoria -->
        </select>
        <div class="clr"></div><br/>
        
        <label class="label" for="grid-subcategoria" title="Subcategoria">Subcategoria</label>
        <select class="text" id="grid-subcategoria" name="subcategoria">
            <!-- BEGIN subcategoria -->
            <option value="{subcategoria_value}">{subcategoria_descricao}</option>
            <!-- END subcategoria -->
        </select>
        <div class="clr"></div><br/>
<!--
        <div>
            <label for="grid-numero" class="label" title="Número">Número</label>
            <input class="text" type="text" id="localizar-form-numero" value="" name="numero" maxlength="6" title="Número" />
            <div class="clr"></div><br/>
        </div>

        <div>
            <label for="grid-ano" class="label" title="Ano">Ano</label>
            <input class="text" type="text" id="localizar-form-ano" value="" name="ano" maxlength="4" title="Ano" />
            <div class="clr"></div><br/>
        </div>
-->
        <div>
            <label for="grid-numero" class="label" title="Número">Número</label>
            <input class="text" type="text" id="localizar-form-numero" value="" name="numero" maxlength="6" title="Número" />
            <div>
                <label for="grid-ano" class="label" title="Ano" style="margin-left:20px;width:45px;">Ano</label>
                <select class="text" id="localizar-form-op_ano" name="op_ano">
                    <option value="=">=</option><option value=">">></option><option value="<"><</option><option value=">=">>=</option><option value="<="><=</option>
                </select>
                <input class="text" type="text" id="localizar-form-ano" value="" name="ano" maxlength="4" title="Ano" />
            </div>
            <div class="clr"></div><br/>
        </div>

        <div>
            <label for="grid-cpf_cnpj" class="label" title="CPF | CNPJ">CPF | CNPJ</label>
            <input class="text" type="text" id="localizar-form-cpf_cnpj" value="" name="cpf_cnpj" maxlength="18" title="CPF | CNPJ" />
            <div class="clr"></div><br/>
        </div>

        <div>
            <label for="grid-nome" class="label" title="Nome">Nome</label>
            <input class="text" type="text" id="localizar-form-nome" value="" name="nome" title="Nome" />
            <div style="float:left; height:30px; line-height:3; margin-left:4px;">
                <input id="localizar-form-exata" type="checkbox" name="exata" value="1" {exata} />
                <label id="localizar-form-exata-label" for="localizar-form-exata">Exata</label>
            </div>
            <div class="clr"></div><br/>
        </div>
        
        <label class="label" for="grid-situacao" title="Situação">Situação</label>
        <select class="text" id="grid-situacao" name="situacao">
            <option value=""></option>
            <!-- BEGIN situacao -->
            <option value="{situacao_value}">{situacao_descricao}</option>
            <!-- END situacao -->
        </select>
        <div class="clr"></div><br/>

        <div>
            <input class="botao" id="localizar-form-enviar" name="submit" type="submit" value="Filtrar" />
        </div>
    </form>
    <br class="clr"/>

    {grid}

</div>
<br class="clr"/>