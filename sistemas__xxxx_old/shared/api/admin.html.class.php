<?php

class EHtml {

   var $label = null;
   var $campo = null;
   var $propriedades = null;
   var $name = null;
   var $value = null;
   var $dados = null;
   var $hidden = null;

   function __construct($label="", $name="", $value="") {
      $this->label = $label;
      $this->name = $name;
      if ($value!="") $this->value = $value;
   }

   function EHtml($label="", $name="", $value="") {
      $this->__construct($label,$name, $value);
   }

   function abreForm($nome, $action="", $propriedades = array()){
      return '<form name="'.$nome.'" action="'.$action.'" id="'.$nome.'" '.$this->montaPropriedades("form", $propriedades).'>';
   }

   function montaPropriedades($tipo, $propriedades,$validacao = ""){
      if (!is_array($propriedades))
      $propriedades = array();
      $retorno = "";
      if(isset($propriedades["onclick"]))
      $onClick = $propriedades["onclick"];
      else
      $onClick = "";
      foreach ($propriedades as $chave => $valor)
      $retorno .= " $chave=\"$valor\" ";
      return $retorno;
   }

   function show() {
      return $this->campo;
   }

}

class EHtmlInputDataHora extends EHtml {
	function show(){
		if ($this->value == "current" || $this->value == "now") {
			$this->value = date("d/m/Y H:i");
		} elseif ($this->value != "") {
			$this->value = EDate::inverte($this->value);
		}
        $jquery = "<script> $(document).ready(function(){
                        $('.datepicker').datetimepicker({
                            hourGrid: 4,
                            minuteGrid: 10,
                            dateFormat: 'dd/mm/yy'
                        });
                    }); </script> ";
        return  $jquery .'<input class="inputbox datepicker" type="text" name="'.$this->name.'" id="id_'.$this->name.'" value="'.$this->value.'" maxlength="16" title="Data e hora" '.$this->montaPropriedades("input", $this->propriedades, $validacao).'/> ';
    }
}

class EHtmlInput extends EHtml {

   function show(){
      
      if ($this->mask) {
         $jquery = " <script> $(document).ready(function(){
                        $('input[name=".$this->name."]').mask('".$this->mask."',{placeholder:' '});
                     }); </script> ";
      } else $jquery = "";

      return $jquery . ' <input type="text" name="'.$this->name.'" id="'.$this->name.'" value="'.$this->value.'"'.$this->montaPropriedades("input", $this->propriedades, $validacao).' />';
   }

}

class EHtmlPassword extends EHtml {

   function show(){
      return '<input type="password" name="'.$this->name.'" id="'.$this->name.'" value="'.$this->value.'"'.$this->montaPropriedades("input", $this->propriedades, $validacao).' />';
   }

}

class EHtmlInputData extends EHtml {
  
   function show(){
      if ($this->value == "current" || $this->value == "now") {
        $this->value = date("d/m/Y");
      } elseif ($this->value != "") {
        $this->value = EDate::inverte($this->value,false,"/",false);
      }
      
    $jquery = " <script> $(document).ready(function(){
                     $('input[name=".$this->name."]').mask('99/99/9999',{placeholder:' '});
                  }); </script> ";

      return $jquery .'<input class="inputbox" type="text" name="'.$this->name.'" id="id_'.$this->name.'" value="'.$this->value.'" maxlength="10" title="Data" '.$this->montaPropriedades("input", $this->propriedades, $validacao).'/>
                 <input type="reset" class="button" value="..." onclick="return showCalendar(\'id_'.$this->name.'\', \'dd/mm/y\');" />';

      //' <input type="text" name="'.$this->name.'" id="'.$this->name.'" value="'.$this->value.'"'.$this->montaPropriedades("input", $propriedades, $validacao).' />';
   }

}

class EHtmlInputHora extends EHtml {

   function show(){
      $jquery = "
        <script>
          $(document).ready(function(){
            $('input[name=".$this->name."]').timePicker();
            $('input[name=".$this->name."]').mask('99:99',{placeholder:' '});
          });
        </script>";
      
      return $jquery .'<input class="inputbox" type="text" name="'.$this->name.'" id="id_'.$this->name.'" value="'.$this->value.'" maxlength="5" title="Hora" '.$this->montaPropriedades("input", $this->propriedades, $validacao).'/>';
   }

}

