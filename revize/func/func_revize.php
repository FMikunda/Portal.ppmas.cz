<?php

function revizeGetUserFriendlyInterval($interval,$unit){
    $units = Array("D"=>Array("Den","Dny","Dnů"),"M"=>Array("Měsíc","Měsíce","Měsíců"),"R"=>Array("Rok","Roky","Let"));
    if(array_key_exists($unit,$units)){
        if($interval==1){
            return $interval." ".$units[$unit][0];
        }elseif ($interval < 5){
            return $interval." ".$units[$unit][1];
        }else{
            return $interval." ".$units[$unit][2];
        }
    }else{
        return $interval." ".$unit;
    }
}

function revizeGetRevizeFullName($revize){
    return $revize["name"]." (".revizeGetUserFriendlyInterval($revize["repeat_interval"],$revize["repeat_unit"])." )";
}

function RevizeListTemplates($type= ""){
    $sql_type = $type !="" ? " WHERE type=?" : "";
    $query = "Select * from revize_template ".$sql_type." ORDER BY name";
    $sql = DBConnection->prepare($query);
    if ($type!=""){
        $sql->bind_param("s",$type);
    }
    return SQL_SelectRows($sql);
}

function RevizeListTemplateTypes(){
    $query = "Select * from revize_template_type ORDER BY FIELD (revize_template_type_id, 'R','S','K');";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

function RevizeGetAllowedSubjects(){
    $query = "SELECT s.subject_id, s.address_street,s.name from subject s WHERE 1=1 ".limitSubjectView(Array("spravce"));
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

function RevizeGetTemplateById($id){
        $query = "Select * from revize_template WHERE revize_template_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function RevizeGetSpravceEmailBySubjectId($id){
    $query = "Select GROUP_CONCAT(u.email) as 'emailList' from user_role_relationship urr JOIN users u ON u.id=urr.user_id WHERE urr.subject_id=? AND urr.role_id='spravce';";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectValue($sql);
}

function RevizeGetRecord($id){
    $query = "SELECT r.*,s.name as 'subjectName', s.address_street as 'subject_address_street', rt.name as 'name', rt.repeat_interval,rt.repeat_unit,rt.renew_alarm, rt.type, rtt.name as 'typeName',rtt.icon as 'typeIcon', rtt.color as 'typeColor',
                     su.name as 'supplierName', su.ic as 'supplierIC', suc.name as 'contactName', suc.phone as 'contactPhone', suc.email as 'contactEmail',
                (Select JSON_ARRAYAGG(JSON_OBJECT('type',failure_type,'resolved',resolved,'unresolved',unresolved)) FROM (Select rz.failure_type, SUM(IF(resolved=0,1,0)) as 'unresolved', SUM(IF(resolved=1,1,0)) as 'resolved' FROM revize_zavada rz WHERE rz.revize_id=r.id group by rz.failure_type) as a) as 'zavadaArray',
                datediff(validTill,now()) as 'daysRemain', datediff(validTill,validFrom) as 'daysValid',
                 (Select r1.id from revize r1 WHERE r1.subject_id=r.subject_id AND r1.relationship_id=r.relationship_id AND r1.isDraft=1) as 'renewID',
                 (Select count(*) from revize_document rd where rd.revize_id=r.id and document_type='P') as 'protocolCount',
                 DATE_FORMAT(r.validTill,'%d.%m.%Y') as 'fvalidTill',                 DATE_FORMAT(r.order_date,'%d.%m.%Y') as 'forderDate',                DATE_FORMAT(r.realize_date,'%d.%m.%Y') as 'frealizeDate'
                FROM revize r
                JOIN subject s ON r.subject_id=s.subject_id AND s.active=1
                JOIN revize_relationship rr ON rr.relationship_id=r.relationship_id
                JOIN revize_template rt ON rt.revize_template_id=r.template_id AND rt.active=1
                JOIN revize_template_type rtt ON rtt.revize_template_type_id=rt.type
                LEFT JOIN supplier su ON su.supplier_id=r.supplier_id
                LEFT JOIN supplier_contact suc ON suc.supplier_contact_id=r.supplier_contact_id
                WHERE r.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function RevizeGetParentRevizeByRenewId($id){
    $query = "SELECT rr.*,rt.type,rt.name as 'template_name', s.name as 'subjectName', s.address_street as 'subject_address_street'
                FROM revize r 
                JOIN revize rr ON r.relationship_id=rr.relationship_id and rr.isDraft=0 AND rr.replacedBy IS NULL 
                JOIN revize_template rt ON rr.template_id=rt.revize_template_id
                JOIN subject s ON rr.subject_id=s.subject_id
                WHERE r.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}

function RevizeGetObnovaByParentId($id){
    $query = "SELECT r1.*, (Select count(*) from revize_document rd where rd.revize_id=r1.id and document_type='P') as 'documentCount', IFNULL(s.address_street,s.name) as 'subjectName',
                    rtt.name as 'typeName',rtt.icon as 'typeIcon', rtt.color as 'typeColor', rt.name as 'name', rt.repeat_interval,rt.repeat_unit,rt.renew_alarm
                    FROM revize r 
                    JOIN revize r1 ON r1.subject_id=r.subject_id AND r1.relationship_id=r.relationship_id AND r1.isDraft=1 
                    JOIN subject s ON r1.subject_id=s.subject_id AND s.active=1
                    JOIN revize_template rt ON rt.revize_template_id=r1.template_id AND rt.active=1
                    JOIN revize_template_type rtt ON rtt.revize_template_type_id=rt.type


                WHERE r.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}


function RevizeCancelRenewProcess($id,$parent_id){
    GLOBAL $config;
    $revize = RevizeGetRecord($id);
    $parentRevize = RevizeGetRecord($parent_id);
    //Odstranime dokumenty
    $docs = RevizeGetDocuments($revize["id"]);
    if ($docs){
        foreach($docs as $doc){
            $path = $config["docPath"]."/".$doc["file"];
            @unlink($path);
        }
    }
    $sqlResult = SQL_Delete("revize_document",$revize["id"],"revize_id");
    
    if ($sqlResult->error==""){
        //Odstranime poznamky
        $sqlResult = SQL_Delete("revize_note",$revize["id"],"revize_id");
        if ($sqlResult->error==""){
            //Odstranime hlavni zaznam
            $sqlResult = SQL_Delete("revize",$revize["id"],"id");
            if ($sqlResult->error==""){
                revizeAddNote($parentRevize["id"],"Proces Obnovy byl zrušen (ID: ".$id.")","red");
                $result = Array("result"=>true,"message"=>"Proces obnovy byl zrušen"); 
            }else{
                $result = Array("result"=>false,"message"=>"Chyba během zpracování. Hl. záznam (".$sqlResult->error.")");                    
            }
        }else{
            $result = Array("result"=>false,"message"=>"Chyba během zpracování. POZN (".$sqlResult->error.")");       
        }
    }else{
        $result = Array("result"=>false,"message"=>"Chyba během zpracování. DOC (".$sqlResult->error.")");      
    }
    return $result;
}

function RevizeGetOverduePerSpravce(){
    $query = "SELECT count(r.id) as 'pocet', u.id as 'spravce_id' , u.displayName
                FROM revize r
                JOIN subject s ON s.subject_id=r.subject_id
                JOIN user_role_relationship urr ON urr.subject_id=s.subject_id AND urr.role_id='spravce'
                JOIN users u ON u.id=urr.user_id
                WHERE r.isDraft=0 AND r.replacedBy is null AND r.validTill< NOW() AND r.active=1
                GROUP BY spravce_id
                ORDER BY pocet DESC;";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

Function RevizeGenerateOrderReference($revize_id){
    Global $db;
    do{
        $hash = substr(hash('sha256',Date('U')."".rand(0,100)),0,10);
        $query = "Select count(reference_id) from revize_order_reference where reference_id=?";
        $sql = $db->prepare($query);
        $sql->bind_param("s",$hash);
        $count = SQL_SelectRow($sql);
    }while($count[0] > 0);
    $insertData = Array(  Array("s","reference_id",$hash),  Array("i","revize_id",$revize_id) );
    SQL_InsertNoCreatedBy("revize_order_reference",$insertData,Array());
    return $hash;
}

function RevizeCheckOrderReference($reference_id){
    Global $db;
   $query = "Select revize_id from revize_order_reference where reference_id=?";
    $sql = $db->prepare($query);
    $sql->bind_param("s",$reference_id);
    return SQL_SelectValue($sql);
}



function RevizeGetSQLStateFilter(){
    if (IsSet($_GET["state"])){
        if ($_GET["state"]=="inactive"){
            return "AND r.active=0";
        }else if ($_GET["state"]=="all"){
            return "";
        }else{
            return "AND r.active=1"; 
        }
    }else{
        return "AND r.active=1";
    }
}

function RevizeGetSQLFailureFilter(){
    if (IsSet($_GET["failure"])){
        if ($_GET["failure"]=="1"){
            return "JOIN revize_zavada rz ON rz.revize_id=r.id AND rz.failure_type=1 AND rz.resolved=0";
        }else if ($_GET["failure"]=="2"){
            return "JOIN revize_zavada rz ON rz.revize_id=r.id AND rz.failure_type=2 AND rz.resolved=0";
        }else{
            return ""; 
        }
    }else{
        return "";
    }
}


function RevizeList(){
    $filter             = RevizeFilterGetQuery("");
   
    $filterType         = RevizeFilterListByType();
    $sqlCondition       = count($filter["condition"])>0 ? " AND ".join(" AND ",$filter["condition"]) : "";
    $sqlConditionType   = count($filterType["condition"])>0 ? " AND (".join(" AND ",$filterType["condition"]).")" : "";
    $failureCondition   = (IsSet($_GET["failureOnly"]) && $_GET["failureOnly"]==1) ? "AND failureCount>0" : "";
    $overdueCondition   = (IsSet($_GET["overdue"]) && $_GET["overdue"]==1) ? "AND r.validTill < NOW()" : "";
    $expire30dCondition = (IsSet($_GET["expire30d"]) && $_GET["expire30d"]==1) ? "AND r.validTill > NOW() AND r.validTill < NOW()+INTERVAL 30 day " : "";
    $expire90dCondition = (IsSet($_GET["expire90d"]) && $_GET["expire90d"]==1) ? "AND r.validTill > NOW() AND r.validTill < NOW()+INTERVAL 90 day " : "";
    $expire1yCondition  = (IsSet($_GET["expire1y"])  && $_GET["expire1y"] ==1) ? "AND r.validTill > NOW() AND r.validTill < NOW()+INTERVAL 1 year " : "";
    $stateCondition     = RevizeGetSQLStateFilter();
    $failureSearchCondition   = RevizeGetSQLFailureFilter();

    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    // vyhledavani spravce pro admina
    $spravceSearch      = (IsSet($_GET["spravce_id"]) && $_GET["spravce_id"]) ? " JOIN user_role_relationship urr ON urr.subject_id=r.subject_id AND urr.user_id=".(@$_GET["spravce_id"]+0) : "";

    $query = "Select * from(
                SELECT  r.*,s.name as 'subjectName', s.address_street as 'subject_address_street', rt.name as 'name', rt.repeat_interval,rt.repeat_unit,rt.renew_alarm, rt.type, rtt.name as 'typeName',rtt.icon as 'typeIcon', rtt.color as 'typeColor', su.name as 'supplierName', su.ic as 'supplierIC', suc.name as 'contactName',
                    (Select JSON_ARRAYAGG(JSON_OBJECT('type',failure_type,'resolved',resolved,'unresolved',unresolved)) FROM (Select rz.failure_type, SUM(IF(resolved=0,1,0)) as 'unresolved', SUM(IF(resolved=1,1,0)) as 'resolved' FROM revize_zavada rz WHERE rz.revize_id=r.id group by rz.failure_type) as a) as 'zavadaArray',
                    (Select JSON_ARRAYAGG(JSON_OBJECT('renewID',id,'lastUpdate',lastUpdate,'supplier_confirm_date',supplier_confirm_date,'order_confirm_date',order_confirm_date,'realize_confirm_date',realize_confirm_date,'realize_date',realize_date,'order_date',order_date,'order_urgency_date',order_urgency_date,'documentCount',documentCount)) FROM (Select ra.*, (Select count(*) from revize_document rd where rd.revize_id=ra.id AND rd.document_type='P') as 'documentCount' FROM revize ra WHERE ra.subject_id=r.subject_id AND ra.relationship_id=r.relationship_id AND ra.isDraft=1) as a) as 'renewArray',
                    (Select r1.id from revize r1 WHERE r1.subject_id=r.subject_id AND r1.relationship_id=r.relationship_id AND r1.isDraft=1) as 'renewID',
                    (Select GROUP_CONCAT(u.displayName) from user_role_relationship urr, users u WHERE urr.subject_id=r.subject_id AND urr.role_id='spravce' AND urr.user_id=u.id) as 'spravceList',
                    (Select COUNT(*) FROM revize_zavada rz WHERE rz.revize_id=r.id AND rz.resolved=0) as 'failureCount',
                    datediff(validTill,now()) as 'daysRemain', datediff(validTill,validFrom) as 'daysValid'
                    FROM revize r
                    JOIN subject s ON r.subject_id=s.subject_id  AND s.active=1 ".$spravceFilter."
                    ".$spravceSearch."
                    JOIN revize_relationship rr ON rr.relationship_id=r.relationship_id
                    JOIN revize_template rt ON rt.revize_template_id=rr.template_id AND rt.active=1
                    JOIN revize_template_type rtt ON rtt.revize_template_type_id=rt.type
                    JOIN supplier su ON su.supplier_id=r.supplier_id
                    ".$failureSearchCondition."
                    LEFT JOIN supplier_contact suc ON suc.supplier_contact_id=r.supplier_contact_id
                    WHERE r.isDraft=0 AND r.replacedBy is null  ".$overdueCondition." ".$expire30dCondition." ".$expire90dCondition." " .$expire1yCondition." ".$stateCondition."
                ) as a WHERE 1=1 ". $sqlCondition." ".$sqlConditionType." ".$failureCondition." 
                ORDER BY validTill";
    //ORDER BY FIELD (type, 'R','S','K')

    $mergeArrays = Array($filter, $filterType);
    $finalArray = Array("valueTypes"=>Array(),"values"=>Array());
    foreach($mergeArrays as $arr){
        if (array_key_exists("valueTypes",$arr)){
            foreach($arr["valueTypes"] as $v){  
                array_push($finalArray["valueTypes"], $v);
            }
        }
        if (array_key_exists("values",$arr)){
            foreach($arr["values"] as $v){  
                array_push($finalArray["values"], $v);
            }
        }
    }
    
    $sql = DBConnection->prepare($query);
    if (count($finalArray["values"])>0){
        $sql->bind_param(join("",$finalArray["valueTypes"]), ...$finalArray["values"]);
    }
    return  SQL_SelectRows($sql);
}


// Zobraz dostupne revize pro odeslani pomoci hromadne objednavky
function RevizeMultipleOrderList($supplier_id){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $query = "Select * from(
                SELECT  r.*,s.name as 'subjectName', s.address_street as 'subject_address_street', rt.name as 'name', rt.repeat_interval,rt.repeat_unit,rt.renew_alarm, rt.type, rtt.name as 'typeName',rtt.icon as 'typeIcon', rtt.color as 'typeColor', su.name as 'supplierName', su.ic as 'supplierIC', suc.name as 'contactName',
                    (Select r1.id from revize r1 WHERE r1.subject_id=r.subject_id AND r1.relationship_id=r.relationship_id AND r1.isDraft=1) as 'renewID',
                    (Select GROUP_CONCAT(u.displayName) from user_role_relationship urr, users u WHERE urr.subject_id=r.subject_id AND urr.role_id='spravce' AND urr.user_id=u.id) as 'spravceList',
                    datediff(validTill,now()) as 'daysRemain', datediff(validTill,validFrom) as 'daysValid'
                    FROM revize r
                    JOIN subject s ON r.subject_id=s.subject_id  AND s.active=1 ".$spravceFilter."
                    JOIN revize_relationship rr ON rr.relationship_id=r.relationship_id
                    JOIN revize_template rt ON rt.revize_template_id=rr.template_id AND rt.active=1
                    JOIN revize_template_type rtt ON rtt.revize_template_type_id=rt.type
                    JOIN supplier su ON su.supplier_id=r.supplier_id
                    LEFT JOIN supplier_contact suc ON suc.supplier_contact_id=r.supplier_contact_id
                    WHERE r.isDraft=0 AND r.active=1 AND r.replacedBy is null  AND r.supplier_id=?
                ) as a WHERE 1=1 AND renewID IS NULL";

    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$supplier_id);
    return  SQL_SelectRows($sql);
}

function RevizeMultipleOrderUrgencyList(){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $query = "SELECT * from(
                SELECT  r.*,s.name as 'subjectName', s.address_street as 'subject_address_street', rt.name as 'name', rt.repeat_interval,rt.repeat_unit,rt.renew_alarm, rt.type, rtt.name as 'typeName',rtt.icon as 'typeIcon', rtt.color as 'typeColor', su.name as 'supplierName', su.ic as 'supplierIC', suc.name as 'contactName', suc.email as 'contactEmail',
                    (Select r1.validTill from revize r1 WHERE r.relationship_id=r1.relationship_id and r1.isDraft=0 AND r1.replacedBy IS NULL) as 'parent_validTill',
                    (Select datediff(r1.validTill,now()) from revize r1 WHERE r.relationship_id=r1.relationship_id and r1.isDraft=0 AND r1.replacedBy IS NULL) as 'parent_daysRemain'
                    FROM revize r
                    JOIN subject s ON r.subject_id=s.subject_id  AND s.active=1 ".$spravceFilter."
                    JOIN revize_relationship rr ON rr.relationship_id=r.relationship_id
                    JOIN revize_template rt ON rt.revize_template_id=rr.template_id AND rt.active=1
                    JOIN revize_template_type rtt ON rtt.revize_template_type_id=rt.type
                    JOIN supplier su ON su.supplier_id=r.supplier_id
                    LEFT JOIN supplier_contact suc ON suc.supplier_contact_id=r.supplier_contact_id
                    WHERE r.isDraft=1 AND r.active=1 AND r.replacedBy is null  AND r.order_confirm_date IS NOT NULL AND r.realize_confirm_date IS NULL
                ) as a WHERE 1=1 ";
    $sql = DBConnection->prepare($query);
    return  SQL_SelectRows($sql);
}

