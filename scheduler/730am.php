<?php
// Odesila kazdy den na management
//Revize propadle vic nez mesic

session_start();
include ("config.php");


echo $portal["rootPath"]."func/mysql.php";

include ($portal["rootPath"]."func/mysql_connect.php");
include ($portal["rootPath"]."func/mysql.php");
include ($portal["rootPath"]."func/func_shared.php");
include ($portal["rootPath"]."func/security.php");
include ($portal["rootPath"]."func/email.php");

require_once ($portal["rootPath"]."revize/func/func_revize.php");


// Pondeli
if ((int)Date("N")==1){
    require_once ($portal["rootPath"]."revize/scheduler/email_overdue_spravce.php");
    require_once ($portal["rootPath"]."revize/scheduler/email_incoming_spravce.php");
    require_once ($portal["rootPath"]."revize/scheduler/email_overdue_management.php");
}

// Utery
if ((int)Date("N")==2){
    require_once ($portal["rootPath"]."revize/scheduler/email_overdue_spravce.php");
    require_once ($portal["rootPath"]."revize/scheduler/email_overdue_management.php");
}

// Streda
if ((int)Date("N")==3){
    require_once ($portal["rootPath"]."revize/scheduler/email_overdue_spravce.php");
    require_once ($portal["rootPath"]."revize/scheduler/email_overdue_management.php");
}

// Ctvrtek
if ((int)Date("N")==4){
    require_once ($portal["rootPath"]."revize/scheduler/email_overdue_spravce.php");
    require_once ($portal["rootPath"]."revize/scheduler/email_overdue_management.php");
}

// Patek
if ((int)Date("N")==5){
    require_once ($portal["rootPath"]."revize/scheduler/email_overdue_spravce.php");
    require_once ($portal["rootPath"]."revize/scheduler/email_overdue_management.php");
}