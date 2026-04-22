<?php
session_start();


include ("config.php");

include ($podatelnaPPM["basePath"]."func/func.php");
include ($podatelnaPPM["basePath"]."func/func_podatelnappm.php");
include ($podatelnaPPM["rootPath"]."func/mysql_connect.php");
include ($podatelnaPPM["rootPath"]."func/func_shared.php");
include ($podatelnaPPM["rootPath"]."func/mysql.php");
include ($podatelnaPPM["rootPath"]."func/security.php");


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
  </style>
<body>
  <?php require_once("navigation.php"); ?>

  <div class="container-flex p-20" id="mainContent">
    <div class="row">
      <div class="cell">
          <h1 class="fg-darkCobalt"><span class="mif-apps fg-darkCobalt text-bold"></span> Podatelna PPM</h1>
          <hr class="bg-lightCobalt"/>
      </div>
    </div>

      <?php

        if ($_SESSION["role"]=="spravce"){
        //  require_once("view/dashboard_spravce.php");
        }else{
         // require_once("view/dashboard_podatelna.php");
        }


      ?>

<div style="display:none">
    <pre>
    <?php
    var_dump($_SESSION);

    ?>
</div>

</div>
</body>
</html>


