<?php


$oauth["appid"]      = "714460ef-5224-4239-8e06-8f14e40dd20b";
$oauth["tennantid"]  = "2c7f79cd-a4a1-4f8d-a29e-204affc0d03b";
//$oauth["secret"]     = "5c0c3243-ce4b-42f1-92fd-3135263db308";
$oauth["secret"]    = "6c44607b-f07d-43c1-9c4e-6cfecdbc9766";
//IAX8Q~5OCXYFNac45353tYKNFQgSpVTD380P_dl2

if (!IsSet($_SESSION["permissions"])){
    securityGetUserPermissions();
}


function oAuthSaveLoggedUser(){
    $ch = curl_init ();
    curl_setopt ($ch, CURLOPT_HTTPHEADER, array ('Authorization: Bearer '.$_POST["access_token"],'Conent-type: application/json'));
    curl_setopt ($ch, CURLOPT_URL, "https://graph.microsoft.com/v1.0/me/");
    curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec ($ch);
    var_dump($output);
    $response = json_decode ($output, 1);
    curl_close ($ch);
    if (array_key_exists ('error', $response)){  
        $_SESSION["error"] = $response["error"];
    }else{
        $_SESSION['access_token']   = $_POST['access_token'];
        $_SESSION['displayName']    = $response["displayName"];
        $_SESSION['upn']            = $response["userPrincipalName"];
        $_SESSION['data']           = $response;
    }
    header ('Location: https://portal.localhost/oauth.php');
}


// Redirect to MS to Authorize, return to redirect_uri
function oAuthDoAuthorize(){
    global $oauth;
    $login_url ="https://login.microsoftonline.com/".$oauth["tennantid"]."/oauth2/v2.0/authorize";
    $params = array ('client_id' =>$oauth["appid"],
                    'redirect_uri' =>'https://portal.localhost/oauth.php',
                    'response_type' =>'token',
                    'response_mode' =>'form_post',
                    'scope' =>'https://graph.microsoft.com/User.Read',
                    'state' =>$_SESSION['state']);
    header ('Location: '.$login_url.'?'.http_build_query ($params));
}

function securityIsUserLoggedIn(){
 return IsSet($_SESSION["access_token"]) ? true : false;
}

function securityCheckLoggedUser(){
    if (IsSet($_SESSION["access_token"])){
        $query = "Select * from users where upn LIKE ?";
        $sql = DBConnection->prepare($query);
        $sql->bind_param("s",$_SESSION["upn"]);
        $user = SQL_SelectRow($sql);
        if ($user){
            $_SESSION["role"]       = $user["role_id"];
            $_SESSION["user_id"]    = $user["id"];
        }else{
            return false;
        }
    }
}


function securityAddUser(){
    $user = securityGetOldUser();
    $insertData = Array(
        Array("s","upn",        $_SESSION["upn"]),
        Array("s","email",      $_SESSION["upn"]),
        Array("s","displayName",$_SESSION["displayName"]),
        Array("i","uid",        $user["uid"]),
        Array("i","token_expiry",         1)
    );
    $updateData = Array(  Array("i","token_expiry",1));
    $insertResult = SQL_Insert("users",$insertData,$updateData);
}

function securityGetOldUser(){
    $query = "Select * from ppmas.logins WHERE email=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$_SESSION["upn"]);
    return SQL_SelectRow($sql,MYSQLI_ASSOC);
}

function securitGetGlobalRole(){
    $query = "Select ur.* from users u JOIN user_role ur ON u.role_id=ur.role_id WHERE u.id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$_SESSION["user_id"]);
    return SQL_SelectRow($sql);
}

function securityGetUserPermissions(){
    
    // Prava na objekty
    $query = "Select role_id,GROUP_CONCAT(subject_id) as 'rights' from user_role_relationship where user_id=? group by role_id;";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$_SESSION["user_id"]);
    $permissions = SQL_SelectRows($sql,MYSQLI_ASSOC);
    foreach ($permissions as $k =>$v){
        $_SESSION["permissions"][$v["role_id"]] = $v["rights"];
    }
    
    // Schvalovatel faktur
    $query = "Select GROUP_CONCAT(subject_id) as 'rights' from subject where invoice_approver=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$_SESSION["user_id"]);
    $permissions = SQL_SelectRows($sql,MYSQLI_ASSOC);
    foreach ($permissions as $k =>$v){
        $_SESSION["permissions"]["invoice_approver"] = $v["rights"];
    }

    // Admin prava na moduly
    $query = "Select GROUP_CONCAT(module_id) as 'rights' from user_module_admin where user_id=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("i",$_SESSION["user_id"]);
    $permissions = SQL_SelectRow($sql,MYSQLI_ASSOC);
    $_SESSION["permissions"]["module_admin"] = $permissions["rights"];
}

