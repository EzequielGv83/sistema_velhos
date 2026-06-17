<div id="contato-conteudo">
	
        <div class="titulo-secao"><h1>{secao_titulo}</h1></div>
	<br/><br/>

        <!-- BEGIN paragrafo -->
        <p class="{class}">{texto}</p>
        <!-- END paragrafo -->

        <!-- BEGIN titulo_plano -->
        <p class="{class}">{texto_plano}</p>
        <!-- END titulo_plano -->

        <br/><br/>
	
	<div id="contato-form">
	
	<div id="contato-resultado" class="{resultado_class}">{resultado}</div>
	
	<form name="contato-form" action="{url}" id="form-contato" method="POST">
		<div>
			<label for="contato-nome" class="label" title="Nome (Preenchimento Obrigatório)">Nome *</label>
			<input class="text {erro_nome}" type="text" id="contato-nome" value="{nome}" name="nome" maxlength="100" title="Nome (Preenchimento Obrigatório)" />
			<div class="clr"></div><br />
		</div>
		
		<div>
			<label for="contato-email" class="label" title="Email (Preenchimento Obrigatório)">Email *</label>
			<input class="text {erro_email}" type="text" id="contato-email" value="{email}" name="email" maxlength="100" title="Email (Preenchimento Obrigatório)" />
			<div class="clr"></div><br />
		</div>
		
		<div>
			<label for="contato-mensagem" class="label" title="Mensagem (Preenchimento Obrigatório)">Mensagem *</label>
			<textarea class="textarea {erro_mensagem}" name="mensagem" id="contato-mensagem" rows="8" cols="5" title="Mensagem (Preenchimento Obrigatório)">{mensagem}</textarea>
			<div class="clr"></div><br />
		</div>
								
		<div>
			<input class="botao" id="contato-enviar" name="submit" type="submit" value="Enviar" />
		</div>
	</form>
	</div>
	
<br class="clr"/>
	
</div>
 
 <br class="clr"/>