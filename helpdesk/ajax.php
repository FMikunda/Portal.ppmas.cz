<?php
session_start();
include ("config.php");


include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["basePath"]."func/func_helpdesk.php");

If(!securityIsUserLoggedIn()) die();

$out = Array();
$out["data"] = Array();

$action         = IsSet($_GET["action"])    ? intval($_GET["action"]) : "";
$do             = IsSet($_GET["do"])        ? intval($_GET["do"]) : "add";
$id             = IsSet($_GET["id"])        ? intval($_GET["id"]) : 0;
$remove         = IsSet($_GET["remove"])    ? intval($_GET["remove"]) : 0;
$isUrgency      = IsSet($_GET["isUrgency"]) ? intval($_GET["isUrgency"]) : 0;
$source         = IsSet($_GET["source"])    ? $_GET["source"] : "";
$type           = IsSet($_GET["type"])      ? $_GET["type"] : "";
$mode           = @$_GET["mode"]=="edit" ? "edit" : "add";

ob_clean();
echo "<div id='fancyformid' class='container-fluid'>";

switch ($_GET["action"]){


    case "reload_email_process_action":
        ob_clean();
        $email    = HelpdeskGetEmailById($id);
        if($email){
            require_once("view/partial/email_process_start.php");
        }
        die();
    break;
    case "ticket_from_email":
        $unit_id    = IsSet($_GET["unit_id"])    ? intval($_GET["unit_id"]) : "";
        $email      = HelpdeskGetEmailById($id);
        if($email){
            require_once("form/partial/newticket_from_email.php");
        }
        die();
    break;
    case "newticket_quickemail":
        $email      = HelpdeskGetEmailById($id);
        if($email){
            require_once("form/partial/newticket_quickemail.php");
        }
        die();
    break;

    case "email_quickresponse":
         $email      = HelpdeskGetEmailById($id);
        if($email){
            require_once("view/partial/email_quickresponse.php");
        }
        die();
    break;
    case "email_quickforward":
         $email      = HelpdeskGetEmailById($id);
        if($email){
            require_once("view/partial/email_quickforward.php");
        }
        die();
    break;
    case "ticket_detail":
            require_once("view/ticket_detail.php");
        die();
    break;
    case "subjectcard_detail":
        $mode = "view";
        require_once($config["rootPath"]."view/admin_subjectcard_detail.php");
        die();
   break;
case "ownership_person_detail":
    require_once($config["rootPath"]."view/ownership_person_detail.php");
    die();
}
echo "</div>";
?>