function RevizeMultipleDocUrgencyList(){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $query = "SELECT * from(
                SELECT  r.*,s.name as 'subjectName', s.address_street as 'subject_address_street', rt.name as 'name', rt.repeat_interval,rt.repeat_unit,rt.renew_alarm, rt.type, rtt.name as 'typeName',rtt.icon as 'typeIcon', rtt.color as 'typeColor', su.name as 'supplierName', su.ic as 'supplierIC', suc.name as 'contactName', suc.email as 'contactEmail',
                    (Select r1.validTill from revize r1 WHERE r.relationship_id=r1.relationship_id and r1.isDraft=0 AND r1.replacedBy IS NULL) as 'parent_validTill',
                    (Select datediff(r1.validTill,now()) from revize r1 WHERE r.relationship_id=r1.relationship_id and r1.isDraft=0 AND r1.replacedBy IS NULL) as 'parent_daysRemain',
                    (Select count(*) from revize_document rd where rd.revize_id=r.id AND rd.document_type='P') as 'documentCount'
                    FROM revize r
                    JOIN subject s ON r.subject_id=s.subject_id  AND s.active=1 ".$spravceFilter."
                    JOIN revize_relationship rr ON rr.relationship_id=r.relationship_id
                    JOIN revize_template rt ON rt.revize_template_id=rr.template_id AND rt.active=1
                    JOIN revize_template_type rtt ON rtt.revize_template_type_id=rt.type
                    JOIN supplier su ON su.supplier_id=r.supplier_id
                    LEFT JOIN supplier_contact suc ON suc.supplier_contact_id=r.supplier_contact_id
                    WHERE r.isDraft=1 AND r.active=1 AND r.replacedBy is null  AND r.order_confirm_date IS NOT NULL AND r.realize_confirm_date IS NOT NULL
                    HAVING documentCount =0
                ) as a WHERE 1=1 ";
    $sql = DBConnection->prepare($query);
    return  SQL_SelectRows($sql);
}

