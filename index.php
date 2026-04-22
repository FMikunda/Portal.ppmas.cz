<?php

session_start();


include ("config.php");
include ($portal["basePath"]."func/func.php");
include ($portal["basePath"]."func/mysql_connect.php");
include ($portal["basePath"]."func/mysql.php");
include ($portal["basePath"]."func/security.php");
include ($portal["basePath"]."podatelnasvj/func/func_podatelna.php");


If (!IsSet($_SESSION["access_token"])){
  Header("Location: https://portal.localhost/oauth.php?error=nosession");
  die();
}

securityGetUserPermissions();



?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php require_once("header.php"); ?>
    </head>
    <body>
        <?php require_once("navigation.php"); ?>

    <div class="container-flex p-20" id="mainContent">
        <div class="row">
            <div class="cell">
                <h1 class="fg-crimson"><span class="mif-apps fg-crimson text-bold"></span> Rychlý přehled</h1>
                <hr class="bg-crimson"/>
            </div>
        </div>


        <?php require_once("dashboard.php");?>


    </div>



    </body>
</html>