class EHtmlSubmit extends EHtml {

   function show(){
      if (!($valor)) $valor = $this->obj->$nome;
      return '<input type="password" name="'.$nome.'" id="'.$nome.'" value="'.$valor.'"'.$this->montaPropriedades("input", $this->propriedades, $validacao).' />';
   }

}

class EHtmlButton extends EHtml {

   function show(){
      return '<input type="button" id="'.$label.'" value="'.$label.'"'.$this->montaPropriedades("botao", $this->propriedades).' />';
   }

}

class EHtmlTextArea extends EHtml {

   function show(){
      if (!($valor)) $valor = $this->obj->$nome;
      if(!isset($this->propriedades["rows"])) $this->propriedades["rows"] = 3;
      return '<textarea name="'.$this->name.'" id="'.$this->name.'" '.$this->montaPropriedades("input", $this->propriedades, $validacao).' />'.$this->value.'</textarea>';
   }

}

class EHtmlHidden extends EHtml {

   function EHtmlHidden($name, $value="") {
      $this->name = $name;
      if ($value!="") $this->value = $value;
   }
   
   function show(){
      return '<input type="hidden" name="'.$this->name.'" id="'.$this->name.'" value="'.$this->value.'" />';
   }

}

class EHtmlUpload extends EHtml {

   var $campo = null;
   var $prefixoForm = null;
   var $mostraNomeArquivo = false;
   var $pasta = "";
   
   function EHtmlUpload($label, $campo='imagem', $prefixoForm='thumb', $pasta="") {
      $this->label = $label;
      $this->campo = $campo;
      $this->prefixoForm = $prefixoForm;
      $this->pasta = $pasta;
   }
   
   function show(){
      
      $display = "";
      $campo   = $this->campo;
      
      $js = '<script>
               function remover_'.$campo.'(){
              document.adminForm.'.$campo.'_remove.value = 1;
              document.getElementById("atual_'.$campo.'_principal").style.display = "none";
              document.getElementById("input_'.$campo.'_principal").style.display = "inline";
            }
          </script>';

      if ($this->dados->$campo) {
         if (file_exists($arquivo = EPath::arquivoRoot($this->prefixoForm.'_'.$this->dados->$campo, $this->pasta))) {
            
            $display  = " style=\"display:none;\" ";
            $ehImagem = EValidate::imagem($arquivo);
            $imagem   = EPath::arquivo($this->prefixoForm.'_'.$this->dados->$campo, $this->pasta);
         }
         elseif (file_exists($arquivo = EPath::arquivoRoot($this->dados->$campo, $this->pasta))) {
            $display  = " style=\"display:none;\" ";
            $ehImagem = EValidate::imagem($arquivo);
            $imagem   = EPath::arquivo($this->dados->$campo, $this->pasta);
         }
      }
      
      $html = '<div id="input_'.$campo.'_principal" '.$display.'>
             <input obligatory="no" size="43"  type="file" name="'.$campo.'_principal">
          </div>';
      
      if ($display) {
         $html .= '<div id="atual_'.$campo.'_principal">';
         
         if ($ehImagem) {
            $html .= '<img src="'.$imagem.'" hspace="5" align=absmiddle>'; 
         } else {
            $html .= '<img src="'.EPath::img('folder.png').'" hspace="5" align=absmiddle alt="Arquivo">'.($this->mostraNomeArquivo ? "<br>" . $this->dados->$campo : "");
         }
         
      $html .= '<a href="javascript:remover_'.$campo.'()"><font color=red><img src="'.EPath::img('edit_delete.png').'" border=0 alt="Remover"></font></a>
              </div>'; 
      }
         
      $html .= '<input type="hidden" name="'.$campo.'_remove" value="'.(($display and $this->dados->_tbl_key) ? 0 : 1).'">
            <input type="hidden" name="'.$campo.'_anterior" value="'.$this->dados->$campo.'">';

      return $js . $html;
   }

}

class EHtmlCheck extends EHtml {

