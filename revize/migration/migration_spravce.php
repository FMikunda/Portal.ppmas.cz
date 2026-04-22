<?php
session_start();
include ("../config.php");

include ($config["rootPath"]."/func/mysql_connect.php");
include ($config["basePath"]."/func/func_revize.php");
include ($config["rootPath"]."/func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."/func/security.php");
include ($config["rootPath"]."/func/email.php");


$query = "Select l.*, o.oid, o.name from ppmas.logins l JOIN ppmas.objekt o ON o.spravce=l.uid AND o.active=1 WHERE l.lastname like '%".$_GET["q"]."%';";
echo $query;

$sql = DBConnection->prepare($query);
$rows = SQL_SelectRows($sql);

echo "<table>";
foreach($rows as $row){
echo "<tr>";
echo "<td>".$row["firstname"]."</td>";
echo "<td>".$row["lastname"]."</td>";
echo "<td>".$row["oid"]."</td>";
echo "<td>".$row["name"]."</td>";



}





?>