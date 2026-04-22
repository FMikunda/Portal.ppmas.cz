<?php
session_start();
include ("../config.php");

include ($podatelnaSvj["rootPath"]."/func/mysql_connect.php");
include ($podatelnaSvj["basePath"]."/func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."/func/mysql.php");
include ($podatelnaSvj["rootPath"]."/func/security.php");
If(!securityIsUserLoggedIn()) die();


$out = Array();
$out["data"] = Array();

$action = $_GET["action"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;

parse_str($_SERVER["QUERY_STRING"], $output);
//var_dump($output);

switch ($_GET["action"]){

case "podatelnasvj_geteml2process":
  $rows = PodatelnaSvjGetEmailsToProcess();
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

case "podatelnasvj_getemlProcessed":
  $rows = PodatelnaSvjGetEmailsProcessed();
  $columns = Array("id","state","stateName","stateIcon","stateColor","senderEmail","receivedDateTime","attachmentCount","attachmentList","subject","bodyPreview","processedBy");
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

case "podatelnasvj_get_att2process":
  $rows = PodatelnaSvjGetAttachmentsToProcess();
  $columns = Array("id","emailId","attachmentFileName","state","stateName","stateIcon","stateColor","typeName","typeColorText","typeIcon","senderEmail","subject","receivedDateTime","bodyPreview","allowManual","pages","processedBy","note","processedDateTime","requestAge","requestDelayed");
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

case "podatelnasvj_getemails":
        $filter= Array("stav"=>Array("=","10"));
        $rows = PodatelnaSvjGetEmails($filter, $page,$limit);
        $columns = Array("id","stav","stavName","stavIcon","stavColor","senderEmail","receivedDateTime","attachmentCount","attachmentList","subject","bodyPreview");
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

case "podatelnasvj_loadEmailPreview":
  $data= PodatelnaSvjGetEmail($id);
  if ($data){
    $result = Array("result"=>true,"message"=>"Email bude ignorován","data"=>$data);
  }else{
    $result = Array("result"=>true,"message"=>"Chyba během zpracování požadavku");
  }
  echo json_encode($result);
  die();
break;

    case "podatelnasvj_getEmailAttachment":
      $data = PodatelnaSvjGetEmailAttachmentById($id);
      $columns = Array("id","type","typeName","typeIcon","typeColor","typeColorText","file","name","contentType","emailId","invoiceId","attInUse");
      foreach ($columns as $col){
          $r[$col] =  array_key_exists($col,$data) ? $data[$col] : "";
        }
        array_push($out,$r);
      $ret["result"] = $out;
      echo json_encode($ret,JSON_UNESCAPED_UNICODE);  
      die();
    break;

    case "podatelnasvj_search":
      $filter= Array("stav"=>Array("=","10"));
      $rows = PodatelnaSvjGetEmails($filter, $page,$limit);
      $columns = Array("id","stav","stavName","stavIcon","stavColor","senderEmail","receivedDateTime","attachmentCount","attachmentList","subject","bodyPreview");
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
}




?>