function GetObnovaRecordById($id){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $query = " SELECT  r.*,s.name as 'subjectName', s.address_street as 'subject_address_street', rt.name as 'name', rt.repeat_interval,rt.repeat_unit,rt.renew_alarm, rt.type, rtt.name as 'typeName',rtt.icon as 'typeIcon', rtt.color as 'typeColor', su.name as 'supplierName', su.ic as 'supplierIC', suc.name as 'contactName', suc.email as 'contactEmail',
                    (Select r1.validTill from revize r1 WHERE r.relationship_id=r1.relationship_id and r1.isDraft=0 AND r1.replacedBy IS NULL) as 'parent_validTill',
                    (Select DATE_FORMAT(r1.validTill,'%d.%m.%Y') from revize r1 WHERE r.relationship_id=r1.relationship_id and r1.isDraft=0 AND r1.replacedBy IS NULL) as 'parent_fvalidTill',
                    (Select datediff(r1.validTill,now()) from revize r1 WHERE r.relationship_id=r1.relationship_id and r1.isDraft=0 AND r1.replacedBy IS NULL) as 'parent_daysRemain',
                    DATE_FORMAT(r.validTill,'%d.%m.%Y') as 'fvalidTill',                 DATE_FORMAT(r.order_date,'%d.%m.%Y') as 'forderDate',                DATE_FORMAT(r.realize_date,'%d.%m.%Y') as 'frealizeDate'
                    FROM revize r
                    JOIN subject s ON r.subject_id=s.subject_id  AND s.active=1 ".$spravceFilter."
                    JOIN revize_relationship rr ON rr.relationship_id=r.relationship_id
                    JOIN revize_template rt ON rt.revize_template_id=rr.template_id AND rt.active=1
                    JOIN revize_template_type rtt ON rtt.revize_template_type_id=rt.type
                    JOIN supplier su ON su.supplier_id=r.supplier_id
                    LEFT JOIN supplier_contact suc ON suc.supplier_contact_id=r.supplier_contact_id
                    WHERE r.isDraft=1 AND r.active=1 AND r.replacedBy is null AND r.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return  SQL_SelectRow($sql);
}


