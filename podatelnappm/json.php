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

$out        = Array();
$out["data"]= Array();
$action     = $_GET["action"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;

parse_str($_SERVER["QUERY_STRING"], $output);

switch ($_GET["action"]){

    case "getEmailsToProcess":
        $rows = PodatelnaPPMGetEmailsToProcess();
        $columns = Array("id","state","stateName","stateIcon","stateColor","stateWaitingResponse","senderEmail","receivedDateTime","attachmentCount","attachmentList","subject","bodyPreview","processedBy","stateWaitingResponse","lastUpdate");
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

      case "getAttachmentsToProcess":
        $rows = PodatelnaPPMGetAttachmentsToProcess();
        $columns = Array("id","email_id","attachmentFileName","state","stateName","stateIcon","stateColor","typeName","typeColorText","typeIcon","senderEmail","subject","receivedDateTime","bodyPreview","allowManual","pages","processedBy","note","processedDateTime","requestAge","requestDelayed");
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

    case "getEmailStates":
        $out["data"] = Array();
        $rows    = PodatelnaPPMGetEmailStates();
        $columns = Array("id","name","icon","color","unprocessed","waitingResponse");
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
    case "getAttachmentStates":
      $out["data"] = Array();
      $rows    = PodatelnaPPMGetAttachmentStates();
      $columns = Array("id","name","icon","color","waitingSend","waitingResponse","isProcessed","allowManual");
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
    case "supplier_getBankAccountList":
      $out["data"] = Array();
      $rows = supplier_GetBankAccounts($_GET["ic"]);
      $columns = Array("id","ic","prefix","account","bankCode");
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
    case "getEmailAttachment":
      $data = PodatelnaPPMGetEmailAttachmentById($id);
      $columns = Array("id","type","typeName","typeIcon","typeColor","typeColorText","file","name","contentType","email_id","invoiceId","attInUse");
      foreach ($columns as $col){
          $r[$col] =  array_key_exists($col,$data) ? $data[$col] : "";
        }
        array_push($out,$r);
      $ret["result"] = $out;
      echo json_encode($ret,JSON_UNESCAPED_UNICODE);  
      die();
    break;
    case "supplier_list":
      array_push($json,array("id"=>"","text"=>"Všechno"));
      $query = "Select ic,name from supplier  WHERE active=1 ORDER BY name";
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

}

?>