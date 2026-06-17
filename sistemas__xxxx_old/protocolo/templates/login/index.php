<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">

<html>

<head>
	<title><?php echo EConfig::$siteName?> - Login </title>

	<link rel="shortcut icon" href="<?php echo EPath::img("favicon.ico")?>" />
	<link rel="stylesheet" type="text/css" href="<?php echo EPath::css("login") ?>" />

	<script type="text/javascript" src="<?php echo EPath::js("jquery")?>"></script>
	<script type="text/javascript" src="<?php echo EPath::js("jquery.form") ?>"></script>
	<script type="text/javascript" src="<?php echo EPath::js("jquery.pngfix") ?>"></script>
	<script type="text/javascript" src="<?php echo EPath::js("functions.admin") ?>"></script>
	<script type="text/javascript" src="<?php echo EPath::js("jquery.maskedinput") ?>"></script>
	<script type="text/javascript" src="<?php echo EPath::js("btn")?>"></script>
	<script>
		var dir_img='<?php echo LIVE; ?>/images/', dir_site='<?php echo LIVE; ?>/';
	</script>
</head>

<body>
	<div id="login">
		<div id="erro"><?php echo $msg_login; ?></div>
		<fieldset>
			<legend><img src="<?php echo LIVE; ?>/images/bt-login.png" /><b>Login</b></legend>
			<form action="<?php echo LIVE; ?>/index.php" method="post">
				<table class="form">
					<tr>
						<td class="label">Login: </td>
						<td><input name="login" type="text" size="55" class="input form-padrao"/></td>
					</tr>
					<tr>
						<td class="label">Senha: </td>
						<td><input name="senha" type="password" size="55" class="input form-padrao" /></td>
					</tr>
				</table>
				<div id="acessar">
					<input class="buttonSubmit" value="Acessar" type="submit" />
				</div>
				<input type="hidden" name="acesso" value="login" />
			</form>
		</fieldset>
	</div>
	
</body>

</html>