function RevizeGetHistoryList($relationship_id){
    // Select na draft revizie 
    $query = "SELECT r.id, r.relationship_id, r.validFrom, r.validTill,s.name as 'subjectName', s.address_street as 'subject_address_street', rt.name as 'name', rt.repeat_interval,rt.repeat_unit,rt.renew_alarm, rt.type,  su.name as 'supplierName', su.ic as 'supplierIC', suc.name as 'contactName',
    (Select JSON_ARRAYAGG(JSON_OBJECT('type',failure_type,'total',IFNULL(total,0))) FROM (Select rz.failure_type, SUM(rz.revize_zavada_id) as 'total' FROM revize_zavada rz WHERE rz.revize_id=r.id GROUP BY failure_type) as a) as 'failureArray',
        (Select IFNULL(COUNT(*),0) from revize_document rd WHERE rd.revize_id=r.id) as 'docCount',
    (Select IFNULL(COUNT(*),0) from revize_note rn WHERE rn.revize_id=r.id) as 'noteCount'
                    FROM revize r
                    JOIN subject s ON r.subject_id=s.subject_id AND s.active=1
                    JOIN revize_template rt ON rt.revize_template_id=r.template_id AND rt.active=1
                    JOIN revize_template_type rtt ON rtt.revize_template_type_id=rt.type
                    JOIN supplier su ON su.supplier_id=r.supplier_id
                    JOIN supplier_contact suc ON suc.supplier_contact_id=r.supplier_contact_id
                    WHERE r.relationship_id=? AND r.replacedBy IS NOT NULL
                    order by r.validTill DESC";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$relationship_id);
    return SQL_SelectRows($sql);
}