   function show(){

      if (!is_null($this->default)) {
         $this->value = $this->default;
      } else {
         if ($this->name=='publicado' or $this->name=='published' or $this->name == 'is_ativo') {
            $key = $this->dados->_tbl_key;
            $this->value = !($this->dados->$key)? 1 : ($this->name=='publicado' ? $this->dados->publicado : ($this->name=='is_ativo' ? $this->dados->is_ativo : $this->dados->published));
         }
      }


      
      $propriedades = $this->montaPropriedades("checkbox", $this->propriedades);

      $hidden = new EHtmlHidden("checks[]",$this->name);

      return $hidden->show().'<input type="checkbox" class="checkbox" name="'.$this->name.'" '.($this->value==1? "checked=\"checked\"" : " ").$propriedades.' value="1"/> ';
   }

}


class EHtmlRadioGroup extends EHtml {

   var $options = null;
   var $qtdLinha = 3;

   function show(){
      $selecionado = $this->value;
      $valores = $this->options;
      $nome = $this->name;
      $qtdLinha = $this->qtdLinha;
      $ret = "<table><tr>";
      $propriedades = $this->montaPropriedades("checkbox", $this->propriedades);
      $cont = 0;
      foreach ($valores as $chave => $label){
         $ret .= ($cont == $qtdLinha ? "</tr><tr>" : "").'<td class="labelN"><input type="radio" class="radio" name="'.$nome.'" id="'.$nome.'_'.$chave.'" value="'.$chave.'"'.($chave==$selecionado ? " checked=\"checked\"" : "").$propriedades.' /> <label for="'.$nome.'_'.$chave.'">'.$label."</label></td>";
         $cont = ($cont%$qtdLinha)+1;
      }
      $ret .= "</tr></table>";
      return $ret;
   }

}

class EHtmlCombo extends EHtml {

   var $options = null;
   var $primeira_opcao = "<option value=\"\">--- Selecione ---</option>";

   function show() {
      $selected = $this->value;
      $opcoes = $this->options;
      $propriedades = $this->montaPropriedades("select", $this->propriedades);
      $resultado = "<select name=\"".$this->name."\" id=\"".$this->name."\" $propriedades>";
      if($this->propriedades["multiple"] != "multiple" && $this->primeira_opcao != null) { $resultado .= $this->primeira_opcao; }
      
      if (count($opcoes)) {
         foreach($opcoes as $valor=>$label){
            $resultado .= "<option value=\"".$valor."\"".(($selected==$valor || is_array($selected) && in_array($valor, $selected))?" selected=\"selected\" ":"").">".$label."</option>";
         }   
      }
      
      $resultado .= "</select>";
      return $resultado;
   }

}

class EHtmlInputMultiRelacional extends EHtml {
  var $origem;
  var $destino;
  var $linhas;
  
  function EHtmlInputMultiRelacional($label="", $name="", $value="", $linhas=10, $origem=null, $destino=null) {
      $this->label = $label;
      $this->name = $name;
      $this->linhas = $linhas;
      if ($value != "") { $this->value = $value; }
      if ($origem == null)  { $this->origem = array(); }
      if ($destino == null) { $this->destino = array(); }
  }
   
  function show() {
    $altura = (5 + (13 * $this->linhas));
    if(!is_array($this->origem)) $this->origem = array();
    if(!is_array($this->destino)) $this->destino = array();
    $propriedades = $this->montaPropriedades("select", $this->propriedades);
    $resultado = "<div style=\"float:left\"><select multiple=\"multiple\" name=\"origem_".$this->name."[]\" id=\"origem-".$this->name."\" style=\"width:200px;height:".$altura."px\" $propriedades >";
    foreach($this->origem as $valor=>$label){
          $resultado .= "<option value=\"".$valor."\">".$label."</option>";
    }
    $resultado .= "</select><a href=\"#\" id=\"add-".$this->name."\" style=\"display: block;border: 1px solid #aaa;text-decoration: none;background-color: #fafafa;color: #123456;margin: 2px;clear:both;text-align:center\" >&gt;&gt;</a></div>
                   <div style=\"float:left\"><select multiple=\"multiple\" name=\"".$this->name."[]\" id=\"destino-".$this->name."\" style=\"width:200px;height:".$altura."px\" $propriedades >";
    foreach($this->destino as $valor=>$label){
          $resultado .= "<option value=\"".$valor."\">".$label."</option>";
    }
    $resultado .= "</select><a href=\"#\" id=\"remove-".$this->name."\" style=\"display: block;border: 1px solid #aaa;text-decoration: none;background-color: #fafafa;color: #123456;margin: 2px;clear:both;text-align:center\" >&lt;&lt;</a></div>";
    return $resultado;
  }
}

