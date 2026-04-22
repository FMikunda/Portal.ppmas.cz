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

$query = "Select * from podatelna_svj_invoice_attachment";
$sql = DBConnection->prepare($query);
$docs = SQL_SelectRows($sql);

echo "<table style='border:1px solid'>";
echo "<tr>
            <th>dokument</th>
            <th>nazov</th>
            <th>state</th>
</tr>";


foreach (scandir($podatelnaSvj["attPath"]) as $file) {
    if ($file !== '.' && $file !== '..') {
        $query = "Select * from podatelna_svj_invoice_attachment where file='".$file."'";
        $sql = DBConnection->prepare($query);
        $doc = SQL_SelectRow($sql);
        $c= $docs ? "green" : "red";
        echo "<tr style='background-color:'".$c."'>";
        echo "<td>".$file."</td>";
        echo "<td>".$doc["name"]."</td>";
        echo "</tr>";
    }
}

die();






?>
