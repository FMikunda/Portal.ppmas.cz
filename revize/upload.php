<?php
session_start();
include ("config.php");

include ($config["rootPath"]."func/func_shared.php");
include ($config["basePath"]."func/func_revize.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/email.php");
include ($config["rootPath"]."func/security.php");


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

    case "revize_upload_document":
        
        $filename   = GenerateAttachmentID("revize_document");
        $path       = $config["docPath"]."/";
        $file       = move_uploaded_file($_FILES["file"]["tmp_name"],$path."".$filename);

        if ($file){
            $sqlData = Array(
                Array("i","revize_id",        $id),
                Array("s","file",             $filename), 
                Array("s","document_type",    $_POST["doctype"]),
                Array("s","displayName",      $_FILES["file"]["name"]),
                Array("s","contentType",      $_FILES["file"]["type"])
            );
            $response = SQL_Insert("revize_document",$sqlData); 
            If ($response->error == ""){
                revizeAddNote($id,"Nová Příloha: ".$_FILES["file"]["name"], "dark");
                RevizeUpdateLastUpdate($id);
                $result = Array("result"=>true,"data"=>Array("message"=>"Soubor byl nahrán"));
            }else{
                $result = Array("result"=>false,"data"=>Array("message"=>"Soubor se nepodařilo uložit do DB"));
            }
        }else{
            $result = Array("result"=>false,"data"=>Array("message"=>"Upload souboru se nezdařil"));
        }
    break;
};
ob_clean();
echo json_encode($result);


?>