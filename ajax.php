<?php
session_start();
include ("config.php");


include ($portal["rootPath"]."/func/func.php");
include ($portal["rootPath"]."/func/func_shared.php");
include ($portal["rootPath"]."/func/mysql_connect.php");
include ($portal["rootPath"]."/func/mysql.php");
include ($portal["rootPath"]."/func/security.php");
$out = Array();
$out["data"] = Array();

$action     = @$_GET["action"];
$do         = @$_GET["do"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;
$reload     = IsSet($_GET["reload"]) ? 1: 0;
$attId      = IsSet($_GET["attId"]) ? intval($_GET["attId"]) : 0;
$perpage    = IsSet($_GET["perpage"]) ? intval($_GET["perpage"]) : 0; 
$limit      = IsSet($_GET["limit"]) ? intval($_GET["limit"]) : 0; 
$mode       = @$_GET["mode"]=="edit" ? "edit" : "add";
$type       = IsSet($_GET["type"]) ? $_GET["type"] : "";
$source     = IsSet($_GET["source"]) ? $_GET["source"] : "";
$width     = IsSet($_GET["width"]) ? $_GET["width"] : "";

ob_clean();
$container = $width=="full" ? "container-fluid" : "";
echo $reload ==0 ? "<div id='fancyformid'  class='".$container." p-5'>" : "";
switch ($_GET["action"]){
    case "settings_subject":
        require_once("form/admin_settings_subject.php");
    break;
    case "settings_user":
        require_once("form/admin_settings_user.php");
    break;
    case "admin_permissions_overview":
        require_once("view/admin_permissions_overview.php");
    break;
    case "user_settings":
        require_once("view/user_settings.php");
    break;
    case "admin_subjectcard_data":
        $subject_id = $id;
        $mode = "edit";
        $action_type  = IsSet($_GET["type"]) ? (in_array(@$_GET["type"],array("U","S")) ? $_GET["type"] : false) : false; 
        if ($action_type){
            require_once("view/partial/admin_subjectcard_data.php");
        }
    break;
    case "admin_subjectcard_service":
        require_once("view/admin_subjectcard_service.php");
    break;
    case "admin_subjectcard_detail":
        $mode = "edit";
        require_once("view/admin_subjectcard_detail.php");
    break;
    case "person_detail":
        require_once("view/person_detail.php");
    break;
    case "reload_admin_settings_user":
        require_once("form/admin_settings_user.php");
    break;
    case "reload_revize_detail_supplier":
        ob_clean();
        $revize    = RevizeGetRecord($id);
        if($revize){
            require_once("view/partial/revize_detail_supplier.php");
            die();
        }else{
            die();
        }
    break;
    case "smlouva_doc":
        include ($portal["rootPath"]."/func/func_doc.php");
        require_once("view/smlouva_document_list_header.php");
    break;
    case "document_preview":
        include ($portal["rootPath"]."/func/func_doc.php");
        require_once("view/document_preview.php");
    break;
}
echo $reload == 0 ? "</div>" : "";
?>