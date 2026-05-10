<?php
session_start();
include ("config.php");

include ($config["basePath"]."func/func_revize.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");
include ($config["rootPath"]."func/func_shared.php");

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
        case "revize_form_renew":
            require_once("form/revize_form_renew.php");
        break;
        case "revize_form_supplier":
            require_once("form/revize_form_supplier.php");
        break;
        case "revize_form_order_email":
            require_once("form/revize_form_order_email.php");
        break;
        case "revize_form_email":
            require_once("form/revize_form_email.php");
        break;
        case "revize_form_realize":
            require_once("form/revize_form_realize.php");
        break;
        case "revize_form_zavada_add":
            require_once("form/revize_form_zavada_add.php");
        break;
        case "revize_form_zavada_edit":
            require_once("form/revize_form_zavada_edit.php");
        break;
        case "revize_upload_attachment":
            require_once("form/revize_upload_attachment.php");
        break;
        case "revize_form_note":
            require_once("form/revize_form_note.php");
        break;
        case "revize_new_entry":
            require_once("form/revize_form_newentry.php");
        break;
        case "revize_process_email":
            require_once("form/revize_process_email.php");
        break;

        case "revize_multiple_order":
            require_once("form/revize_multiple_order.php");
        break;

        case "revize_email_single":
            require_once("form/revize_form_email_single.php");
        break;
        case "revize_email_mass":
            switch($type){
                case "O":
                    require_once("form/revize_form_email_mass_order.php");
                break;
                case "U":
                    require_once("form/revize_form_email_mass_orderurgency.php");
                break;
                case "P":
                    require_once("form/revize_form_email_mass_docurgency.php");
                break;
            }
            
        break;

        case "revize_multiple_order_urgency":
            require_once("form/revize_multiple_order_urgency.php");
        break;
    break;

    }
?>
</div>