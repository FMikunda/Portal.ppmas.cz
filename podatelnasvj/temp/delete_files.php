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



$query = "SELECT i.emailHash,i.id as 'email_id',a.file as 'attHash', a.id as 'att_id' 
            FROM podatelna_svj_email_inbox i 
            LEFT JOIN podatelna_svj_email_attachment a ON a.emailId=i.id 
            WHERE i.state!=99";

$sql = DBConnection->prepare($query);
$emails =  SQL_SelectRows($sql,MYSQLI_ASSOC);

foreach($emails as $e){
    $emailPath   = $podatelnaSvj["emlPath"]."/".$e["emailHash"];
    $attPath    = $podatelnaSvj["attPath"]."/".$e["attHash"];

    if (file_exists($emailPath)){
        if (@$email != $e["email_id"]){
            echo "<br/>Novy email<br/>";

            $result = unlink($emailPath) ? "OK" : "ERR";
            echo "EML - ".$result." - ".$e["emailHash"]."<br/>";
            SQL_Delete("podatelna_svj_email_inbox",$e["email_id"]);
        }

        $result = unlink($attPath) ? "OK" : "ERR";
        echo "  ATT - ".$result." - ".$e["attHash"]."<br/>";
        SQL_Delete("podatelna_svj_email_attachment",$e["att_id"]);
    }
}





?>