<?php

function SQL_SelectRow($sql,$mode = MYSQLI_BOTH){
    $sql->execute();
    $result = $sql->get_result();
    $data = $result->fetch_array($mode);
    return $data;
}

function SQL_SelectRows($sql,$mode = MYSQLI_BOTH){
    // MYSQLI_BOTH, MYSQLI_NUM, MYSQLI_ASSOC
    //mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $sql->execute();
    $result = $sql->get_result();
    $data = $result->fetch_all($mode);
    return $data;
}

function SQL_SelectValue($sql){
    $sql->execute();
    $result = $sql->get_result();
    $data = $result->fetch_row();
    return $data[0];
}

function SQL_SelectRowsByQuery($query,$mode,$params = false){
    Global $db;
    $sql = $db->prepare($query);
    return SQL_SelectRows($sql,$mode);
}

function SQL_Transaction_Start(){
    Global $db;
    mysqli_begin_transaction($db);
}

function SQL_Transaction_Commit(){
    Global $db;
    mysqli_commit($db);
}

function SQL_Transaction_Rollback(){
    Global $db;
    mysqli_rollback($db);
}

function SQL_Insert($table,$data,$updateData = []){
    global $db;
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $created = $createdBy =0;
    foreach($data as $key=>$val){
        $valueTypes[] = $val[0];
        $columnNames[] = '`' . $val[1]. '`';
        $placeHolders[] = '?';
        $values[] = $val[2];
        $created = $created==0 && $val[1]=="created" ? 1:$created;
        $createdBy = $createdBy==0 && $val[1]=="createdBy" ? 1:$createdBy;
    }
    if($created==0){
        $valueTypes[] = "s";
        $columnNames[] = '`created`';
        $placeHolders[] = '?';
        $values[] = date("Y-m-d H:i:s");
    }
    if($createdBy==0){
        $valueTypes[] = "s";
        $columnNames[] = '`createdBy`';
        $placeHolders[] = '?';
        $values[] = IsSet($_SESSION["user_id"]) ? $_SESSION["user_id"] : 0;
    }

    if (sizeof($updateData)>0){
        foreach($updateData as $key=>$val){
            $valueTypes[] = $val[0];
            $columnToUpdate[] = '`' . $val[1]. '`=?';
            $values[] = $val[2];
        }
        $onduplicate = "ON DUPLICATE KEY UPDATE ".join(",",$columnToUpdate).",created=NOW()";
    }else{
        $onduplicate = "";
    }
    
    $query = "Insert into ".$table." (".join(",",$columnNames).") VALUES (".join(",",$placeHolders).") ".$onduplicate;
    $sql = $db->prepare($query);
    $sql->bind_param(join("",$valueTypes), ...$values);
    $sql->execute();
    return $sql;
}


function SQL_InsertNoCreatedBy($table,$data,$updateData = []){
    global $db;
    //mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    foreach($data as $key=>$val){
        $valueTypes[] = $val[0];
        $columnNames[] = '`' . $val[1]. '`';
        $placeHolders[] = '?';
        $values[] = $val[2];
    }
    if (sizeof($updateData)>0){
        foreach($updateData as $key=>$val){
            $valueTypes[] = $val[0];
            $columnToUpdate[] = '`' . $val[1]. '`=?';
            $values[] = $val[2];
        }
        $onduplicate = "ON DUPLICATE KEY UPDATE ".join(",",$columnToUpdate);
    }else{
        $onduplicate = "";
    }
    $createdBy = IsSet($_SESSION["user_id"]) ? $_SESSION["user_id"] : 0;
    $query = "Insert into ".$table." (".join(",",$columnNames).") VALUES (".join(",",$placeHolders).") ".$onduplicate;
    $sql = $db->prepare($query);
    $sql->bind_param(join("",$valueTypes), ...$values);
    $sql->execute();
    return $sql;
}

function SQL_UpdateByQuery($query){
    global $db;
    $sql = $db->prepare($query);
    $sql->execute();
    return $sql;
}

// Customizace podminky
function SQL_Update2($table,$data,$idColumn,$idValue,$idType="i"){
    global $db;
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    foreach($data as $key=>$val)
    {
        $valueTypes[] = $val[0];
        $columnToUpdate[] = '`' . $val[1]. '`=?';
        $values[] = $val[2];
    }
    $valueTypes[] = $idType;
    $values[] = $idValue;
    $query = "UPDATE ".$table." SET ".join(",",$columnToUpdate)." WHERE ".$idColumn."=?";
    $sql = $db->prepare($query);
    $sql->bind_param(join("",$valueTypes), ...$values);
    $sql->execute();
    return $sql;
}

function SQL_Update($table,$id,$data){
    global $db;
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    foreach($data as $key=>$val)
    {
        $valueTypes[] = $val[0];
        $columnToUpdate[] = '`' . $val[1]. '`=?';
        $values[] = $val[2];
    }
    $valueTypes[] = "i";
    $values[] = $id;
    
    $query = "UPDATE ".$table." SET ".join(",",$columnToUpdate)." WHERE id=?";

    $sql = $db->prepare($query);
    $sql->bind_param(join("",$valueTypes), ...$values);
    $sql->execute();

    return $sql;
}

function SQL_Delete($table,$id,$column = "id"){
    global $db;
     $query = "DELETE FROM ".$table." WHERE ".$column."=?";

    $sql = $db->prepare($query);
    $sql->bind_param("i",$id);
    $sql->execute();
    return $sql;
}


function SQL_GetTableEnumValues($table,$column){
    $query = "SHOW COLUMNS FROM ".$table." LIKE '".$column."'";
    $sql = DBConnection->prepare($query);
    $data =  SQL_SelectRow($sql,MYSQLI_ASSOC);
    preg_match("/^enum\(\'(.*)\'\)$/", $data["Type"], $matches);
    $enum = explode("','", $matches[1]);
    return $enum;
}

?>