<?php


function GetSubjects(){
    $query = "Select *,IFNULL(address_street,name) as 'subjectName' from subject order by address_street";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function getModules(){
    $query = "Select * from user_module order by name";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function GetSubjectsAdminList(){
    $query = "SELECT s.*, 
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.subject_id=s.subject_id AND u1.role_id='spravce') as 'count_spravce',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.subject_id=s.subject_id AND u1.role_id='platby') as 'count_platby',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.subject_id=s.subject_id AND u1.role_id='ucetni') as 'count_ucetni',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.subject_id=s.subject_id AND u1.role_id='udrzba') as 'count_udrzba'
                FROM subject s ORDER BY s.address_street";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function GetSubjectCardsAdminList(){
    $query = "SELECT s.internal_id, s.subject_id, s.address_street, s.active, h.vlastnictvi, h.pasportizace, h.sprava_od, h.vchodu, h.email, h.pocet_bytu,
                (Select IFNULL(count(*),0) from subjectcard_data d JOIN subjectcard_area ar ON ar.area_id=d.area_id AND ar.area_type='U' WHERE d.subject_id=s.subject_id) as 'unitItems',
                (Select IFNULL(count(*),0) from subjectcard_data d JOIN subjectcard_area ar ON ar.area_id=d.area_id AND ar.area_type='S' WHERE d.subject_id=s.subject_id) as 'sharedItems',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.subject_id=s.subject_id AND u1.role_id='spravce') as 'count_spravce',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.subject_id=s.subject_id AND u1.role_id='platby') as 'count_platby',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.subject_id=s.subject_id AND u1.role_id='ucetni') as 'count_ucetni',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.subject_id=s.subject_id AND u1.role_id='udrzba') as 'count_udrzba',
                (select JSON_ARRAYAGG(JSON_OBJECT('service_id',se.service_id,'serviceName',se.serviceName,'status', IF(ISNULL(r.relationship_id),0,1),'icon',se.icon)) from subjectcard_service se LEFT JOIN subjectcard_service_relationship r ON r.service_id=se.service_id AND r.subject_id=s.subject_id) as 'serviceArray'
                FROM subject s 
                LEFT JOIN subjectcard_header h ON h.subject_id=s.subject_id
                WHERE external_id IS NOT NULL
                ORDER BY s.address_street";
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function getUsersAdminList(){
    $query = "Select u.*, r.name as 'roleName',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.user_id=u.id AND u1.role_id='spravce') as 'count_spravce',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.user_id=u.id AND u1.role_id='platby') as 'count_platby',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.user_id=u.id AND u1.role_id='ucetni') as 'count_ucetni',
                (SELECT COUNT(u1.user_id) FROM user_role_relationship u1 WHERE u1.user_id=u.id AND u1.role_id='udrzba') as 'count_udrzba',
                (SELECT COUNT(s.invoice_approver) FROM subject s WHERE s.invoice_approver=u.id AND s.active=1) as 'count_invoice_approver'
                FROM users u 
                    LEFT JOIN user_role r ON r.role_id=u.role_id
                    ORDER BY u.displayName";
    $sql = DBConnection->prepare($query);
    return   SQL_SelectRows($sql,MYSQLI_ASSOC);
}


function getUserRoleList($globalOnly=0){
    $sql_globalOnly = $globalOnly ==0 ? "" : "WHERE isGlobal=1";
    $query = "SELECT * FROM user_role ".$sql_globalOnly." ORDER BY poradi";
    $sql = DBConnection->prepare($query);
    return   SQL_SelectRows($sql,MYSQLI_ASSOC);
}
function getuserRole($role){
    $query = "SELECT * FROM user_role WHERE role_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$role);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function getListAllUsers(){
    $query = "Select id,displayName from users ORDER BY displayName";
    $sql = DBConnection->prepare($query);
    $rows =   SQL_SelectRows($sql,MYSQLI_ASSOC);
    $users = Array();
    foreach ($rows as $k =>$v){
        $users[$v["id"]] = $v["displayName"];
    }
    return $users;
}

