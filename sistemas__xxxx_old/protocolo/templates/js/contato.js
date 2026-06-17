$(document).ready(function(){
	
	if ($.browser.msie && $.browser.version < 7){
		$("#contato-conteudo .textarea").css("width","315px");
		$("#contato-conteudo .textarea").css("background-image","url("+dir_img+"pmrg-bg-mensagem.gif)");
	}
	
	if ($("#contato-resultado").hasClass("show")){
		$.timeout(function(){
			$("#contato-resultado").slideUp("normal");
		},5000);
	}
	
	$("#contato-conteudo .textarea,#contato-conteudo .text").focus(function(){
		removerErroForm($(this));
	});
	
	$("#contato-conteudo .textarea,#contato-conteudo .text").blur(function(){
		if($(this).val() != "" || $(this).html() != ""){$(this).removeClass("text-erro");}
	});
	
	$("#contato-conteudo form").submit(function(){
		var resultado = true;
		$("#contato-conteudo form .text, #contato-conteudo form .textarea").each(function(){
			removerErroForm($(this));
			if (!verificarErroForm($(this))){ resultado = false; }
		});
		return resultado;
	});
});