<?php
session_start();
include ("config.php");

include ($config["basePath"]."func/func_revize.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."func/security.php");

if (!securityCheckRoleAccess(Array("spravce"))){
    Header("Location:index.php");
    die();
}

$id         = IsSet($_GET["id"])        ? intval($_GET["id"]) : false;

if (!$id){
    Header("Location:index.php");
    die(); 
}

$revizeParent   = RevizeGetRecord($id);
$revizeRenew    = RevizeGetObnovaByParentId($id);

$revize         = RevizeGetRecord($revizeRenew["id"]);

if (!$revize){
    ob_clean();
    Header("Location:form.php?action=revize_form_renew&id=".$id);
    die();
}

// Povol upravy pro navrh revize
$allowEdit =true;
?>


<!DOCTYPE html>
<html lang="en">
  <head>
  <?php require_once("header.php"); ?>
        <style>
            .table.row-hover tbody tr:hover,
            .table.row-hover .tbody tr:hover,
            .table.row-hover tbody .tr:hover,
            .table.row-hover .tbody .tr:hover {
                background-color: rgba(233, 143, 203, .1);
                cursor:pointer;
            }
        </style>
           
 </head>

<div class="container-fluid">

    <!-- header -->
    <div class="row  bg-grayWhite  border-radius-10 bd-gray border">
        <div class="cell-5 m-0">
        <h1 class="text- mb-0 ml-10 m-2 text-normal"> <span class="mif-loop2"></span> Proces obnovy</h1>

        </div>
        <div class="cell-5 text  mt-1 border-radius-10  yBlue">
            <h4 class="text- m-2 mt-0 text-bold"><?php echo $revizeParent["subject_address_street"]?></h4>
            <h4 class="fg-darkGrayBlue mt-0 p-0 mb-0 text-bold fg-darkCyan"> 
                  	<?php echo revizeGetRevizeFullName($revizeParent) ?> </h4>
        </div>
        <?php 
        
        
        ?>
        <div class="cell-2 text-center border-radius-10 bg- border">
            <form name="" action="savedata.php" id="revize_cancel_renew_process" method="POST" style="display:none">
                <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_cancel_renew_process"/>
                <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$revize["id"];?>"/>
            </form>
        <?php 
            echo "<button class='button alert mt-5' onClick='revizeCancelRenewalProcess(`revize_cancel_renew_process`)'>Zrušit proces obnovy</button>";

        ?>          
        </div>
    </div>

   
    <!-- prvni radek -->
    <div class="row">
        
        <!-- Zakladni info -->
        <div class="cell-3 " id="revize_content_renew_supplier">
            <?php require_once("view/partial/revize_detail_supplier.php");?>
        </div>

        <!-- Status -->
        <div class="cell-2 " id="revize_content_renew_state">
            <?php require_once("view/partial/revize_detail_renew_state.php");?>
        </div>

        <!-- Objednavka -->
        <div class="cell-2 " id="revize_content_renew_order">
            <?php require_once("view/partial/revize_detail_order.php");?>
        </div>

         <!-- Realizace -->
         <div class="cell-2 " id="revize_content_renew_realize">
            <?php 
                $failureSource = "renew";
                require_once("view/partial/revize_detail_realize.php");
            ?>
        </div>

        <!-- Dokumenty -->
        <div class="cell-3 " id="revize_content_renew_document">
            <?php 
                $documentSource ="renewDetail"; // parametr pro upload form (co/jak zpracovat)
                $documentListID = "revize_content_renew_document_list"; // ID seznamu dokumentu
                require_once("view/partial/revize_detail_document.php");
            ?>
        </div>

    </div> <!-- end prvni radek -->


      

    <!-- druhy radek -->
    <div class="row">
        
         <!--<div class="cell-5" id="revize_content_renew_zavada">
            <?php 
                 $failureSource = "renew";
                 $failureListID = "revize_content_renew_zavada_list"; // ID seznamu zavad
                require_once("view/partial/revize_detail_zavada.php");
            ?>
        </div>
        -->
        <!-- historie -->
        <div class="cell" id="revize_content_renew_note">
            <?php 
                $noteSource ="renew";
                require_once("view/partial/revize_detail_note.php");
            ?>
        </div>

       

    </div><!--konec druhy radek -->

</div>

