<?php
session_start();
include ("../config.php");

include ($config["rootPath"]."/func/mysql_connect.php");
include ($config["basePath"]."/func/func_revize.php");
include ($config["rootPath"]."/func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."/func/security.php");

If(!securityIsUserLoggedIn()) die();


$json = Array();

$action     = @$_GET["action"];
$type       = @$_GET["type"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;
$start      = IsSet($_GET["start"]) ? intval($_GET["start"]) : 0; 
$length     = IsSet($_GET["length"]) ? intval($_GET["length"]) : 10; 


switch (@$_GET["action"]){
    case "geteml2process":
        $out["data"] = Array();
        $rows = RevizeGetEmailsToProcess();
        $columns = Array("id","state","stateName","stateIcon","stateColor","senderEmail","receivedDateTime","attachmentCount","attachmentList","subject","bodyPreview","processedBy","lastUpdate","address_street");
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
    case "listTemplates":
        $out["data"] = Array();
        $rows = RevizeListTemplates();
        $columns = Array("revize_template_id","name","repeat_interval","repeat_unit","renew_alarm","active");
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
    case "listRevize":
        $out["data"] = Array();
        $rows = RevizeList();
        $columns = Array("id","subject_id","relationship_id","renewID","lastUpdate","renewArray","zavadaArray","spravceList","daysRemain","daysValid","validFrom","validTill","supplier_confirm_date","order_date","order_confirm_date","realize_date","realize_confirm_date","name","subjectName","subject_address_street","type","typeName","typeIcon","typeColor","supplier_id","supplierName","supplierIC","renew_alarm","repeat_interval","repeat_unit","renew_alarm","active");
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
    case "multipleOrderItems4Supplier":
        $out["data"] = Array();
        if (!empty($id)){
            $rows = RevizeMultipleOrderList($id);
            $columns = Array("id","subject_id","relationship_id","renewID","lastUpdate","spravceList","daysRemain","daysValid","validFrom","validTill","supplier_confirm_date","order_date","order_confirm_date","realize_date","realize_confirm_date","name","subjectName","subject_address_street","type","typeName","typeIcon","typeColor","supplier_id","supplierName","supplierIC","renew_alarm","repeat_interval","repeat_unit","renew_alarm","active");
            foreach($rows as $row){
                $r = Array();
                foreach ($columns as $col){
                $r[$col] = $row[$col];
                }
                array_push($out["data"],$r);
            }
        }
        echo json_encode($out);
        die();
    break;
    case "multipleOrderUrgencyItems":
        $out["data"] = Array();
        $rows = RevizeMultipleOrderUrgencyList();
        $columns = Array("id","subject_id","relationship_id","parent_validTill","parent_daysRemain","lastUpdate","order_date","supplier_confirm_date","order_date","order_confirm_date","name","subjectName","subject_address_street","type","typeName","typeIcon","typeColor","supplier_id","supplierName","supplierIC","renew_alarm","repeat_interval","repeat_unit","renew_alarm","contactName","contactEmail");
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
    case "multipleDocUrgencyItems":
        $out["data"] = Array();
        $rows = RevizeMultipleDocUrgencyList();
        $columns = Array("id","subject_id","relationship_id","parent_validTill","parent_daysRemain","lastUpdate","order_date","supplier_confirm_date","order_date","order_confirm_date","name","subjectName","subject_address_street","type","typeName","typeIcon","typeColor","supplier_id","supplierName","supplierIC","renew_alarm","repeat_interval","repeat_unit","renew_alarm","contactName","contactEmail","realize_date");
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

    case "get_used_suppliers":
        $out["data"] = Array();
        $rows    = RevizeGetUsedSuppliers();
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
    // select2data - dynamic update
    case "s2d_subjects":
        $data = Array();
        $rows = RevizeGetAllowedSubjects($id);
        foreach($rows as $row){
            array_push($data,array("id"=>$row["subject_id"],"text"=>$row["address_street"]));
        }
        echo json_encode($data,JSON_UNESCAPED_UNICODE);
    break;
    case "s2d_supplier_contacts":
        $data = Array();
        $rows = GetSupplierContacts($id);
        $emailOnly = isSet($_GET["emailOnly"]) ? true : false;
        foreach($rows as $row){
            if ($emailOnly){
                if ($row["email"]!="" ){
                    $text = $row["name"]." (".$row["email"].")";
                }else{
                    continue;
                }
            }else{
                $text = $row["name"]."|".$row["phone"]."|".$row["email"];
            }
            
            array_push($data,array("id"=>$row["supplier_contact_id"],"text"=>$text));
        }
        echo json_encode($data,JSON_UNESCAPED_UNICODE);
    break;
    case "s2d_revize_zavada_types":
        $data = Array();
        $rows = RevizeGetFailureTypes();
        foreach($rows as $row){
            array_push($data,array("id"=>$row["revize_zavada_type_id"],"text"=>$row["name"]));
        }
        echo json_encode($data,JSON_UNESCAPED_UNICODE);
    break;
    case "s2d_revize_templates":
        $data = Array();
        $rows = RevizeListTemplates($type);
        foreach($rows as $row){
            array_push($data,array("id"=>$row["revize_template_id"],"text"=>$row["name"]." (".revizeGetUserFriendlyInterval($row["repeat_interval"],$row["repeat_unit"]).")"));
        }
        echo json_encode($data,JSON_UNESCAPED_UNICODE);
    break;
    case "s2d_revize_template_types":
        $data = Array();
        $rows = RevizeListTemplateTypes();
        foreach($rows as $row){
            array_push($data,array("id"=>$row["revize_template_type_id"],"text"=>$row["name"]));
        }
        echo json_encode($data,JSON_UNESCAPED_UNICODE);
    break;
    case "s2d_revize_unassigned_documents":
        $data = Array();
        $rows = RevizeGetUnassignedDocuments($id,$_GET["type"]);
        foreach($rows as $row){
            array_push($data,array("id"=>$row["revize_document_id"],"text"=>$row["displayName"]));
        }
        echo json_encode($data,JSON_UNESCAPED_UNICODE);
    break;
    case "s2d_revize_obnova_subject":
        $data = Array();
        $rows = RevizeGetActiveObnova4Subject($id);
        foreach($rows as $row){
            $name = revizeGetRevizeFullName($row);
            array_push($data,array("id"=>$row["id"],"text"=>$name));
        }
        echo json_encode($data,JSON_UNESCAPED_UNICODE);
    break;
    case "get_spravce4objekt":
        $data = Array();
        $users = user_GetUsersForSubject($_GET["subject_id"],$_GET["role"]);
        foreach($users as $row){
            array_push($data,array("id"=>$row["id"],"text"=>$row["displayName"]));
        }
        echo json_encode($data,JSON_UNESCAPED_UNICODE);
    break;
    case "get_template":
         echo json_encode(RevizeGetTemplateById($id),JSON_UNESCAPED_UNICODE);
    break;
};

?>