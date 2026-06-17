isOpera = (navigator.userAgent.toLowerCase().indexOf('opera')>-1);
isKonqueror = (navigator.userAgent.toLowerCase().indexOf('konqueror')>-1);
isIE  = ((!isOpera)&&(navigator.userAgent.toLowerCase().indexOf('msie')>-1));
isIE7 = ((!isOpera)&&(navigator.userAgent.toLowerCase().indexOf('msie 7')>-1));
isIE6 = ((isIE)&&(!isIE7)); 
isMozilla = ((!isOpera)&&(!isKonqueror)&&(!isIE));

function montaDadosForm(form){
	var retorno = "";
	for(var i = 0; i + 1 < form.elements.length; i++){
		if(((form.elements[i].type != "checkbox")&&(form.elements[i].type != "radio"))||(form.elements[i].checked)){
			retorno += encodeURIComponent(form.elements[i].name) + "=" + encodeURIComponent(form.elements[i].value) + "&";
		}
	}
	return (retorno + form.elements[i].name + "=" + form.elements[i].value);
}

uniqueid_int = 0;
function uniqueid(){
	uniqueid_int++;
	return "uniqueid"+uniqueid_int;
}

$.postForm = function (form, onSuccess){
   if (onSuccess == undefined) {
      onSuccess = function(data) {
         eval(data);
      }
   }
	if((form.attr("name")==undefined)||(form.attr("name")=="")) form.attr("name",uniqueid());
	if((form.attr("action")==undefined)||(form.attr("action")=="")) form.attr("action",document.location.href);
	$.post(form.attr("action"), montaDadosForm(document[form.attr("name")]), onSuccess);
}

var grid = {};

grid.geraVetorSelect = function (){
	$("#adminFormList").find(".classid").remove();
	$(".trSelected").each(function(){
		var id = $(this).attr("id").substr(3);
		$("#adminFormList").append('<input type="hidden" name="cid[]" value="'+id+'" class="classid">');
	});
}

grid.geraVetor = function (){
	$("#adminFormList").find(".classid").remove();
	$("#flex1").find("tr").each(function(){
		var id = $(this).attr("id").substr(3);
		$("#adminFormList").append('<input type="hidden" name="cid[]" value="'+id+'" class="classid">');
	});
}

grid.editar = function (){
	if ($('.trSelected').length==0) {
		alert("É necessário selecionar algum registro para executar essa operação.");
	} else {
		grid.geraVetorSelect();
		$("#adminFormList").attr("action","index.php");
		$("#adminFormList").submit();
	}
}

grid.remover = function (){
	if ($('.trSelected').length==0){
		alert("É necessário selecionar algum registro para executar essa operação.");
	} else if (confirm("Deseja excluir "+$('.trSelected').length+" registro(s) selecinado(s)?")) {
		grid.geraVetorSelect();
		$.postForm($("#adminFormList"));
	}
}

grid.ordem = function (){
	grid.geraVetor();
	$("#task").val("ordem");
	$.postForm($("#adminFormList"));
}

grid.flag = function (taskClick){
	if($('.trSelected').length==0){
		alert("É necessário selecionar algum registro para executar essa operação.");
	} else {
		grid.geraVetorSelect();
		$("#task").val("flag");
		var aux = taskClick.split("=");
		$("#adminFormList").append('<input type="hidden" name="campo" value="'+aux[0]+'" class="classid">');
		$("#adminFormList").append('<input type="hidden" name="valor" value="'+aux[1]+'" class="classid">');
		$.postForm($("#adminFormList"));
	}
}