function RevizeFailureParseJson($json){
    $json = json_decode($json);
    
    if (is_array($json)){
        if (sizeof($json)==0){
            $out = "<span class='icon m-0 p-0 pb-4 text-bold fg-green'>0</span>" ;
        }elseif (sizeof($json)==1){
            $out = "<div class='row'>";
            foreach($json as $f){
                    $colorText = $f->total == 0 ? "fg-green" : ($f->type==1 ? "fg-orange" : "fg-red");
                    $colorIcon = $f->type ==1 ? "fg-orange" : "fg-red";
                    $icon  = $f->type == 1 ? "mif-warning" : "mif-cancel";
                    $out.="<div class='cell m-0 p-0 text-center'><span class='icon m-0 p-0 pb-4  text-bold ".$colorText."'><span class='".$colorIcon." ".$icon."'></span> ".$f->total."</span></div>" ;
            }
            $out.= "</div>";
        }else{
            $out = "<div class='row'>";
            foreach($json as $f){
               
                    $colorText = $f->total == 0 ? "fg-green" : ($f->type==1 ? "fg-orange" : "fg-red");
                    $colorIcon = $f->type ==1 ? "fg-orange" : "fg-red";
                    $icon  = $f->type == 1 ? "mif-warning" : "mif-cancel";
                    $align = $f->type == 1 ? "text-center" : "text-center";
                    $out .= "<div class='cell ".$align." p-0 m-0'><span class='icon m-0 p-0 pb-4  text-bold ".$colorText."'><span class='".$colorIcon." ".$icon."'></span> ".$f->total."</span></div>" ;
                
            }
            $out .="</div>";
        
        }
    }else{
       $out = "<span class='icon m-0 p-0 pb-4 text-bold fg-green'>0</span>" ;
    }
    return $out;
}

