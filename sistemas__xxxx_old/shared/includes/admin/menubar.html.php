<?php
defined( '_VALID_MOS' ) or die( 'Restricted access' );

class mosMenuBar {

	/**
	* Writes the start of the button bar table
	*/
	function startTable() {
		?>
		<ul id="toolbar">
		<?php
	}

	/**
	* Writes a custom option and task button for the button bar
	* @param string The task to perform (picked up by the switch($task) blocks
	* @param string The image to display
	* @param string The image to display when moused over
	* @param string The alt text for the icon image
	* @param boolean True if required to check that a standard list item is checked
	*/
	function custom( $task='', $icon='', $iconOver='', $alt='', $listSelect=true ) {
		$icon 	= ( $iconOver ? $iconOver : $icon );
		$image 	= mosAdminMenus::ImageCheckAdmin( $icon, '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		
		if ($listSelect) {
			$href = "javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para $alt');}else{submitbutton('$task')}";
		} else {
			$href = "javascript:submitbutton('$task')";
		}
		
		if ($icon && $iconOver) {
			?>
			<li>
				<a class="toolbar" href="<?php echo $href;?>">
					<?php echo $image; ?>
					<br /><?php echo $alt; ?></a>
			</li>
			<?php
		} else {
			?>
			<li>
				<a class="toolbar" href="<?php echo $href;?>">
					<br /><?php echo $alt; ?></a>
			</li>
			<?php
		}
	}

	/**
	* Writes a custom option and task button for the button bar.
	* Extended version of custom() calling hideMainMenu() before submitbutton().
	* @param string The task to perform (picked up by the switch($task) blocks
	* @param string The image to display
	* @param string The image to display when moused over
	* @param string The alt text for the icon image
	* @param boolean True if required to check that a standard list item is checked
	*/
	function customX( $task='', $icon='', $iconOver='', $alt='', $listSelect=true ) {
		$icon 	= ( $iconOver ? $iconOver : $icon );
		$image 	= mosAdminMenus::ImageCheckAdmin( $icon, '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		
		if ($listSelect) {
			$href = "javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para $alt');}else{hideMainMenu();submitbutton('$task')}";
		} else {
			$href = "javascript:hideMainMenu();submitbutton('$task')";
		}
		
		if ($icon && $iconOver) {
			?>
			<li>
				<a class="toolbar" href="<?php echo $href;?>">
					<?php echo $image; ?>
					<br /><?php echo $alt; ?></a>
			</li>
			<?php
		} else {
			?>
			<li>
				<a class="toolbar" href="<?php echo $href;?>">
					<br /><?php echo $alt; ?></a>
			</li>
			<?php
		}
	}

	/**
	* Writes the common 'new' icon for the button bar
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function addNew( $task='new', $alt='Novo' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-novo.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:submitbutton('<?php echo $task;?>');">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes the common 'new' icon for the button bar.
	* Extended version of addNew() calling hideMainMenu() before submitbutton().
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function addNewX( $task='new', $alt='Novo' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-novo.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:hideMainMenu();submitbutton('<?php echo $task;?>');">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'publish' button
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function publish( $task='publish', $alt='Publicar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-publicado.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:submitbutton('<?php echo $task;?>');">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'publish' button for a list of records
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function publishList( $task='publish', $alt='Publicar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-publicado.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
	 	<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para publicar'); } else {submitbutton('<?php echo $task;?>', '');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
	 	<?php
	}

	/**
	* Writes a common 'default' button for a record
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function makeDefault( $task='default', $alt='Padrão' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-publicado.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para definir como padrão'); } else {submitbutton('<?php echo $task;?>', '');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'assign' button for a record
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function assign( $task='assign', $alt='Atribuir' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-publicado.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para atribuir'); } else {submitbutton('<?php echo $task;?>', '');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'unpublish' button
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function unpublish( $task='unpublish', $alt='Despublicar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-despublicado.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:submitbutton('<?php echo $task;?>');">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'unpublish' button for a list of records
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function unpublishList( $task='unpublish', $alt='Despublicar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-despublicado.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para despublicar'); } else {submitbutton('<?php echo $task;?>', '');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'archive' button for a list of records
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function archiveList( $task='archive', $alt='Arquivar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'archive_f2.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para arquivar'); } else {submitbutton('<?php echo $task;?>', '');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes an unarchive button for a list of records
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function unarchiveList( $task='unarchive', $alt='Desarquivar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'unarchive_f2.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para desarquivar'); } else {submitbutton('<?php echo $task;?>', '');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'edit' button for a list of records
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function editList( $task='edit', $alt='Editar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-editar.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para editar'); } else {submitbutton('<?php echo $task;?>', '');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'edit' button for a list of records.
	* Extended version of editList() calling hideMainMenu() before submitbutton().
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function editListX( $task='edit', $alt='Editar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-editar.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para editar'); } else {hideMainMenu();submitbutton('<?php echo $task;?>', '');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'edit' button for a template html
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function editHtml( $task='edit_source', $alt='Editar&nbsp;HTML' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'html_f2.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para editar'); } else {submitbutton('<?php echo $task;?>', '');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'edit' button for a template html.
	* Extended version of editHtml() calling hideMainMenu() before submitbutton().
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function editHtmlX( $task='edit_source', $alt='Editar&nbsp;HTML' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'html_f2.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um artigo da lista para editar'); } else {hideMainMenu();submitbutton('<?php echo $task;?>', '');}"">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'edit' button for a template css
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function editCss( $task='edit_css', $alt='Editar&nbsp;CSS' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'css_f2.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para editar'); } else {submitbutton('<?php echo $task;?>', '');}"">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'edit' button for a template css.
	* Extended version of editCss() calling hideMainMenu() before submitbutton().
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function editCssX( $task='edit_css', $alt='Editar&nbsp;CSS' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'css_f2.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para editar'); } else {hideMainMenu();submitbutton('<?php echo $task;?>', '');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'delete' button for a list of records
	* @param string  Postscript for the 'are you sure' message
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function deleteList( $msg='', $task='remove', $alt='Deletar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-excluir.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para deletar'); } else if (confirm('Você tem certeza que deseja deletar o item selecionado? <?php echo $msg;?>')){ submitbutton('<?php echo $task;?>');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a common 'delete' button for a list of records.
	* Extended version of deleteList() calling hideMainMenu() before submitbutton().
	* @param string  Postscript for the 'are you sure' message
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function deleteListX( $msg='', $task='remove', $alt='Lixeira' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-excluir.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para deletar'); } else if (confirm('Você tem certeza que deseja deletar o item selecionado? <?php echo $msg;?>')){ hideMainMenu();submitbutton('<?php echo $task;?>');}">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Escreva um botão de lixo que moverá artigos para Administrador de Lixo
	*/
	function trash( $task='remove', $alt='Lixeira', $check=true ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-excluir.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		
		if ( $check ) {
			$js = "javascript:if (document.adminForm.boxchecked.value == 0){ alert('Por favor, selecione um item da lista para enviar a lixeira'); } else { submitbutton('$task');}";
		} else {
			$js = "javascript:submitbutton('$task');";
		}
		
		?>
		 <li>
			<a class="toolbar" href="<?php echo $js; ?>">
				<?php echo $image2; ?>
				<br /><?php echo $alt; ?></a>
		</li>
		<?php
	}

	/**
	* Writes a preview button for a given option (opens a popup window)
	* @param string The name of the popup file (excluding the file extension)
	*/
	function preview( $popup='', $updateEditors=false ) {
		global $database;
		$image2 = mosAdminMenus::ImageCheckAdmin( 'preview_f2.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, 'Visualizar', 'visualizar', 1, 'middle', 'Pré-visualizar' );

		$sql = "SELECT template"
		. "\n FROM #__templates_menu"
		. "\n WHERE client_id = 0"
		. "\n AND menuid = 0";
		$database->setQuery( $sql );
		$cur_template = $database->loadResult();	
		?>
		<li>
			<script language="javascript" type="text/javascript">
			<!--
			function popup() {
				<?php
				if ($updateEditors) {
					getEditorContents( 'editor1', 'introtext' );
					getEditorContents( 'editor2', 'fulltext' );
				}
				?>
				window.open('popups/<?php echo $popup;?>.php?t=<?php echo $cur_template; ?>', 'win1', 'status=no,toolbar=no,scrollbars=yes,titlebar=no,menubar=no,resizable=yes,width=640,height=480,directories=no,location=no');
			}
			//-->
			</script>
		 	<a class="toolbar" href="#" onclick="popup();">
				<?php echo $image2; ?>
				<br />Visualizar</a>
		</li>
		<?php
	}

	/**
	* Writes a preview button for a given option (opens a popup window)
	* @param string The name of the popup file (excluding the file extension for an xml file)
	* @param boolean Use the help file in the component directory
	*/
	function help( $ref, $com=false ) {
		global $mosConfig_live_site;
		$image2 	= mosAdminMenus::ImageCheckAdmin( 'help_f2.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, 'Ajuda', 'help', 1, 'middle', 'Ajuda' );
		$helpUrl 	= mosGetParam( $GLOBALS, 'mosConfig_helpurl', '' );
		
		if ( $helpUrl == 'http://help.mamboserver.com' ) {
			$helpUrl = 'http://help.joomla.org';
		}
				
		if ($com) {
	   // help file for 3PD Components
			$url = $mosConfig_live_site . '/'.NAME_ADMIN.'/components/' . $GLOBALS['option'] . '/help/';
			if (!eregi( '\.html$', $ref ) && !eregi( '\.xml$', $ref )) {
				$ref = $ref . '.html';
			}
			$url .= $ref;
		} else if ( $helpUrl ) {
	   // Online help site as defined in GC
			$ref .= $GLOBALS['_VERSION']->getHelpVersion();
			$url = $helpUrl . '/index2.php?option=com_content&amp;task=findkey&amp;pop=1&amp;keyref=' . urlencode( $ref );
		} else {
	   // Included html help files
			$url = $mosConfig_live_site . '/help/';
			if (!eregi( '\.html$', $ref ) && !eregi( '\.xml$', $ref )) {
				$ref = $ref . '.html';
			}			
			$url .= $ref;
		}
		?>
		<li>
			<a class="toolbar" href="#" onclick="window.open('<?php echo $url;?>', 'mambo_help_win', 'status=no,toolbar=no,scrollbars=yes,titlebar=no,menubar=no,resizable=yes,width=640,height=480,directories=no,location=no');">
				<?php echo $image2; ?>
				<br />Ajuda</a>
		</li>
		<?php
	}

	/**
	* Writes a save button for a given option
	* Apply operation leads to a save action only (does not leave edit mode)
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function apply( $task='apply', $alt='Aplicar' ) {
		$image 	= mosAdminMenus::ImageCheckAdmin( 'apply.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task );
		$image2 = mosAdminMenus::ImageCheckAdmin( 'apply_f2.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:submitbutton('<?php echo $task;?>');">
				<?php echo $image2; ?>
				<br /><?php echo $alt;?></a>
		</li>
		<?php
	}

	/**
	* Writes a save button for a given option
	* Save operation leads to a save and then close action
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function save( $task='save', $alt='Salvar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-salvar.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:submitbutton('<?php echo $task;?>');">
				<?php echo $image2; ?>
				<br /><?php echo $alt;?></a>
		</li>
		<?php
	}

	/**
	* Writes a save button for a given option (NOTE this is being deprecated)
	*/
	function savenew() {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-salvar.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, 'save', 'save', 1 );
		?>
		<li>
			<a class="toolbar" href="javascript:submitbutton('savenew');">
				<?php echo $image2; ?>
				<br />Salvar</a>
		</li>
		<?php
	}

	/**
	* Writes a save button for a given option (NOTE this is being deprecated)
	*/
	function saveedit() {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-salvar.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, 'save', 'save', 1 );
		?>
		<li>
			<a class="toolbar" href="javascript:submitbutton('saveedit');">
				<?php echo $image2; ?>
				<br />Salvar</a>
		</li>
		<?php
	}

	/**
	* Writes a cancel button and invokes a cancel operation (eg a checkin)
	* @param string An override for the task
	* @param string An override for the alt text
	*/
	function cancel( $task='cancel', $alt='Cancelar' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-cancelar.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, $alt, $task, 1, 'middle', $alt );
		?>
		<li>
			<a class="toolbar" href="javascript:submitbutton('<?php echo $task;?>');">
				<?php echo $image2; ?>
				<br /><?php echo $alt;?></a>
		</li>
		<?php
	}

	/**
	* Writes a cancel button that will go back to the previous page without doing
	* any other operation
	*/
	function back( $alt='Voltar', $href='' ) {
		$image2 = mosAdminMenus::ImageCheckAdmin( 'bt-voltar.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, 'back', 'cancel', 1, 'middle', $alt );
		if ( $href ) {
			$link = $href;
		} else {
			$link = 'javascript:window.history.back();';
		}
		?>
		<li>
			<a class="toolbar" href="<?php echo $link; ?>">
				<?php echo $image2; ?>
				<br /><?php echo $alt;?></a>
		</li>
		<?php
	}

	/**
	* Write a divider between menu buttons
	*/
	function divider() {
		$image = mosAdminMenus::ImageCheckAdmin( 'menu_divider.png', '/'.NAME_ADMIN.'/images/' );
		?>
		<li>
			<?php echo $image; ?>
		</li>
		<?php
	}

	/**
	* Writes a media_manager button
	* @param string The sub-drectory to upload the media to
	*/
	function media_manager( $directory='', $alt='Enviar' ) {
		global $database, $mainframe;
		
		$cur_template = $mainframe->getTemplate();
		
		$image2 = mosAdminMenus::ImageCheckAdmin( 'upload_f2.png', '/'.NAME_ADMIN.'/images/', NULL, NULL, 'Enviar Imagem', 'uploadPic', 1 );
		?>
		<li>
			<a class="toolbar" href="#" onclick="popupWindow('popups/uploadimage.php?directory=<?php echo $directory; ?>&amp;t=<?php echo $cur_template; ?>','win1',250,100,'no');">
				<?php echo $image2; ?>
				<br /><?php echo $alt;?></a>
		</li>
		<?php
	}

	/**
	* Writes a spacer cell
	* @param string The width for the cell
	*/
	function spacer( $width='' ) {
	}

	/**
	* Writes the end of the menu bar table
	*/
	function endTable() {
		?>
		</ul>
		<?php
	}
}
?>