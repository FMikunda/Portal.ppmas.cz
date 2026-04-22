<?php
session_start();
include ("config.php");

include ($config["rootPath"]."func/func_shared.php");
include ($config["basePath"]."func/func_helpdesk.php");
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

    case "helpdesk_ticket":
        
        $filename   = GenerateAttachmentID("helpdesk_ticket_attachment");
        $path       = $config["attPath"]."/";
        $file       = move_uploaded_file($_FILES["file"]["tmp_name"],$path."".$filename);

        if ($file){
            $sqlData = Array(
                Array("i","ticket_id",        $id),
                Array("s","file",             $filename), 
                Array("s","source",           "M"), //Manual upload
                Array("s","displayName",      $_FILES["file"]["name"]),
                Array("s","contentType",      $_FILES["file"]["type"])
            );
            $response = SQL_Insert("helpdesk_ticket_attachment",$sqlData); 
            If ($response->error == ""){
                HelpdeskAddTicketNote($id,"Příloha přidána :". $_FILES["file"]["name"],9);
                HelpdeskUpateLastUpdate($id);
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