function RevizeUpdateLastUpdate($id){
    $updateData = Array(Array("s","lastUpdate",date("Y-m-d H:i:s")));
    SQL_Update("revize",$id,$updateData);
}

function RevizeFilterListByType(){
    $types = RevizeListTemplateTypes();
    $values = $valueTypes = $condition = Array();
    foreach($types as $type){
        if (IsSet($_GET[$type["revize_template_type_id"]]) && $_GET[$type["revize_template_type_id"]]==1){
            $values[]       = $type["revize_template_type_id"];
            $condition[]    = "type=?";
            $valueTypes[]   = "s";
        }
    }
    return Array("values"=>$values,"condition"=>$condition,"valueTypes"=>$valueTypes);
}

function RevizeFilterGetQuery($prefix=""){
    $filter = Array(        "type"              =>Array("field"=>"type",       "type"=>"s","operand"=>"="),
                            "subject_id"        =>Array("field"=>"subject_id", "type"=>"i","operand"=>"="),
                            "supplier_id"       =>Array("field"=>"supplier_id", "type"=>"i","operand"=>"="),
                            "template_id"       =>Array("field"=>"template_id", "type"=>"i","operand"=>"=")
                    );
    $values = $valueTypes = $condition = Array();
    parse_str($_SERVER["QUERY_STRING"], $arguments);
    $prefix = $prefix=="" ? "" : $prefix.".";
    foreach($arguments as $name => $value){
        if (array_key_exists($name,$filter) ){
            $valueList      = explode("|",$value);
            $value          = @count($valueList)==2 ? $valueList[0] : $value;
            if ($value!==""){
                $condition[]    = $prefix."".$filter[$name]["field"]. ' '.$filter[$name]["operand"].' ?';
                $values[]       = $filter[$name]["operand"] == "LIKE" ? "%".$value."%" : $value;
                $valueTypes[]   = $filter[$name]["type"];
            }
        }
    }
    return Array("values"=>$values,"condition"=>$condition,"valueTypes"=>$valueTypes);
}



function RevizeOtherFilterButtons(){
    $typeUrl = "";
    $types = RevizeListTemplateTypes();
    $others = Array(
             "overdue"=> Array("color"=>"red","name"=>"Propadlé","icon"=>"warning"),
             "expire30d"=> Array("color"=>"orange","name"=>"Konec <30d","icon"=>"calendar"),
             "expire90d"=> Array("color"=>"amber","name"=>"Konec <90d","icon"=>"calendar"),
             "expire1y"=> Array("color"=>"blue","name"=>"Konec <1rok","icon"=>"calendar"),
             "failureOnly"=> Array("color"=>"crimson","name"=>"Jen Závady","icon"=>"tools")
    );
    $filterArray = Array("supplier_id","subject_id","spravce_id","template_id","R","S","K");

    foreach($others as $k=>$v){
        $argList = Array();
        if (IsSet($_GET[$k])){
            if ($_GET[$k]==1){
                $val ="";
                $color  = $v["color"];
                $name   = $v["name"];
                $icon   = $v["icon"];
                $argList[$k]=$val;
            }else{
                $val = "1";
                $color  = "gray";
                $name   = $v["name"];
                $icon   = $v["icon"];
                $argList[$k]=$val;
            }
        }else{
                $val = "1";
                $color  = "gray";
                $name   = $v["name"];
                $icon   = $v["icon"];
                $argList[$k]=$val;
        }
        foreach($filterArray as $item){
            if (array_key_exists($item,$_GET) && $_GET[$item]!=""){
                $argList[$item] = $_GET[$item];
            }
        }
       
            echo "<div class='cell-2 ml-1 text-center'><button class='fg-white button bg-".$color."' style='width:100px' onClick='window.location.href=\"".$_SERVER["SCRIPT_NAME"]."?".http_build_query($argList)."\"' ><span class='mif-".$icon."'></span> &nbsp;".$name."</button></div>";
    }
}

function RevizeGetFilterStateName($state){
    if ($state=="all"){
        return Array("name"=>"Všechny záznamy");
    }else if ($state=="inactive"){
        return Array("name"=>"Neaktivní záznamy");
    }else{
        return Array("name"=>"Aktivní záznamy");
    }
}

function RevizeGetFilterFailureName($state){
    if ($state=="1"){
        return Array("name"=>"Nebránící uživání");
    }else{
        return Array("name"=>"Bránící uživání");
    }
}

