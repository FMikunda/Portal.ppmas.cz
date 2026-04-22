<?php

function HelpdeskGetEMailBodyPlain($emailHash,$textOnly=0){
    GLOBAL $config;
    $path = $config["emlPath"]."/".$emailHash."plain";
    $text = file_get_contents($path);
    $text = str_replace("<pre>","<pre style=\"white-space:pre-wrap\">",$text);
    return $textOnly ==1 ? $text : "<pre class='font-small text-small'>".$text."</pre>";
}

function list_HelpdeskCategories($c = "",$excludeSelected = false){
    $rows = HelpdeskGetCategories();
    foreach($rows as $k){
        if ($excludeSelected==true && $c == $k["category_id"]){
            continue;
        }
        $selected = $c == $k["category_id"] ? "SELECTED" : "";
        echo "<OPTION value=\"".$k["category_id"]."\" ".$selected." data-primarygroup=\"".$k["primary_user_role"]."\">".$k["category_name"]." </OPTION>\n";
    };
}

function list_HelpdeskPriorities($p = ""){
    $rows = HelpdeskGetPriorities();
    foreach($rows as $k){
        $selected = $p == $k["priority_id"] ? "SELECTED" : "";
        echo "<option value='".$k["priority_id"]."' ".$selected." >".$k["priority_name"].":".$k["priority_color"].":".$k["priority_icon"]."</option>";
    };    
}

function list_HelpdeskUserRoles($id,$showAll = 0){
  $query = "SELECT * from user_role WHERE isHelpdesk=1 ORDER BY poradi";
  $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
  echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
  foreach($rows as $k){
    $selected = $id == $k["role_id"] ? "SELECTED" : "";
    echo "<OPTION value=\"".$k["role_id"]."\" ".$selected.">".$k["name"]."</OPTION>\n";
  }
}
function list_HelpdeskUsers($user_id){
    $query = "SELECT u.*, ur.name as 'roleName' from user_role_relationship urr JOIN user_role ur ON ur.role_id=urr.role_id AND ur.isHelpdesk=1 JOIN users u on u.id=urr.user_id AND u.active=1  GROUP by u.id ORDER BY roleName, u.displayName";
    $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
    foreach($rows as $k){
        $selected = $user_id == $k["id"] ? "SELECTED" : "";
        echo "<OPTION value=\"".$k["id"]."\" ".$selected.">".$k["displayName"]."</OPTION>\n";
    }
}

function list_HelpdeskUsers4Role($role_id){
    $query = "SELECT u.* from user_role_relationship urr
                JOIN  users u ON urr.user_id=u.id AND u.active=1    
                WHERE urr.role_id=? GROUP by u.id ORDER BY u.displayName";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$role_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function HelpdeskGetCategories($includeInactive=0){
    $sql_type = $includeInactive==0 ? " WHERE active=1" : "";
    $query = "Select * from helpdesk_category ".$sql_type;
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}



function HelpdeskGetCategoryById($category_id){
    $query = "Select * from helpdesk_category WHERE category_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$category_id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function HelpdeskGetPriorities(){
    $query = "Select * from helpdesk_priority order by priority_id";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}
function HelpdeskGetPriorityById($priority_id){
    $query = "Select * from helpdesk_priority WHERE priority_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$priority_id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function HelpdeskGetAvailableStates($ticket){
    $query = "Select * from helpdesk_state where state_id!=".$ticket["state_id"]." AND allow_changeTo=1 ORDER BY state_id";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function HelpdeskGetStateById($state_id){
    $query = "Select * from helpdesk_state WHERE state_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$state_id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function HelpdeskGetEmailById($id){
    $query = "SELECT i.*,
                   (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'attachmentName',a.name)) from helpdesk_email_attachment a WHERE a.email_id=i.id) as 'attachmentList'
                    FROM helpdesk_email_inbox i 
                    WHERE i.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function HelpdeskGetEmailsToProcess(){
    
    $query = "SELECT i.*, IFNULL(i.processedDateTime,i.receivedDateTime) as 'lastUpdate', s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor', s.unprocessed,
                (Select count(*) from helpdesk_email_attachment a where a.email_id=i.id) as 'attachmentCount',
                (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'attachmentName',a.name)) from helpdesk_email_attachment a WHERE a.email_id=i.id) as 'attachmentList'
                FROM helpdesk_email_inbox i 
                JOIN helpdesk_email_state s ON i.state_id=s.state_id AND s.unprocessed=1
                ORDER BY lastUpdate DESC";
    $sql = DBConnection->prepare($query);
    //$sql->bind_param("ss",$lang,$type);
    return SQL_SelectRows($sql,MYSQLI_BOTH);
}

