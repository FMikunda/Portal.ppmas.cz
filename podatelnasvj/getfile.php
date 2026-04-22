<?php
session_start();
include ("config.php");

include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/security.php");

If(!securityIsUserLoggedIn()) die();

$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;

switch($_GET["action"]){

  // Ziskej prilohu podle InvoiceAttachmentId
  case "podatelnasvj_getInvoiceAttachment":
      $data = PodatelnaSvjGetInvoiceAttachmentById($id);
      $path = $podatelnaSvj["attPath"] ."/".$data["file"];
      if ($data["contentType"]=="application/pdf" || $data["contentType"]=="application/octet-stream"){
        DownloadPDF($data["name"],$path);
      }else {
        DownloadFile($data["contentType"], $data["name"],$path);
      }
  break;

    // Ziskej prilohu podle EmailAttachmentId
    case "podatelnasvj_getEmailAttachment":
        
        $data = PodatelnaSvjGetEmailAttachmentById($id);
        
        $path = $podatelnaSvj["attPath"] ."/".$data["file"];
        if ($data["contentType"]=="application/pdf" || $data["contentType"]=="application/octet-stream"){
          DownloadPDF($data["name"],$path);
        }else {
          DownloadFile($data["contentType"], $data["name"],$path);
        }
    break;

    case "podatelnasvj_getEmailPlain":
      $email = PodatelnaSvjGetEmail($id);
      $text = file_get_contents($podatelnaSvj["emlPath"]."/".$email["emailHash"]."plain");
      $text = str_replace("<pre>","<pre style=\"white-space:pre-wrap\">",$text);
      echo $text;
    break;

    case "podatelnasvj_getZipArchive":
      $request = PodatelnaSvjGetInvoiceExtractRequestById($id);

      $email = PodatelnaSvjGetEmail($request["email_id"]);
      $zip = new ZipArchive();
      $zipfilename = Date("U").".zip";
      $zipfile =  $podatelnaSvj["tmpPath"]."/".$zipfilename;
      $res = $zip->open($zipfile,ZipArchive::CREATE);
      $filePath = $podatelnaSvj["emlPath"]."/".$email["emailHash"]."plain";
      if($res){
          $zip->addFile($filePath,"index.html");
      }else{
          echo "Unable to create: ".$res;
      }
      $zip->close();
      header("Content-type: x-zip-compressed");
      header ( 'Content-Disposition: attachment; filename="' . rawurlencode ( $zipfilename ) . '"' );
      ob_clean();
      readfile($zipfile);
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