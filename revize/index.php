<?php
session_start();


include ("config.php");


include ($config["basePath"]."func/func_revize.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");


If (!IsSet($_SESSION["access_token"])){
  Header("Location: https://portal.localhost/oauth.php?error=nosession");
  var_dump($_SESSION);
  die("NO TOKEN");
}
securityGetUserPermissions();


?>

<!DOCTYPE html>
<html lang="en">
  <head>
   <?php require_once("header.php");?>
   </head>
   <style>
      a.nostyle{
        text-decoration:none !important;
        color:inherit;
      }


      ​div .rect {
   background-color:red;
   border-radius:20%;
}​

  </style>
<body>
  <?php require_once("navigation.php"); ?>

  <div class="container-flex p-20" id="mainContent">
    <div class="row">
      <div class="cell">
          <h1 class="fg-darkCobalt"><span class="mif-apps fg-darkCobalt text-bold"></span> Revize & Servis</h1>
          <hr class="bg-lightCobalt"/>
      </div>
    </div>

      

<div style="display:none">
    <pre>
    <?php
    var_dump($_SESSION);

    ?>
</div>

</div>
</body>
</html>


