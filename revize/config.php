<?php
$appFolder = "revize";
$protocol = $_SERVER["SERVER_NAME"] == "portal.localhost" ? "http://" :"https://";

$config["module_admin"]="revizeservis";

$config["rootPath"]   = $_SERVER["DOCUMENT_ROOT"]."/";
$config["basePath"]   = $appFolder=="" ? $_SERVER["DOCUMENT_ROOT"] : $_SERVER["DOCUMENT_ROOT"]."/".$appFolder."/";
$config["emlPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/eml";
$config["attPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/att";
$config["docPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder;
$config["tmpPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/tmp";
$config["attUrlPath"] = $protocol.$_SERVER["SERVER_NAME"]."/files/".$appFolder;
$config["urlPath"]    = $protocol.$_SERVER["SERVER_NAME"]."/".$appFolder;
$config["urlRootPath"]= $protocol.$_SERVER["SERVER_NAME"];

$config["lightColor"] = "lightCyan";
$config["darkColor"] = "darkCyan";
$config["color"]      = "cyan";


$config["revizeTyp"] = Array(
    "R" => Array("name"=>"Revize","color"=>"lime",),
    "S" => Array("name"=>"Servis","color"=>"green",),
    "K" => Array("name"=>"Kalibrace","color"=>"amber",)
);


$config["sklonovani"] = Array(
    "R" => Array("Revize","Revize","Revizi","Revizi","Revize","Revizi","Revizi"),
    "S" => Array("Servis","Servise","Servisu","Servis","Servise","Servisu","Servisem"),
    "K" => Array("Kalibrace","Kalibrace","Kalibraci","Kalibraci","Kalibrace","Kalibraci","Kalibrací")
);
$config["objednavka"] = Array(
    "R" => Array("objednavam"=>"pravidelnou revizi","platnost"=>"poslední revize","provedeni"=>"provedení revize","termin"=>"revize"),
    "S" => Array("objednavam"=>"pravidelný servis","platnost"=>"posledního servisu","provedeni"=>"provedení servisu","termin"=>"servisní kontroly"),
    "K" => Array("objednavam"=>"pravidelnou kalibraci","platnost"=>"poslední kalibrace","provedeni"=>"provedení kalibrace","termin"=>"kalibrace")
);
$config["urgence"] = Array(
    "R" => Array("urguji"=>"revize","provedena"=>"byla revize"),
    "S" => Array("urguji"=>"servisu","provedena"=>"byl servis"),
    "K" => Array("urguji"=>"kalibrace","provedena"=>"byla kalibrace")
);

$config["documentType"] = Array(
    "P" => Array("icon"=>"file-powerpoint","color"=>"red","allowRemove"=>false),
    "M" => Array("icon"=>"mail","color"=>"cyan","allowRemove"=>false),
    "F" => Array("icon"=>"wrench","color"=>"magenta","allowRemove"=>false),
    "A" => Array("icon"=>"attachment","color"=>"gray","allowRemove"=>true)

);


if ($_SERVER["SERVER_NAME"]=="portal.localhost"){
    $_SESSION["displayName"] = "Helpdesk User";
    $_SESSION["access_token"] = "dasdasdasd";
    $_SESSION["upn"] = "fmikunda@pc365.cz";
    $_SESSION["user_id"] = 11;
    //$_SESSION["role"] = "admin";
}


?>