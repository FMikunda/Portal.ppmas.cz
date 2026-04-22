<?php
session_start();


include ("config.php");

include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/security.php");

If (!securityIsUserLoggedIn()){
  Header("Location: https://portal.localhost/oauth.php?error=nosession");
  var_dump($_SESSION);
  die("NO TOKEN");
}
securityGetUserPermissions();

// Ucetni presmeruj rovnou do Knihy Faktur
if (array_key_exists("ucetni",$_SESSION["permissions"])){
    ob_clean();
    Header("Location:invoices.php");
    die();
}



function PodatelnaSvjDashboardAttachments(){
  $query = "SELECT s.id, s.name, s.icon, s.color, IFNULL((SELECT count(a.id) from podatelna_svj_email_attachment a WHERE a.state=s.id group by a.state),0) as 'pocet' from podatelna_svj_email_attachment_state s WHERE s.showDashboard=1 group by s.id order by pocet desc;";
  $sql = DBConnection->prepare($query);
  return SQL_SelectRows($sql,MYSQLI_ASSOC);         
}



function PodatelnaSvjDashboardInvoiceByApprover(){
  $query = "SELECT DISTINCT(u.id), u.displayName, IFNULL((SELECT count(i.id) 
            FROM podatelna_svj_invoice i 
            JOIN podatelna_svj_invoice_stav ss ON ss.id=i.state AND ss.waitingForApprover=1 
            WHERE i.approver=s.invoice_approver AND i.draftComplete=1 group by i.approver),0) as 'pocet'
            FROM subject s 
	          JOIN users u ON u.id=s.invoice_approver
            ORDER by pocet desc";
  $sql = DBConnection->prepare($query);
  return SQL_SelectRows($sql,MYSQLI_ASSOC);      
}

function PodatelnaSvjDashboardStatsCounter($type){
    $query = "Select rowcount from podatelna_svj_counter WHERE item=?";
    $sql = DBConnection->prepare($query);
    $sql->bind_param("s",$type);
    return SQL_SelectValue($sql,MYSQLI_ASSOC);      


}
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
          <h1 class="fg-darkViolet"><span class="mif-apps fg-darkViolet text-bold"></span> Podatelna SVJ</h1>
          <hr class="bg-darkViolet"/>
      </div>
    </div>

      <?php
        if ($_SESSION["role"]=="admin"){
          require_once("view/dashboard_podatelna.php");
        }else{
          if (array_key_exists("spravce",$_SESSION["permissions"])){
            require_once("view/dashboard_spravce.php");
          }else{
            require_once("view/dashboard_podatelna.php");
          }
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


