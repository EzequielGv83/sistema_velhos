<?php
	$autoStart = "false";
	if(isset($_GET["address"]) || isset($_GET["port"])) {
		$address = ($_GET["address"]!="") ? base64_decode($_GET["address"]) : "192.168.0.98";
		$port = ($_GET["port"]!="") ? base64_decode($_GET["port"]) : "5900";
		$autoStart = "true";
	}
?>
<html>
<head>
	<title>Assitência Remota - VNC Server Reverso</title>
	<style>
		body{top:0;left:0;margin:0;padding:0; min-width:780px}
		#barra-pmrg{width:100%; height:54px; text-align:center; background: url("pmrg-barra-bg.gif") repeat-x scroll 0 0 #004F86;}
		h1{color:#84C225; font:26px "Times New Roman",Times,serif; letter-spacing:0.5px;}
		.titulo-secao{background-color:#F5F5F5; border-bottom:4px solid #BFBFBF; padding:3px 0;}
		.titulo-secao h1{line-height:35px; margin:0 0 0 10px;}
		#conteudo-ex{text-align:center;margin:20px}
		#conteudo{max-width:740px;text-align:left; margin:0 auto;}
	</style>
</head>
<body>
	<div id="barra-pmrg"></div>
	<div class="titulo-secao"><h1>Assitência Remota - VNC Server Reverso</h1></div>
	<div id="conteudo-ex"><div id="conteudo">
		<center>
			<applet code="GSVNCJ.class" archive="freegsvncj.jar" width=500 height=300>
				<param name="reverseMode" value="true">
				<param name="address" value="<?php echo $address; ?>">
				<param name="port" value="<?php echo $port; ?>">
				<param name="autoStart" value="<?php echo $autoStart; ?>">
				<param name="titleLabel" value="VNC Server Reverso">
				<param name="portLabel" value="Porta">
				<param name="passwordLabel" value="Senha">
				<param name="addressLabel" value="Endereço do cliente">
				<param name="startLabel" value="Ativar">
				<param name="stopLabel" value="Desativar">
				<param name="mainBackground" value="003366">
				<param name="mainForeground" value="FFCC00">
				<param name="buttonBackground" value="FFCC00">
				<param name="buttonForeground" value="003366">
				<param name="msgBackground" value="88CCFF">
				<param name="msgForeground" value="000000">
				<param name="MSG1" value="Iniciando autenticação {0}...">
				<param name="MSG2" value="{0} autenticação bem sucedida!">
				<param name="MSG3" value="{0} falha na autenticação!">
				<param name="MSG4" value="{0} não pode ser aberto!">
				<param name="MSG5" value="Exceção: {0}">
				<param name="MSG6" value="Começando a escuta em {0}...">
				<param name="MSG7" value="Endereço do cliente: {0}">
				<param name="MSG8" value="Desligando {0} VNCServer">
				<param name="MSG9" value="Cliente {0} fechou">
			</applet>
		</center>
	</div></div>
</body>
</html>