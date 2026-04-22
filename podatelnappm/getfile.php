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


$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;

parse_str($_SERVER["QUERY_STRING"], $output);

switch ($_GET["action"]){
    // Ziskej prilohu podle EmailAttachmentId
    case "getEmailAttachment":
      $data = PodatelnaPPMGetEmailAttachmentById($id);
      $path = $podatelnaPPM["attPath"] ."/".$data["file"];
      if ($data["contentType"]=="application/pdf" || $data["contentType"]=="application/octet-stream"){
        DownloadPDF($data["name"],$path);
      }else {
        DownloadFile($data["contentType"], $data["name"],$path);
      }
  break;

  case "getInvoiceAttachment":
    $data = PodatelnaPPMGetInvoiceAttachmentById($id);
    $path = $podatelnaPPM["attPath"] ."/".$data["file"];
    if ($data["contentType"]=="application/pdf" || $data["contentType"]=="application/octet-stream"){
      DownloadPDF($data["name"],$path);
    }else {
      DownloadFile($data["contentType"], $data["name"],$path);
    }
break;
  

}


function DownloadPDF($fileName,$fullFilePath){
    
  header("Content-type: application/octet-stream");
  if ( strpos ( $_SERVER [ 'HTTP_USER_AGENT' ], "MSIE" ) > 0 ){
     header ( 'Content-Disposition: attachment; filename="' . rawurlencode ( $fileName ) . '"' );
    }else{
     //portheader( 'Content-Disposition: attachment; filename*=UTF-8\'\'' .  );
     header("Content-type: application/pdf"); header("Content-Disposition: inline; filename=".rawurlencode ( $fileName )."");
    }
  ob_clean();
  readfile($fullFilePath);
}

function DownloadFile($contentType, $fileName, $fullFilePath){
  header("Content-type: ".$contentType); 
  header("Content-Disposition: inline; filename=".rawurlencode ( $fileName )."");
  ob_clean();
  readfile($fullFilePath);
}
?>