class EHtmlInputFiltro extends EHtml {
  
  var $destino = null;
  var $url = null;
  var $funcao = null;
  
  function EHtmlInputFiltro($url,$funcao="",$destino="#combo_filtro",$label="Filtro",$name="filtro") {
    $this->label = $label;
    $this->name = $name;
    $this->destino = $destino;
    $this->url = $url;
    $this->funcao = $funcao;
  }
   
  function show(){
    $jquery = "<script type='text/javascript'>$(document).ready(function(){
      $('#id_".$this->name."').keypress(function(e){
        var tecla = e.keyCode ? e.keyCode : (e.which ? e.which : -1);
        if (tecla == 13) { $('#bt_".$this->name."').click(); return false; }
      });
      $('#bt_".$this->name."').click(function(){
        var filtro = $('#id_".$this->name."').val(); 
        if (filtro != '') {
          $('".$this->destino."').html('<option value=\"\">Aguarde um momento</option>');
          $.ajax({
            async : false,
            method : 'post',
            url : 'index.php?task=ajax&".$this->url."',
            data : 'filtro=' + filtro,
            success : function(resultado) {
              $('".$this->destino."').html(resultado);
              ".($this->funcao ? $this->funcao.";" : "")."
              return false;
            }
          });
        }
        return false;
      });
    });</script>";
    
    return $jquery ."
    <input type='text' name='".$this->name."' id='id_".$this->name."' value='".$this->value."' ".$this->montaPropriedades('input', $this->propriedades, $validacao)."/>
    <input type='button' id='bt_".$this->name."' class='button' value='Procurar' />";
  }

}


/** Editor HTML **/

class EHtmlEditor extends EHtml {

	var $vet_barra_ferramentas = array();
	
	function show()
    {
   	  if (!($valor)) 
   	  {         
   	  	$valor = $this->obj->$nome;
   	  }
      if(!isset($this->propriedades["rows"])) 
      {
      		$this->propriedades["rows"] = 3;
      }
	
         
    $ckeditor = "<script type='text/javascript' src='../api/includes/ckeditor/ckeditor.js'></script>";
    return $ckeditor.'<textarea name="'.$this->name.'" id="'.$this->name.'" '.$this->montaPropriedades("input", $this->propriedades, $validacao).'>'.$this->value.'</textarea>'.$this->getBarraFerramentas();
   }
   
   function getBarraFerramentas()
	{		
		$nome  =  $this->name;
		
		$js = "";
		// BARRA DE FERRAMENTAS CUSTOMIZADA
		if ((count($this->vet_barra_ferramentas)) > 0)
		{
			$js = "
			<script type='text/javascript'>
		
			CKEDITOR.replace( '$nome', {
					extraPlugins : 'uicolor',
					toolbar :
					[
						[";
		
					for ($pos = 0 ; $pos < count($this->vet_barra_ferramentas); $pos++)
					{	if ($pos < (count($this->vet_barra_ferramentas)-1))	
						{	
							$toolbar.= $this->vet_barra_ferramentas[$pos].",'-',";
						}
						else 
						{
							$toolbar.= $this->vet_barra_ferramentas[$pos];
						}
					}		
					$js.= $toolbar.
						"]	
					]
				});
			</script>";
				
				
		
		}
		else 
		{
			// BARRA DE FERRAMENTAS PADRAO - COMPLETO
			$js = "<script type='text/javascript'>CKEDITOR.replace('$nome');</script>";
		}
		return  $js;
	}
	
	
	function setBoldItalic()
	{
		array_push($this->vet_barra_ferramentas,"'Bold', 'Italic'");
	}
	
	function setList()
	{
		array_push($this->vet_barra_ferramentas,"'NumberedList', 'BulletedList'");
	}
	
	
	function setLink()
	{
		array_push($this->vet_barra_ferramentas,"'NumberedList', 'BulletedList'");
	}
}


?>