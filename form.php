<?php
session_start();
include ("config.php");

include ($portal["rootPath"]."/func/func.php");
include ($portal["rootPath"]."/func/func_shared.php");
include ($portal["rootPath"]."/func/func_doc.php");
include ($portal["rootPath"]."/func/mysql_connect.php");
include ($portal["rootPath"]."/func/mysql.php");
include ($portal["rootPath"]."/func/security.php");

If(!securityIsUserLoggedIn()) die();

$out = Array();
$out["data"] = Array();

$action     = $_GET["action"];
$do         = @$_GET["do"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;
$attId      = IsSet($_GET["attId"]) ? intval($_GET["attId"]) : 0;
$perpage    = IsSet($_GET["perpage"]) ? intval($_GET["perpage"]) : 0; 
$limit      = IsSet($_GET["limit"]) ? intval($_GET["limit"]) : 0; 
$source     = IsSet($_GET["source"]) ? $_GET["source"] : "";
$type       = IsSet($_GET["type"]) ? $_GET["type"] : "";

$mode       = @$_GET["mode"]=="edit" ? "edit" : "add";

ob_clean();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <?php require_once("header.php"); ?>
    </head>
    <body>
        <div  id="dataToDisplay">


<?php
require_once("header.php"); 

switch ($_GET["action"]){
    case "admin_settings_user":
        require_once("form/admin_settings_user.php");
    break;
    case "admin_subjectcard_data":
        $action_type  = IsSet($_GET["type"]) ? (in_array(@$_GET["type"],array("U","S")) ? $_GET["type"] : false) : false; 
        require_once("form/admin_form_subjectcard_data.php");
    break;
    case "admin_subjectcard_head":
        require_once("form/admin_form_subjectcard_head.php");
    break;
    case "document_add":
        require_once("form/document_add.php");
    break;
    case "report_add":
        require_once("form/report_add.php");
    break;
    case "zapis_add":
        require_once("form/zapis_add.php");
    break;
    case "smlouva_add":
        require_once("form/smlouva_add.php");
    break;
    case "smlouva_edit":
        require_once("form/smlouva_edit.php");
    break;
    case "smlouva_att_add":
        require_once("form/smlouva_att_add.php");
    break;
    case "smlouva_att_edit":
        require_once("form/smlouva_att_edit.php");
    break;
    case "getPrirazenoK":
        require_once("helpdesk/form/getPrirazenoK.php");
    break;

}
?>
</div>