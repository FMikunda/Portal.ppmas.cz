<?php


function getDocuments(){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize

    $query = "SELECT d.*, IFNULL(s.address_street, s.name) as 'subject_name', u.displayName 
                FROM doc_dokument d 
                JOIN subject s ON s.subject_id=d.subject_id ".$spravceFilter." and s.active=1
                LEFT JOIN users u ON u.id=d.createdBy
                ";
    $sql = DBConnection->prepare($query);
    return   SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function getDocument($id){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $query = "SELECT d.*, IFNULL(s.address_street, s.name) as 'subject_name', u.displayName 
                FROM doc_dokument d 
                JOIN subject s ON s.subject_id=d.subject_id ".$spravceFilter." and s.active=1
                LEFT JOIN users u ON u.id=d.createdby
                WHERE d.document_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return   SQL_SelectRow($sql,MYSQLI_ASSOC);
}


function getReports(){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $types              = SQL_GetTableEnumValues("doc_report","report_type");

    $typeFilter         = IsSet($_GET["filter"]) && in_array($_GET["filter"],$types) ? "AND r.report_type='".$_GET["filter"]."'" : "";

    $query = "SELECT r.*, IFNULL(s.address_street, s.name) as 'subject_name', u.displayName 
                FROM doc_report r 
                JOIN subject s ON s.subject_id=r.subject_id ".$spravceFilter."
                LEFT JOIN users u ON u.id=r.createdby
                WHERE 1=1 ".$typeFilter;

    $sql = DBConnection->prepare($query);
    return   SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function getReport($id){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $query = "SELECT r.*, IFNULL(s.address_street, s.name) as 'subject_name', u.displayName 
                FROM doc_report r 
                JOIN subject s ON s.subject_id=r.subject_id ".$spravceFilter."
                LEFT JOIN users u ON u.id=r.createdby
                WHERE r.report_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return   SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function getZapisy(){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $types              = SQL_GetTableEnumValues("doc_zapis","zapis_type");

    $typeFilter         = IsSet($_GET["filter"]) && in_array($_GET["filter"],$types) ? "AND z.zapis_type='".$_GET["filter"]."'" : "";

    $query = "SELECT z.*, IFNULL(s.address_street, s.name) as 'subject_name', u.displayName 
                FROM doc_zapis z 
                JOIN subject s ON s.subject_id=z.subject_id ".$spravceFilter."
                LEFT JOIN users u ON u.id=z.createdby
                WHERE 1=1 ".$typeFilter;

    $sql = DBConnection->prepare($query);
    return   SQL_SelectRows($sql,MYSQLI_ASSOC);
}
function getZapis($id){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $query = "SELECT z.*, IFNULL(s.address_street, s.name) as 'subject_name', u.displayName 
                FROM doc_zapis z 
                JOIN subject s ON s.subject_id=z.subject_id ".$spravceFilter."
                LEFT JOIN users u ON u.id=z.createdby
                WHERE z.zapis_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return   SQL_SelectRow($sql,MYSQLI_ASSOC);
}


function getSmlouvy(){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    $filter             = SmlouvaFilterGetQuery("sm");
    $sqlCondition       = count($filter["condition"])>0 ? " AND ".join(" AND ",$filter["condition"]) : "";
    $sqlStateCondition  = empty(@$_GET["state"]) ? "" : " AND ". SmlouvaFilterState(@$_GET["state"],"sm");
    

    $query = "SELECT sm.*, st.type_name, su.ic as 'supplier_ic', su.name as 'supplier_name', IFNULL(s.address_street, s.name) as 'subject_name', u.displayName 
                FROM doc_smlouva sm 
                JOIN subject s ON s.subject_id=sm.subject_id ".$spravceFilter."
                LEFT JOIN supplier su ON sm.supplier_id=su.supplier_id
                LEFT JOIN doc_smlouva_type st ON st.smlouva_type_id=sm.smlouva_type_id
                LEFT JOIN users u ON u.id=sm.createdby
                WHERE 1=1 ".$sqlCondition." ".$sqlStateCondition;
    $sql = DBConnection->prepare($query);
    if (count($filter["values"])>0){
        $sql->bind_param(join("",$filter["valueTypes"]), ...$filter["values"]);
    }
    return   SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function SmlouvaFilterState($state, $prefix=""){
    $prefix = $prefix=="" ? "" : $prefix.".";
    if(is_null($state)){
        return "";
    }
    If ($state=="valid"){
        return $prefix."state=1";
    }else if($state =="invalid"){
        return $prefix."state=0";
    }else{
        return "";
    }
}

function SmlouvaFilterGetQuery(string $prefix=""){
    $filter = Array(        "type_id"              =>Array("field"=>"smlouva_type_id",     "type"=>"i","operand"=>"="),
                            "subject_id"        =>Array("field"=>"subject_id",              "type"=>"i","operand"=>"="),
                            "supplier_id"       =>Array("field"=>"supplier_id",             "type"=>"i","operand"=>"="),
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



function getSmlouva($id){
    $spravceFilter      = limitSubjectView(Array("spravce")); // spravce uvidi jenom sve revize
    
    $query = "SELECT sm.*, st.type_name, su.ic as 'supplier_ic', su.name as 'supplier_name', IFNULL(s.address_street, s.name) as 'subject_name', u.displayName 
                FROM doc_smlouva sm 
                JOIN subject s ON s.subject_id=sm.subject_id ".$spravceFilter."
                LEFT JOIN supplier su ON sm.supplier_id=su.supplier_id
                LEFT JOIN doc_smlouva_type st ON st.smlouva_type_id=sm.smlouva_type_id
                LEFT JOIN users u ON u.id=sm.createdby
                WHERE sm.smlouva_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return   SQL_SelectRow($sql,MYSQLI_ASSOC);
}



function ReportFilterButtons(){
    $typeUrl = "";
    $types = SQL_GetTableEnumValues("doc_report","report_type");
    $filterArray = Array("subject_id");

    foreach($types as $k=>$v){
        $argList = Array();
        $argList["filter"]=$v;
        $name = $v;
        if (IsSet($_GET["filter"]) && $_GET["filter"]==$v){
            $color = "cyan";
            unset($argList["filter"]);
        }else{
            $color="darkGray";
        }

        foreach($filterArray as $item){
            if (array_key_exists($item,$_GET) && $_GET[$item]!=""){
                $argList[$item] = $_GET[$item];
            }
        }
       
            echo "<div class='cell  ml-3 text-center'><button class='fg-white button bg-".$color."' style='width:150px' onClick='window.location.href=\"".$_SERVER["SCRIPT_NAME"]."?".http_build_query($argList)."\"' >".$name."</button></div>";
    }
}


function ZapisFilterButtons(){
    $typeUrl = "";
    $types = SQL_GetTableEnumValues("doc_zapis","zapis_type");
    $filterArray = Array("subject_id");

    foreach($types as $k=>$v){
        $argList = Array();
        $argList["filter"]=$v;
        $name = $v;
        if (IsSet($_GET["filter"]) && $_GET["filter"]==$v){
            $color = "cyan";
            unset($argList["filter"]);
        }else{
            $color="darkGray";
        }

        foreach($filterArray as $item){
            if (array_key_exists($item,$_GET) && $_GET[$item]!=""){
                $argList[$item] = $_GET[$item];
            }
        }
       
            echo "<div class='cell  ml-3 text-center'><button class='fg-white button bg-".$color."' style='width:170px' onClick='window.location.href=\"".$_SERVER["SCRIPT_NAME"]."?".http_build_query($argList)."\"' >".$name."</button></div>";
    }
}

function docGetAttachments($type,$item_id){
    $query = "SELECT * from doc_attachment WHERE document_type=? AND item_id=? ORDER BY created ";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("si",$type,$item_id);
    return   SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function docGetAttachment($id){
    $query = "SELECT * from doc_attachment WHERE attachment_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return   SQL_SelectRow($sql,MYSQLI_ASSOC);
}


?>