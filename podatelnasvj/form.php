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
    case "podatelnasvj_invoiceHeaderEdit":
        require_once("forms/podatelnasvj_invoiceHeaderEdit.php");
    break;
    case "podatelnasvj_invoiceFinanceEdit":
        require_once("forms/podatelnasvj_invoiceFinanceEdit.php");
    break;

}
?>
</div>