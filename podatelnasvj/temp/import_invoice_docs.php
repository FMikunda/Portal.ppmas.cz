<?php
$appFolder = "podatelnasvj";
$protocol = $_SERVER["SERVER_NAME"] == "portal.localhost" ? "http://" :"https://";

$podatelnaSvj["rootPath"]   = $_SERVER["DOCUMENT_ROOT"]."/";
$podatelnaSvj["basePath"]   = $appFolder=="" ? $_SERVER["DOCUMENT_ROOT"] : $_SERVER["DOCUMENT_ROOT"]."/".$appFolder."/";
$podatelnaSvj["emlPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/eml";
$podatelnaSvj["attPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/att";
$podatelnaSvj["tmpPath"]    = $_SERVER["DOCUMENT_ROOT"]."/files/".$appFolder."/tmp";
$podatelnaSvj["attUrlPath"] = $protocol.$_SERVER["SERVER_NAME"]."/files/".$appFolder."/att";
$podatelnaSvj["urlPath"]    = $protocol.$_SERVER["SERVER_NAME"]."/".$appFolder;


include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/email.php");

ini_set ( "display_errors", 1);
ini_set ( "display_startup_errors", 1);
ini_set ( "html_errors", "1");
error_reporting(1);


If (!IsSet($_GET["oid"])){
    die("no objekt_id");
}





$podatelnaSvj["attPathOrg"] = $_SERVER["SERVER_NAME"]=="portal.localhost" ? "c:/web/www_Apache/ppmas/upload": "/var/www/upload";
$podatelnaSvj["attPathBck"] = $_SERVER["SERVER_NAME"]=="portal.localhost" ? "c:/web/www_Apache/ppmas/upload": "/restorepoint/var/www/upload";

$objekt_id = $_GET["oid"];


$query    = "Select f.* from ppmas.faktury f WHERE f.oid=".$objekt_id." AND (f.rok=24 || f.rok=25) order by f.oid";
$sql        = DBConnection->prepare($query);

$faktury = SQL_SelectRows($sql);


foreach($faktury as $f){
    $out = "";



    echo "<h5>".$f["printID"]."</h5>";

    $query = "Select * from ppmas.faktury_dokumenty where fid=".$f["id"];
    $sql        = DBConnection->prepare($query);
    $dokumenty = SQL_SelectRows($sql);
    if ($dokumenty){
        echo  "<div style='color:green'><b>Pocet Dokumentu: ".count($dokumenty)."</b></div>";

        foreach($dokumenty as $d){
            $query = "Select * from ppmas.dokument where typ='faktura' and iid=".$d["id"];
            $sql        = DBConnection->prepare($query);
            $subor = SQL_SelectRow($sql);
            if ($subor){
                echo  "<div style='color:grey'>  &nbps;&nbps;<b>Subor: ".$subor["subor"]." - <code>".$subor["filename"]."</code></b></div>";
                $org = $podatelnaSvj["attPathOrg"]."/".$subor["filename"];
                $bck = $podatelnaSvj["attPathBck"]."/".$subor["filename"];

                if (file_exists($org)){
                    echo  "<div style='color:green'>&nbsp;&nbps;<b>Orginal file exists</b></div>";
                }else{
                    echo  "<div style='color:red'><b>&nbps;&nbps;EEROR - ORG File missing</b></div>";
                    if (file_exists($bck)){
                        echo  "<div style='color:green'>&nbsp;&nbps;&nbps;<b>Backup file exists - Copying</b></div>";
                        copy($bck,$org);
                    }else{
                        echo  "<div style='color:red'><b>&nbps;&nbps;&nbps;EEROR - Backup File missing</b></div>";
                    }
                }
            }
        }
    }else{
        echo  "<div style='color:red'><b>EEROR - No Documents in faktury_dokumenty</b></div>";
    }
    
}
die();






?>
