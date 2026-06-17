<?php

class ECompForm {

   var $titulo;
   var $subtitulo;
   var $componente;
   var $task;
   var $objetoBanco;
   var $pkey;
   var $id;
   var $js;
   var $form;
   var $focus;
   var $camposFiltro;
   var $dados = null;
   
   var $vForm = null;

   function ECompForm($row) {
      $this->id    = $_REQUEST['cid'][0];
      $this->dados = $row;
      $this->pkey  = $row->_tbl_key;
      $this->task  = 'salvar';
   }

   function js($javascript) {
      $this->js = '<script type="text/javascript">';
      $this->js .= $javascript;
      $this->js .= '</script>';
   }

   function geraForm() {

      $html_form = '';

      for ($i = 0; $i < count($this->vForm); $i++) {

         $fim_field = '';
/*
         if (isset($vetField[$i]) && $vetField[$i]) {
            $html_form .= '<fieldset id="fieldset_'.$i.'" class="compfield"><legend>'.$vetField[$i].'</legend>';
            $fim_field = '</fieldset>';
         }
*/
/*
         $html_form .= '<fieldset class="form">
   				           <legend><img src="images/bt-'.($this->id ? 'editar' : 'novo').'-form.png" /> <b>'.$this->titulo.'</b></legend>
   					        <table border="0" cellspacing="0" cellpadding="4">';
*/
         $html_form .= '<fieldset class="form">
                                <legend><b style="top:0">'.$this->titulo.'</b></legend>
                                        <table border="0" cellspacing="0" cellpadding="4">';
         while ($i < count($this->vForm)) {
            $linha = $this->vForm[$i];
            $field = $linha->name;
            $linha->value = (isset($linha->value)) ? $linha->value : ( isset($this->dados->$field) ? $this->dados->$field : '' );
            $linha->label = (isset($linha->label)) ? $linha->label : '';
            $linha->dados = $this->dados;
            $display = $linha->hidden ? ' style="display:none"' : "";
            
            if (is_a($linha, 'EHtmlHidden')) {
               $html_form .= $linha->show();
            } else {
               $html_form .= ' <tr id="trform-'.$field.'"'.$display.'>
      									<td class="label">'.$linha->label.' '.($linha->label?':':'').'</td>
      									<td>'.$linha->show().'</td>
      									<td class="msgerro">&nbsp;</td>
         							 </tr>';
            }

            $i++;
            if (isset($vetField[$i]) && $vetField[$i]) { $i--; break; }
         }
//         $html_form .= '<tr><td colspan="3" style="text-align:right;"><input type="submit" name="Enviar" value="Enviar" /></tr></td>';
         $html_form .= '</table>
<div style="text-align:right;margin-top:-31px;"><input style="width:100px;" class="botao" type="submit" name="Enviar" value="Filtrar" /></div>
   						</fieldset>';//.$fim_field;
      }
      return $html_form;
   }

   function add($field) {
      $this->vForm[] = $field;
   }
   
   function show($js="", $css="") {
//      global $componente, $search, $titulo;

      $tit = $this->titulo ? $this->titulo : $titulo;
      $subtit = ($this->subtitulo ? $this->subtitulo : ($this->id ? 'Editar' : 'Adicionar'));
//      $this->form .= '<form action="'.LIVE.'"index_ajax.php" method="post" id="compForm" name="compForm" enctype="multipart/form-data" '.$js.' style="'.$css.'">';
      $this->form .= '<form id="cForm" name="cForm" '.$js.' style="'.$css.'">';

      if(!$this->titulo) $this->titulo = "Filtros de pesquisa";
      $this->form .= $this->geraForm();
      
//      $this->form .= '<input type="submit" name="Enviar" value="Enviar" />';
//      $this->form .= '<input type="submit" name="Enviar" value="Enviar" class="hiddenField"/>';
//      $this->form .= '<input type="hidden" name="option" value="'.$componente.'" />';
//      $this->form .= '<input type="hidden" name="'.$this->pkey.'" value="'.$this->id.'" />';
//      $this->form .= '<input type="hidden" name="task" value="'.$this->task.'" />';
//      $this->form .= '<input type="hidden" name="search" value="'.$search.'" />';
//      $this->form .= '<input type="hidden" name="offset" value="'.$_REQUEST["offset"].'" />';
      $this->form .= '</form>';
      
      if ($this->focus) {
         $this->form .= '<script>document.compForm.'.$this->focus.'.focus();</script>';
      } else {
         $this->form .= '<script>document.compForm.elements[0].focus();</script>';
      }
      
      echo $this->form . $this->js;
   }
   
}

?>