$(document).ready(function(){
	
   try { $(document).pngFix();               } catch (e) {}
   try { jQuery('ul.sf-menu').superfish();   } catch (e) {}
   
   $('#janela-alterar-senha form').submit(function(){
	   var resultado = true;
	   $('#janela-alterar-senha form input[type="password"]').each(function(){
		 if ($(this).val() == '') {
		   label = $(this).prev('label').html().split(':');
	       alert(label[0] + 'é de preenchimento obrigatório.');
	       resultado = false;
		 }
	   });
	   return resultado;
   });
   
  $('#alterar-senha').click(function(){
    if ($('#janela-alterar-senha').css('display') == 'none') {
      var pos = $(this).offset();
      $('#janela-alterar-senha').css({'top':(pos.top + 20) + 'px','left':(pos.left - 100) + 'px'}).show();
      $('#alterar_senha_atual').focus();
    } else {
      $('#janela-alterar-senha').hide();
    }
    return false;
  });
  
  $('#janela-alterar-senha input[type="button"]').click(function(){
	  $('#janela-alterar-senha').hide();
	  return false;
  });
   
	$("#adminForm").submit(function(){ 
      $('[id^=destino-] :not(option:selected)').each(function () {$(this).attr('selected','selected')});
		return false; 
	});
	
	$("#adminForm").ajaxForm({
		url: $("#adminForm").attr("action"),
		success: function (responseText, statusText) {
			eval(responseText);
		}
	});
	
   // duplo clique no grid
	egrid_dbl = function (obj){
		var option = $("#option").val();
		var id = obj.attr("id").substr(3);
		document.location.href = "index.php?option="+option+"&task=edit&cid[]="+id;
	}
	
	// toolbar
	$(".toolbar").click(function(){
		var taskClick = $(this).find("IMG").attr("name");
					
		var option = $("#option").val();
		$("#task").val(taskClick);
		if(taskClick=="novo"){
			$(this).attr("href","index.php?option="+option+"&task="+taskClick);
			return true;
		}
		else if(taskClick=="edit"){
			grid.editar();
		}
		else if(taskClick=="salvar" || taskClick=="salvar_novo" || taskClick=="salvar_link"){			
			$('input[name="task"]').val(taskClick);
			$("#adminForm").submit();
			return false;
		}
		else if(taskClick=="remove"){
			grid.remover();
		}
		else if(taskClick=="cancel"){			
		   if($("#adminFormList").attr('id') != undefined) {
		      $("#adminFormList").attr("action","index.php");
            document.adminForm.onsubmit();
		   }
			if($("#adminForm").attr('id') != undefined) {
			   $("#adminForm").attr("action","index.php");
            $("input[name=task]").attr("value", "cancel");
            document.adminForm.submit();
			}
		   return false;  
		}
		else if(taskClick=="ordem"){
			grid.ordem();
		}
		else {
		   if($(this).attr("rel") == "relatorio") {
        $('[name=task]').val(taskClick);
        window.open(window.location.toString() + '&' + $('#adminForm').serialize());
        //$('#adminForm').submit();
   			return false;
		   } else if($(this).attr("rel") == "form") {
		      $("input[name=task]").val("enviar");
		      $('#adminForm').submit();
		      return false;
		   } else {
			   grid.flag(taskClick);
		   }
		}
		$("#task").val(taskClick);
		return false;
	});

	$('.external').click(function(){
      var link = $(this).attr('href');
      if (link != '#' && link != '') { window.open(link); }
	  return false;
	});

   $('[id^=add-]').click(function()    {var temp = $(this).attr("id").substring(3);return !$('#origem' + temp + ' option:selected').remove().appendTo('#destino' + temp);});
   $('[id^=remove-]').click(function() {var temp = $(this).attr("id").substring(6);return !$('#destino' + temp + ' option:selected').remove().appendTo('#origem' + temp);});  
   
   $('[id^=origem-]').dblclick(function() { $(this).parent().parent().find('[id^=add-]').click()   });
   $('[id^=destino-]').dblclick(function(){ $(this).parent().parent().find('[id^=remove-]').click()   });

   $('[id^=origem-]').keypress(function (e) {  if(e.which == 32 || e.which == 13) { $('[id^=add-]').click();   }});
   $('[id^=destino-]').keypress(function (e) { if(e.which == 32 || e.which == 13) { $('[id^=remove-]').click();}});
   
   $('.moeda').keydown(function(e){ return mascaraMoeda(e,$(this)); });
   $('.int').keydown(function(e){ return mascaraInt(e); });
   $('.float').keydown(function(e){ return mascaraFloatMax(e,$(this),2,3); });
   $('.ano').mask('9999');
   $('.data').mask('99/99/9999');
   $('.hora').mask('99:99');
   $('.fone').mask('(99) 9999.9999');
   $('.telefone').mask('(99) 9999.9999');
   $('.cpf').mask('999.999.999-99');
   $('.cnpj').mask('99.999.999/9999-99');
   $('.cep').mask('99999-999');
   $('.rg').mask('9999999999');
   $('.email').blur(function(){
     if ($(this).val().indexOf('@',1) == -1 || $(this).val().indexOf('.',3) == -1) { $(this).val(''); }
   });
});

