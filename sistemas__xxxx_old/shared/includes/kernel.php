<?php

// no direct access
defined('_VALID_MOS') or die('Restricted access');

@set_magic_quotes_runtime(0);

require_once EPath::inc("phpInputFilter/class.inputfilter.php");
$database = $db = new EDatabase();

if ($database->getErrorNum()) {
    /* 	$mosSystemError = $database->getErrorNum();
      $basePath = dirname( __FILE__ );
      require $basePath . '/../offline.php'; */
    exit();
}

// platform neurtral url handling 
if (isset($_SERVER['REQUEST_URI'])) {
    $request_uri = $_SERVER['REQUEST_URI'];
} else {
    $request_uri = $_SERVER['SCRIPT_NAME'];
    // Append the query string if it exists and isn't null
    if (isset($_SERVER['QUERY_STRING']) && !empty($_SERVER['QUERY_STRING'])) {
        $request_uri .= '?' . $_SERVER['QUERY_STRING'];
    }
}
$_SERVER['REQUEST_URI'] = $request_uri;

// current server time
@$now = date('Y-m-d H:i', time());
DEFINE('_CURRENT_SERVER_TIME', $now);
DEFINE('_CURRENT_SERVER_TIME_FORMAT', '%Y-%m-%d %H:%M:%S');

require_once EPath::inc("kernel.functions.php");
?>
