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
$subject_id     = IsSet($_GET["subject_id"]) ? intval($_GET["subject_id"]) : 0;
$category_id    = IsSet($_GET["category_id"]) ? intval($_GET["category_id"]) : 0;
$mode           = @$_GET["mode"]=="edit" ? "edit" : "";

ob_clean();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <?php require_once("header.php"); ?>
    </head>
    <body>
        <div class="container-flex ml-5" id="dataToDisplay">


<?php

    switch ($_GET["action"]){
        case "ticket_state":
            $ticket = HelpdeskGetSimpleTicketById($id);
            if($ticket){
                require_once("form/ticket_state.php");
            }
            die();
        break;
        case "ticket_priority":
            $ticket = HelpdeskGetSimpleTicketById($id);
            if($ticket){
                require_once("form/ticket_priority.php");
            }
            die();
        break;
        case "ticket_close":
            $ticket = HelpdeskGetSimpleTicketById($id);
            if($ticket){
                require_once("form/ticket_close.php");
            }
            die();
        break;
        case "ticket_category":
            $ticket = HelpdeskGetSimpleTicketById($id);
            if($ticket){
                require_once("form/ticket_category.php");
            }
            die();
        break;
        case "upload_attachment":
            $ticket = HelpdeskGetSimpleTicketById($id);
            if($ticket){
                require_once("form/uploadAttachment.php");
            }
            die();
        break;  
        case "ticket_emailresponse":
            $ticket      = HelpdeskGetSimpleTicketById($id);
            if($ticket){
                require_once("form/partial/ticket_emailresponse.php");
            }
            die();
        break;
        case "admin_edit_category":
            $category = HelpdeskGetCategoryById($id);
            if($category){
                require_once("form/admin_edit_category.php");
            }
            die();
        break;
        case "admin_add_category":
            require_once("form/admin_add_category.php");
            die();
        break;
        case "ticket_new":
            require_once("form/ticket_new.php");
            die();  
        break;
        case "ticket_new_assignedTo":
            require_once("form/ticket_new_assignedTo.php");
            die();
        break;
    }
?>
</div>