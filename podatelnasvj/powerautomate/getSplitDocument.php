<?php
set_time_limit(1200);
ini_set('max_execution_time',1200); 
ini_set ( "display_errors", 1);
ini_set ( "display_startup_errors", 1);
ini_set ( "html_errors", "1");
error_reporting(1);

// Supposed to run from CLI - fixed paths;

if (IsSet($_SERVER["SERVER_NAME"])){
    require_once ("../config.php");
    $emlpath = $podatelnaSvj["rootPath"]."/files/podatelnasvj/eml";
    $attpath = $podatelnaSvj["rootPath"]."/files/podatelnasvj/att";
}else{
    $_SERVER["DOCUMENT_ROOT"] = "/var/www2/portal";
    require_once ("/var/www2/portal/podatelnasvj/config.php");
    $emlpath = "/var/www2/portal/files/podatelnasvj/eml";
    $attpath = "/var/www2/portal/files/podatelnasvj/att";
}


require_once ($podatelnaSvj["basePath"]."func/func.php");
require_once ($podatelnaSvj["basePath"]."func/func_podatelna.php");
require_once ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
require_once ($podatelnaSvj["rootPath"]."func/mysql.php");
require_once ($podatelnaSvj["rootPath"]."func/email.php");
require_once ($podatelnaSvj["rootPath"]."vendor/autoload.php");

// Retrieve the raw POST data
$jsonData = file_get_contents('php://input');

// Decode the JSON data into a PHP associative array
$data = json_decode($jsonData, true);

$insertData = Array(
    Array("s","name",$data["name"]),
    Array("s","content",$data["content"]),
    Array("i","request_id",$data["request_id"]),
);

$request    = PodatelnaSvjGetInvoiceExtractRequestById($data["request_id"]);
$att        = PodatelnaSvjGetEmailAttachmentById($request["attachmentId"]);

$filename   = GenerateAttachmentID("podatelna_svj_email_attachment");
$file = $attpath."/".$filename;

// Uloz novy dokument
if(file_put_contents($file,base64_decode($data["content"]))){
    // Upravime prilohu - Novy soubor, Typ nastavime na puvodni minus 20 (zpatky na Automaticke / rucne vytezeni) a stav nastavime na

    $updateData = Array(
        Array("s","file",$filename),
        Array("i","type",$att["type"]-20), // 40-20 = Automaticke, 50-20 = Manualni zpracovani
        Array("i","state",$att["type"]-20) // 40-20 = Ceka na odelsani, 50-20 = Ceka na rucni zpracovani
    );
    $result = SQL_Update("podatelna_svj_email_attachment",$att["id"],$updateData); //ignore duplicities
    If ($result){
        PodatelnaSvjCreateExtractRequest($att["id"],"parseInvoice"); 
        // Odstran puvodni prilohu
        $file = $attpath."/".$att["file"];
        unlink($file);
    }
}else{
    echo "Error";
}





?>