function selectSubjectUsersByRole($subject_id, $role, $id){
    $users = getSubjectUsersByRole($subject_id, $role);
    echo "<OPTION value=\"\"></OPTION>\n";
    foreach($users as $k){
      $selected = $id == $k["id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["id"]."\" ".$selected.">".$k["displayName"]."</OPTION>\n";
    }
}

function getModulesForUser($id){
    $query = "Select * from user_module_admin where user_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function selectUserGlobalRole($role_id){
    $roles = getUserRoleList(1); //GlobalOnly
    echo "<OPTION value=\"\">Žádná role</OPTION>\n";
    foreach($roles as $k){
      $selected = $role_id == $k["role_id"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["role_id"]."\" ".$selected.">".$k["name"]."</OPTION>\n";
    }
}

function getUserModuleList(){
    $query = "SELECT * FROM user_module ORDER BY name";
    $sql = DBConnection->prepare($query);
    return   SQL_SelectRows($sql,MYSQLI_ASSOC);
}


function selectUserModuleRole($modules){
    $roles = getUserModuleList(); //GlobalOnly
    $modules = explode(",",$modules);
    echo "<OPTION value=\"\">Žádná role</OPTION>\n";
    foreach($roles as $k){
      $selected = @in_array($k["module_id"],$modules) ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["module_id"]."\" ".$selected.">".$k["name"]."</OPTION>\n";
    }
}


function getSubjectUsersByRole($subject_id, $role){
    $query = "Select u.* from user_role_relationship r JOIN users u ON u.id=r.user_id WHERE r.role_id='".$role."' AND r.subject_id=".$subject_id;
    $sql = DBConnection->prepare($query);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function getAllUsers(){
    $query = "Select u.*,r.name as 'roleName' from users u JOIN user_role r ON u.role_id=r.role_id order by u.displayName";
    $sql = DBConnection->prepare($query);
    return   SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function getSuppliers(){
    $query = "SELECT s.*,(Select JSON_ARRAYAGG(JSON_OBJECT('accountID',b.id,'prefix',b.prefix,'account',b.account,'bankCode',b.bankCode)) from supplier_bankaccount b WHERE b.supplier_id=s.supplier_id) as 'bankAccountList',e.modelName as 'extractModelName'                
                FROM supplier s 
                LEFT JOIN supplier_extractmodel e ON e.model=s.extractModel ORDER by s.name";
    $sql = DBConnection->prepare($query);
    return   SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function getPrescript4Subject($subject_id){
    $query = "SELECT * FROM rozpocet_polozky where subject_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$subject_id);
    return  SQL_SelectRows($sql,MYSQLI_ASSOC);
}


function getSupplierExtractModelSelect($model){
    $query  =   "Select * from supplier_extractmodel order by modelName";
    $sql    =   DBConnection->prepare($query);
    $rows   =   SQL_SelectRows($sql,MYSQLI_ASSOC);
    echo "<OPTION value=\"\"></OPTION>\n";
    foreach($rows as $k){
      $selected = $model == $k["model"] ? "SELECTED" : "";
      echo "<OPTION value=\"".$k["model"]."\" ".$selected.">".$k["modelName"]."</OPTION>\n";
    }
}

function getRoles($global = ""){
    $placeholder = ($global !="") ? "WHERE isGlobal=".$global : "";
    $query = "Select role_id,name from user_role ".$placeholder." order by poradi";
    $sql = DBConnection->prepare($query);
    return  SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function getSubjectSimple($id){
    $query = "Select *,IFNULL(address_street,name) as 'subjectName' from subject WHERE subject_id=? order by name";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return  SQL_SelectRow($sql,MYSQLI_ASSOC);
}


function getUserSimple($id){
    $query = "Select u.*,(Select GROUP_CONCAT(m.module_id) from user_module_admin m where m.user_id=u.id) as 'moduleAdmin' from users u WHERE u.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$id);
    return  SQL_SelectRow($sql,MYSQLI_ASSOC);
}


function getPermissionsOverviewForUser($user_id){
    $query = "SELECT s.internal_id, s.address_street as 'subjectName', GROUP_CONCAT(rr.role_id) as 'roles' 
                FROM subject s 
                JOIN user_role_relationship rr ON rr.subject_id=s.subject_id AND rr.user_id=? group by s.subject_id;";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$user_id);
    return SQL_SelectRows($sql,MYSQLI_ASSOC);
}

function getRolesByUserForSubject($subject_id){
    $query = "Select role_id,GROUP_CONCAT(user_id) as 'users' from user_role_relationship where subject_id=? group by role_id; ";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$subject_id);
    $permissions = SQL_SelectRows($sql,MYSQLI_ASSOC);
    $roles = Array();
    foreach ($permissions as $k =>$v){
        $roles[$v["role_id"]] = explode(",",$v["users"]);
    }
    return $roles;
}

function getRolesBySubjectForUser($user_id){
    $query = "Select role_id,GROUP_CONCAT(subject_id) as 'subjects' from user_role_relationship where user_id=? group by role_id; ";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$user_id);
    $permissions = SQL_SelectRows($sql,MYSQLI_ASSOC);
    $roles = Array();
    foreach ($permissions as $k =>$v){
        $roles[$v["role_id"]] = explode(",",$v["subjects"]);
    }
    return $roles;
}




?>