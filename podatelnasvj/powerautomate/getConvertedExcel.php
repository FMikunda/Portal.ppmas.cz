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

$request = PodatelnaSvjGetInvoiceExtractRequestById($data["request_id"]);
$attachment = PodatelnaSvjGetEmailAttachmentById($request["attachmentId"]);

$filename   = GenerateAttachmentID("podatelna_svj_email_attachment");
$file = $attpath."/".$filename;

// Uloz novy dokument
if(file_put_contents($file,base64_decode($data["content"]))){
    // Vlozime novy attachment, nastavime jako prilohu emailu
    $insertData = Array(
        Array("i","emailId",$attachment["emailId"]),
        Array("i","type",20), 
        Array("i","state",20),
        Array("s","file",$filename),
        Array("s","name",$data["name"]),
        Array("s","contentType","application/pdf")

    );
    $result = SQL_Insert("podatelna_svj_email_attachment",$insertData);
    // Odesleme fakturu na vytezeni
    if ($result->error==""){
        $result = PodatelnaSvjCreateExtractRequest($result->insert_id,"parseInvoice"); 
        var_dump($result);
    }else{
        var_dump($result);
    }
    //Ponechame prilohu, nebo oznacime jako ignorovat ?
    $updateData = Array();
    if ($attachment["note"]=="keepAttachment"){
        $updateData = Array(Array("i","type",90),Array("i","state",99));
    }else{
        $updateData = Array(Array("i","type",98),Array("i","state",99));
    }
    
    $updateResult = SQL_Update("podatelna_svj_email_attachment",$request["attachmentId"],$updateData);

}else{
    echo "Error";
}
//var_dump($insertData);
//var_dump($attachment);




?>