<?php
session_start();


include ("../config.php");

include ($podatelnaSvj["rootPath"]."/func/mysql_connect.php");
include ($podatelnaSvj["basePath"]."/func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."/func/mysql.php");
include ($podatelnaSvj["rootPath"]."/func/security.php");
If(!securityIsUserLoggedIn()) die();


$out = Array();

$action     = @$_GET["action"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;
$start       = IsSet($_GET["start"]) ? intval($_GET["start"]) : 0; 
$length      = IsSet($_GET["length"]) ? intval($_GET["length"]) : 10; 

switch (@$_GET["action"]){

    case "getRozpocetPolozky":
        $invoice    = PodatelnaSvjGetInvoiceBasicById($id);
        $rows    = PodatelnaSvjGetRozpocetPolozky($invoice);
        foreach($rows as $row){
            array_push($out,array("id"=>$row["prescript_id"],"text"=>$row["name"]));
          }
          echo json_encode($out);
        die();
    break;
    case "podatelnasvj_get_invoiceStates":
      $out["data"] = Array();
      $rows    = PodatelnaSvjGetInvoiceStates();
      $columns = Array("id","stavName","stavIcon","stavColor","allowApprovalReset","waitingForApprover");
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
   

    case "podatelnasvj_get_invoiceSubjects":
      $out["data"] = Array();
      $rows    = PodatelnaSvjGetInvoiceSubjects();
      $columns = Array("subject_id","name","address_street","invoice_approver");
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
    case "podatelnasvj_get_invoiceApprovers":
      $out["data"] = Array();
      $rows    = PodatelnaSvjGetInvoiceApprovers();
      $columns = Array("id","displayName");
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
    case "podatelnasvj_get_invoiceVendors":
      $out["data"] = Array();
      $rows    = PodatelnaSvjGetInvoiceVendors();
      $columns = Array("supplier_id","ic","name");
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
    case "podatelnasvj_get_draftlist":
        $out["data"] = Array();
        $rows = PodatelnaSvjGetDraftList($start,$length);
        $columns = Array("id","draftId","subjectName","vendorId","invoiceDate","dueDate","finvoiceDate","fdueDate","vendorName","variableSymbol","totalAmount","ftotalAmount","druhName","typName","attachment_id","email_id",'draftProcessedBy','approverName','lastUpdate','attProcessedBy');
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

      case "podatelnasvj_get_invoicelist":
        $out["data"] = Array();
        $rows = PodatelnaSvjGetInvoiceList();
        $columns = Array("id","faktura_id","subject_id","state","fiscalYear","vendorId","invoiceDate","dueDate","finvoiceDate","fdueDate","vs","totalAmount","ftotalAmount","att_id","druh_id","email_id","approver","lastUpdate","aclAprReset");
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

      case "podatelnasvj_doSearch":
        $out["data"] = Array();
        // Tohle funguje jenom se serverside Datatables
        //$out["draw"] = intval(@$_GET["draw"]);
        //$out["recordsTotal"] = PodatelnaSvjGetCounter("invoices");
        //$out["recordsFiltered"] = PodatelnaSvjGetInvoiceCount();

        $rows = PodatelnaSvjGetInvoiceSearchList($start,$length);
        $columns = Array("id","faktura_id","draftId","subject_id","state","fiscalYear","vendorId","invoiceDate","dueDate","invoiceDate","dueDate","vs","totalAmount","ftotalAmount","att_id","druh_id","email_id","approver","lastUpdate","aclAprReset");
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
};
?>