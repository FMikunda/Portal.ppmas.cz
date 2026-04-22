<?php
session_start();


include ("config.php");


include ($config["basePath"]."func/func_helpdesk.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/security.php");


If (!IsSet($_SESSION["access_token"])){
  Header("Location: https://portal.ppmas.cz/oauth.php?error=nosession");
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
          <h1 class="fg-<?php echo $config["darkColor"]?>"><span class="mif-apps fg-<?php echo $config["darkColor"]?> text-bold"></span> EDA - Helpdesk</h1>
          <hr class="bg-<?php echo $config["lightColor"]?>"/>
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


