<?php
$appFolder = "podatelnasvj";
$protocol = $_SERVER["SERVER_NAME"] == "portal.localhost" ? "http://" :"https://";

$config["module_admin"]="podatelnasvj";

$podatelnaSvj["rootPath"]   = $_SERVER["DOCUMENT_ROOT"]."/";
$podatelnaSvj["basePath"]   = $appFolder=="" ? $_SERVER["DOCUMENT_ROOT"] : $_SERVER["DOCUMENT_ROOT"]."/".$appFolder."/";
$podatelnaSvj["emlPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/eml";
$podatelnaSvj["attPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/att";
$podatelnaSvj["tmpPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/tmp";
$podatelnaSvj["attUrlPath"] = $protocol.$_SERVER["SERVER_NAME"]."/files/".$appFolder."/att";
$podatelnaSvj["urlPath"]    = $protocol.$_SERVER["SERVER_NAME"]."/".$appFolder;
$podatelnaSvj["urlRootPath"]      = $protocol.$_SERVER["SERVER_NAME"];

$podatelnaSvj["extractScoreTable"] = Array(
    98 => Array("icon"=>"star-full","color"=>"lime"),
    96 => Array("icon"=>"star-full","color"=>"green"),
    94 => Array("icon"=>"star-half","color"=>"amber"),
    92 => Array("icon"=>"star-half","color"=>"orange"),
    90 => Array("icon"=>"star-empty","color"=>"red"),
    88 => Array("icon"=>"star-empty","color"=>"magenta")
);


if ($_SERVER["SERVER_NAME"]=="intranet.localhost"){
    $_SESSION["displayName"] = "ADMIN - Spravce";
    $_SESSION["access_token"] = "dasdasdasd";
    $_SESSION["upn"] = "podatelna@ppmas.cz";
    $_SESSION["user_id"] = 11;
    //$_SESSION["role"] = "admin";
}


?>