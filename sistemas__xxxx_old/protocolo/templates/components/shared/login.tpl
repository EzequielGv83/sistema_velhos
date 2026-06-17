<div id="barra-login">

<!-- BEGIN deslogado -->

<form id="form-login" name="login-form" action="{url}" method="post">

    
    <div id="login-componente">
        <label class="font_login">CPF/CNPJ: </label>
        <input type="text" class="text{erro_login}" id="login-usuario" name="cpf" value="{usuario}" maxlength="18" {local_situacao}/> <!-- onblur="blur_cpf(this);" onkeyup="mask(this, msk_cpf);"  onfocus="this.value = unformatNumber(this.value);this.maxLength = 14;" -->
    </div>

    <div id="login-componente">
        <span class="font_login">Senha: </span>
        <input type="password" class="text{erro_login}" id="login-senha" name="senha" maxlength="16"/>
    </div>

    <input type="hidden" name="task" value="login" />
    <input id="login-componente" class="botao" name="submit" type="submit" value="OK"/>

    <div id="login-componente">
        <h6><a href="{url_esqueci_senha}">Esqueci minha senha</a></h6>
        <h6><a href="{url_cadastro}?task=novo">Cadastre-me grátis</a></h6>
    </div>

    <div class="clr"></div>
</form>
<!-- END deslogado -->


<!-- BEGIN logado -->
<form id="form-login" name="login-form" action="{url}" method="post">
    <input type="hidden" id="login-task" name="task" value=""/>
    <div id="login-componente">Bem vindo,<br/><b class="b">{nome}</b> </div>
    <div id="login-componente">
        <h6><a id="login-editar" href="{url_cadastro}?task=edit">Alterar meus dados</a></h6>
        <h6><a id="login-sair" href="{url}?task=logout">SAIR</a></h6>
    </div>
</form>
<!-- END logado -->
        
</div>