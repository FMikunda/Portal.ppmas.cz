<?php
$appFolder = "factory";
$protocol = @$_SERVER["SERVER_NAME"] == "portal.localhost" ? "http://" :"https://";

$factory["rootPath"]   = $_SERVER["DOCUMENT_ROOT"]."/";
$factory["basePath"]   = $appFolder=="" ? $_SERVER["DOCUMENT_ROOT"] : $_SERVER["DOCUMENT_ROOT"]."/".$appFolder."/";
$factory["emlPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/eml";
$factory["attPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/att";
$factory["tmpPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/tmp";
$factory["attUrlPath"] = $protocol.$_SERVER["SERVER_NAME"]."/files/".$appFolder."/att";
$factory["urlPath"]    = $protocol.$_SERVER["SERVER_NAME"]."/".$appFolder;


?>