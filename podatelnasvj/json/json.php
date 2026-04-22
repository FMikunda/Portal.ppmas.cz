<?php
session_start();
include ("../config.php");

include ($podatelnaSvj["rootPath"]."/func/mysql_connect.php");
include ($podatelnaSvj["basePath"]."/func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."/func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/func_shared.php");
include ($podatelnaSvj["rootPath"]."/func/security.php");
If(!securityIsUserLoggedIn()) die();


$json = Array();

$action     = @$_GET["action"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;
$start       = IsSet($_GET["start"]) ? intval($_GET["start"]) : 0; 
$length      = IsSet($_GET["length"]) ? intval($_GET["length"]) : 10; 


switch (@$_GET["action"]){
    case "supplier_list":
        array_push($json,array("id"=>"","text"=>"Všechno"));
        $query = "Select ic,name from supplier WHERE active=1 ORDER BY name";
        $sql = $db->prepare($query);
        $rows = SQL_SelectRows($sql);
        foreach($rows as $k=>$v){
            $text = $v["name"]." [".$v["ic"]."]";
            array_push($json,array("id"=>$v["ic"],"text"=>$text));
        }
        $ret["results"] = $json;
        echo json_encode($ret,JSON_UNESCAPED_UNICODE);
    break;
    case "supplier_getSupplierByIC":
        $query = "Select * from supplier WHERE ic=? AND active=1";
        $sql = $db->prepare($query);
        $sql->bind_param("s",$_GET["ic"]);
        echo json_encode(SQL_SelectRow($sql,MYSQLI_ASSOC),JSON_UNESCAPED_UNICODE);
    break;
    case "supplier_getBankAccountList":
        $out["data"] = Array();
        $rows = supplier_GetBankAccounts($_GET["id"]);
        $columns = Array("id","prefix","account","bankCode");
        foreach($rows as $row){
            $r = Array();
            foreach ($columns as $col){
            $r[$col] = $row[$col];
            }
            array_push($out["data"],$r);
        }
        echo json_encode($out);
        die();
    break;
    case "invoice_attachmentConfirmationList":
        $out["data"] = Array();
        $rows = PodatelnaSvjGetInvoiceConfirmationAttachments($_GET["id"]);
        $columns = Array("id","name","file");
        foreach($rows as $row){
            $r = Array();
            foreach ($columns as $col){
            $r[$col] = $row[$col];
            }
            array_push($out["data"],$r);
        }
        echo json_encode($out);
        die();
    break;
    case "invoice_attachmentGetZipContent":
        $out["data"] = Array();
        $attachment = PodatelnaSvjGetEmailAttachmentById($_GET["id"]);
        $z = new ZipArchive(); 
        if ($z){
            $file = $podatelnaSvj["attPath"]."/".$attachment["file"];
            $z->open($file);
            if($z->numFiles > 0){
                $files = Array();
                for( $i = 0; $i < $z->numFiles; $i++ ){ 
                    $f = $z->statIndex( $i ); 
                    array_push($files,$f);
                }
                $response = Array("result"=>true,"message"=>"O.K. ","data"=>$files,"email_id"=>$attachment["emailId"]);    
            }else{
                $response = Array("result"=>false,"message"=>"Nebyl nalezen žádny soubor","data"=>null);    
            }
        }else{
            $response = Array("result"=>false,"message"=>"Unable to create ZIP","data"=>null);
        }
        echo json_encode($response);   
    break;
};

?>