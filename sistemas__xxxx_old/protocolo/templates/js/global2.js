$(document).ready(function(){

  $('.fone').mask('(99) 9999.9999');
  $('.data').mask('99/99/9999');
  $('.hora').mask('99:99');
  $('.cpf').mask('999.999.999-99');
  $('.cnpj').mask('99.999.999/9999-99');
  $('.int').keydown(function(e){ return mascaraInt(e); });
  $('.moeda').keydown(function(e){ return mascaraMoeda(e,$(this)); });
  $('.float').keydown(function(e){ return mascaraFloatMax(e,$(this),2,3); });
  $('.email').blur(function(){
    if ($(this).val().indexOf('@',1) == -1 || $(this).val().indexOf('.',3) == -1) { $(this).val(''); }
  });

  $.browser.msie6 = $.browser.msie && /MSIE 6\.0/i.test(window.navigator.userAgent) && !/MSIE 7\.0/i.test(window.navigator.userAgent) && !/MSIE 8\.0/i.test(window.navigator.userAgent);
  
  if ($.browser.msie6){
    $('input.ipt').css({'height':'23px','line-height':'18px'});
    $('.btn-simples').mouseover(function(){ $(this).css('background-color','#c1c1c1') });
    $('.btn-simples').mouseout(function(){ $(this).css('background-color','#fff') });
    $('.btn-especial').pngFix();
    $('table').pngFix();
	}
  
  $('a[rel="external"]').click(function(){window.open($(this).attr('href'));return false;});
  
  $('.voltar a').click(function(){window.history.back();return false;});
  
  $('.ipt').focus(function(){ $(this).css({'border-color':'#646464','background-color':'#fff'}); });
  $('.ipt').blur(function(){ $(this).css('border-color','#000'); });
  
  $('#acesso-restrito .btn-especial a').click(function(){
    $('#acesso-restrito form').submit();
    return false;
  });
  
  $('#acesso-login').keypress(function(e){
	  var tecla  = e.keyCode ? e.keyCode : (e.which ? e.which : -1);
	  if (tecla == 13) { $('#acesso-restrito form').submit(); }
  });
  
  $('#acesso-senha').keypress(function(e){
	  var tecla  = e.keyCode ? e.keyCode : (e.which ? e.which : -1);
	  if (tecla == 13) { $('#acesso-restrito form').submit(); }
  });
  
  $('#acesso-restrito form').submit(function(){
    if ($('#acesso-task').val() == 'login' && ($('#acesso-login').val() == '' || $('#acesso-senha').val() == '')){
      alert('Preencha corretamente os dados de acesso.');
      $('#acesso-login').val() == '' ? $('#acesso-login').focus() : $('#acesso-senha').focus();
      return false;
    }
  });
    
  $('#menu .menu-pai a').click(function(){
	  var atual = $(this).parent().next('li');
	  if (atual.css('display') != 'none') {
		atual.slideUp('normal');  
	  } else {
	    $('#menu .submenu').each(function(){
		  if ($(this).css('display') != 'none') {
		    $(this).slideUp('normal');
		  }
	    });
		atual.slideDown('normal');
	  }
	  return false;
  });
  
});

function mascaraInt(evento){
	var tecla  = evento.keyCode ? evento.keyCode : (evento.which ? evento.which : -1);
	var padrao = new Array(8, 9, 13, 27, 37, 39, 46, 116);
	if (array_search(tecla,padrao) !== false || ((tecla >= 48 && tecla <= 57) || (tecla >= 95 && tecla <= 105))) {
		return true;
	} else {
		return false;
	}
}

function mascaraFloatMax(evento,campo,casas_decimais,max){
	var tecla     = evento.keyCode ? evento.keyCode : (evento.which ? evento.which : -1);
	var padrao    = new Array(0, 8, 9, 13, 27, 37, 39, 46, 116);
	var valor     = campo.val(); 
	var separador = valor.indexOf(',');
	
	if (separador != -1) { campo.attr('maxlength',separador + 1 + casas_decimais); }
	else { campo.removeAttr('maxlength'); }
	
	if (array_search(tecla,padrao) !== false || (((tecla >= 48 && tecla <= 57) || (tecla >= 95 && tecla <= 105)) && (valor.length < max || separador != -1))) {
		return true;
	} else if (tecla == 188 || tecla == 190){
		if (separador == -1 && valor.length > 0) {
			campo.attr('maxlength',valor.length + 1 + casas_decimais);
			campo.val(valor + ',');
		}
		return false;
	} else {
		return false;
	}
}

function mascaraFloat(evento,campo,casas_decimais){
	var tecla     = evento.keyCode ? evento.keyCode : (evento.which ? evento.which : -1);
	var padrao    = new Array(0, 8, 9, 13, 27, 37, 39, 46, 116);
	var valor     = campo.val(); 
	var separador = valor.indexOf(',');
	
	if (separador != -1) { campo.attr('maxlength',separador + 1 + casas_decimais); }
	else { campo.removeAttr('maxlength'); }
	
	if (array_search(tecla,padrao) !== false || ((tecla >= 48 && tecla <= 57) || (tecla >= 95 && tecla <= 105))) {
		return true;
	} else if (tecla == 188 || tecla == 190){
		if (separador == -1 && valor.length > 0) {
			campo.attr('maxlength',valor.length + 1 + casas_decimais);
			campo.val(valor + ',');
		}
		return false;
	} else {
		return false;
	}
}

function mascaraMoeda(evento,campo) {
	return mascaraFloat(evento,campo,2);
}

function array_search(needle, haystack, argStrict) {
  var strict = !!argStrict;
  var key = '';
  for(key in haystack){
    if ((strict && haystack[key] === needle) || (!strict && haystack[key] == needle)) { return key; }
  }
  return false;
}

function campoErrado(campo){
  campo.css({'background-color':'#fbe3e4','border-color':'#ab0000'});
}

function campoNormal(campo){
  campo.css({'background-color':'#fff','border-color':'#000'});
}