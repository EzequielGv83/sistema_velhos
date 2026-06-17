<?php

class EMain {
   
   public static $Itemid = "";
   public static $option = "";
   public static $task   = "";
   public static $id     = "";
   public static $template = "";
   
   function init() {
      $GLOBALS["Itemid"] = EMain::$Itemid = pega("Itemid");
      $GLOBALS["option"] = EMain::$option = strtolower(pega("option","admin"));
      $GLOBALS["task"]   = EMain::$task   = pega("task");
      $GLOBALS["id"]     = EMain::$id     = pega("id");
   }
   
	function getTemplate() {
		global $database;
		$query = "SELECT template FROM #__templates_menu WHERE menuid=".(empty(EMain::$Itemid)?0:EMain::$Itemid)." or menuid=0 ORDER BY menuid DESC Limit 1";
		$database->setQuery($query);
		$cur_template = $database->loadResult();
                if(EMain::$task == "lista" && $_REQUEST["is_grid"] == "true" || EMain::$task == "login")
                    return "ajax";
                else
                    return $cur_template;
	}

	function getModulo($posicao, $return = false) {
	   
	   require_once EPath::classe("modulo");
	   require_once EPath::classe("modulo_menu");
	   
	   $modulo = new Modulo();
	   $modulo->join("LEFT", new ModuloMenu(), "", array("id_modulo", "id_modulo"));
	   $modulos = $modulo->selectJoin("WHERE publicado = 1 AND posicao = '$posicao'
	                                   AND (id_menu = ".(EMain::$Itemid + 0)." OR id_menu is NULL)");
	   
	   $buffer = "";
      if (count($modulos) > 0) {
   	   foreach ($modulos as $modulo) {
   	      if ($arquivo = EPath::modulo($modulo->arquivo)) {
   	         ob_start();
   	         require_once $arquivo; 
   	         $buffer = ob_get_contents();
   	         ob_end_clean();
   	      }
   	   }
      }
      
      if ($return) return $buffer; else echo $buffer;
	}

	function getModuloAdmin($nome) {	   
   	if (file_exists($path = ROOT_ADMIN."/modules/$nome.php")) {
   	   require_once $path;
   	}
	}
		
	function getComponent(){
	   if (!pega("option")) {
	      
			require_once EPath::classe("menu");
			$menu = new Menu();
			
			if (empty(EMain::$Itemid)) {
				$rows = $menu->select("where parent=0","order by ordering asc",1);
				$row = $rows[0];
			} else{
				$menu->load(EMain::$Itemid);
				$row = $menu;
			}
			
			$vars = explode("&",$row->link);
			foreach ($vars as $var) {
				$var = explode("=",$var);
				manipulaVar($var[0],$var[1]);
			}
			
		}
		return pega("option");
	}
   
} 

?>