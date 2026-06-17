<?php

set_time_limit(0);
ini_set('post_max_size', '100M');
ini_set('upload_max_filesize', '100M');

error_reporting(E_ALL & ~E_NOTICE);

define("NAME_SYSTEM", "sistemas");
define("NAME_ADMIN" , "admin");
define("NAME_SHARED", "shared");
define("NAME_API"   , "api");
define("NAME_SITE"  , "protocolo");

define("LIVE", "http://" . $_SERVER["HTTP_HOST"] . "/" . (NAME_SYSTEM?NAME_SYSTEM.'/':'') . NAME_SITE);
define("ROOT", $_SERVER["DOCUMENT_ROOT"] . "/" . (NAME_SYSTEM?NAME_SYSTEM.'/':'') . NAME_SITE);
define("LIVE_SHARED", "http://" . $_SERVER["HTTP_HOST"] . "/" . (NAME_SYSTEM?NAME_SYSTEM.'/':'') . NAME_SHARED);
define("ROOT_SHARED", $_SERVER["DOCUMENT_ROOT"] . "/" . (NAME_SYSTEM?NAME_SYSTEM.'/':'') . NAME_SHARED);
define("LIVE_ADMIN", LIVE_SHARED);
define("ROOT_ADMIN", ROOT_ADMIN);

define("EAPI_LIVE", "http://" . $_SERVER["HTTP_HOST"] . "/" . (NAME_SYSTEM?NAME_SYSTEM.'/':'') . (NAME_SHARED?NAME_SHARED.'/':'') . NAME_API);
define("EAPI_PATH", $_SERVER["DOCUMENT_ROOT"] . "/" . (NAME_SYSTEM?NAME_SYSTEM.'/':'') . (NAME_SHARED?NAME_SHARED.'/':'') . NAME_API);
define("EAPI", EAPI_PATH . "/elefanti.php");

class EConfig {

    // ===========================================================
    // Database Configs
    // ===========================================================

    public static $dbDriver = "postgres";
    public static $dbHost = "192.168.0.115";
    public static $dbUser = "postgres";
    public static $dbPassword = "684pg0942";
    public static $dbDatabase = "pmrg_novo";
    public static $dbPrefix = array('#__' => 'frameworkpadrao_sistema.',
                                    '#s_' => 'frameworkpadrao.',
                                    '#c_' => 'crachas.',
                                    '#p_' => 'public.',
                                    '#a_' => 'protocolo.');
    

    // ===========================================================
    // LDAP Configs
    // ===========================================================
    
    public static $ldapHost = "ldap://192.168.0.18";
    public static $ldapPort = 389;
    function ldapLoginString($login) {
        return "uid=".$login.",ou=usuarios,dc=riogrande,dc=local";
    }
    

    // ===========================================================
    // Client Configs
    // ===========================================================

    public static $siteName = "Protocolo Digital";
    public static $sitePrefix = "";
    public static $clientName = 'Prefeitura do Rio Grande';
    public static $siteKeywords = array('prefeitura','rio grande','pmrg','protocolo');
    public static $mailFrom = "atendimento@riogrande.rs.gov.br";
    public static $mailFrom2 = "informatica@riogrande.rs.gov.br";
    public static $mailName = "PMRG";
    public static $notificacaoPedidos = 0;
    public static $tamanhoCodigos = 4;
    public static $tamanhoCodigos2 = 2;    

    // ===========================================================
    // Path Configs
    // ===========================================================
    
    public static $live = LIVE;
    public static $root = ROOT;
    public static $liveAdmin = LIVE_ADMIN;
    public static $rootAdmin = ROOT_ADMIN;
    public static $liveShared = LIVE_SHARED;
    public static $rootShared = ROOT_SHARED;
    public static $liveApi = EAPI_LIVE;
    public static $rootApi = EAPI_PATH;
    public static $sessionLifeAdmin = 9600;
    public static $sessionLifeSite = 2400;
    

    // ===========================================================
    // Default Template Marks
    // ===========================================================
    
    function tplMarks() {
        return array('live_site'     => LIVE . '/',
                     'dir_img'       => LIVE . '/images/',
                     'dir_img_admin' => LIVE . '/admin/images/',
                     'dir_flash'     => LIVE . '/images/media/',
                     'dir_css'       => LIVE . '/templates/css/',
                     'dir_js'        => LIVE . '/templates/js/',
                     'dir_arquivos'  => LIVE . '/arquivos/',
                     'dir_banner'    => LIVE . '/arquivos/banner/',
                     'link_voltar'   => 'javascript:history.go(-1);');
    }
    

    // ===========================================================
    // Variáveis padrões de SEF
    // ===========================================================
    
    function estruturaSef() {
        return array('option', 'task', 'id_menu', 'Itemid', 'tipo', 'id_categoria');
    }
}

setlocale(LC_TIME, 'pt_BR');
?>