<?php
session_start();
include ("../config.php");

include ($portal["basePath"]."/func/mysql_connect.php");
include ($portal["basePath"]."/func/func.php");
include ($portal["basePath"]."/func/func_shared.php");
include ($portal["basePath"]."/func/mysql.php");
include ($portal["basePath"]."/func/security.php");

$action     = @$_GET["action"];
$id         = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;
$start       = IsSet($_GET["start"]) ? intval($_GET["start"]) : 0; 
$length      = IsSet($_GET["length"]) ? intval($_GET["length"]) : 10; 



switch (@$_GET["action"]){
    case "getSubjects":
        $out["data"] = Array();
        if (!securityCheckRoleAccess(Array("spravce"))) die("access denied");
        $rows = GetSubjectsAdminList();
        $columns = Array("subject_id","internal_id","external_id","name","address_street","aclrev","aclser","acleda","acldoc","aclcfp","aclcfo","aclsml","aclvyu","aclinv","aclppl","count_spravce","count_platby","count_udrzba","count_ucetni");
        if($rows){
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
    case "getSubjectCards":
        $out["data"] = Array();
        if (!securityCheckRoleAccess(Array())) die("access denied");
        $rows = GetSubjectCardsAdminList();
        $columns = Array("subject_id","internal_id","address_street","sprava_od","vchodu","active","pasportizace","vlastnictvi","pocet_bytu","email","unitItems","sharedItems","count_spravce","count_platby","count_udrzba","count_ucetni",'serviceArray');
        if($rows){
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

    case "getUsersAdminList":
        $out["data"] = Array();
        if (!securityCheckRoleAccess(Array("spravce"))) die("access denied");
        $rows = getUsersAdminList();
        $columns = Array("id","upn","email","roleName","displayName","role_id","count_spravce","count_platby","count_udrzba","count_ucetni","count_invoice_approver");
        if($rows){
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

    case "getSuppliers":
        $out["data"] = Array();
        if (!securityCheckRoleAccess(Array("podatelna"))) die("access denied");
        $rows = getSuppliers();
        $columns = Array("ic","supplier_id","dic","name","active","bankAccountList","extractModelName","extractModel");
        if($rows){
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
    case "getInvoicePpmPrescriptMatch":
        $out["data"] = Array();
        include ($portal["rootPath"]."/podatelnasvj/func/func_podatelna.php");
        $rows = PodatelnaSvjGetInvoicePpmPrescriptMatchAdd();
        $columns = Array("subject_id","prescript_id","subjectName","prescriptName","invoiceText","id");
        if($rows){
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

    case "s2d_supplier_contacts":
        $data = Array();
        $rows = GetSupplierContacts($id);
        foreach($rows as $row){
            $text = $row["name"]."|".$row["phone"]."|".$row["email"];
            array_push($data,array("id"=>$row["supplier_contact_id"],"text"=>$text));
        }
        echo json_encode($data,JSON_UNESCAPED_UNICODE);
    break;

    case "getPrescript4Subject":
        $out = Array();
        $rows = getPrescript4Subject($_GET["subject_id"]);
        if ($rows){
            foreach($rows as $k=>$v){
                array_push($out,Array("id"=>$v["prescript_id"],"text"=>$v["name"]));
            }
        }
        echo json_encode($out);
        die();
    break;

    case "get_documents":
        require_once ($portal["basePath"]."/func/func_doc.php");
        $out["data"] = Array();
        $rows = getDocuments();
        $columns = Array("subject_id","document_id","subject_name","document_name","displayName","created");
        if($rows){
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

    case "get_reports":
        require_once ($portal["basePath"]."/func/func_doc.php");
        $out["data"] = Array();
        $rows = getReports();
        $columns = Array("subject_id","report_id","subject_name","report_type","report_date","displayName","created","report_q","report_y");
        if($rows){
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

    case "get_zapisy":
        require_once ($portal["basePath"]."/func/func_doc.php");
        $out["data"] = Array();
        $rows = getZapisy();
        $columns = Array("subject_id","zapis_id","subject_name","zapis_type","zapis_date","displayName","created");
        if($rows){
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
    case "get_smlouvy":
        require_once ($portal["basePath"]."/func/func_doc.php");
        $out["data"] = Array();
        $rows = getSmlouvy();
        $columns = Array("subject_id","smlouva_name","subject_name","smlouva_id","type_name","supplier_ic","supplier_name","valid_from","valid_till","notice_period","displayName","created");
        if($rows){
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
}
?>