function HelpdeskGetSimpleTicketById($id){
    $query = "SELECT t.*, p.*, st.*, c.category_name, c.primary_user_role,
                IFNULL(s.address_street, s.name) as subject_name,
                s.name as subject_name_raw,
                s.address_street as subject_address,
                u.displayName as assigned_displayName,
                u.email as assigned_email,
                ou.unit_name,
                ou.usage_type,
                ot.type_name as unit_type
                FROM helpdesk_ticket t 
                JOIN helpdesk_state st ON st.state_id=t.state_id 
                JOIN helpdesk_priority p ON p.priority_id=t.priority_id 
                JOIN helpdesk_category c ON c.category_id=t.category_id
                LEFT JOIN ownership_unit ou ON ou.ownership_unit_id=t.ownership_unit_id
                LEFT JOIN ownership_unit_type ot ON ot.unit_type_id=ou.usage_type
                LEFT JOIN subject s ON s.subject_id=t.subject_id 
                LEFT JOIN users u ON u.id=t.assigned_user_id 
                WHERE t.ticket_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);  
}

function HelpdeskGetUserAssigned2Category($subject_id,$role_id){
    $query = "Select u.* from user_role_relationship urr JOIN users u ON u.id=urr.user_id WHERE urr.subject_id=? AND urr.role_id=? LIMIT 0,1";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("is",$subject_id,$role_id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function HelpdeskGetEmailByMessageId($messageId){
    $query = "SELECT id from helpdesk_email_inbox WHERE messageId=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$messageId);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function HelpdeskSearchPersonByEmail($email){
    $query = "SELECT p.*, s.address_street from persons p JOIN subject s ON s.subject_id=p.subject_id WHERE email LIKE ? GROUP by person_id";
    $sql = DBConnection->prepare($query);
    $stremail = "%".$email."%";
    $sql->bind_param("s",$stremail);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function HelpdeskGetEmailAttachments($email_id){
        $query = "SELECT * from helpdesk_email_attachment WHERE email_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$email_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function HelpdeskGetEmailAttachment($attachment_id){
    $query = "SELECT * from helpdesk_email_attachment WHERE id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$attachment_id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function HelpdeskGetTicketCommunications($ticket_id){
    $query = "SELECT i.id as 'iid', 'delivered' as 'action',i.senderEmail, i.toRecipients, i.subject, i.receivedDateTime, i.subject, i.receivedDateTime as 'processed'
                FROM helpdesk_email_inbox i
                WHERE i.ticket_id=?
             UNION ALL 
                SELECT f.id as 'iid', f.action, f.sender as 'senderEmail', f.toRecipients, f.subject, f.processed as 'receivedDateTime', f.subject, f.processed
                FROM factory_sendmail f 
                join helpdesk_email_inbox i ON i.id=f.item_id AND f.module='helpdesk' AND i.ticket_id=?
                WHERE f.module='helpdesk'
            UNION ALL 
                SELECT f.id as 'iid', f.action, f.sender as 'senderEmail', f.toRecipients, f.subject, f.processed as 'receivedDateTime', f.subject, f.processed
                FROM factory_sendmail f 
                WHERE f.module='helpdesk' AND f.action='ticketresponse' AND f.item_id = ?;
                
                ";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("iii",$ticket_id,$ticket_idm,$ticket_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function HelpdeskSaveEmailPerson($email_id, $person_id){
    $data = Array(
       Array("i","person_id", $person_id)
    );
    $sqlResult = SQL_Update2("helpdesk_email_inbox",$data,"id",$email_id,$idType="i");
    return $sqlResult->error=="" ? true : false;
}

function HelpdeskGetNewTicketFormData(){
    $data = Array();
    $items = Array("id","ownership_person_id","requestorName","requestorPhone","requestorEmail","requestorType","subject_id","ownership_unit_id","unit_type","c","assigned_user_id","p","t","tag","action");
    foreach($items as $item){
        $data[$item] = IsSet($_POST[$item]) ? $_POST[$item] : "";
    }
    return $data;
}


function HelpdeskGetTicketsList($activeOnly=1){
        $resolvedSQL = $activeOnly==1 ? "t.resolved_date IS NULL AND t.state_id!=99" : "t.resolved_date IS NOT NULL AND t.state_id=99";
        $query = "SELECT t.*,p.*,st.*, IFNULL(s.address_street, s.name) as 'subject_name', u.displayName as 'assigned_displayName', c.category_name, ot.type_name as 'unit_type', ou.unit_name, ou.usage_type
                    FROM helpdesk_ticket t 
                    JOIN helpdesk_priority p ON p.priority_id=t.priority_id 
                    JOIN helpdesk_state st ON st.state_id=t.state_id 
                    JOIN helpdesk_category c ON c.category_id=t.category_id
                    LEFT JOIN ownership_unit ou ON ou.ownership_unit_id=t.ownership_unit_id
                    LEFT JOIN ownership_unit_type ot ON ot.unit_type_id=ou.usage_type
                    LEFT JOIN subject s ON s.subject_id=t.subject_id 
                    LEFT JOIN users u ON u.id=t.assigned_user_id 
                    WHERE ".$resolvedSQL;
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function HelpdeskGetMyTicketsList(){
        $query = "SELECT t.*,p.*,st.*, IFNULL(s.address_street, s.name) as 'subject_name', u.displayName as 'assigned_displayName', c.category_name, ot.type_name as 'unit_type', ou.unit_name, ou.usage_type
                    FROM helpdesk_ticket t 
                    JOIN helpdesk_priority p ON p.priority_id=t.priority_id 
                    JOIN helpdesk_state st ON st.state_id=t.state_id 
                    JOIN helpdesk_category c ON c.category_id=t.category_id
                    LEFT JOIN ownership_unit ou ON ou.ownership_unit_id=t.ownership_unit_id
                    LEFT JOIN ownership_unit_type ot ON ot.unit_type_id=ou.usage_type
                    LEFT JOIN subject s ON s.subject_id=t.subject_id 
                    LEFT JOIN users u ON u.id=t.assigned_user_id 
                    WHERE t.assigned_user_id=? AND t.state_id!=99";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$_SESSION["user_id"]);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}


function HelpdeskOtherFilterButtons(){
    $typeUrl = "";
    $others = Array(
             "overdue"=> Array("color"=>"red","name"=>"Propadlé","icon"=>"warning"),
             "expire30d"=> Array("color"=>"orange","name"=>"Konec <30d","icon"=>"calendar"),
             "expire90d"=> Array("color"=>"amber","name"=>"Konec <90d","icon"=>"calendar"),
             "expire1y"=> Array("color"=>"blue","name"=>"Konec <1rok","icon"=>"calendar"),
             "failure"=> Array("color"=>"crimson","name"=>"Jen Závady","icon"=>"tools")
    );

    foreach($others as $k=>$v){
        if (IsSet($_GET[$k])){
            if ($_GET[$k]==1){
                $val ="";
                $color  = $v["color"];
                $name   = $v["name"];
                $icon   = $v["icon"];
                
            }else{
                $val = "1";
                $color  = "gray";
                $name   = $v["name"];
                $icon   = $v["icon"];
            }
        }else{
                $val = "1";
                $color  = "gray";
                $name   = $v["name"];
                $icon   = $v["icon"];
        }
        echo "<div class='cell-2 ml-1 text-center'><button class='fg-white button bg-".$color."' style='width:100px' onClick='window.location.href=\"".$_SERVER["SCRIPT_NAME"]."?".$k."=".$val."".$typeUrl."\"' ><span class='mif-".$icon."'></span> &nbsp;".$name."</button></div>";
    }
}

Function Helpdesk_GetTicketFromEmailSubject($subject){
  $pattern ="/(\[#INC)(\d{8})(\])/";              // Predmet musi obsahovat [#INC-12345678]
  if(preg_match($pattern,$subject,$match)){       // Predmet obsahuje zadany pattern, zisti ID tiketu
    $ticket  = HelpdeskGetSimpleTicketById($match[2]);        // match: 0=cely string, 1=[#INC, 2=cislo, 3=]
    If ($ticket){
		return $ticket;                            // Tiket existuje, vrat data
    }else{
		return false;                                   // zadane cislo tiketu neexistuje
    }
  }else{
    return false;                                    // Predmet neobsahuje pattern
  }
}//end SubjectTicketNumberCheck


function HelpdeskCopyEmailAtttsToTicket($ticket_id,$email_id){
    $attachments = HelpdeskGetEmailAttachments($email_id);
    foreach($attachments as $att){
        $data = Array(
                    Array("i","ticket_id",$ticket_id),
                    Array("s","source","E"),
                    Array("s","displayName",$att["name"]),
                    Array("s","file",$att["file"]),
                    Array("s","contentType",$att["contentType"])
                );
        SQL_Insert("helpdesk_ticket_attachment",$data);
    }
}


function HelpdeskCreateTiket($source,$data){
    if($source=="email"){
        $sourceData = HelpdeskGetEmailById($data["id"]);
    }
    
    $words          = str_word_count($data["t"], 1);
    $issue_preview  = implode(" ",array_slice($words, 0, 25));

    $insertData = Array(
                Array("i","assigned_user_id", $data["assigned_user_id"]),
                Array("i","category_id"     , $data["c"]),
                Array("i","priority_id"     , $data["p"]),
                Array("s","issue_text"      , $data["t"]),
                Array("s","issue_preview"   , $issue_preview),
                Array("s","requestor_name"  , $data["requestorName"]),
                Array("s","requestor_phone" , $data["requestorPhone"]),
                Array("s","requestor_email" , $data["requestorEmail"]),
                Array("s","requestor_type"  , $data["requestorType"]),
            );
    If (@$data["ownership_person_id"]!=""){
        array_push($insertData,Array("i","ownership_person_id",$data["ownership_person_id"]));
    }
    if ($data["subject_id"]>0){
        array_push($insertData,Array("i","subject_id",$data["subject_id"]));
    }
    if ($data["ownership_unit_id"]>0){
        array_push($insertData,Array("i","ownership_unit_id",$data["ownership_unit_id"]));
    }
    return SQL_Insert("helpdesk_ticket",$insertData); 
}

function HelpdeskListPersonsBySubject($subject_id){
    $query = "SELECT p.*, IFNULL(s.address_street,s.name) as 'subjectName' from persons p 
                JOIN subject s ON s.subject_id=p.subject_id 
                WHERE p.ownership_group_id>0 AND p.subject_id=? GROUP BY p.person_id ORDER BY p.name";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$subject_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function HelpdeskGetTicketAttachments($ticket_id){
    $query = "SELECT * from helpdesk_ticket_attachment WHERE ticket_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$ticket_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function HelpdeskgetTicketAttachmentById($attachment_id){
    $query = "SELECT * from helpdesk_ticket_attachment WHERE attachment_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$attachment_id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function HelpdeskGetNoteTypes(){
    return [
        1 => ['note_name' => 'Požadavek vytvořen', 'note_color' => 'green', 'note_icon' => 'star-empty', 'visible_owner' => 1],
        2 => ['note_name' => 'Změna stavu', 'note_color' => 'orange', 'note_icon' => 'cogs', 'visible_owner' => 1],
        3 => ['note_name' => 'Email doručen', 'note_color' => 'amber', 'note_icon' => 'mail', 'visible_owner' => 1],
        4 => ['note_name' => 'Email odeslán', 'note_color' => 'amber', 'note_icon' => 'mail-read', 'visible_owner' => 1],
        5 => ['note_name' => 'Příchozí hovor', 'note_color' => 'amber', 'note_icon' => 'phone-in-talk', 'visible_owner' => 1],
        6 => ['note_name' => 'Požadavek z Klientské zóny', 'note_color' => 'amber', 'note_icon' => 'clipboard', 'visible_owner' => 1],
        7 => ['note_name' => 'Změna priority', 'note_color' => 'orange', 'note_icon' => 'warning', 'visible_owner' => 1],
        8 => ['note_name' => 'Změna kategorie', 'note_color' => 'orange', 'note_icon' => 'folder-open-2', 'visible_owner' => 1],
        9 => ['note_name' => 'Nová příloha', 'note_color' => 'amber', 'note_icon' => 'attachment', 'visible_owner' => 1],
        10 => ['note_name' => 'Změna řešitele požadavku', 'note_color' => 'orange', 'note_icon' => 'tree', 'visible_owner' => 1]
    ];
}

function HelpdeskGetNoteType($note_type_id){
    $types = HelpdeskGetNoteTypes();
    return isset($types[$note_type_id]) ? $types[$note_type_id] : null;
}

function HelpdeskAddTicketNote($ticket_id,$text,$note_type_id){
    $data = Array(
        Array("i","ticket_id",$ticket_id),
        Array("s","note_text",$text),
        Array("i","note_type_id",$note_type_id),
        Array("s","createdByName",$_SESSION["displayName"] )
    );
    return SQL_Insert("helpdesk_ticket_note",$data);
}

function HelpdeskGetTicketNotes($ticket_id){
    $query = "SELECT n.*, nt.note_name, nt.note_color, nt.note_icon FROM helpdesk_ticket_note n JOIN helpdesk_note_type nt ON nt.note_type_id=n.note_type_id WHERE n.ticket_id=? ORDER BY created DESC";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$ticket_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}
function HelpdeskUpateLastUpdate($ticket_id){
    $data = Array(
        Array("s","last_update",date("Y-m-d H:i:s"))
    );
    return SQL_Update2("helpdesk_ticket",$data,"ticket_id",$ticket_id,"i");
}


?>