function RevizeShowFilterTags(){
    $allowed = Array("subject_id","supplier_id","spravce_id","template_id","state","failure");
    $nameList = Array(  "subject_id"=>array("name"=>"Objekt","function"=>"GetSubject","returnValue"=>"address_street"),
                        "supplier_id"=>array("name"=>"Dodavatel","function"=>"supplier_GetSupplier","returnValue"=>"name"),
                        "spravce_id"=>array("name"=>"Správce","function"=>"user_getUserById","returnValue"=>"displayName"),
                        "template_id"=>array("name"=>"Šablona","function"=>"RevizeGetTemplateById","returnValue"=>"name"),
                        "state"=>array("name"=>"Stav","function"=>"RevizeGetFilterStateName","returnValue"=>"name"),
                        "failure"=>array("name"=>"Závady","function"=>"RevizeGetFilterFailureName","returnValue"=>"name"),
                     );
    parse_str($_SERVER["QUERY_STRING"], $arguments);
    foreach($arguments as $name =>$value){
        $tmparg = $arguments;
        if (in_array($name,$allowed)){
            if ($value !=""){
                if (is_array($nameList[$name])){
                    unset($tmparg[$name]);
                    if(array_key_exists("function",$nameList[$name])){
                        $data = ($nameList[$name]["function"])($value);
                        $itemValue = " = ".$data[$nameList[$name]["returnValue"]];
                    }else{
                        $data = "";
                        $itemValue = "";
                    }
                    
                    $itemName = $nameList[$name]["name"];
                }else{
                    unset($tmparg[$name]);
                    $valueList = explode("|",$value);
                    $itemValue = " = ". (count($valueList)==2 ? $valueList[1] : $value);
                    $itemName  = $nameList[$name];
                }
                echo "<code class=' place-left ml-1 bg-lightCyan fg-white'><strong>".$itemName."</strong>".$itemValue." <a href=\"".$_SERVER["SCRIPT_NAME"]."?".http_build_query($tmparg)."\"><span class='ml-1 mif-cancel fg-dark'></span></a></code>";
            }
            
        }
    }
}


function RevizeTypeFilterButtons(){
    $types = RevizeListTemplateTypes();
    $filterArray = Array("supplier_id","subject_id","spravce_id","template_id");
    parse_str($_SERVER["QUERY_STRING"], $arguments);
    echo "<div class='row' >";
    $tmparg = $arguments;
    foreach($types as $type){
        $argList = Array();
        if (IsSet($_GET[$type["revize_template_type_id"]])){
            // hodnota nastavena na 1 - zrusime v linku
            if ($_GET[$type["revize_template_type_id"]]==1){
                $val ="";
                $color = $type["color"];
                $argList[($type["revize_template_type_id"])]=$val;
            }else{
                $val = "1";
                $color = "gray";
                $argList[($type["revize_template_type_id"])]=$val;
            }
        }else{
            $tmparg[$type["revize_template_type_id"]]=1;
            $color = "gray";
            $val =1;
            $argList[($type["revize_template_type_id"])]=$val;
        }
        
        foreach($filterArray as $item){
            if (array_key_exists($item,$_GET) && $_GET[$item]!=""){
                $argList[$item] = $_GET[$item];
            }
        }
        echo "<div class='cell-4  text-center'><button class='fg-white button bg-".$color."' style='width:100px' onClick='window.location.href=\"".$_SERVER["SCRIPT_NAME"]."?".http_build_query($argList)."\"' ><span class='mif-".$type["icon"]."'></span> &nbsp;".$type["name"]."</button></div>";
    }
    echo "</div>";

}
    

function RevizeGetUsedSuppliers(){
    $query = "select DISTINCT su.supplier_id, su.ic, su.name from revize r JOIN supplier su ON su.supplier_id=r.supplier_id;";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}


function RevizeGetSupplierContact($id){
    $query = "Select * from supplier_contact where supplier_contact_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}


function revizeAddNote($id,$text,$color,$isSystem = 0){
    
    $createdByName  = $isSystem==0 ? (IsSet($_SESSION["displayName"])   ? $_SESSION["displayName"] : "SYSTEM") : "SYSTEM";
    $createdBy      = IsSet($_SESSION["user_id"])       ? $_SESSION["user_id"]      : 0;
    $insertData = Array(
        Array("s","createdByName",  $createdByName),
        Array("i","createdBy",      $createdBy),
        Array("i","revize_id",      $id),
        Array("s","text",           $text),
        Array("s","color",          $color)
    );
    return SQL_Insert("revize_note",$insertData);
}



function RevizeGetNotes($id){
    $query = "Select * from revize_note WHERE revize_id=? ORDER BY revize_note_id DESC";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRows($sql);
}

function RevizeGetFailures($id){
    $query = "Select rz.*, rzt.*, r.subject_id from revize_zavada rz JOIN revize r ON r.id=rz.revize_id JOIN revize_zavada_type rzt ON rz.failure_type=rzt.revize_zavada_type_id WHERE rz.revize_id=? ORDER BY rz.created DESC";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRows($sql);
}

function RevizeGetFailureTypes(){
    $query = "Select * from revize_zavada_type";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql);
}

