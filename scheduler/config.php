<?php
$appFolder = "";
$_SERVER["DOCUMENT_ROOT"] = $_SERVER["DOCUMENT_ROOT"] = isset($_SERVER) && array_key_exists("DOCUMENT_ROOT",$_SERVER) ? $_SERVER["DOCUMENT_ROOT"] : "/var/www2/portal/";
$_SERVER["SERVER_NAME"]   = "portal.localhost";

$protocol = $_SERVER["SERVER_NAME"] == "portal.localhost" ? "http://" :"https://";
$portal["rootPath"]   = $_SERVER["DOCUMENT_ROOT"];
$portal["basePath"]   = $appFolder=="" ? $_SERVER["DOCUMENT_ROOT"]."/" : $_SERVER["DOCUMENT_ROOT"]."/".$appFolder."/";
$portal["emlPath"]    = $_SERVER["DOCUMENT_ROOT"]."files/eml";
$portal["docPath"]    = $_SERVER["DOCUMENT_ROOT"]."files/dokumenty";
$portal["attPath"]    = $_SERVER["DOCUMENT_ROOT"]."files/att";
$portal["attUrlPath"] = $protocol.$_SERVER["SERVER_NAME"]."/files";
$portal["urlPath"]    = $appFolder == "" ? $protocol.$_SERVER["SERVER_NAME"] : $protocol.$_SERVER["SERVER_NAME"]."/".$appFolder;

$portal["module_admin"]="";

?>