function clickFlag(id,campo,valor) {
   var option = $("#option").val();	   
   var url = "index_ajax.php?option="+option+"&task=flag&cid[]="+id+"&campo="+campo+"&valor="+valor;
   $.get(url,function(data) { eval(data); });
}

function clickOrdering(id,wordem,valor){
   var option = $("#option").val();	   
   var url = "index_ajax.php?option="+option+"&task=ordering&cid[]="+id+"&wordem="+wordem+"&valor="+valor;
   $.get(url,function(data) { eval(data); });
}

function urldecode( str ) {
    var ret = str;
       
    ret = ret.replace(/\+/g, '%20');
    ret = decodeURIComponent(ret);
    ret = ret.toString();

    return ret;
}

function retornaLov(target, valor) {
   var i;
   for(i=0; i<target.length; i++) {
      $("#"+target[i], top.document).val(urldecode(valor[i]));
   }
   
	$("#fancy_loading,#fancy_title,#fancy_close,#fancy_bg,#fancy_outer", top.document).hide();
	$("#fancy_nav", top.document).empty();
	$("#fancy_content", top.document).hide().empty();
	$("#fancy_overlay,#fancy_bigIframe", top.document).remove();
}

function mascaraInt(evento){
	var tecla  = evento.keyCode ? evento.keyCode : (evento.which ? evento.which : -1);
	var padrao = new Array(8, 9, 13, 27, 37, 39, 46, 116);
	if (array_search(tecla,padrao) !== false || ((tecla >= 48 && tecla <= 57) || (tecla >= 95 && tecla <= 105))) {
		return true;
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
	else { campo.attr('maxlength',30); }
	
	if (array_search(tecla,padrao) !== false || ((tecla >= 48 && tecla <= 57) || (tecla >= 95 && tecla <= 105))) {
		return true;
	} else if (tecla == 188 || tecla == 190 || tecla==110 || tecla==194){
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

function mascaraFloatMax(evento,campo,casas_decimais,max){
	var tecla     = evento.keyCode ? evento.keyCode : (evento.which ? evento.which : -1);
	var padrao    = new Array(0, 8, 9, 13, 27, 37, 39, 46, 116);
	var valor     = campo.val(); 
	var separador = valor.indexOf(',');
	
	if (separador != -1) { campo.attr('maxlength',separador + 1 + casas_decimais); }
	else { campo.attr('maxlength',30); }
	
	if (array_search(tecla,padrao) !== false || (((tecla >= 48 && tecla <= 57) || (tecla >= 95 && tecla <= 105)) && (valor.length < max || separador != -1))) {
		return true;
	} else if (tecla == 188 || tecla == 190 || tecla==110 || tecla==194){
		if (separador == -1 && valor.length > 0) {
			campo.attr('maxlength',valor.length + 1 + casas_decimais);
			campo.val(valor + ',');
		}
		return false;
	} else {
		return false;
	}
}

function array_search(needle, haystack, argStrict) {
    var strict = !!argStrict;
    var key = '';
    for(key in haystack){
        if( (strict && haystack[key] === needle) || (!strict && haystack[key] == needle) ){
            return key;
        }
    }
    return false;
}