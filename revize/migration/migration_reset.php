<?php
session_start();
include ("../config.php");

include ($config["rootPath"]."/func/mysql_connect.php");
include ($config["basePath"]."/func/func_revize.php");
include ($config["rootPath"]."/func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."/func/security.php");
include ($config["rootPath"]."/func/email.php");


//TRUNCATE TABLE revize_zavada;
//TRUNCATE TABLE revize;
//TRUNCATE TABLE revize_document;
//TRUNCATE TABLE revize_note;
//TRUNCATE TABLE revize_relationship
//UPDATE `revize` SET active=0 WHERE isDraft=0 and replacedBy is null and finished IS NOT NULL;

$res =   SQL_UpdateByQuery("TRUNCATE TABLE revize_zavada;");
var_dump($res);
echo "<hr/>";

$res =   SQL_UpdateByQuery("TRUNCATE TABLE revize;");
var_dump($res);
echo "<hr/>";

$res =   SQL_UpdateByQuery("TRUNCATE TABLE revize_document;");
var_dump($res);
echo "<hr/>";

$res =   SQL_UpdateByQuery("TRUNCATE TABLE revize_note;");
var_dump($res);
echo "<hr/>";

$res =   SQL_UpdateByQuery("TRUNCATE TABLE revize_relationship;");
var_dump($res);
echo "<hr/>";




?>