//securityCheckRoleAccess(Array("spravce","platby"));
// Vrati TRUE pokud je uzivatel globalAdmin nebo pokud jeho role je v seznamu pozadovanych pro danou akci
function securityCheckRoleAccess($requiredRoleArray){
    // Global admin
    if (@$_SESSION["role"]=="admin") return true;

    // Module admin
    if (array_key_exists("config",$GLOBALS) && array_key_exists("module_admin",$GLOBALS["config"]) && array_key_exists("module_admin",$_SESSION["permissions"])){
        if (strpos(".".$_SESSION["permissions"]["module_admin"],$GLOBALS["config"]["module_admin"])==true){ // ".". na zacatku prida tecku - string nezacina nulou => neni false
            return true;
        }
    }
    // Globalni role a prava na skupinu
    foreach($requiredRoleArray as $role){
       if (@$_SESSION["role"]==$role) return true; //globalni role
       if (array_key_exists($role,$_SESSION["permissions"])) return true; //prava na skupinu
    }
    return false;
}

// Vrati true pokud je uzivatel clenem globalni role nebo module admin
function securityCheckGlobalRoleAccess($requiredGlobalRoleArray){
    // Global admin
    if (@$_SESSION["role"]!="") return true;

    // Module admin
    if (array_key_exists("config",$GLOBALS) && array_key_exists("module_admin",$GLOBALS["config"]) && array_key_exists("module_admin",$_SESSION["permissions"])){
        if (strpos(".".$_SESSION["permissions"]["module_admin"],$GLOBALS["config"]["module_admin"])==true){ // ".". na zacatku prida tecku - string nezacina nulou => neni false
            return true;
        }
    }
    // Globalni role
    foreach($requiredGlobalRoleArray as $role){
        if (@$_SESSION["role"]==$role) return true; //globalni role
    }
    return false;
}

// Zkontroluje jestli ma role prava na dany objekt (spravce, invoice_approver,...)
function securityCheckRoleAccessForSubject($requiredRoleArray,$subjectList = null){
    // Povol pro globalni roli
    if (@$_SESSION["role"]!="") return true;
    // Module admin
    if (array_key_exists("config",$GLOBALS) && array_key_exists("module_admin",$GLOBALS["config"]) && array_key_exists("module_admin",$_SESSION["permissions"])){
        if (strpos(".".$_SESSION["permissions"]["module_admin"],$GLOBALS["config"]["module_admin"])==true){ // ".". na zacatku prida tecku - string nezacina nulou => neni false
            return true;
        }
    }
    //Lokalni role
    foreach($requiredRoleArray as $role){
        if (array_key_exists($role,$_SESSION["permissions"])){
            return (count(array_intersect(explode(",",$_SESSION["permissions"][$role]), $subjectList))>0) ? true : false;
        }
    }
    return false;
}

function securityCheckRoleAccess2($requiredRoleArray){
    if (@$_SESSION["role"]=="admin") return true;

    foreach($requiredRoleArray as $role){
        echo "processing ".$role."<br/>";
        // Kontrola hlavni role
        if (@$_SESSION["role"]==$role){
            echo "match found ".$_SESSION["role"]."=".$role."<br/>";
            return true;
        }
        // Kontrola opravneni
        echo "perms:".var_dump($_SESSION["permissions"])."<br/>";
        if (array_key_exists($role,$_SESSION["permissions"])) return true;
    }
    return false;

}


function limitSubjectView($roles,$tabIndex="s"){
    // Prida do query limit zobrazeni na prirazene objekty
    // Tyto role uvidi jenom objekty, ktere ma prirazene

    // Pokud je clenem globalni role, nic nefiltrujeme =>vidi vsechno
    if (securityCheckGlobalRoleAccess(Array()) == true){
        return "";
    }

    $roles = is_array($roles) ? $roles : Array("spravce","ucetni","helpdesk");
    $showOnlyFirst = true;
    $sqlShowOnlyCondition = "";
    if (@$_SESSION["role"]==""){
        foreach ($roles as $role){
            if (array_key_exists($role,$_SESSION["permissions"])){
                $sqlShowOnlyCondition .= ($showOnlyFirst==true) ? "AND (".$tabIndex.".subject_id IN (".$_SESSION["permissions"][$role].")" : " OR ".$tabIndex.".subject_id IN (".$_SESSION["permissions"][$role].")";
                $showOnlyFirst = false;
            }
        }
    }
    $sqlShowOnlyCondition .= ($showOnlyFirst==false) ? ")" : "";
    return $sqlShowOnlyCondition;
}






?>