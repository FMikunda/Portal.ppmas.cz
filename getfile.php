<?php
session_start();
include ("config.php");

include ($portal["rootPath"]."/func/mysql_connect.php");
include ($portal["rootPath"]."/func/mysql.php");
include ($portal["rootPath"]."/func/func_shared.php");
include ($portal["rootPath"]."/func/func_doc.php");
include ($portal["rootPath"]."/func/security.php");

if (!securityCheckRoleAccess(Array("spravce","platby","ucetni"))){
    die();
}



$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;

switch($_GET["action"]){

  // Ziskej prilohu podle InvoiceAttachmentId
  case "document":
      $data = docGetAttachment($id);
      $path       = $portal["rootPath"]."/files/dokumenty/".$data["file"];
        DownloadPDF($data["displayName"],$path);
  break;

}


function DownloadPDF($fileName,$fullFilePath){
    ob_clean();
    header('HTTP/1.1 200 OK');
    header("Content-type: application/octet-stream");
    if ( strpos ( $_SERVER [ 'HTTP_USER_AGENT' ], "MSIE" ) > 0 ){
       header ( 'Content-Disposition: attachment; filename="' . rawurlencode ( $fileName ) . '"' );
      }else{
       header("Content-type: application/pdf"); header("Content-Disposition: inline; filename=".rawurlencode ( $fileName )."");
      }
    
    readfile($fullFilePath);
  }

function DownloadFile($contentType, $fileName, $fullFilePath){
    header('HTTP/1.1 200 OK');
    header("Content-type: application/octet-stream");
    header("Content-Disposition: inline; filename=".rawurlencode ( $fileName )."");
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    ob_clean();
    flush();
    readfile($fullFilePath);
  }

?>