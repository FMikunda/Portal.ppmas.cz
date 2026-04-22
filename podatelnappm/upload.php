<?php
session_start();
include ("config.php");

include ($podatelnaPPM["basePath"]."func/func.php");
include ($podatelnaPPM["basePath"]."func/func_podatelnappm.php");
include ($podatelnaPPM["rootPath"]."func/mysql_connect.php");
include ($podatelnaPPM["rootPath"]."func/mysql.php");
include ($podatelnaPPM["rootPath"]."func/email.php");
include ($podatelnaPPM["rootPath"]."func/func_shared.php");
include ($podatelnaPPM["rootPath"]."func/security.php");


If (!IsSet($_SESSION["access_token"])){
  Header("Location: https://intranet.ppmas.cz/oauth.php?error=nosession");
  die();
}

$id = IsSet($_POST["id"]) ? intval($_POST["id"]) : 0;

if (@count($_FILES) != 1){
    $result = Array("result"=>false,"data"=>Array("message"=>"Chybí soubor"));
    echo json_encode($result);
    die();
}

switch (@$_POST["action"]){

    case "podatelna_ppm_attachment":
        $filename   = GenerateAttachmentID("podatelna_ppm_invoice_attachment");
        $path       = $podatelnaPPM["rootPath"]."/files/podatelnappm/att/";
        $file = move_uploaded_file($_FILES["file"]["tmp_name"],$path."".$filename);
        if ($file){
            $sqlData = Array(
                Array("i","invoice_id",         $id),
                Array("s","file",               $filename), 
                Array("s","name",               $_FILES["file"]["name"]),
                Array("s","isConfirmation",     $_POST["confirmation"]),
                Array("s","contentType",        $_FILES["file"]["type"])
            );
            $response = SQL_Insert("podatelna_ppm_invoice_attachment",$sqlData); 
            If ($response->error == ""){
                $result = Array("result"=>true,"data"=>Array("message"=>"Soubor byl nahrán"));
            }else{
                $result = Array("result"=>false,"data"=>Array("message"=>"Soubor se nepodařilo uložit do DB"));
            }
        }else{
            $result = Array("result"=>false,"data"=>Array("message"=>"Upload souboru se nezdařil"));
        }
    break;
};
echo json_encode($result);


?>