<?php
session_start();
include ("config.php");

include ($config["basePath"]."func/func_helpdesk.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."func/security.php");





$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;

switch($_GET["action"]){

  // Ziskej prilohu podle InvoiceAttachmentId
  case "getEmailAttachment":
      $data = HelpdeskGetEmailAttachment($id);
      $path = $config["attPath"] ."/".$data["file"];
      if ($data["contentType"]=="application/pdf" || $data["contentType"]=="application/octet-stream"){
        DownloadPDF($data["name"],$path);
      }else {
        DownloadFile($data["contentType"], $data["name"],$path);
      }
  break;

    // Ziskej prilohu podle EmailAttachmentId
    case "getTicketAttachment":
        
        $data = HelpdeskgetTicketAttachmentById($id);
        
        $path = $config["attPath"] ."/".$data["file"];
        if ($data["contentType"]=="application/pdf" || $data["contentType"]=="application/octet-stream"){
          DownloadPDF($data["name"],$path);
        }else {
          DownloadFile($data["contentType"], $data["name"],$path);
        }
    break;

}


function DownloadPDF($fileName,$fullFilePath){
    ob_clean();
    header('HTTP/1.1 200 OK');
    header("Content-type: application/octet-stream");
    if ( strpos ( $_SERVER [ 'HTTP_USER_AGENT' ], "MSIE" ) > 0 ){
       header ( 'Content-Disposition: attachment; filename="' . rawurlencode ( $fileName ) . '"' );
      }else{
       //portheader( 'Content-Disposition: attachment; filename*=UTF-8\'\'' .  );
       header("Content-type: application/pdf"); header("Content-Disposition: inline; filename=".rawurlencode ( $fileName )."");
      }
    
    readfile($fullFilePath);
  }

function DownloadFile($contentType, $fileName, $fullFilePath){
    header('HTTP/1.1 200 OK');
    if ($contentType){
      header("Content-type: ".$contentType);
    }else{
      header("Content-type: application/octet-stream");
    }
    
    header("Content-Disposition: inline; filename=".rawurlencode ( $fileName )."");
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    ob_clean();
    flush();
    readfile($fullFilePath);
  }

?>