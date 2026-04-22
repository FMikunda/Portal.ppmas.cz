<?php
$appFolder = "helpdesk";
$protocol = $_SERVER["SERVER_NAME"] == "portal.localhost" ? "http://" :"https://";

$config["module_admin"]="helpdesk";

$config["rootPath"]   = $_SERVER["DOCUMENT_ROOT"]."/";
$config["basePath"]   = $appFolder=="" ? $_SERVER["DOCUMENT_ROOT"] : $_SERVER["DOCUMENT_ROOT"]."/".$appFolder."/";
$config["emlPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/eml";
$config["attPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/att";
$config["tmpPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/tmp";
$config["attUrlPath"] = $protocol.$_SERVER["SERVER_NAME"]."/files/".$appFolder;
$config["urlPath"]    = $protocol.$_SERVER["SERVER_NAME"]."/".$appFolder;
$config["urlRootPath"]= $protocol.$_SERVER["SERVER_NAME"];

$config["lightColor"] = "lightMauve";
$config["darkColor"] = "darkMauve";
$config["color"]      = "mauve";

$config["documentType"] = Array(
    "P" => Array("icon"=>"file-powerpoint","color"=>"red","allowRemove"=>false),
    "M" => Array("icon"=>"mail","color"=>"cyan","allowRemove"=>false),
    "F" => Array("icon"=>"wrench","color"=>"magenta","allowRemove"=>false),
    "A" => Array("icon"=>"attachment","color"=>"gray","allowRemove"=>true)
);

$config["sklonovani"] = Array(
    "nalezen"   => Array("Nalezeno","Nalezen","Nalezeny","Nalezeno"),
    "zaznam"    => Array("záznamu","záznam","záznamy","záznamů"),
);


if ($_SERVER["SERVER_NAME"]=="portal.localhost"){
    $_SESSION["displayName"] = "Spravce";
    $_SESSION["access_token"] = "dasdasdasd";
    $_SESSION["upn"] = "podatelna@ppmas.cz";
    $_SESSION["user_id"] = 817;
    $_SESSION["role"] = "admin";
}


?>