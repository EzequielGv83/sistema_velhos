<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">

<html>

<head>
	<title><?php echo EConfig::$siteName?> - Painel de Administra&ccedil;&atilde;o</title>
        <link rel="shortcut icon" href="{dir_img}favicon.ico" type="image/x-icon" />
        <link rel="icon" href="{dir_img}favicon.ico" type="image/x-icon" />
        <link rel="stylesheet" type="text/css" media="screen" href="{dir_css}template_css.css" />
    
        <script>var dir_img='{dir_img}', dir_site='{live_site}';</script>

        <script type="text/javascript" src="{dir_js}jquery.js"></script>
        <script type="text/javascript" src="{dir_js}jquery.form.js"></script>
        <script type="text/javascript" src="{dir_js}jquery.pngfix.js"></script>
        <script type="text/javascript" src="{dir_js}functions.admin.js"></script>
        <script type="text/javascript" src="{dir_js}jquery.maskedinput.js"></script>
        <script type="text/javascript" src="{dir_js}btn.js"></script>
</head>

<body style="background:url('<?php echo LIVE; ?>/images/barras/topo-bg.png') repeat-x scroll center top transparent;">

  <div><div id="topo-logo"><img src="<?php echo LIVE; ?>/images/barras/topo.png" alt="<?php echo EConfig::$siteName?>" /></div></div>
  <br class="clr" />
  
  <div id="tpl-login">
    <div id="tpl-erro"><?php echo $msg_login; ?></div>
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
        <div id="tpl-acessar"><input class="buttonSubmit" value="Acessar" type="submit" /></div>
        <input type="hidden" name="submit" class="button" value="Autenticar" />
        <!--<input type="hidden" name="task" value="login" />-->
        <input type="hidden" name="acesso" value="login" />
      </form>
    </fieldset>
  </div>
  
  <br class="clr" />
  <br />

  <div id="rodape-elefanti"  class="clear">
    <div id="logo-elefanti">
      <a href="http://www.elefanti.com.br" title="ElefanTI"><img src="../protocolo/images/barras/elefanti.jpg" alt="ElefanTI" /></a>
    </div>
  </div>
  
</body>

</html>