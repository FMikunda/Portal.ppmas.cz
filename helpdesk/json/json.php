<?php
session_start();
include ("../config.php");


include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");

include ($config["rootPath"]."func/func_shared.php");
include ($config["basePath"]."func/func_helpdesk.php");


If(!securityIsUserLoggedIn()) die();


$out = Array();
$out["data"] = Array();

$json = Array();

$action         = @$_GET["action"];
$id             = IsSet($_GET["id"]) ? intval($_GET["id"]) : 0;
$start          = IsSet($_GET["start"]) ? intval($_GET["start"]) : 0; 
$length         = IsSet($_GET["length"]) ? intval($_GET["length"]) : 10; 
$subject_id     = IsSet($_GET["subject_id"]) ? intval($_GET["subject_id"]) : 0;
$role_id        = IsSet($_GET["role_id"]) ? $_GET["role_id"] : "";
$role_id        = IsSet($_GET["role_id"]) ? $_GET["role_id"] : "";


parse_str($_SERVER["QUERY_STRING"], $output);
//var_dump($output);

switch ($_GET["action"]){

    case "eml2process":
        $rows = HelpdeskGetEmailsToProcess();
        $columns = Array("id","state_id","stateName","stateIcon","stateColor","senderEmail","receivedDateTime","attachmentCount","subject","bodyPreview","processedBy","lastUpdate","attachmentList");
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
    case "searchPersonBySubjectId":
        if ($id>0){
            $rows = HelpdeskListPersonsBySubject($id);
            $columns = Array("ownership_person_id","person_id","subject_id","subjectName","name","email","cell_phone","ownership_group_id");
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

    case "listActiveTickets":
        $rows = HelpdeskGetTicketsList(1);
        $columns = Array("ticket_id","state_id","state_name","state_icon","state_color","requestor_type","requestor_name","requestor_phone","requestor_email","last_update","is_accident","has_update","priority_id","priority_name","priority_color","priority_icon","subject_id","subject_name","category_name","issue_preview","assigned_displayName","unit_type","unit_name","usage_type");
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
    case "listMyTickets":
        $rows = HelpdeskGetMyTicketsList();
        $columns = Array("ticket_id","state_id","state_name","state_icon","state_color","requestor_type","requestor_name","requestor_phone","requestor_email","last_update","is_accident","has_update","priority_id","priority_name","priority_color","priority_icon","subject_id","subject_name","category_name","issue_preview","assigned_displayName");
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
    case "listArchivedTickets":
        $rows = HelpdeskGetTicketsList(0);
        $columns = Array("ticket_id","state_id","state_name","state_icon","state_color","requestor_type","requestor_name","requestor_phone","requestor_email","last_update","is_accident","has_update","priority_id","priority_name","priority_color","priority_icon","subject_id","subject_name","category_name","issue_preview","resolved_date","resolved_text","assigned_displayName");
        foreach($rows as $row){
            $r = Array();
            foreach ($columns as $col){
            $r[$col] = $row[$col];
            }
            array_push($out["data"],$r);
        }
        echo json_encode($out);
        die();
    case "getAssigned2Category":
        $response = Array();
        $response["data"] = Array();
        $data = HelpdeskGetUserAssigned2Category($subject_id,$role_id);
        if($data){
            $response["response"]["result"]=true; 
            array_push($response["data"],Array("user_id"=>$data["id"],"displayName"=>$data["displayName"],"email"=>$data["email"])); 
        }else{
            $response["response"]["result"]=false; 
        }
        echo json_encode($response);
        die();
    break;
    case "listCategories":
        $rows = HelpdeskGetCategories(1); // include inactive
        $columns = Array("category_id","category_name","active","primary_user_role");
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
    case "getSubjectUnits":
         $rows = ownership_GetUnitsForSubject($subject_id);
         if($rows){
            foreach($rows as $r){
                array_push($json,array("id"=>$r["ownership_unit_id"],"text"=>$r["ownership_name"]."|".$r["unit_name"]."|".$r["type_name"]));
            }
        }
        echo json_encode($json,JSON_UNESCAPED_UNICODE);
    break;
    case "getOwnershipUnitType":
        $data = ownership_GetOwnewrshipUnit($id);
        $out["data"]["ownership_unit_id"] = $data["ownership_unit_id"];
        $out["data"]["usage_type"] = $data["usage_type"];
        echo json_encode($out,JSON_UNESCAPED_UNICODE);
    break;
    case "getUserForTicket":
        $response = Array();
        $response["data"] = Array();
        $users = list_HelpdeskUsers($role_id);
        if($users){
            $response["response"]["result"]=true;
            foreach($users as $user){
                array_push($response["data"],Array("id"=>$user["id"],"displayName"=>$user["displayName"],"email"=>$user["email"]));
            }
        }else{
            $response["response"]["result"]=false;
        }
        echo json_encode($response);
        die();
    break;
    case "getPersonsBySubject":
        $response = Array();
        $response["data"] = Array();
        $persons = HelpdeskListPersonsBySubject($subject_id);
        if($persons){
            $response["response"]["result"]=true;
            foreach($persons as $person){
                array_push($response["data"],Array("id"=>$person["ownership_person_id"],"text"=>$person["name"],"name"=>$person["name"],"email"=>$person["email"],"phone"=>$person["cell_phone"]));
            }
        }else{
            $response["response"]["result"]=false;
        }
        echo json_encode($response);
        die();
    break;
    // Vyhledavani osob
    case "searchPersons":
        $query_search = isset($_GET["q"]) ? $_GET["q"] : "";
        $query_type = isset($_GET["t"]) ? $_GET["t"] : "";
        $response = Array();
        $response["results"] = Array();
        
        if (strlen($query_search) >= 3) {
            $persons = person_SearchPersons($query_search,$query_type);
            
            if ($persons) {
                foreach($persons as $person){
                    array_push($response["results"], Array(
                        "id" => $person["ownership_person_id"],
                        "text" => $person["name"],
                        "name" => $person["name"],
                        "email" => $person["email"],
                        "phone" => $person["cell_phone"],
                        "subject_name" => $person["subject_name"]
                    ));
                }
            }
        }
        echo json_encode($response);
        die();
    break;


};


?>