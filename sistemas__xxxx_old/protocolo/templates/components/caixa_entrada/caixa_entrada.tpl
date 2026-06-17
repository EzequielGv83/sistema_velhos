<div id="entrada-conteudo">
	
    <div class="titulo-secao"><h1>{secao_titulo}</h1></div>
    <br/><br/>


    <form id="entrada-form">
        
        <label class="label" for="grid-situacao" title="Situação">Situação</label>
        <select class="text" id="grid-situacao" name="situacao">
            <option value=""></option>
            <!-- BEGIN situacao -->
            <option value="{situacao_value}">{situacao_descricao}</option>
            <!-- END situacao -->
        </select>
        <div class="clr"></div><br/>

        <div>
            <input class="botao" id="entrada-form-enviar" name="submit" type="submit" value="Filtrar" />
        </div>
    </form>
    <br class="clr"/>

    {grid}

</div>
<br class="clr"/>