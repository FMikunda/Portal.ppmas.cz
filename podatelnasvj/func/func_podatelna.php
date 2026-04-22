<?php



function PodatelnaSvjGetEmails($filter, $perpage,$limit){
    
    $filter = Array(  
        Array("i.stav","=","10","s","AND"),
    );

    if (is_array($filter) && count($filter)>0){
        $sqlCondition = Array();
        $bindParam = Array();
        $valueTypes = "";
        foreach($filter as $key=>$val){
            $sqlCondition[$val[4]][]["condition"] = $val[0]." ".$val[1]." ? ";
            $sqlCondition[$val[4]][]["type"] = $val[3];
            $sqlCondition[$val[4]][]["value"] = $val[2];
            $valueTypes .= $val[3];
            $values[] = $val[2];
        }
    }
    echo "<pre>";
    var_dump($sqlCondition);

    die();
    
    $query = "SELECT i.*,s.name as 'stavName', s.icon as 'stavIcon', s.color as 'stavColor',
                (Select count(*) from podatelna_svj_email_attachment a where a.emailId=i.id) as 'attachmentCount',
                (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'stav',a.stav,'name',s.name,'color',s.color,'colorText',s.colorText,'icon',s.icon)) from podatelna_svj_email_attachment a JOIN podatelna_svj_email_attachment_state s ON s.id=a.stav WHERE a.emailId=i.id) as 'attachmentList'
                FROM podatelna_svj_email_inbox i JOIN podatelna_svj_email_stav s ON i.stav=s.id";
    $sql = DBConnection->prepare($query);
    //$sql->bind_param("ss",$lang,$type);
    return SQL_SelectRows($sql,MYSQLI_BOTH);
}

function PodatelnaSvjGetEmailsToProcess(){
    
    $query = "SELECT i.*, IFNULL(i.processedDateTime,i.receivedDateTime) as 'lastUpdate', s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor',s.waitingResponse as 'stateWaitingResponse', s.unprocessed,
                (Select count(*) from podatelna_svj_email_attachment a where a.emailId=i.id) as 'attachmentCount',
                (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'type',a.type,'name',t.name,'color',t.color,'colorText',t.colorText,'icon',t.icon)) from podatelna_svj_email_attachment a JOIN podatelna_svj_email_attachment_type t ON t.id=a.type WHERE a.emailId=i.id) as 'attachmentList'
                FROM podatelna_svj_email_inbox i 
                JOIN podatelna_svj_email_state s ON i.state=s.id AND s.unprocessed=1
                ORDER BY lastUpdate DESC";
    $sql = DBConnection->prepare($query);
    //$sql->bind_param("ss",$lang,$type);
    return SQL_SelectRows($sql,MYSQLI_BOTH);
}




function PodatelnaSvjGetEmailsProcessed(){
    
    $query = "SELECT i.*,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor',s.waitingResponse, s.unprocessed,
                (Select count(*) from podatelna_svj_email_attachment a where a.emailId=i.id) as 'attachmentCount',
                (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'type',a.type,'name',t.name,'color',t.color,'colorText',t.colorText,'icon',t.icon)) from podatelna_svj_email_attachment a JOIN podatelna_svj_email_attachment_type t ON t.id=a.type WHERE a.emailId=i.id) as 'attachmentList'
                FROM podatelna_svj_email_inbox i 
                JOIN podatelna_svj_email_state s ON i.state=s.id AND s.unprocessed=0
                ORDER BY receivedDateTime DESC";
    $sql = DBConnection->prepare($query);
    //$sql->bind_param("ss",$lang,$type);
    return SQL_SelectRows($sql,MYSQLI_BOTH);
}



