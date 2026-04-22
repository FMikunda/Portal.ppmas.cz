<?php
session_start();
include ("config.php");

include ($portal["rootPath"]."/func/func_shared.php");
include ($portal["rootPath"]."/func/mysql_connect.php");
include ($portal["rootPath"]."/func/mysql.php");
include ($portal["rootPath"]."/func/email.php");
include ($portal["rootPath"]."/func/security.php");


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

function docSaveAttachment($item_id,$type,$filename,$newfilepath,$category=""){
    $sqlData = Array(
        Array("i","item_id",        $item_id),
        Array("s","document_type",  $type),
        Array("s","file",           $filename), 
        Array("s","document_category",$category),
        Array("s","displayName",    $_FILES["file"]["name"]),
        Array("s","contentType",    $_FILES["file"]["type"]),
        Array("s","filesize",       filesize($newfilepath))
    );
    return SQL_Insert("doc_attachment",$sqlData); 
}

function docSaveUploadedFile(){
    global $portal;
    $filename   = GenerateAttachmentID("doc_attachment");
    $path       = $portal["rootPath"]."/files/dokumenty/";
    $newfilepath= $path."".$filename;
    $file       = move_uploaded_file($_FILES["file"]["tmp_name"],$newfilepath);
    return Array("result"=>$file, "filename"=>$filename,"newfilepath"=>$newfilepath);
}

