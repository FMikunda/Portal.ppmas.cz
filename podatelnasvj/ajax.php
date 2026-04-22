<?php
session_start();
include ("config.php");

include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/security.php");
include ($podatelnaSvj["rootPath"]."func/func_shared.php");

If(!securityIsUserLoggedIn()) die();

$out = Array();
$out["data"] = Array();

$action     = $_GET["action"];
$do         = @$_GET["do"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;
$attId      = IsSet($_GET["attId"]) ? intval($_GET["attId"]) : 0;
$perpage    = IsSet($_GET["perpage"]) ? intval($_GET["perpage"]) : 0; 
$limit      = IsSet($_GET["limit"]) ? intval($_GET["limit"]) : 0; 

$mode       = @$_GET["mode"]=="edit" ? "edit" : "add";

ob_clean();
echo "<div id='fancyformid'>";

switch ($_GET["action"]){
    case "user_settings":
        require_once($podatelnaSvj["rootPath"]."/func/func.php");
        require_once($podatelnaSvj["rootPath"]."/view/user_settings.php");
    break;
    case "podatelnasvj_emailProcess":
        require_once("forms/podatelnasvj_emailProcess.php");
    break;
    case "podatelnasvj_emailPreview":
        require_once("forms/podatelnasvj_emailPreview.php");
    break;
    case "podatelnasvj_attPreview":
        require_once("forms/podatelnasvj_attPreview.php");
    break;
    case "podatelnasvj_matchApproval":
        require_once("forms/podatelnasvj_matchApproval.php");
    break;
    case "podatelnasvj_reportIncorrectInvoice":
        require_once("forms/podatelnasvj_reportIncorrectInvoice.php");
    break;
    case "podatelnasvj_reportMissingConfirmation":
        require_once("forms/podatelnasvj_reportMissingConfirmation.php");
    break;
    case "podatelnasvj_matchIncorrectInvoice":
        require_once("forms/podatelnasvj_matchIncorrectInvoice.php");
    break;
    case "podatelnasvj_uploadAttachment":
        require_once("forms/podatelnasvj_uploadAttachment.php");
    break;
    case "podatelnasvj_forwardEmail":
        require_once("forms/podatelnasvj_forwardEmail.php");
    break;
    case "invoice_documents":
        $attachments    = PodatelnaSvjGetInvoiceAttachments($id);
        $remove = @$_GET["remove"]==1 ? 1: 0;
        require_once("view/partial/invoice_documents.php");
    break;
    case "podatelnasvj_invoice_addNote":
        require_once("forms/podatelnasvj_invoiceAddNote.php");
    break;
    case "podatelnasvj_invoiceHeaderEdit":

        require_once("header.php"); 
        require_once("forms/podatelnasvj_invoiceHeaderEdit.php");
    break;
    case "form_invoice_header":
        $invoice_id = $_GET["invoice_id"];
        $mode = $_GET["mode"];
        $invoice     = PodatelnaSvjGetInvoiceBasicById($_GET["invoice_id"]);
        $attachment = PodatelnaSvjGetEmailAttachmentByInvoiceId($_GET["invoice_id"]);
        require_once("view/form_invoice_header.php");
    break;
    case "form_invoice_finance":
        $invoice_id = $_GET["invoice_id"];
        $mode = $_GET["mode"];
        $invoice     = PodatelnaSvjGetInvoiceBasicById($_GET["invoice_id"]);
        $attachment = PodatelnaSvjGetEmailAttachmentByInvoiceId($_GET["invoice_id"]);
        require_once("view/form_invoice_finance.php");
    break;
    case "invoice_doDecision":
        require_once("forms/podatelnasvj_invoiceDoDecision.php");
    break;

    case "reload_invoice_notes":
        $invoice_id = $_GET["id"];
        $invoice     = PodatelnaSvjGetInvoiceFullById($invoice_id);
        if($invoice){
            require_once("view/partial/invoice_notes.php");
        }else{
            die();
        }
    break;

    case "reload_invoice_head":
        $invoice_id = $_GET["id"];
        $invoice     = PodatelnaSvjGetInvoiceFullById($invoice_id);
        if($invoice){
            require_once("view/partial/invoice_head.php");
        }else{
            die();
        }
    break;

    case "reload_invoice_finance":
        $invoice_id = $_GET["id"];
        $invoice     = PodatelnaSvjGetInvoiceFullById($invoice_id);
        $polozky        = PodatelnaSvjGetInvoiceRozpocet($invoice);
        if($invoice){
            require_once("view/partial/invoice_finance.php");
        }else{
            die();
        }
    break;

}
echo "</div>";
?>