function RevizeGetFailure($id){
    $query = "Select rz.*,rd.revize_document_id from revize_zavada rz LEFT JOIN revize_document rd ON rd.failure_id=rz.revize_zavada_id WHERE rz.revize_zavada_id=?; ";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}


function RevizeGetDocuments($id,$type=""){
    $sql_type = $type == "" ? "" : " AND document_type='".$type."'";
    $query = "Select * from revize_document WHERE revize_id=? ".$sql_type."  ORDER BY created DESC";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRows($sql);
}

function RevizeGetUnassignedDocuments($id,$type=""){
    $sql_type = $type == "" ? "" : " AND document_type='".$type."'";
    $query = "Select * from revize_document WHERE revize_id=? ".$sql_type." AND failure_id IS NULL ORDER BY created DESC";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRows($sql);
}

function RevizeGetDocument($id){
    $query = "Select * from revize_document WHERE revize_document_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}

function RevizeGetOrderEmails($id){
    //$query = "Select * from factory_sendmail WHERE module='revize' and item_id=? order by created DESC";
    $query = "SELECT * FROM (
		        SELECT 'sent' as 'type', e.action, e.id, e.sender, e.toRecipients, e.subject, e.status, e.created 
    		        FROM factory_sendmail e WHERE e.module='revize' AND e.item_id=?
	            UNION ALL
    	            SELECT 'received' as 'type', 'email' as 'action', e.id, e.senderEmail as 'sender', e.toRecipients, e.subject, 'Assigned' as 'status', e.created
    		        FROM revize_email_inbox e WHERE e.revize_id=?
        ) as a ORDER BY a.created DESC;";

    $sql = DBConnection->prepare($query);
    $sql->bind_param("ii",$id,$id);
    return SQL_SelectRows($sql);
}

function RevizeGetEmailbyId($id,$type){
    if ($type=="sent"){
        $query = "Select * from factory_sendmail WHERE module='revize' and id=?";
    }else{
        $query = "Select * from revize_email_inbox WHERE id=?";
    }
    
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql);
}

function RevizeGetEmailByMessageId($messageId){
    $query = "SELECT id from revize_email_inbox WHERE messageId=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$messageId);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function RevizeGetEmailsToProcess(){
    $query = "SELECT i.*, IFNULL(i.processedDateTime,i.receivedDateTime) as 'lastUpdate', st.name as 'stateName', st.icon as 'stateIcon', st.color as 'stateColor', st.unprocessed,s.name as 'subjectName', s.address_street as 'address_street',
                (Select count(*) from revize_email_attachment a where a.emailId=i.id) as 'attachmentCount',
                (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'name',a.name)) from revize_email_attachment a WHERE a.emailId=i.id) as 'attachmentList'
                FROM revize_email_inbox i 
                JOIN revize_email_state st ON i.state=st.id AND st.unprocessed=1
                LEFT JOIN subject s ON s.subject_id=i.subject_id   
                ORDER BY lastUpdate DESC";
    $sql = DBConnection->prepare($query);
    //$sql->bind_param("ss",$lang,$type);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function RevizeGetEmailAttachment($id){
    $query = "SELECT * from revize_email_attachment WHERE id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}


function RevizeGetCountEmailsToProcess(){
    $query = "SELECT IFNULL(count(*),0)
                FROM revize_email_inbox i 
                JOIN revize_email_state st ON i.state=st.id AND st.unprocessed=1";
    $sql = DBConnection->prepare($query);
    return SQL_SelectValue($sql);
}

function RevizeGetInboxEmailById($id){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $query = "SELECT i.*, IFNULL(i.processedDateTime,i.receivedDateTime) as 'lastUpdate', st.name as 'stateName', st.icon as 'stateIcon', st.color as 'stateColor', st.unprocessed,
                (Select JSON_ARRAYAGG(JSON_OBJECT('attachmentId',a.id,'name',a.name)) from revize_email_attachment a WHERE a.emailId=i.id) as 'attachmentList'
                FROM revize_email_inbox i 
                LEFT JOIN subject s ON s.subject_id=i.subject_id
                JOIN revize_email_state st ON i.state=st.id
                WHERE i.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$id);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function RevizeGetActiveObnova4Subject($subject_id){
    $query = "SELECT r.* , rt.name as 'name', rt.repeat_interval,rt.repeat_unit,rt.renew_alarm, rt.type,  su.name as 'supplierName', su.ic as 'supplierIC', suc.name as 'contactName', rtt.name as 'typeName'
                FROM revize r
                JOIN subject s ON r.subject_id=s.subject_id AND s.active=1
                JOIN revize_template rt ON rt.revize_template_id=r.template_id AND rt.active=1
                JOIN revize_template_type rtt ON rtt.revize_template_type_id=rt.type
                JOIN supplier su ON su.supplier_id=r.supplier_id
                JOIN supplier_contact suc ON suc.supplier_contact_id=r.supplier_contact_id
                WHERE r.isDraft=1 and r.subject_id=?";

    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$subject_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}
?>