<?php
session_start();
include ("config.php");


include ($config["rootPath"]."func/func_shared.php");
include ($config["basePath"]."func/func_revize.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");

If(!securityIsUserLoggedIn()) die();

$out = Array();
$out["data"] = Array();

$action     = $_GET["action"];
$do         = @$_GET["do"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;
$attId      = IsSet($_GET["attId"]) ? intval($_GET["attId"]) : 0;
$remove     = IsSet($_GET["remove"]) ? intval($_GET["remove"]) : 0; 
$source     = IsSet($_GET["source"]) ? $_GET["source"] : ""; 
$type     = IsSet($_GET["type"]) ? $_GET["type"] : ""; 

$mode       = @$_GET["mode"]=="edit" ? "edit" : "add";

ob_clean();
echo "<div id='fancyformid'>";

switch ($_GET["action"]){
    case "user_settings":
        require_once($config["rootPath"]."/func/func.php");
        require_once($config["rootPath"]."/view/user_settings.php");
    break;
    case "reload_revize_detail_supplier":
        ob_clean();
        $revize    = RevizeGetRecord($id);
        if($revize){
            require_once("view/partial/revize_detail_supplier.php");
        }
        die();
    break;
    case "reload_revize_detail_order":
        ob_clean();
        $revize    = RevizeGetRecord($id);
        if($revize){
            require_once("view/partial/revize_detail_order.php");
        }
        die();
    break;
    case "reload_revize_detail_realize":
        ob_clean();
        $revize    = RevizeGetRecord($id);
        if($revize){
            require_once("view/partial/revize_detail_realize.php");
        }
        die();
    break;
    case "reload_revize_detail_note":
        $revize         = RevizeGetRecord($id);
        ob_clean();
        if($revize){
            $noteSource = $source;
            require_once("view/partial/revize_detail_note.php");
        }
        die();
    break;
    case "reload_revize_detail_renew":
        $revize         = RevizeGetRecord($id);
        ob_clean();
        if($revize){
            require_once("view/partial/revize_detail_renew.php");
        }
        die();
    break;
    case "reload_revize_detail_renew_state":
        $revize         = RevizeGetRecord($id);
        ob_clean();
        if($revize){
            require_once("view/partial/revize_detail_renew_state.php");
        }
        die();
    break;

    case "reload_revize_zavada_list":
        ob_clean();
        $revize     = RevizeGetRecord($id);
        $failureSource = $source;
        require_once("view/partial/revize_zavada_list.php");
        die();
    break;
    case "revize_history_documents":
        ob_clean();
        $revize      = RevizeGetRecord($id);
        $subject_id = $revize["subject_id"];
        $remove     =  0; 
        $documentSource = "history";
        require_once("view/partial/revize_detail_document.php");
        die();
    break;
    case "reload_revize_document_list":
        ob_clean();
        $data      = RevizeGetRecord($id);
        $subject_id = $data["subject_id"];
        $remove     = IsSet($_GET["remove"]) ? intval($_GET["remove"]) : 0; 
        $documentSource = $source;
        require_once("view/partial/revize_document_list.php");
        die();
    break;
    case "revize_history_list":
        require_once("view/partial/revize_history_list.php");
        die();
    break;
    case "revize_order_email_preview":
        require_once("view/partial/revize_order_email_preview.php");
        die();
    break;
    case "revize_detail_note":
        $revize    = RevizeGetRecord($id);
        $noteSource = @$source;
        require_once("view/partial/revize_detail_note.php");
        die();
    break;
    case "reload_revize_renew":
        $revize    = RevizeGetRecord($id);
        require_once("view/partial/revize_detail_renew.php");
        die();
    break;

    

}
echo "</div>";
?>