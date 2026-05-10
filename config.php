<?php
$protocol = $_SERVER["SERVER_NAME"] == "portal.localhost" ? "http://" :"https://";

$appFolder = "";
$portal["rootPath"]   = $_SERVER["DOCUMENT_ROOT"];
$portal["basePath"]   = $appFolder=="" ? $_SERVER["DOCUMENT_ROOT"]."/" : $_SERVER["DOCUMENT_ROOT"]."/".$appFolder."/";
$portal["emlPath"]    = $_SERVER["DOCUMENT_ROOT"]."files/eml";
$portal["docPath"]    = $_SERVER["DOCUMENT_ROOT"]."files/dokumenty";
$portal["attPath"]    = $_SERVER["DOCUMENT_ROOT"]."files/att";
$portal["attUrlPath"] = $protocol.$_SERVER["SERVER_NAME"]."/files";
$portal["urlPath"]    = $appFolder == "" ? $protocol.$_SERVER["SERVER_NAME"] : $protocol.$_SERVER["SERVER_NAME"]."/".$appFolder;
$config["urlRootPath"]= $protocol.$_SERVER["SERVER_NAME"];

$config["module_admin"]="";


if ($_SERVER["SERVER_NAME"]=="portal.localhost"){
    $_SESSION["displayName"] = "Helpdesk User";
    $_SESSION["access_token"] = "dasdasdasd";
    $_SESSION["upn"] = "fmikunda@pc365.cz";
    $_SESSION["user_id"] = 10;
    $_SESSION["role"] = "admin";
}

?>