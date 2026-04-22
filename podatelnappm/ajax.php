<?php
session_start();
include ("config.php");
include ($podatelnaPPM["basePath"]."func/func.php");
include ($podatelnaPPM["basePath"]."func/func_podatelnappm.php");
include ($podatelnaPPM["rootPath"]."func/mysql_connect.php");
include ($podatelnaPPM["rootPath"]."func/mysql.php");
include ($podatelnaPPM["rootPath"]."func/func_shared.php");
include ($podatelnaPPM["rootPath"]."func/security.php");

If(!securityIsUserLoggedIn()) die();

$out = Array();
$out["data"] = Array();

$action     = @$_GET["action"];
$do         = @$_GET["do"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;

switch ($_GET["action"]){

case "emailProcess":
    require_once("view/emailProcess.php");
break;
case "emailPreview":
    require_once("view/emailPreview.php");
break;
case "attPreview":
    require_once("view/attachmentPreview.php");
break;
case "uploadAttachment":
    require_once("forms/uploadAttachment.php");
break;
case "invoice_documents":
    $attachments    = PodatelnaPPMGetInvoiceAttachments($id);
    $remove = @$_GET["remove"]==1 ? 1: 0;
    require_once("view/partial/invoice_documents.php");
break;
case "invoice_extract_header":
    $invoice_id = $_GET["invoice_id"];
    $mode = $_GET["mode"];
    $invoice     = PodatelnaPPMGetInvoiceBasicById($_GET["invoice_id"]);
    $attachment = PodatelnaPPMGetEmailAttachmentByInvoiceId($_GET["invoice_id"]);
    require_once("forms/invoice_extract_header.php");
break;
}

?>