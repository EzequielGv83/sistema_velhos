<?php
defined("_VALID_MOS") or die("Restricted access");
if ($path = EPath::adminToolbar()) {
  echo '<ul id="toolbar">';
	require_once $path;
  echo '</ul>';
}
?>