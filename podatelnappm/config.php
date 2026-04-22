<?php
$appFolder = "podatelnappm";
$protocol = $_SERVER["SERVER_NAME"] == "portal.localhost" ? "http://" :"https://";

$podatelnaPPM["rootPath"]   = $_SERVER["DOCUMENT_ROOT"]."/";
$podatelnaPPM["basePath"]   = $appFolder=="" ? $_SERVER["DOCUMENT_ROOT"] : $_SERVER["DOCUMENT_ROOT"]."/".$appFolder."/";
$podatelnaPPM["emlPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/eml";
$podatelnaPPM["attPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/att";
$podatelnaPPM["tmpPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/tmp";
$podatelnaPPM["attUrlPath"] = $protocol.$_SERVER["SERVER_NAME"]."/files/".$appFolder."/att";
$podatelnaPPM["urlPath"]    = $protocol.$_SERVER["SERVER_NAME"]."/".$appFolder;
$podatelnaPPM["urlRootPath"]= $protocol.$_SERVER["SERVER_NAME"];
$podatelnaPPM["lightColor"] = "lightPink";
$podatelnaPPM["color"]      = "pink";

$podatelnaPPM["extractScoreTable"] = Array(
    98 => Array("icon"=>"star-full","color"=>"lime"),
    96 => Array("icon"=>"star-full","color"=>"green"),
    94 => Array("icon"=>"star-half","color"=>"amber"),
    92 => Array("icon"=>"star-half","color"=>"orange"),
    90 => Array("icon"=>"star-empty","color"=>"red"),
    88 => Array("icon"=>"star-empty","color"=>"magenta")
);


if ($_SERVER["SERVER_NAME"]=="portal.localhost"){
    $_SESSION["displayName"] = "ADMIN - Spravce";
    $_SESSION["access_token"] = "dasdasdasd";
    $_SESSION["upn"] = "podatelna@ppmas.cz";
    $_SESSION["user_id"] = 23;
    $_SESSION["role"] = "podatelna";
}


?>