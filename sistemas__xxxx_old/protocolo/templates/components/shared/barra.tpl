<div id="barra-pmrg"><div id="barra-pmrg-centro">
	<div id="barra-pmrg-logo"><a href="{link_home}"><img src="{dir_img}pmrg-barra-logo.gif" alt="Prefeitura Municipal do Rio Grande" /></a></div>
	<div id="barra-pmrg-select">
		<form id="barra-servicos" action="#">
			<div>
			<select id="barra-pmrg-destino" name="destino">
				<option value="" selected="selected">--- Sites e Serviços ---</option>
			<!-- BEGIN servicos_combo -->
				<option value="http://{link}">{titulo}</option>
			<!-- END servicos_combo -->
			</select>
			</div>
			<div><input type="image" src="{dir_img}pmrg-barra-ok.gif" alt="OK" /></div>
		</form>
	</div>
	<div id="barra-pmrg-destaques">
		<ul>
	   <!-- BEGIN servicos_botoes -->
			<li class="destaque-{cor}"><a href="http://{link}" class="ext" title="{titulo}">{titulo}</a></li>
		<!-- END servicos_botoes -->
		</ul>
	</div>
</div></div>