function PodatelnaSvjGetDraftList($page,$limit){
    $filter = PodatelnaSvjFilterGetQuery("i");
    $subject_limit              = $_SESSION["role"]=="spravce" ? " AND s.subject_id IN (".$_SESSION["permissions"]["invoice_approver"].")" : "";
    // Pokud hledame konkretniho spravce, vynechame vlastni nastaveni (Pokud je spravce + admin)
    if (count($filter["condition"])>0){
        $sqlSpravceCondition    = "";
        $sqlCondition           = " AND ".join(" AND ",$filter["condition"]);
    }else{
        $sqlSpravceCondition    = array_key_exists("spravce",$_SESSION["permissions"]) ? " AND i.subject_id IN (".$_SESSION["permissions"]["spravce"].")" : "";
        $sqlCondition           = "";
    }
    //$sqlCondition = count($filter["condition"])>0 ? " AND ".join(" AND ",$filter["condition"]) : "";

    $query = "SELECT i.id,i.draftId, i.totalAmount, CONCAT(FORMAT(i.totalAmount,2,'cs_CZ'),' Kč') as 'ftotalAmount', i.variableSymbol, i.invoiceDate, 
                    date_format(i.invoiceDate,'%d.%c.%Y') as 'finvoiceDate', i.dueDate, date_format(i.dueDate,'%d.%c.%Y') as 'fdueDate',
                    IFNULL(s.address_street,s.name) as 'subjectName',t.typName, d.name as 'druhName', i.vendorId, su.name as 'vendorName',
                     a.attachment_id, a.email_id, i.draftProcessedBy, i.approverName, i.lastUpdate, ea.processedBy as 'attProcessedBy'
                    FROM podatelna_svj_invoice i 
                    JOIN podatelna_svj_invoice_attachment a ON a.invoice_id=i.id AND a.isPrimary=1
                    LEFT JOIN podatelna_svj_email_attachment ea ON ea.id=a.attachment_id
                    LEFT JOIN podatelna_svj_invoice_druh d ON d.id=i.druh_id 
                    LEFT JOIN podatelna_svj_invoice_typ t ON t.typId=i.typId 
                    JOIN subject s ON s.subject_id=i.subject_id  ".$subject_limit."
                    LEFT JOIN supplier su ON su.supplier_id=i.vendorId 
                    WHERE i.draftComplete=1 AND i.faktura_id IS NULL ".$sqlSpravceCondition." ".$sqlCondition."
                    ORDER BY i.lastUpdate DESC";
    $sql = DBConnection->prepare($query);
    if (count($filter["values"])>0){
        $param =  join("",$filter["valueTypes"]);
        $sql->bind_param(join("",$filter["valueTypes"]), ...$filter["values"]);
    }
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function PodatelnaSvjGetAttachmentsToProcess(){

    $filter = PodatelnaSvjFilterGetQuery("a");
    $sqlCondition = count($filter["condition"])>0 ? " AND ".join(" AND ",$filter["condition"]) : "";

    
    $query = "SELECT a.id,a.emailId,a.state,a.type, a.name as 'attachmentFileName', a.contentType, s.name as 'stateName',s.icon as 'stateIcon', s.color as 'stateColor', s.allowManual,
                    t.name as 'typeName', t.icon as 'typeIcon', t.colortext as 'typeColorText', i.senderEmail, i.subject, i.bodyPreview, i.receivedDateTime,
                    r.statusCode as 'requestStatusCode', r.response as 'requestResponse',timestampdiff(MINUTE,r.created,NOW()) as 'requestAge', 
                    IF(timestampdiff(MINUTE,r.created,NOW())>10 AND r.responseDateTime IS NULL,1,0) as 'requestDelayed', a.pages, a.processedDateTime, a.processedBy, a.note
                FROM podatelna_svj_email_attachment a
                JOIN podatelna_svj_email_attachment_type t ON a.type=t.id AND t.processAtt=1
                JOIN podatelna_svj_email_attachment_state s ON s.id=a.state
                JOIN podatelna_svj_email_inbox i ON a.emailId=i.id
                LEFT JOIN podatelna_svj_invoice_extract_request r ON r.id=a.requestId
                WHERE a.state<99 ".$sqlCondition." 
                ORDER BY processedDateTime DESC";

    $sql = DBConnection->prepare($query);
    if (count($filter["values"])>0){
        $sql->bind_param(join("",$filter["valueTypes"]), ...$filter["values"]);
    }
    return SQL_SelectRows($sql,MYSQLI_BOTH);
}
function PodatelnaSvjFilterGetQuery($prefix=""){
    $filter = Array(    "state"         =>Array("field"=>"state",       "type"=>"i","operand"=>"="),
                        "processedBy"   =>Array("field"=>"processedBy", "type"=>"s","operand"=>"="),
                        "approver"      =>Array("field"=>"approver",    "type"=>"i","operand"=>"="),
                    );
    $values = $valueTypes = $condition = Array();
    parse_str($_SERVER["QUERY_STRING"], $arguments);
    $prefix = $prefix=="" ? "" : $prefix.".";
    foreach($arguments as $name => $value){
        if (array_key_exists($name,$filter)){
            $valueList      = explode("|",$value);
            $value          = @count($valueList)==2 ? $valueList[0] : $value;
            $condition[]    = $prefix."".$filter[$name]["field"]. ' '.$filter[$name]["operand"].' ?';
            $values[]       = $filter[$name]["operand"] == "LIKE" ? "%".$value."%" : $value;
            $valueTypes[]   = $filter[$name]["type"];
        }
    }
    return Array("values"=>$values,"condition"=>$condition,"valueTypes"=>$valueTypes);
}

function PodatelnaSvjShowFilterTags(){
    $allowed = Array("state","processedBy","approver","subject_id","toProcess");
    $nameList = Array("state"=>"Stav","processedBy"=>"Zpracovatel","approver"=>"Schvalovatel","toProcess"=>"Faktury ke zpracování");
    parse_str($_SERVER["QUERY_STRING"], $arguments);
    foreach($arguments as $name =>$value){
        $tmparg = $arguments;
        $valueList = explode("|",$value);
        $showValue = count($valueList)==2 ? $valueList[1] : $value;
        if (in_array($name,$allowed)){
            unset($tmparg[$name]);
            echo "<code class=' place-left ml-1 bg-lightPink fg-white'><strong>".$nameList[$name]."</strong> = ".$showValue." <a href=\"".$_SERVER["SCRIPT_NAME"]."?".http_build_query($tmparg)."\"><span class='ml-1 mif-cancel fg-red'></span></a></code>";
        }
    }
}

// Stara funkce - funguje s Datatables ServerSide
function PodatelnaSvjFilterQueryServerSide($cols){
    $values = $valueTypes = $condition = Array();
    foreach($_GET["columns"] as $k=>$v){
        if (array_key_exists($v["name"],$cols)){
            if ($v["searchable"] == "true" && $v["search"]["value"]!=""){
                $valueTypes[] = $cols[($v["data"])]["type"];
                if(array_key_exists("convert",$cols[($v["data"])])){
                    if ($cols[($v["data"])]["convert"]=="date"){
                        $value = DateTime::createFromFormat('d.m.Y', $v["search"]["value"])->format("Y-m-d");
                    }
                }else{
                    $value = $v["search"]["value"];
                }
            
                $condition[] = '' . $cols[($v['data'])]["field"]. ' '. $cols[($v["data"])]["operand"] .' ?';
                $values[] = $cols[($v["data"])]["operand"] == "LIKE" ? "%".$value."%" : $value;
            }
        }
    }

     $r =  Array("values"=>$values,"condition"=>$condition,"valueTypes"=>$valueTypes);
     return $r;
}

function PodatelnaSvjGetCounter($item){
    $query = "Select rowcount from podatelna_svj_counter WHERE item='".$item."'";
     $sql = DBConnection->prepare($query);
     return SQL_SelectValue($sql);
}

function PodatelnaSvjLimitSubjectView($prefix = "i"){
    // Prida do query limit zobrazeni na prirazene objekty
    // Tyto role uvidi jenom objekty, ktere ma prirazene
    $showOnlyArray = Array("spravce","ucetni");
    $showOnlyFirst = true;
    $sqlShowOnlyCondition = "";
    if (@$_SESSION["role"]==""){
        foreach ($showOnlyArray as $role){
            if (array_key_exists($role,$_SESSION["permissions"])){
                $sqlShowOnlyCondition .= ($showOnlyFirst==true) ? "AND (".$prefix.".subject_id IN (".$_SESSION["permissions"][$role].")" : " OR ".$prefix.".subject_id IN (".$_SESSION["permissions"][$role].")";
                $showOnlyFirst = false;
            }
        }
    }
    $sqlShowOnlyCondition .= ($showOnlyFirst==false) ? ")" : "";
    return $sqlShowOnlyCondition;
}

function PodatelnaSvjGetInvoiceList(){

    $filter = PodatelnaSvjFilterGetQuery("i");
    $sqlCondition = count($filter["condition"])>0 ? " AND ".join(" AND ",$filter["condition"]) : "";
    $sqltoProcessOnlyState      = IsSet($_GET["toProcess"]) && $_GET["toProcess"]==1 ? " AND st.waitingForApprover=1" : "";
    $sqltoProcessOnlyApprover   = IsSet($_GET["toProcess"]) && $_GET["toProcess"]==1 ? " AND i.approver=".$_SESSION["user_id"] : "";

    $sqlShowOnlyCondition = PodatelnaSvjLimitSubjectView();
    
    $query = "SELECT i.id,i.faktura_id,i.druh_id,i.subject_id,i.fiscalYear,i.state,i.totalAmount, CONCAT(FORMAT(i.totalAmount,2,'cs_CZ'),' Kč') as 'ftotalAmount', 
                        i.variableSymbol as 'vs', i.invoiceDate, date_format(i.invoiceDate,'%d.%c.%Y') as 'finvoiceDate', i.dueDate, date_format(i.dueDate,'%d.%c.%Y') as 'fdueDate',
                        IFNULL(s.address_street,s.name) as 'subjectName',t.typName, d.name as 'druhName', i.vendorId,st.stavName,st.stavColor,
                        st.stavIcon, a.attachment_id as 'att_id',  a.email_id,i.approver,i.lastUpdate,st.allowApprovalReset as 'aclAprReset', s.newpodsvj
                    FROM podatelna_svj_invoice i 
                         JOIN podatelna_svj_invoice_stav st ON st.id=i.state ".$sqltoProcessOnlyState."
                         JOIN podatelna_svj_invoice_attachment a ON a.invoice_id=i.id AND a.isPrimary=1
                    LEFT JOIN podatelna_svj_invoice_druh d ON d.id=i.druh_id 
                    LEFT JOIN podatelna_svj_invoice_typ t ON t.typId=i.typId 
                    LEFT JOIN subject s ON s.subject_id=i.subject_id 
                    WHERE i.faktura_id IS NOT NULL ".$sqlCondition." ".$sqltoProcessOnlyApprover." ".$sqlShowOnlyCondition ."
                    ORDER BY lastUpdate desc";
$sql = DBConnection->prepare($query);
    if (count($filter["values"])>0){
        $sql->bind_param(join("",$filter["valueTypes"]), ...$filter["values"]);
    }
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}


function PodatelnaSvjFilterQuery2($cols){
    $values = $valueTypes = $condition = Array();
    foreach($_GET as $k=>$v){
        //echo $k."-".$v;
        if ($v=="") continue;
        //echo "- OK";
        if (array_key_exists($k,$cols)){
            //echo " - OK ";
                $valueTypes[] = $cols[$k]["type"];
                if(array_key_exists("convert",$cols[$k])){
                    if ($cols[$k]["convert"]=="date"){
                        $value = DateTime::createFromFormat('d.m.Y', $v)->format("Y-m-d");
                    }
                }else{
                    $value = $v;
                }
            
                $condition[] = '' . $cols[$k]["field"]. ' '. $cols[$k]["operand"] .' ?';
                $values[] = $cols[$k]["operand"] == "LIKE" ? "%".$value."%" : $value;
        }
        //echo "<br/>";
   }

    $r =  Array("values"=>$values,"condition"=>$condition,"valueTypes"=>$valueTypes);
    return $r;
}
function PodatelnaSvjGetInvoiceSearchList($page,$limit){
    $cols = Array(
        "subject_id"=>Array("field"=>"i.subject_id","type"=>"i","operand"=>"="),
        "state"=>Array("field"=>"i.state","type"=>"i","operand"=>"="),
        "vendorId"=>Array("field"=>"i.vendorId","type"=>"i","operand"=>"="),
        "vs"=>Array("field"=>"i.variableSymbol","type"=>"s","operand"=>"LIKE"),
        "druh_id"=>Array("field"=>"i.druh_id","type"=>"i","operand"=>"="),
        "fiscalYear"=>Array("field"=>"i.fiscalYear","type"=>"i","operand"=>"="),
        "finvoiceDateFrom"=>Array("field"=>"i.invoiceDate","type"=>"s","convert"=>"date","operand"=>">="),
        "finvoiceDateTill"=>Array("field"=>"i.invoiceDate","type"=>"s","convert"=>"date","operand"=>"<="),
        "finvoiceDueDateFrom"=>Array("field"=>"i.dueDate","type"=>"s","convert"=>"date","operand"=>">="),
        "finvoiceDueDateTill"=>Array("field"=>"i.dueDate","type"=>"s","convert"=>"date","operand"=>"<=")
    );
    $filter = PodatelnaSvjFilterQuery2($cols);
    $sqlCondition = count($filter["condition"])>0 ? " AND ".join(" AND ",$filter["condition"]) : "";
    $sqlShowOnlyCondition = PodatelnaSvjLimitSubjectView();

    $query = "SELECT i.id,i.faktura_id,i.draftId,i.druh_id,i.subject_id,i.fiscalYear,i.state,i.totalAmount, CONCAT(FORMAT(i.totalAmount,2,'cs_CZ'),' Kč') as 'ftotalAmount', 
                        i.variableSymbol as 'vs', i.invoiceDate, i.dueDate,
                        t.typName, d.name as 'druhName', i.vendorId, a.attachment_id as 'att_id',  a.email_id,i.approver,i.lastUpdate,st.allowApprovalReset as 'aclAprReset'
                    FROM podatelna_svj_invoice i 
                         JOIN podatelna_svj_invoice_stav st ON st.id=i.state
                         JOIN podatelna_svj_invoice_attachment a ON a.invoice_id=i.id AND a.isPrimary=1
                    LEFT JOIN podatelna_svj_invoice_druh d ON d.id=i.druh_id 
                    LEFT JOIN podatelna_svj_invoice_typ t ON t.typId=i.typId 
                    WHERE 1=1 ".$sqlCondition." ".$sqlShowOnlyCondition;
                    
    //echo $query."<pre>";
    //var_dump($filter);
    //mysqli_report(MYSQLI_REPORT_ALL);
    $sql = DBConnection->prepare($query);
    if (count($filter["values"])>0){
        $sql->bind_param(join("",$filter["valueTypes"]), ...$filter["values"]);
    }
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function PodatelnaSvjGetInvoiceCount(){
    $cols = Array(
        "subject_id"=>Array(    "field"=>"i.subject_id",    "type"=>"i","operand"=>"="),
        "state"=>Array(         "field"=>"i.state",         "type"=>"i","operand"=>"="),
        "vendorId"=>Array(      "field"=>"i.vendorId",      "type"=>"i","operand"=>"="),
        "variableSymbol"=>Array("field"=>"i.variableSymbol","type"=>"s","operand"=>"LIKE"),
        "druh_id"=>Array(       "field"=>"i.druh_id",       "type"=>"i","operand"=>"="),
        "fiscalYear"=>Array(    "field"=>"i.fiscalYear",    "type"=>"i","operand"=>"="),
        "finvoiceDate"=>Array(  "field"=>"i.invoiceDate",   "type"=>"s","convert"=>"date","operand"=>"="),
        "fdueDate"=>Array(      "field"=>"i.dueDate",       "type"=>"s","convert"=>"date","operand"=>"=")
    );
    
    $filter = PodatelnaSvjFilterQuery2($cols);
    $sqlCondition = count($filter["condition"])>0 ? " AND ".join(" AND ",$filter["condition"]) : "";
    $sqlShowOnlyCondition = PodatelnaSvjLimitSubjectView();

    $query = "SELECT count(i.id)
                FROM podatelna_svj_invoice i 
                WHERE 1=1 ".$sqlCondition." ".$sqlShowOnlyCondition;
    $sql = DBConnection->prepare($query);
    if (count($filter["values"])>0){
        $sql->bind_param(join("",$filter["valueTypes"]), ...$filter["values"]);
    }
    return SQL_SelectValue($sql);
}

function PodatelnaSvjGetInvoiceApproverBySubjectId($subject_id){
    $query = "Select s.invoice_approver from subject s JOIN users u ON u.id=s.invoice_approver WHERE s.subject_id=".$subject_id;
    $sql = DBConnection->prepare($query);
    return SQL_SelectValue($sql);
}


function PodatelnaSvjGetEmailByAttachmentId($id){
    
    $query = "SELECT i.*,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor',s.waitingResponse, s.unprocessed,
                   (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'attachmentName',a.name,'state',a.state,'name',s.name,'color',s.color,'icon',s.icon)) from podatelna_svj_email_attachment a JOIN podatelna_svj_email_attachment_state s ON s.id=a.state WHERE a.emailId=i.id) as 'attachmentList'
                    FROM podatelna_svj_email_attachment a
                    JOIN podatelna_svj_email_inbox i ON i.id=a.emailId
                    JOIN podatelna_svj_email_state s ON s.id=i.state
                    WHERE a.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function PodatelnaSvjGetEmailByMessageId($messageId){
    $query = "SELECT id from podatelna_svj_email_inbox WHERE messageId=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$messageId);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}


function PodatelnaSvjGetEmail($id){
    
    $query = "SELECT i.*,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor',s.waitingResponse, s.unprocessed,
                   (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'attachmentName',a.name,'state',a.state,'name',s.name,'color',s.color,'icon',s.icon)) from podatelna_svj_email_attachment a JOIN podatelna_svj_email_attachment_state s ON s.id=a.state WHERE a.emailId=i.id) as 'attachmentList'
                    FROM podatelna_svj_email_inbox i 
                    JOIN podatelna_svj_email_state s ON s.id=i.state
                    WHERE i.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function PodatelnaSvjGetEmailAttachments($id){
    
    $query = "SELECT a.*,t.name as 'typeName', t.icon as 'typeIcon', t.color as 'typeColor',t.colorText as 'typeColorText' ,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor', a.invoiceId
                FROM podatelna_svj_email_attachment a 
                JOIN podatelna_svj_email_attachment_type t ON a.type=t.id
                LEFT JOIN podatelna_svj_email_attachment_state s ON a.state=s.id
                WHERE a.emailId=? order by a.type";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRows($sql,MYSQLI_BOTH);
}


function PodatelnaSvjGetEmailsWaitingApproval(){
    
    $query = "SELECT i.* FROM podatelna_svj_email_inbox i WHERE i.state=22 OR i.state=20";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function PodatelnaSvjGetEmailsWaitingIncorrectInvoice(){
    
    $query = "SELECT i.* FROM podatelna_svj_email_inbox i WHERE i.state=30 OR i.state=31";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function PodatelnaSvjGetEmailAttachmentById($id){
    
    $query = "SELECT a.*,t.name as 'typeName', t.icon as 'typeIcon', t.color as 'typeColor',t.colorText as 'typeColorText' ,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor', s.allowManual as 'stateAllowManual',
                (SELECT count(id) from podatelna_svj_invoice_attachment ia WHERE ia.attachment_id=a.id group by ia.attachment_id) as 'attInUse'
                    FROM podatelna_svj_email_attachment a 
                    JOIN podatelna_svj_email_attachment_type t ON a.type=t.id
                    LEFT JOIN podatelna_svj_email_attachment_state s ON a.state=s.id
                    WHERE a.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}
function PodatelnaSvjGetEmailAttachmentByInvoiceId($id){
    
    $query = "SELECT a.*,t.name as 'typeName', t.icon as 'typeIcon', t.color as 'typeColor',t.colorText as 'typeColorText' ,s.name as 'stateName', s.icon as 'stateIcon', s.color as 'stateColor'
                    FROM podatelna_svj_email_attachment a 
                    JOIN podatelna_svj_email_attachment_type t ON a.type=t.id
                    LEFT JOIN podatelna_svj_email_attachment_state s ON a.state=s.id
                    WHERE a.invoiceId=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}

function PodatelnaSvjGetAttachmentsForPowerAutomate($limit = 1){
    
    $query = "SELECT a.id, i.senderEmail, a.file, a.name, a.contentType, a.pages, a.state
                FROM podatelna_svj_email_attachment a
                JOIN podatelna_svj_email_attachment_state s ON s.id=a.state AND s.waitingSend=1
                JOIN podatelna_svj_email_inbox i ON a.emailId=i.id 
                ORDER BY a.state LIMIT 0,".$limit;
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_BOTH);
}




function PodatelnaSvjGetAttachmentOptionsById($id){
    $att = PodatelnaSvjGetEmailAttachmentById($id);
    PodatelnaSvjGetAttachmentOptions($att);
}

function PodatelnaSvjGetAttachmentOptions($att){
$options = Array();
    if (is_array($att)){
        if ($att["attInUse"]>0){
            // zadna akce neni k dispozici
        }else{
            if ($att["state"]!=99){
                if ($att["contentType"] =="application/octet-stream" || $att["contentType"] =="application/pdf"){
                    $options["auto"]=1;
                    $options["manual"]=1;
                    $options["keep"]=1;
                    $options["ignore"]=1;
                }else{
                    $options["manual"]=1;
                    $options["keep"]=1;
                    $options["ignore"]=1;
                }
            }
        }
        $options["showStatus"] = $att["type"]==10 ? "" : "<h3 class='mt-1 fg-".$att["typeColorText"]." text-light'><span class='icon mif-".$att["typeIcon"]." '></span> ".$att["typeName"]."<h3>" ;
    }
    return $options;
}
function PodatelnaSvjGetEmailsToConvert(){
    $query = "Select * from podatelna_svj_email_inbox WHERE state=21 LIMIT 0,5";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

function PodatelnaSvjGetEmailsToReply(){
    $query = "Select * from podatelna_svj_email_reply WHERE processed IS NULL LIMIT 0,5";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

function PodatelnaSvjGetEmailUnprocessedAttachments($email_id){
    $query = "SELECT IFNULL(count,0) as 'count' FROM (Select count(*) as 'count' from podatelna_svj_email_attachment a WHERE a.emailId=? and a.type=10) as a;";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$email_id);
    return SQL_SelectValue($sql);

}

function PodatelnaSvjGetStats(){
    $stats = Array();
    $query = "SELECT count(id) from podatelna_svj_email_inbox WHERE state=10";
    $sql = DBConnection->prepare($query);
    $stats["emails"] = SQL_SelectValue($sql);

    $query = "SELECT count(a.id) from podatelna_svj_email_attachment a JOIN podatelna_svj_email_attachment_state s ON s.id=a.state AND s.allowManual=1";
    $sql = DBConnection->prepare($query);
    $stats["attachments"] = SQL_SelectValue($sql);
return $stats;
}



function PodatelnaSvjCreateExtractRequestByEmailId($emailId,$type){
    $insertData = Array(Array("s","requestType",$type), Array("i","email_id",$emailId));
    $insertResult = SQL_Insert("podatelna_svj_invoice_extract_request",$insertData);
    return $insertResult->insert_id;
}

function PodatelnaSvjCreateExtractRequest($attachmentId,$type,$extractModel = null){
    $insertData = Array(Array("s","extractModel",$extractModel),Array("s","requestType",$type), Array("i","attachmentId",$attachmentId));
    $insertResult = SQL_Insert("podatelna_svj_invoice_extract_request",$insertData);
    if ($insertResult->error==""){
        $updateData = Array(Array("i","requestId",$insertResult->insert_id));
        $updateResult = SQL_Update("podatelna_svj_email_attachment",$attachmentId,$updateData);
    }
    return $insertResult->insert_id;
}

function PodatelnaSvjGetParsedDataForExtractRequest($request_id){
    $query = "SELECT d.customerId, d.supplier_id, d.vendorId,r1.id 
                FROM `podatelna_svj_invoice_extract_request` r 
                JOIN podatelna_svj_invoice_extract_request r1 ON r1.attachmentId=r.attachmentId AND r1.requestType='parseInvoice'
                JOIN podatelna_svj_invoice_extract_data d ON d.requestId=r1.id
                AND r.id=? ORDER BY r1.id DESC LIMIT 0,1";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$request_id);
    return SQL_SelectRow($sql);
}

function PodatelnaSvjUpdateExtractRequest($requestId,$result,$attachmentId = null){
    // Aktualizace pozadavku
    $updateData = Array( Array("s","processedDateTime",date("Y-m-d H:i:s")),   Array("i","statusCode",$result["code"]),   Array("s","response",$result["message"]) );
    $updateResult = SQL_Update("podatelna_svj_invoice_extract_request",$requestId,$updateData);

    //Aktualizace prilohy
    if ($attachmentId !=null || $arrachmentId==""){
        $updateData = Array(    Array("i","state",$result["state"]),   Array("i","requestId",$requestId));
        $updateResult = SQL_Update("podatelna_svj_email_attachment",$attachmentId,$updateData);
    }
}

function PodatelnaSvjGetInvoiceExtractRequestById($id){
    $query = "SELECT * from podatelna_svj_invoice_extract_request WHERE id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}

function PodatelnaSvjGetVendorsToMatch(){
    $query = "SELECT s.supplier_id, s.ic,s.dic,s.name,s.extractModel,m.zalohyModel,m.zalohyText 
                FROM supplier s 
                JOIN supplier_extractmodel m ON m.model=s.extractModel
                WHERE s.active=1";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function PodatelnaSvjGetInvoiceExractData($id){
    
    $query = "SELECT r.statusCode, r.response ,d.* 
                FROM podatelna_svj_invoice_extract_request r 
                LEFT JOIN podatelna_svj_invoice_extract_data d ON d.requestId=r.id 
                WHERE r.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}

function PodatelnaSvjGetSupplierExtractModel($model){
    $query = "Select * from supplier_extractmodel where model=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$model);
    return SQL_SelectRow($sql);
}


function PodatelnaSvjGetExtractScore($score){
    global $podatelnaSvj;
    foreach ($podatelnaSvj["extractScoreTable"]  as $k=>$v){
        if ($score*100 >= $k){
            return $podatelnaSvj["extractScoreTable"][$k];
        }
    }
    // Pokud neni score vyssi nez definovane, vrat nejhorsi moznost
    return end($podatelnaSvj["extractScoreTable"]);
     
}

function PodatelnaSvjInvoiceExtractSubjectLookup($customerId){
    
    $query = "SELECT subject_id from subject WHERE id_num LIKE ?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$customerId);
    return SQL_SelectRow($sql);
}


Function PodatelnaSvjGetListDruh($id,$showAll = 0){
    $query = "Select * from podatelna_svj_invoice_druh ORDER BY poradi";
    $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
    echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
    foreach($rows as $k){
      $selected = (string)$id == (string)$k["id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["id"]."\" ".$selected.">".$k["name"]."</OPTION>\n";
    }
  }
  
  Function PodatelnaSvjGetListTyp($id,$showAll = 0){
    $query = "Select * from podatelna_svj_invoice_typ ORDER BY poradi";
    $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
    echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
    foreach($rows as $k){
      $selected = $id == $k["typId"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["typId"]."\" ".$selected.">".$k["typName"]."</OPTION>\n";
    }
  }

  Function PodatelnaSvjGetListState($id,$showAll = 0){
    $query = "Select * from podatelna_svj_invoice_stav ORDER BY id";
    $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
    echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
    foreach($rows as $k){
      $selected = $id == $k["id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["id"]."\" ".$selected.">".$k["stavName"]."</OPTION>\n";
    }
  }

function PodatelnaSvjGetListSubjects($id,$showAll = 0){
    $whereSubject = PodatelnaSvjLimitSubjectView("s");
    $query = "SELECT s.subject_id,IFNULL(s.address_street,s.name) as 'name',s.id_num, s.internal_id FROM subject s WHERE s. active=1 ".$whereSubject."  ORDER BY name";
    $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
    echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
    foreach($rows as $k){
      $ic = $k["id_num"]=="NULL" ? "" : "(IČ:".$k["id_num"].")";
      $selected = $id == $k["subject_id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["subject_id"]."\" ".$selected.">".$k["name"]." ".$ic."</OPTION>\n";
    }
}

function PodatelnaSvjGetListApprovers($id,$showAll = 0){
    $query = "SELECT DISTINCT(u.id), u.displayName FROM subject s JOIN users u ON u.id=s.invoice_approver ORDER BY u.displayName;";
    $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
    echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
    foreach($rows as $k){
      $selected = $id == $k["id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["id"]."\" ".$selected.">".$k["displayName"]."</OPTION>\n";
    }
}


function PodatelnaSvjGetListVendors($ic,$showAll = 0){
    $query = "SELECT ic,name FROM supplier WHERE active=1 ORDER BY name ";
    $rows = SQL_SelectRowsByQuery($query,MYSQLI_ASSOC);
    echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
    foreach($rows as $k){
        $selected = $ic == $k["ic"] ? "SELECTED" : "";
        echo "<OPTION value=\"".$k["ic"]."\" ".$selected.">".$k["name"]." (IC: ".$k["ic"].")</OPTION>\n";
      };
}

function PodatelnaSvjParseBankAccount($input){
    $ucet = Array("prefix"=>"","number"=>"","code"=>"");
    // 1.Odstran pocatecni bordel - C.Uctu zacina cislem
    $bankAccount =preg_replace("/[^0-9-\/]/", "", $input); 

    //2. Rozloz retezec na casti
    preg_match('/^(([0-9]{0,6})-)?([0-9]{2,10})[\/| ]([0-9]{4})$/', $bankAccount, $parts);
    if ($parts){
        // 2 = predcisli, 3 = cislo uctu, 4 = kod banky
        $ucet["prefix"]= ($parts[2]=="" || $parts[2]==0) ? null : $parts[2];
        $ucet["number"]=$parts[3];
        $ucet["code"]=$parts[4];
    }
    return $ucet;
}

function PodatelnaSvjGetListFiscalYear($id,$showAll = 0){
    $min = "2015";
    $max = Date("Y")+1;
    echo  $showAll == 0 ? "" : "<OPTION value=\"\"> -- všechno --</OPTION>";
    for($i = $max; $i>=$min; $i--){
        $selected = $id == $i ? "SELECTED" : "";
        echo "<OPTION value=\"".$i."\" ".$selected.">".$i."</OPTION>\n";
    }
}

function PodatelnaSvjGetAvailableDraftId($subject_id, $fiscalYear){
    // druh_id 99 = Draft
    $query = "Select IFNULL((Select MAX(lastIndex)+1 FROM `podatelna_svj_invoice_lastindex` WHERE subject_id=? AND fiscalYear=? AND druh_id=99),1) as 'lastIndex'";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("ii",$subject_id,$fiscalYear);
    $result = SQL_SelectRow($sql);
    return $result["lastIndex"];
}

function PodatelnaSvjGetAvailableInvoiceId($invoice){
    $query = "Select IFNULL((Select MAX(lastIndex)+1 FROM `podatelna_svj_invoice_lastindex` WHERE subject_id=? AND fiscalYear=? AND druh_id=?),1) as 'lastIndex'";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("iii",$invoice["subject_id"],$invoice["fiscalYear"],$invoice["druh_id"]);
    $result = SQL_SelectRow($sql);
    return $result["lastIndex"];
}

function PodatelnaSvjGetInvoiceBasicById($id){
    $query = "SELECT i.*, su.name as 'vendorName' 
                FROM podatelna_svj_invoice i 
                JOIN supplier su ON su.supplier_id=i.vendorId 
                WHERE i.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}

function PodatelnaSvjGetInvoiceFullById($id){
    
    $query = "SELECT i.*,su.name as vendorName, su.ic as 'vendorIC',su.ic, d.name as druhName, t.typName, date_format(i.invoiceDate,'%d.%c.%Y') as 'finvoiceDate', 
                    date_format(i.dueDate,'%d.%c.%Y') as 'fdueDate', st.stavName,st.stavIcon, st.stavColor, s.name as 'subjectName', s.internal_id as 'subjectInternalId',
                    CONCAT(FORMAT(i.totalAmount,2,'cs_CZ'),' Kč') as 'ftotalAmount', st.isDraft, st.allowApprovalReset, a.email_id, a.attachment_id as 'primaryAttachmentId', s.address_street, date_format(ei.receivedDateTime,'%d.%c.%Y %H:%i') as 'emailReceivedDateTime'
                FROM podatelna_svj_invoice i 
                JOIN supplier su ON su.supplier_id=i.vendorId
                JOIN podatelna_svj_invoice_attachment a ON a.invoice_id=i.id AND a.isPrimary=1
                LEFT JOIN podatelna_svj_email_inbox ei ON ei.id=a.email_id
                JOIN podatelna_svj_invoice_stav st on st.id=i.state
                JOIN podatelna_svj_invoice_druh d ON d.id = i.druh_id
                JOIN podatelna_svj_invoice_typ t ON t.typId=i.typId
                JOIN subject s ON s.subject_id=i.subject_id 
                WHERE i.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}

function PodatelnaSvjGetInvoiceNotes($id){
    $query = "Select * from podatelna_svj_invoice_notes WHERE invoice_id=? ORDER BY id DESC";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRows($sql);
}

function PodatelnaSvjGetInvoiceAttachmentById($id){
    $query = "Select * from podatelna_svj_invoice_attachment WHERE id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}

function PodatelnaSvjGetInvoiceAttachments($id){
    $query = "Select * from podatelna_svj_invoice_attachment WHERE invoice_id=? ORDER BY isPrimary DESC, isConfirmation DESC, created DESC";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRows($sql);
}

function PodatelnaSvjGetInvoicePrimaryAttachment($id){
    $query = "Select * from podatelna_svj_invoice_attachment WHERE invoice_id=? and isPrimary=1";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}


function PodatelnaSvjGetInvoiceConfirmationAttachments($id){
    $query = "Select * from podatelna_svj_invoice_attachment WHERE invoice_id=? AND isConfirmation=1";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRows($sql);
}


function PodatelnaSvjUpdateAvailableDraftId($subject_id,$fiscalYear,$lastIndex){
    $insertData = Array(
        Array("i","subject_id",      $subject_id),
        Array("i","fiscalYear",     $fiscalYear),
        Array("i","druh_id",           "99"),
        Array("i","lastIndex",         $lastIndex)
    );
    $updateData = Array(  Array("i","lastIndex",$lastIndex));
    $insertResult = SQL_Insert("podatelna_svj_invoice_lastindex",$insertData,$updateData);
    return $insertResult;
}

function PodatelnaSvjUpdateAvailableFakturaId($subject_id,$fiscalYear,$druhId,$lastIndex){
    $insertData = Array(
        Array("i","subject_id",     $subject_id),
        Array("i","fiscalYear",     $fiscalYear),
        Array("i","druh_id",        $druhId),
        Array("i","lastIndex",      $lastIndex)
    );
    $updateData = Array(  Array("i","lastIndex",$lastIndex));
    $insertResult = SQL_Insert("podatelna_svj_invoice_lastindex",$insertData,$updateData);
    return $insertResult;
}

function PodatelnaSvjUpdateAttachmentAsProcessed($attId, $invoiceId){
    $updateData = Array( Array("i","invoiceId",      $invoiceId),
                Array("i","state",      99)
            );
    return SQL_Update("podatelna_svj_email_attachment",$attId,$updateData);
}


function PodatelnaSvjGetRozpocetPolozky($invoice){
    
    $sqlZaloha = ($invoice["druh_id"]=="1") ? " AND r.pgroup='EVSCRIPT' " : "";
    $query = "Select r.prescript_id, r.name, r.type, r.pgroup from rozpocet_polozky r WHERE subject_id=? ".$sqlZaloha." AND !(pgroup='PRESCRIPT' AND type='OTHER') AND enabled=1 ORDER BY pgroup, type";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$invoice["subject_id"]);
    return SQL_SelectRows($sql);
}



function PodatelnaSvjGetInvoiceRozpocet($invoice){
    
    $query = "SELECT r.*,p.name,CONCAT(FORMAT(r.castka,2,'cs_CZ'),' Kč') as 'ftotalAmount' from podatelna_svj_invoice_rozpocet r
                LEFT JOIN rozpocet_polozky p ON p.prescript_id=r.prescript_id 
                WHERE r.invoice_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$invoice["id"]);
    return SQL_SelectRows($sql);
}

function PodatelnaSvjGetInvoiceEmailAttachments($invoice_id){
    // Email attachments available for Invoice
    
    $query = "Select a1.* from podatelna_svj_email_attachment a JOIN podatelna_svj_email_attachment a1 ON a1.emailId=a.emailId AND a1.type=90 WHERE a.invoiceId=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$invoice_id);
    return SQL_SelectRows($sql);
}


function PodatelnaSvjGetInvoiceAttachmentsIds($invoice_id){
        // Seznam IDcek priloh - pro porovnani se seznamem priloh (form_invoice_attachment)
        
        $query = "Select attachment_id as 'id' from podatelna_svj_invoice_attachment WHERE invoice_id=?";
        $sql = DBConnection->prepare($query);
        $sql->bind_param("i",$invoice_id);
        $data = SQL_SelectRows($sql,MYSQLI_NUM);
        $atts = Array();
        if($data){
            foreach ($data as $k=>$v){
                array_push($atts,$v[0]);
            }
        }
        return $atts;
}

function PodatelnaSvjGetSubject($subject_id){
    $query = "Select * from subject WHERE subject_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$subject_id);
    return SQL_SelectRow($sql);
}

function PodatelnaSvjGetIcSubjects(){
    $query = "Select id_num,name from subject where active=1 AND id_num is NOT NULL";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}


function PodatelnaSvjAddInvoiceNote($invoice_id,$text,$color,$show_vybor,$isSystem = 0){
    
    $createdByName  = $isSystem==0 ? (IsSet($_SESSION["displayName"])   ? $_SESSION["displayName"] : "SYSTEM") : "SYSTEM";
    $createdBy      = IsSet($_SESSION["user_id"])       ? $_SESSION["user_id"]      : 1;
    $insertData = Array(
        Array("s","createdByName",  $createdByName),
        Array("i","createdBy",      $createdBy),
        Array("i","invoice_id",     $invoice_id),
        Array("s","note",           $text),
        Array("i","show_vybor",     $show_vybor),
        Array("s","color",          $color)
    );
    return SQL_Insert("podatelna_svj_invoice_notes",$insertData);
    
}


function PodatelnaSvjGetInvoiceDuplcityByKeys($vendorId,$variableSymbol,$invoiceDate,$dueDate,$druh_id){
    $query = "Select * from podatelna_svj_invoice WHERE vendorId=? AND variableSymbol=? AND invoiceDate=? AND dueDate=? AND druh_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("ssssi",$vendorId,$variableSymbol,$invoiceDate,$dueDate,$druh_id);
    $data = SQL_SelectRow($sql,MYSQLI_ASSOC);
    return ($data) ? $data : Array(); // Return empty array if no data
}



function PodatelnaSvjGetRequestsForPowerAutomate($limit = 5){
    
    $query = "SELECT r.id, r.attachmentId, r.email_id, r.requestType, r.extractModel, a.file, a.name, a.contentType, a.pages
                FROM podatelna_svj_invoice_extract_request r 
                LEFT JOIN podatelna_svj_email_attachment a ON a.id=attachmentId
                WHERE r.processedDateTime IS NULL
                ORDER BY r.created LIMIT 0,".$limit;
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_BOTH);
}

function PodatelnaSvjGetExcelAttachmentToConvert(){
    $query = "Select * from podatelna_svj_invoice_extract_request where requestType='excel2pdf' AND processedDateTime IS NULL";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

function PodatelnaSvjGetInvoiceStates(){
    $query = "Select * from podatelna_svj_invoice_stav";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}
function PodatelnaSvjGetInvoiceVendors(){
    $query = "select DISTINCT su.supplier_id, su.ic, su.name from podatelna_svj_invoice i JOIN supplier su ON su.supplier_id=i.vendorId;";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

function PodatelnaSvjGetInvoiceApprovers(){
    $query = "select DISTINCT id, displayName from users WHERE id IN (Select DISTINCT approver from podatelna_svj_invoice);";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

// Seznam objektu pro seznam faktur (JS replacement)
function PodatelnaSvjGetInvoiceSubjects(){
    $query = "Select subject_id,name,address_street, invoice_approver from subject";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

function PodatelnaSvjGetInvoicePpmPrescriptMatchAdd(){
    $query = "SELECT i.*, IFNULL(s.address_street,s.name) as 'subjectName', p.name as 'prescriptName' 
                FROM podatelna_svj_invoice_rozpocet_ppm_match i
                 JOIN rozpocet_polozky p ON p.prescript_id=i.prescript_id 
                 JOIN subject s ON s.subject_id=i.subject_id
                 ORDER BY subjectName";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);   
}
function PodatelnaSvjGetInvoiceRozpocetMatchItems($subject_id){
    $query = "Select * from podatelna_svj_invoice_rozpocet_ppm_match where subject_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$subject_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC); 
}


function PodatelnaSvjAddBankAccountAfterInvoice($id){
    $query = "INSERT INTO supplier_bankaccount  (supplier_id,prefix,account,bankCode) SELECT vendorId,bankAccountPrefix,bankAccountNumber,bankAccountCode from podatelna_svj_invoice WHERE id=".$id." ON DUPLICATE KEY UPDATE supplier_bankaccount.id=supplier_bankaccount.id;";
    $data = SQL_UpdateByQuery($query);
}

function PodatelnaSvjInvoiceTimeline($id){
    $query = "SELECT i.id, i.draftProcessedBy, i.draftProcessedDateTime, a.processedDateTime as 'attProcessedDateTime', 
                    a.processedBy as 'attProcessedBy', e.receivedDateTime as 'emlReceivedDateTime', 
                    e.processedDateTime as 'emlProcessedDateTime', e.processedBy as 'emlProcessedBy', i.vyborApprovedDateTime, i.approve_limit, i.accountingProcessedDateTime
                FROM podatelna_svj_invoice i
                LEFT JOIN podatelna_svj_invoice_attachment ia ON ia.invoice_id=i.id AND ia.isPrimary = 1
                LEFT JOIN podatelna_svj_email_attachment a ON a.id=ia.attachment_id
                LEFT JOIN podatelna_svj_email_inbox e ON e.id=ia.email_id
                where i.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);  
}

function PodatelnaSvjGetInvoiceVyborApprovers($subject_id){
    $query = "Select * from vybor WHERE subject_id=? AND invoiceApprover=1";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$subject_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);  
}

function PodatelnaSvjGetInvoiceApprovalProcess($invoice_id){
    $query = "Select a.*, date_format(a.sentEmail,'%d.%c.%Y %k:%i:%S') as 'fsentEmail', date_format(a.resultDateTime,'%d.%c.%Y %k:%i:%S') as 'fresultDateTime' from podatelna_svj_invoice i 
                JOIN podatelna_svj_invoice_approval a ON a.approve_id=i.approve_id
                WHERE i.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$invoice_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);           
}

function PodatelnaSvjInvoiceCreateApprovalProcess($invoice,$subject){
    // Schvaleni vyborem
    $result = Array("result"=>true,"message"=>"Schvalovací proces byl vytvořen");
    PodatelnaSvjAddInvoiceNote($invoice["id"],"Je vyžadováno schválení vyborem SVJ","dark",1,1);
    $approvers = PodatelnaSvjGetInvoiceVyborApprovers($invoice["subject_id"]);
    $approveHash = MD5(Date("U"));
    // Pokud je pocet schvalovatelu mensi nez pozadovany pocet hlasu - nastav limit na pocet schvalovatelu
    $approveLimit = count($approvers)<$subject["invoice_approve_limit"] ? count($approvers) : $subject["invoice_approve_limit"];
    PodatelnaSvjAddInvoiceNote($invoice["id"],"Limit objektu:".$subject["invoice_approve_limit"].", Členů výboru:".count($approvers).", Potřebný počet hlasů:".$approveLimit,"dark",0,1);
    // Update Approver Id
    if ($subject["newpodsvj"]==0){
        PodatelnaSvjAddInvoiceNote($invoice["id"],"TESTOVACÍ PROVOZ - emaily pro výbor se NEODEŠLOU","crimson",0,1);

    }
    foreach($approvers as $k =>$v){
        $data       = Array(Array("i","invoice_id",     $invoice["id"] ),
                            Array("s","approve_id",     $approveHash ),
                            Array("s","person_id",      $v["person_id"]),
                            Array("s","email",      $v["email"]),
                            Array("s","subject_id",     $v["subject_id"]),
                            Array("s","name",           $v["person_name"])
                        ); 
        $sqlResult = SQL_Insert("podatelna_svj_invoice_approval",$data);

        $message = "
            Dobrý den ".$v["person_name"].",<br/><br/>
            V „Klientské zóně“ čeká na Váš souhlas faktura ".$invoice["faktura_id"]."<br/><br/>
            Objekt            : ".$subject["name"]." <br/>
            Dodavatel         : <i>".$invoice["vendorName"]."</i> (IČO: ".$invoice["vendorId"].")<br/>
            Splatnost faktury : ".$invoice["dueDate"]." <br/><br/>
            Faktura čeká na Vaše Schválení. <br/>
            Schvalte ji prosím do 5 dnů<br/>
            <p>Klientská zóna je dostupná na adrese <a href=\"https://intranet.ppmas.cz\" title=\"Klientská zóna PPM a.s.\" target=\"_blank\">https://intranet.ppmas.cz</a></p>  
            <br/><br/>S pozdravem<br/>
            Prague Property Management a.s.";

        //emaily generuj jenom pro objekty schvelene pro provoz v nove verzi
        if ($subject["newpodsvj"]==1){
                $email = SendO365Mail("podsvj","PodatelnaSvjInvoiceCreateApprovalProcess",$sqlResult->insert_id,$v["email"],null,null,"PPM a.s. - Faktura ke schválení (".$invoice["faktura_id"].")",$message,null);
                $stavFaktury = 20; // ceka na odeslani ke schvaleni
        }


        if($sqlResult->error!=""){
            $result = Array("result"=>false,"message"=>$sqlResult->error);
            break;
        }
    }
    // Schvalovani vytvoreno, nastav FA na ceka na odeslani ke schvaleni vyboru (vygenerovat emaily)
    $stavFaktury = !isset($stavFaktury) ? 20 : $stavFaktury;
    $data = Array(  Array("i","state",  $stavFaktury ),
                    Array("s","approve_id",  $approveHash ),
                    Array("s","approve_limit",  $approveLimit ), 
                    Array("s","lastUpdate",date("Y-m-d H:i:s"))); 
    $sqlResult  = SQL_Update("podatelna_svj_invoice",$invoice["id"],$data);
    if ($sqlResult->error !=""){
        $result = Array("result"=>false,"message"=>$sqlResult->error);
    }else{
        $result = Array("result"=>true,"message"=>"");
    }
    return $result;
}

function PodatelnaSvjGenerateInvoiceConfirmationPDF($invoice){
    global $podatelnaSvj;
    $template   =   $podatelnaSvj["basePath"]."templates/invoiceConfirmation.pdf";
    $newfile    =   GenerateAttachmentID("podatelna_svj_email_attachment");
    $fullPath   =   $podatelnaSvj["attPath"]."/".$newfile;

    try{
    // initiate FPDI
    $pdf = new \setasign\Fpdi\Fpdi();
    // add a page
    $pdf->AddPage();
    // set the source file
    $pdf->setSourceFile($template);
    // import page 1
    $tplIdx = $pdf->importPage(1);
    // use the imported page and place it at position 10,10 with a width of 100 mm
    $pdf->useTemplate($tplIdx);

    // Cislo faktury
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",16);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 48);
    $pdf->Cell(100, 10, $invoice["faktura_id"], 0, 0, '');


    // Datum schvaleni
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",16);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 60);
    $pdf->Cell(100, 10, date("d.m.Y") , 0, 0, '');

    // Dodavatel
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",12);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 71);
    $pdf->Cell(130, 10, $invoice["vendorName"]." (".$invoice["vendorId"].")", 0, 0, '');

    // Spravce
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",12);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 82);
    $pdf->Cell(130, 10, $_SESSION["displayName"], 0, 0, '');

    // Text potvrzeni
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",10);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 107);
    $pdf->MultiCell(120, 7, "Potvrzuji provedení prací",0);

    // Text potvrzeni
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('Dejavu',"",9);
    $pdf->SetTextColor(50, 50, 50);
    $pdf->SetXY(70, 120);
    $pdf->MultiCell(120, 7, $invoice["approverConfirmationText"],0);

    $pdf->Output('F', $fullPath);
    } catch (Exception $e){
        return  Array("result"=>false,"message"=>$e);
    }
    sleep(1); // wait to save file

    if (file_exists($fullPath)){
        return Array("result"=>true,"message"=>"OK","filename"=>$newfile);        
    }else{
        return Array("result"=>false,"message"=>"File Not Found");        
    }
}

function PodatelnaSvjInvoiceSaveConfirmation($invoice_id){
    $invoice        =   PodatelnaSvjGetInvoiceFullById($invoice_id);
    $pdfresult      =   PodatelnaSvjGenerateInvoiceConfirmationPDF($invoice);
    if ($pdfresult["result"] == true){
        $insertData = Array(
            Array("i","invoice_id"          ,$invoice_id ), 
            Array("i","isConfirmation"      ,1 ), 
            Array("s","file"                ,$pdfresult["filename"]),
            Array("s","name"                ,"potvrzení.pdf"),
            Array("s","contentType"         ,"application/pdf"),
        );
        $response = SQL_Insert("podatelna_svj_invoice_attachment",$insertData);
        if ($response->error == ""){
            $result = Array("result"=>true,"message"=>"Potvrzení uloženo jako PDF");
            PodatelnaSvjAddInvoiceNote($invoice_id,"Potvrzení faktury bylo uloženo","info",0,0);
        }else{
            $result = Array("result"=>false,"message"=>"Potvrzení se nepodařilo uložit");
        }
    } else{
        $result = Array("result"=>false,"message"=>"Nepodařilo se vytvořit PDF soubor");
    } 
    return $result;
}

function PodatelnaSvjDashboardInvoicesByState($type, $spravce =""){
  $sqlSpravce = $spravce == "" ? "" : "AND i.approver=".$spravce;  
  $sqlType = $type=="svj" ? "s.showDashboard=1" : "s.showMainDashboard=1"; 
  $query = "SELECT s.id, s.stavName, s.stavIcon, s.stavColor, IFNULL((SELECT count(i.id) from podatelna_svj_invoice i WHERE i.state=s.id ".$sqlSpravce." group by i.state),0) as 'pocet' from podatelna_svj_invoice_stav s WHERE ".$sqlType." group by s.id order by orderMainDashboard;";
  $sql = DBConnection->prepare($query);
  return SQL_SelectRows($sql,MYSQLI_ASSOC);         
}



?>