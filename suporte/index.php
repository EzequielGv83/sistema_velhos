<html>
<head>
	<title>PMRG - Suporte</title>
	<style>
		body{top:0;left:0;margin:0;padding:0; /*min-width:780px*/}
		#barra-pmrg{width:100%; height:54px; text-align:center; background: url("pmrg-barra-bg.gif") repeat-x scroll 0 0 #004F86;}
		h1{color:#84C225; font:26px "Times New Roman",Times,serif; letter-spacing:0.5px;}
		.titulo-secao{background-color:#F5F5F5; border-bottom:4px solid #BFBFBF; padding:3px 0;}
		.titulo-secao h1{line-height:35px; margin:0 0 0 10px;}
		#conteudo-ex{text-align:center;margin:20px}
		#conteudo{max-width:740px;text-align:left; margin:0 auto;}
		p{text-align:justify}
		
		#myip, #myipconteudo{border:1px solid #BFBFBF;}
		#myip{background-color:#F5F5F5; text-align:left; padding:8px 0 8px 20px; font-variant:small-caps; font-weight:bold;}
		#myipconteudo{text-align:right; padding:8px 20px 8px 0; border-top:none;}
		#link-download, #link-download a, #link-download a:hover, #link-download div{height:54px; font-size:30px; font-weight:bold; text-decoration:none; color:#004f86;}
		#link-download{width:300px; margin:0 auto; border:1px solid #004f86; background-color:#F5F5F5;}
		#link-download div{padding:10px; height:34px;}
		
	</style>
</head>
<body>
	<div id="barra-pmrg"></div>
	<div class="titulo-secao"><h1>PMRG - Suporte</h1></div>
	<div id="conteudo-ex"><div id="conteudo">
<?php

		$servers = array(21,22,23,24,25,26,27,28,102,103,104);
		function getClientIp($retorno="") {
			$proxy = "";
			if(@$_SERVER["HTTP_X_FORWARDED_FOR"]) {
				if(@$_SERVER["HTTP_CLIENT_IP"]) $proxy = $_SERVER["HTTP_CLIENT_IP"];
				else $proxy = $_SERVER["REMOTE_ADDR"];
				$ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
			} else {
				if(@$_SERVER["HTTP_CLIENT_IP"]) $ip = $_SERVER["HTTP_CLIENT_IP"];
				else $ip = $_SERVER["REMOTE_ADDR"];
			}
			if($retorno == "ip") {
				return $ip;
			} elseif($retorno == "proxy") {
				return $proxy;
			} else return '<span style="font-size:24px">IP: <b>'.$ip.'</b>'.( $proxy ? '  |  </span><span style="font-size:12px">Proxy: '.$proxy : '' ) . '</span>';
		}
/*		
		function getUserIp($usuario="") {
			if($_SERVER["HTTP_X_FORWARDED_FOR"]) {
				if($_SERVER["HTTP_CLIENT_IP"]) $proxy = $_SERVER["HTTP_CLIENT_IP"];
				else $proxy = $_SERVER["REMOTE_ADDR"];
				$ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
			} else {
				if($_SERVER["HTTP_CLIENT_IP"]) $ip = $_SERVER["HTTP_CLIENT_IP"];
				else $ip = $_SERVER["REMOTE_ADDR"];
			}
			if($usuario) {
				$ipreal = shell_exec("sudo /bin/bash /usr/bin/scripts/getUserIp.sh ".$ip." ".$usuario );
			}
			return '<span style="font-size:24px">IP: <b>'.($ipreal?$ipreal:$ip).'</b>'.
					($ipreal?'  |  </span><span style="font-size:12px">Server: '.$ip:'').
					($proxy?'  |  </span><span style="font-size:12px">Proxy: '.$proxy:'').'</span>';
		}
*/

		echo '<div><div id="myip">Meu IP na Intranet</div><div id="myipconteudo">';
		if(in_array(substr(getClientIp("ip"),10),$servers)) {
			if(isset($_POST) && $_POST['usuario']!="" ) {
				$retorno = shell_exec("sudo /bin/bash /usr/bin/scripts/getUserIp.sh ".getClientIp("ip")." ".$_POST['usuario'] );
				if($retorno) {
					echo '<span style="font-size:24px">IP: <b>'.$retorno.'</b>'.'  |  </span><span style="font-size:17px">Server: '.getClientIp("ip").'  |  </span><span style="font-size:12px">Proxy: '.getClientIp("proxy").'</span>';
				} else echo 'Login incorreto! <a href="index.php">Tente novamente!</a>';
			} else {
				echo '
					<div id="terminal">
						<form name="formlogin" action="index.php" method="post" >
							Você está em um ThinClient, para saber o IP informe o login conectado:
							<input type="text" name="usuario" id="usuario" />
							<input type="submit" name="submit" value="OK" />
						</form>
					</div>';
			}
		} else {
			echo getClientIp();
		}
		echo '</div></div><br/>';

		echo '
		<h2>Abertura de Chamado</h2>
			<p>A seguir um tutorial de apoio para utilização do sistema de chamados do suporte: <a target="_blank" href="http://infopmrg.blogspot.com/2018/05/abertura-de-chamados-com-guaiba-telecom.html">CLIQUE AQUI!</a></p>
			<br/><div style="text-align:center;"><div id="link-download"><a target="_blank" href="http://chamado.guaibatelecom.com.br/"><div>Guaíba Telecom</div></a></div></div>
			<br/>
		<h2>Assistência remota</h2>
			<p>Através das ferramentas de assistência remota, um dos técnicos de nossa equipe de suporte pode visualizar a tela de seu computador, e compartilhar o controle do seu mouse e teclado, de forma a resolver o problema rapidamente. Como ferramentaprimária será utilizado o Cercon, em casos onde ele não estiver instalado poderá ser solicitado que seja feito o download de uma das ferramentas no final da página.</p>
		<h2>Como obter ajuda?</h2>
			<p>Primeiramente entre em contato com a equipe de suporte pelo telefone <strong>3233-7266</strong> ou ramal <strong>7266</strong>, e descreva a um de nossos técnicos o problema que você está enfrentando. Assim será avaliado qual método será utilizado para resolução do problema.</p>
<!--
			<p>Caso ainda não o tenha feito, o técnico irá solicitar que você acesse esta página, pelo endereço <strong>https://www.riogrande.rs.gov.br/suporte</strong>.</p>
			<p>Será exibida uma lista de opções de conexão à PMRG. Clique duas vezes sobre a opção indicada pelo atendente.</p>
			<p>A tela do seu computador poderá ser visualizada pelo atendente. Ele irá conversar com você por telefone ou pelo sistema de bate-papo incluído na ferramenta, de forma a obter mais detalhes a respeito do problema.</p>
-->
			<p>Pelo método de acesso remoto a tela do seu computador poderá ser visualizada pelo atendente. Ele irá conversar com você por telefone ou pelo sistema de bate-papo incluído na ferramenta, de forma a obter mais detalhes a respeito do problema.</p>
		<h2>Informações</h2>
			<p>Esteja ciente de que ao utilizar esta ferramenta você está autorizando que o técnico assuma o controle do teclado e mouse do computador somente durante o atendimento.</p>
			<p>Solicitamos que não tente conciliar outras atividades simultaneamente durante a assistência remota.</p>
		
		
		<br/><div style="text-align:center;"><div id="link-download"><a href="downloads/TeamViewerQS.exe"><div>TeamViewer QS</div></a></div></div>
		<br/>
		<br/><div style="text-align:center;"><div id="link-download"><a href="downloads/AnyDesk.exe"><div>AnyDesk</div></a></div></div>
		
<!--
		<br/>
		<br/><div style="text-align:center;"><div id="link-download"><a target="_blank" href="vncreverso.php"><div>WEB</div></a></div></div>
		<br/>
		<br/><div style="text-align:center;"><div id="link-download"><a href="downloads/pmrg-suporte.exe"><div>WINDOWS</div></a></div></div>
-->
		<br/><br/><br/><br/>';

?>
	</div></div>
</body>
</html>