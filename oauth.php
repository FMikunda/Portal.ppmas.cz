<?php
session_start ();
$_SESSION['state']=session_id();
include ("config.php");

include ($portal["basePath"]."func/mysql_connect.php");
include ($portal["basePath"]."func/mysql.php");
include ($portal["basePath"]."func/security.php");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Start Login process
if (@$_GET['action'] == 'login'){
   oAuthDoAuthorize();
}

// Destroy session, show login page
if (@$_GET['action'] == 'logout'){
   session_destroy();
   header ('Location: https://portal.ppmas.cz/oauth.php');
}

// Receive data from MS, get user details 
if (array_key_exists ('access_token', $_POST)){
   oAuthSaveLoggedUser();
}


// If token exists, redirect, otherwise show login page
if (isset ($_SESSION['access_token'])){
   $user = securityCheckLoggedUser();
   if ($user){
      $_SESSION["user_id"] = $user["id"];
   }else{
      securityAddUser();
      $user = securityCheckLoggedUser();
      if ($user){
         $_SESSION["user_id"] = $user["id"];
      }else{
        // session_destroy();
        // Header('Location: https://portal.ppmas.cz/oauth.php?error=notdefined');
        // die();
      }
   }
  Header("Location:index.php");
}else{
   include("podatelnasvj/view/login_page.php");
}



