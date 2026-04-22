<?php
session_start();

include ("config.php");


include ($config["rootPath"]."func/func.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["basePath"]."func/func_helpdesk.php");



$action     = IsSet($_POST["action"])   ? intval($_POST["action"]) : "";
$do         = IsSet($_POST["do"])       ? intval($_POST["do"]) : "";
$id         = IsSet($_POST["id"])       ? intval($_POST["id"]) : 0;
$source     = IsSet($_POST["source"])   ? intval($_POST["source"]) : "";


switch (@$_POST["action"]){

    case "helpdesk_email_save_ownership":
        $email                  = HelpdeskGetEmailById($id);
        $ownership_person_id    = (int)$_POST["ownership_person_id"];
        $data = Array(
            Array("i","ownership_person_id", $ownership_person_id),
            Array("i","state_id", 20), // Konkretni majitel
        );
        $sqlResult = SQL_Update2("helpdesk_email_inbox",$data,"id",$id,"i");
        if($sqlResult->error==""){
            die(json_encode(Array("result"=>true,"message"=>"Email byl aktualizován"))); 
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
        }
    break;
    case "helpdesk_email_confirm_person":
        $email                  = HelpdeskGetEmailById($id);
        $person_id    = (int)$_POST["person_id"];
        $data = Array(
            Array("i","person_id", $person_id),
            Array("i","state_id", 20), // Konkretni majitel
        );
        $sqlResult = SQL_Update2("helpdesk_email_inbox",$data,"id",$id,"i");
        if($sqlResult->error==""){
            die(json_encode(Array("result"=>true,"message"=>"Email byl aktualizován"))); 
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
        }
    break;
    case "helpdesk_email_ignore":
        $email = HelpdeskGetEmailById($id);
        if($email){
            $data = Array(
                Array("i","state_id", 99), //Ignorovano
            );
            $sqlResult = SQL_Update2("helpdesk_email_inbox",$data,"id",$id,"i");
            if($sqlResult->error==""){
                die(json_encode(Array("result"=>true,"message"=>"Email byl odstraněn"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }else{
            die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }
    break;
    case "helpdesk_email_newticket":
        $data       = HelpdeskGetNewTicketFormData();
        $required   = Array("requestorName","requestorType","c","assigned_user_id","p","t");
        $missing    = Array();
        //Kontrola Vstupu
        // Musi byt telefon nebo Email
        If ($_POST["requestorPhone"]=="" && $_POST["requestorEmail"]==""){
            array_push($missing,"requestorPhone");
            array_push($missing,"requestorEmail");
        }
        
        foreach ($required as $item){
            If ($data[$item]==""){
                array_push($missing,$item);
            }
        }
        If (count($missing)==0){
            $email = HelpdeskGetEmailById($id);
            $sqlResult = HelpdeskCreateTiket("email",$data);
            if ($sqlResult->error==""){
                HelpdeskCopyEmailAtttsToTicket($sqlResult->insert_id,$data["id"]);
                HelpdeskAddTicketNote($sqlResult->insert_id,"Požadavek vytvořen z emailu: ".$email["subject"],1);
                $updateData = Array(
                    Array("i","ticket_id",$sqlResult->insert_id),
                    Array("s","processedBy",$_SESSION["displayName"]),
                    Array("s","processedDateTime",date("Y-m-d H:i:s")),
                    Array("i","state_id",90)
                );
             
                SQL_Update2("helpdesk_email_inbox",$updateData,"id",$data["id"]);

                die(json_encode(Array("result"=>true,"message"=>"Poźadavek ".$sqlResult->insert_id." byl vytvořen"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }else{
              die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }
    case "helpdesk_newticket":
        $data       = HelpdeskGetNewTicketFormData();
        $required   = Array("requestorName","requestorType","c","assigned_user_id","p","t");
        $missing    = Array();
        //Kontrola Vstupu
        // Musi byt telefon nebo Email
        If ($_POST["requestorPhone"]=="" && $_POST["requestorEmail"]==""){
            array_push($missing,"requestorPhone");
            array_push($missing,"requestorEmail");
        }
        foreach ($required as $item){
            If ($data[$item]==""){
                array_push($missing,$item);
            }
        }
        If (count($missing)==0){
            $sqlResult = HelpdeskCreateTiket("web",$data);
            if ($sqlResult->error==""){
                HelpdeskCopyEmailAtttsToTicket($sqlResult->insert_id,$data["id"]);
                HelpdeskAddTicketNote($sqlResult->insert_id,"Požadavek vytvořen z emailu: ".$email["subject"],1);
                $updateData = Array(
                    Array("i","ticket_id",$sqlResult->insert_id),
                    Array("s","processedBy",$_SESSION["displayName"]),
                    Array("s","processedDateTime",date("Y-m-d H:i:s")),
                    Array("i","state_id",90)
                );
                SQL_Update2("helpdesk_email_inbox",$updateData,"id",$data["id"]);

                die(json_encode(Array("result"=>true,"message"=>"Poźadavek ".$sqlResult->insert_id." byl vytvořen"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error,"errorFields"=>$missing))); 
            }
        }else{
              die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu","errorFields"=>implode(",",$missing)))); 
        }

    break;
    case "helpdesk_ticket_state":
        $poznamka   = $_POST["poznamka"];
        $state      = HelpdeskGetStateById((int)$_POST["state"]);
        $ticket     = HelpdeskGetSimpleTicketById($id);
        if ($ticket && $state){
            if ($ticket["state_id"] != $state["state_id"]){
                if ($state["require_change_note"]==1 && strlen($poznamka)<5){
                    die(json_encode(Array("result"=>false,"message"=>"Musíte zadat poznámku"))); 
                }else{
                    $data = Array( Array("i","state_id", $state["state_id"]) );
                    $sqlResult = SQL_Update2("helpdesk_ticket",$data,"ticket_id",$id,"i");
                    if($sqlResult->error==""){
                        HelpdeskAddTicketNote($id,"Změna stavu požadavku na: ".$state["state_name"].". Poznámka: ".$poznamka,2);
                        die(json_encode(Array("result"=>true,"message"=>"Status byl upraven"))); 
                    }else{
                        die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
                    }
                }
                
            }else{
             die(json_encode(Array("result"=>false,"message"=>"Stav požadavku se nezměnil")));    
            }
        }else{
             die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }
    break;
    case "helpdesk_ticket_close":
        $poznamka   = $_POST["poznamka"];
        $state      = HelpdeskGetStateById(99);
        $ticket     = HelpdeskGetSimpleTicketById($id);
        if ($ticket && $state){
            if ($ticket["state_id"] != $state["state_id"]){
                if ($state["require_change_note"]==1 && strlen($poznamka)<5){
                    die(json_encode(Array("result"=>false,"message"=>"Musíte zadat poznámku"))); 
                }else{
                    $data = Array( 
                                Array("i","state_id", $state["state_id"]), 
                                Array("s","resolved_text", $poznamka),
                                Array("s","resolved_date", date("Y-m-d H:i:s")),
                                Array("s","last_update",date("Y-m-d H:i:s"))
                            );
                    $sqlResult = SQL_Update2("helpdesk_ticket",$data,"ticket_id",$id,"i");
                    if($sqlResult->error==""){
                        HelpdeskAddTicketNote($id,"Požadavek byl uzavřen. Poznámka: ".$poznamka,2);
                        die(json_encode(Array("result"=>true,"message"=>"Požadavek byl uzavřen"))); 
                    }else{
                        die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
                    }
                }
            }else{
             die(json_encode(Array("result"=>false,"message"=>"Požadavek je již uzavřen")));    
            }
        }else{
             die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }
    break;
    case "helpdesk_ticket_priority":
        $poznamka   = $_POST["poznamka"];
        $priority   = HelpdeskGetPriorityById((int)$_POST["priority"]);
        $ticket     = HelpdeskGetSimpleTicketById($id);
        if ($ticket && $priority){
            if ($ticket["priority_id"] != $priority["priority_id"]){
                $data = Array( Array("i","priority_id", $priority["priority_id"]) );
                $sqlResult = SQL_Update2("helpdesk_ticket",$data,"ticket_id",$id,"i");
                if($sqlResult->error==""){
                    HelpdeskAddTicketNote($id,"Změna priority požadavku na: ".$priority["priority_name"].". Poznámka: ".$poznamka,7);
                    die(json_encode(Array("result"=>true,"message"=>"Priorita byla upravena"))); 
                }else{
                    die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
                }
            }else{
             die(json_encode(Array("result"=>false,"message"=>"Priorita požadavku se nezměnila")));    
            }
        }else{
             die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }
    break;
    case "helpdesk_ticket_category":
        $reassignTicket = @(int)$_POST["reassignTicket"];
        $ticket         = HelpdeskGetSimpleTicketById($id);
        $category       = HelpdeskGetCategoryById($_POST["category"]);

        if ($ticket && $category){
            if ($ticket["category_id"] != $category["category_id"]){
                $data = Array( 
                            Array("i","category_id", $category["category_id"]),
                            Array("s","last_update",date("Y-m-d H:i:s"))
                        );
                $sqlResult = SQL_Update2("helpdesk_ticket",$data,"ticket_id",$id,"i");
                if($sqlResult->error==""){
                    if ($reassignTicket == 1){
                        $user = HelpdeskGetUserAssigned2Category($ticket["subject_id"],$category["primary_user_role"]);
                        if (@$user["id"] !=$ticket["assigned_user_id"]){
                            $data = Array(
                                        Array("i","assigned_user_id", $user["id"]),
                                        Array("i","has_update", 1), 
                                        Array("s","last_update",date("Y-m-d H:i:s"))
                                    );
                            $sqlResult = SQL_Update2("helpdesk_ticket",$data,"ticket_id",$id,"i");
                            if($sqlResult->error==""){
                                    HelpdeskAddTicketNote($id,"Kategorie požadavku změněna na: ".$category["category_name"].". Požadavek přiřazen uživateli: ".$user["displayName"], 8);
                                die(json_encode(Array("result"=>true,"message"=>"Kategorie a přiřazení požadavku bylo upraveno"))); 
                            }else{
                                die(json_encode(Array("result"=>true,"message"=>"Kategorie byla změnena. Nepodařilo se změnit přiřazení požadavku"))); 
                            }
                        }else{// nedoslo je zmene prirazeni
                            HelpdeskAddTicketNote($id,"Kategorie požadavku změněna na: ".$category["category_name"].". Přiřazení požadavku zůstalo stejné.", 8);
                            die(json_encode(Array("result"=>true,"message"=>"Kategorie byla upravena")));
                        }
                    }else{
                        HelpdeskAddTicketNote($id,"Kategorie požadavku změněna na: ".$category["category_name"].". Přiřazení požadavku zůstalo stejné.", 8);
                        die(json_encode(Array("result"=>true,"message"=>"Kategorie byla upravena"))); 
                    }
                }else{
                    die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
                }
            }else{
             die(json_encode(Array("result"=>false,"message"=>"Kategorie požadavku se nezměnila")));    
            }
        }else{
             die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }
    break;
    case "helpdesk_update_internal_note":
        $ticket     = HelpdeskGetSimpleTicketById($id);
        $internal_note = $_POST["internal_note"];
        if ($ticket){
            $data = Array( Array("s","internal_note", $internal_note) );
            $sqlResult = SQL_Update2("helpdesk_ticket",$data,"ticket_id",$id,"i");
            if($sqlResult->error==""){
                die(json_encode(Array("result"=>true,"message"=>"Interní poznámka byla upravena"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }else{
             die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }
    break;
    case "helpdesk_email_quickresponse_send":
        ob_clean();
        $email      = HelpdeskGetEmailById($id);
        if($email){
            $recipientsTo = trim($_POST["RecipientsTo"] ?? "");
            $subject = trim($_POST["Subject"] ?? "");
            $message = trim($_POST["message"] ?? "");
            
            // Validace povinných polí
            if (empty($recipientsTo)){
                die(json_encode(Array("result"=>false,"message"=>"Musíte zadat příjemce."))); 
            }
            if (empty($subject)){
                die(json_encode(Array("result"=>false,"message"=>"Musíte zadat předmět emailu."))); 
            }
            if (empty($message)){
                die(json_encode(Array("result"=>false,"message"=>"Musíte zadat obsah emailu."))); 
            }
            $sendResult =  SendO365Mail("helpdesk","emailreply",$id,$recipientsTo,"","",$subject,$message,null,$contentType="html");
            if ($sendResult["result"] == ""){
                    $data = Array(
                        Array("i","state_id", 95), // Odeslana odpoved
                        Array("s","processedBy",$_SESSION["displayName"]),
                        Array("s","processedDateTime",date("Y-m-d H:i:s"))
                    );
                    SQL_Update2("helpdesk_email_inbox",$data,"id",$id,"i");
                die(json_encode(Array("result"=>true,"message"=>"Odpověď byla odeslána. Email byl označen jako zpracovaný"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba při odesílání emailu: ". $sendResult["result"]))); 
            }
        }else{
             die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }
    break;
    case "helpdesk_email_quickforward_send":
        ob_clean();
        $email      = HelpdeskGetEmailById($id);
        if($email){
            $recipientsTo = trim($_POST["RecipientsTo"] ?? "");
            $subject = trim($_POST["Subject"] ?? "");
            $message = trim($_POST["message"] ?? "");
            
            // Validace povinných polí
            if (empty($recipientsTo)){
                die(json_encode(Array("result"=>false,"message"=>"Musíte zadat příjemce."))); 
            }
            if (empty($subject)){
                die(json_encode(Array("result"=>false,"message"=>"Musíte zadat předmět emailu."))); 
            }
            if (empty($message)){
                die(json_encode(Array("result"=>false,"message"=>"Musíte zadat obsah emailu."))); 
            }
            $sendResult =  SendO365Mail("helpdesk","emailforward",$id,$recipientsTo,"","",$subject,$message,null,$contentType="html");
            if ($sendResult["result"] == ""){
                    $data = Array(
                        Array("i","state_id", 95), // Odeslana odpoved
                        Array("s","processedBy",$_SESSION["displayName"]),
                        Array("s","processedDateTime",date("Y-m-d H:i:s"))
                    );
                    SQL_Update2("helpdesk_email_inbox",$data,"id",$id,"i");
                die(json_encode(Array("result"=>true,"message"=>"Email byl přeposlán"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba při odesílání emailu: ". $sendResult["result"]))); 
            }
        }else{
             die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }
    break;
    case "helpdesk_ticket_response":
        $ticket     = HelpdeskGetSimpleTicketById($id);
        $recipientsTo = trim($_POST["RecipientsTo"] ?? "");
        $recipientsCc = trim($_POST["RecipientsCc"] ?? "");
        $subject = trim($_POST["subject"] ?? "");
        $message = trim($_POST["emailText"] ?? ""); 
        $attachments = $_POST["attachments"] ?? [];
        $ticket_waiting4Requestor = isset($_POST["ticket_waiting4Requestor"]) ? (int)$_POST["ticket_waiting4Requestor"] : 0;
        $attachmentList = [];  
        // Validace povinných polí  
        if (empty($recipientsTo)){
            die(json_encode(Array("result"=>false,"message"=>"Musíte zadat příjemce."))); 
        }
        if (empty($subject)){
            die(json_encode(Array("result"=>false,"message"=>"Musíte zadat předmět emailu."))); 
        }
        if (empty($message)){
            die(json_encode(Array("result"=>false,"message"=>"Musíte zadat obsah emailu."))); 
        }

        if ($ticket){
            if ($attachments &&sizeof($attachments)>0){
                
                foreach($attachments as $attachmentId){
                    $attachment = HelpdeskgetTicketAttachmentById($attachmentId);
                    $attachmentList[$attachment["file"] ] = $attachment["displayName"];
                }
            }
            $sendResult =  SendO365Mail("helpdesk","ticketresponse",$id,$recipientsTo,$recipientsCc,"",$subject,$message,$attachmentList,$contentType="html");
            if ($sendResult["result"] == ""){
                $data = Array(
                    Array("s","last_update",date("Y-m-d H:i:s"))
                );
                if ($ticket_waiting4Requestor == 1){
                    array_push($data, Array("i","state_id", 40)); // Čeká na žadatele
                }
                SQL_Update2("helpdesk_ticket",$data,"ticket_id",$id,"i");
                if ($ticket_waiting4Requestor == 1){
                    HelpdeskAddTicketNote($id,"Odeslána odpověď žadateli. Požadavek čeká na reakci žadatele. Příjemce: ".$recipientsTo.". Kopie: ".$recipientsCc,4);
                    die(json_encode(Array("result"=>true,"message"=>"Email byl přidán do fronty pro odeslání. Požadavek čeká na reakci žadatele.")));
                }else{
                    HelpdeskAddTicketNote($id,"Odeslána odpověď žadateli. Příjemce: ".$recipientsTo.". Kopie: ".$recipientsCc,4);
                    die(json_encode(Array("result"=>true,"message"=>"Email byl přidán do fronty pro odeslání."))); 
                }
                
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba při odesílání emailu: ". $sendResult["result"]))); 
            }

            $data = Array( Array("s","response", $response) );
            $sqlResult = SQL_Update2("helpdesk_ticket",$data,"ticket_id",$id,"i");
            if($sqlResult->error==""){
                die(json_encode(Array("result"=>true,"message"=>"Odpověď byla uložena"))); 
            }else{
                die(json_encode(Array("result"=>false,"message"=>"Chyba SQL:". $sqlResult->error))); 
            }
        }else{
             die(json_encode(Array("result"=>false,"message"=>"Chyba vstupu"))); 
        }

    break;
    case "admin_edit_category":
        $category_name = trim($_POST["category_name"]);
        $active = isset($_POST["active"]) ? 1 : 0;
        $primary_user_role = trim($_POST["primary_user_role"]);

        if (!empty($category_name)) {
            $data = Array(
                Array("s", "category_name", $category_name),
                Array("i", "active", $active),
                Array("s", "primary_user_role", $primary_user_role)
            );
            $sqlResult = SQL_Update2("helpdesk_category", $data, "category_id", $id, "i");
            if ($sqlResult->error == "") {
                die(json_encode(Array("result" => true, "message" => "Kategorie byla úspěšně aktualizována")));
            } else {
                die(json_encode(Array("result" => false, "message" => "Chyba SQL: " . $sqlResult->error)));
            }
        } else {
            die(json_encode(Array("result" => false, "message" => "Název kategorie nesmí být prázdný")));
        }
    break;
    case "admin_add_category":
        $category_name = trim($_POST["category_name"]);
        $active = isset($_POST["active"]) ? 1 : 0;
        $primary_user_role = trim($_POST["primary_user_role"]);

        if (!empty($category_name)) {
            $data = Array(
                Array("s", "category_name", $category_name),
                Array("i", "active", $active),
                Array("s", "primary_user_role", $primary_user_role)
            );
            $sqlResult = SQL_Insert("helpdesk_category", $data);
            if ($sqlResult->error == "") {
                die(json_encode(Array("result" => true, "message" => "Kategorie byla úspěšně přidána")));
            } else {
                die(json_encode(Array("result" => false, "message" => "Chyba SQL: " . $sqlResult->error)));
            }
        } else {
            die(json_encode(Array("result" => false, "message" => "Název kategorie nesmí být prázdný")));
        }
    break;
    case "admin_delete_category":
        if ($id > 0) {
            // Kontrola, zda kategorie není používána v tabulce helpdesk_ticket
            $query = "SELECT COUNT(*) as count FROM helpdesk_ticket WHERE category_id = ?";
            $sql = DBConnection->prepare($query);
            $sql->bind_param("i", $id);
            $result = SQL_SelectRow($sql, MYSQLI_ASSOC);
            
            if ($result["count"] > 0) {
                die(json_encode(Array("result" => false, "message" => "Kategorie nemůže být smazána. Je používána v " . $result["count"] . " požadavku/cích.")));
            }
            
            $sqlResult = SQL_Delete("helpdesk_category", $id, "category_id");

            if ($sqlResult->affected_rows > 0) {
                die(json_encode(Array("result" => true, "message" => "Kategorie byla úspěšně smazána")));
            } else {
                die(json_encode(Array("result" => false, "message" => "Chyba SQL: " . $sqlResult->error)));
            }
        } else {
            die(json_encode(Array("result" => false, "message" => "Chyba vstupu")));
        }
    break;

}




?>