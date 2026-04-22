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
    Array("i","request_id",$data["email_id"]),
    Array("s","content",$data["content"])
    
);
$request = PodatelnaSvjGetInvoiceExtractRequestById($data["request_id"]);
$email = PodatelnaSvjGetEmail($request["email_id"]);

// Prilohu se nepovedlo zpracovat
    if (array_key_exists("error",$data)){
        $updateData = Array(Array("i","state",34));
        $updateResult = SQL_Update("podatelna_svj_email_inbox",$request["email_id"],$updateData);
    }else{

        $filename   = GenerateAttachmentID("podatelna_svj_email_attachment");
        $file = $attpath."/".$filename;
        
        // Uloz novy dokument
        if(file_put_contents($file,base64_decode($data["content"]))){
            // Vlozime novy attachment, nastavime jako prilohu emailu
            $insertData = Array(
                Array("i","emailId",$request["email_id"]),
                Array("i","type",90), 
                Array("i","state",98),
                Array("s","file",$filename),
                Array("s","name","Potvrzení faktury.pdf"),
                Array("s","contentType","application/pdf")
        
            );
            $result = SQL_Insert("podatelna_svj_email_attachment",$insertData); //ignore duplicities
        }else{
            echo "Error";
        }
        $updateData = Array(Array("i","state",33));
        $updateResult = SQL_Update("podatelna_svj_email_inbox",$request["email_id"],$updateData);
    }

    


var_dump($insertData);
var_dump($result);




?>