switch (@$_POST["action"]){

    case "document_add":
        $document_name      = (string)@$_POST["document_name"];
        $subject_id         = (int)@$_POST["subject_id"];

        if (!$subject_id){
            die(json_encode(Array("result"=>false,"message"=>"Zvolte objekt"))); 
        }
        if (strlen($document_name)<5){
            die(json_encode(Array("result"=>false,"message"=>"Zadejte název dokumentu"))); 
        }
       $file = docSaveUploadedFile();

        if ($file["result"]){
            $sqlData = Array(
                Array("i","subject_id",        $subject_id),
                Array("s","document_name",     $document_name)
            );
            $response = SQL_Insert("doc_dokument",$sqlData); 
            If ($response->error == ""){
                $response = docSaveAttachment($response->insert_id,"D",$file["filename"],$file["newfilepath"]);
                If ($response->error == ""){
                    $result = Array("result"=>true,"data"=>Array("message"=>"Soubor byl nahrán"));
                }else{
                    $result = Array("result"=>false,"data"=>Array("message"=>"Chyba DB - Příloha"));
                }
            }else{
                $result = Array("result"=>false,"data"=>Array("message"=>"Chyba DB - hlavní záznam"));
            }
        }else{
            $result = Array("result"=>false,"data"=>Array("message"=>"Upload souboru se nezdařil"));
        }
    break;

    case "report_add":
        $report_type    = (string)@$_POST["report_type"];
        $report_date    = (string)@$_POST["report_date"];
        $subject_id     = (int)@$_POST["subject_id"];
        $report_y       = (int)@$_POST["report_kvartal_y"];
        $report_q       = (int)@$_POST["report_kvartal_q"];

        if (!$subject_id)           {    die(json_encode(Array("result"=>false,"message"=>"Zvolte objekt"))); }
        if (strlen($report_type)<2) {    die(json_encode(Array("result"=>false,"message"=>"Zvolte typ reportu"))); }
        if (strlen($report_date)<2) {    die(json_encode(Array("result"=>false,"message"=>"Zadejte datum reportu"))); }

        
       $file = docSaveUploadedFile();

        if ($file["result"]){
            $sqlData = Array(
                Array("i","subject_id",        $subject_id),
                Array("s","report_type",     $report_type),
                Array("s","report_date",     DateTime::createFromFormat("d.m.Y", $report_date)->format("Y-m-d"))
            );
            if ($report_y>0){
            array_push($sqlData,Array("i","report_y",$report_y));
            }
            if ($report_q>0){
                array_push($sqlData,Array("i","report_q",$report_q));
            }
            $response = SQL_Insert("doc_report",$sqlData); 
            If ($response->error == ""){
                $response = docSaveAttachment($response->insert_id,"R",$file["filename"],$file["newfilepath"]);
                If ($response->error == ""){
                    $result = Array("result"=>true,"data"=>Array("message"=>"Soubor byl nahrán"));
                }else{
                    $result = Array("result"=>false,"data"=>Array("message"=>"Chyba DB - Příloha"));
                }
            }else{
                $result = Array("result"=>false,"data"=>Array("message"=>"Chyba DB - hlavní záznam"));
            }
        }else{
            $result = Array("result"=>false,"data"=>Array("message"=>"Upload souboru se nezdařil"));
        }
    break;

    case "zapis_add":
        $zapis_type    = (string)@$_POST["zapis_type"];
        $zapis_date    = (string)@$_POST["zapis_date"];
        $subject_id     = (int)@$_POST["subject_id"];

        if (!$subject_id)           {    die(json_encode(Array("result"=>false,"message"=>"Zvolte objekt"))); }
        if (strlen($zapis_type)<2) {    die(json_encode(Array("result"=>false,"message"=>"Zvolte typ zapisu"))); }
        if (strlen($zapis_date)<2) {    die(json_encode(Array("result"=>false,"message"=>"Zadejte datum zapisu"))); }

       $file = docSaveUploadedFile();

        if ($file["result"]){
            $sqlData = Array(
                Array("i","subject_id",        $subject_id),
                Array("s","zapis_type",     $zapis_type),
                Array("s","zapis_date",     DateTime::createFromFormat("d.m.Y", $zapis_date)->format("Y-m-d"))
            );
            $response = SQL_Insert("doc_zapis",$sqlData); 
            If ($response->error == ""){
                $response = docSaveAttachment($response->insert_id,"Z",$file["filename"],$file["newfilepath"]);
                If ($response->error == ""){
                    $result = Array("result"=>true,"data"=>Array("message"=>"Soubor byl nahrán"));
                }else{
                    $result = Array("result"=>false,"data"=>Array("message"=>"Chyba DB - Příloha"));
                }
            }else{
                $result = Array("result"=>false,"data"=>Array("message"=>"Chyba DB - hlavní záznam"));
            }
        }else{
            $result = Array("result"=>false,"data"=>Array("message"=>"Upload souboru se nezdařil"));
        }
    break;

    case "smlouva_add":
        ob_clean();
        $subject_id         = (int)@$_POST["subject_id"]        or die(json_encode(Array("result"=>false,"message"=>"Zvolte objekt")));
        $supplier_id        = (int)@$_POST["supplier_id"]       or die(json_encode(Array("result"=>false,"message"=>"Zvolte smluvní protistranu")));
        $smlouva_type_id    = (int)@$_POST["smlouva_type_id"]   or die(json_encode(Array("result"=>false,"message"=>"Zvolte typ smlouvy")));
        $permanent_contract = (int)@$_POST["permanent_contract"];
        $valid_from         = (string)@$_POST["valid_from"]     or die(json_encode(Array("result"=>false,"message"=>"Zvolte Platnost Od")));
        $valid_till         = (string)@$_POST["valid_till"];
        $notice_period      = (string)@$_POST["notice_period"]  or die(json_encode(Array("result"=>false,"message"=>"Zvolte výpovědní lhůtu")));
        if ($permanent_contract == 0 && $valid_till=="") {    die(json_encode(Array("result"=>false,"message"=>"Zvolte Platnost Do / Na dobu neurčitou"))); }
 
        $file = docSaveUploadedFile();

        if ($file["result"]){
            $sqlData = Array(
                Array("i","subject_id",         $subject_id),
                Array("i","supplier_id",        $supplier_id),
                Array("i","smlouva_type_id",    $smlouva_type_id),
                Array("s","valid_from",        DateTime::createFromFormat("d.m.Y", $valid_from)->format("Y-m-d")),
                Array("s","valid_till",        $valid_till=="" ? null : DateTime::createFromFormat("d.m.Y", $valid_till)->format("Y-m-d")),
                Array("s","notice_period",     $notice_period)
            );
            $response = SQL_Insert("doc_smlouva",$sqlData); 
            If ($response->error == ""){
                $response = docSaveAttachment($response->insert_id,"S",$file["filename"],$file["newfilepath"],"S");
                If ($response->error == ""){
                    $result = Array("result"=>true,"data"=>Array("message"=>"Smlouva byla uložena"));
                }else{
                    $result = Array("result"=>false,"data"=>Array("message"=>"Chyba DB - Příloha"));
                }
            }else{
                $result = Array("result"=>false,"data"=>Array("message"=>"Chyba DB - hlavní záznam"));
            }
        }else{
            $result = Array("result"=>false,"data"=>Array("message"=>"Upload souboru se nezdařil"));
        }
    break;

    case "smlouva_att_add":
        $file = docSaveUploadedFile();
        if ($file["result"]==true){
            $response = docSaveAttachment($id,"S",$file["filename"],$file["newfilepath"],$_POST["smlouva_doc_cat"]);
            $result = Array("result"=>true,"data"=>Array("message"=>"Příloha byla uložena"));
            If ($response->error == ""){
                $result = Array("result"=>true,"data"=>Array("message"=>"Příloha byla uložena"));
            }else{
                $result = Array("result"=>false,"data"=>Array("message"=>"Chyba DB - Příloha"));
            }
        }else{
              $result = Array("result"=>false,"data"=>Array("message"=>"Upload souboru se nezdařil"));
        }
    break;
    default:
        $result = Array("result"=>false,"data"=>Array("message"=>"Unkown operation"));
};
 ob_clean();
        echo json_encode($result);


?>