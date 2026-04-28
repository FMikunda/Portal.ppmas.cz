<?php
session_start();
include ("config.php");

include ($config["basePath"]."func/func_revize.php");
include ($config["rootPath"]."func/mysql_connect.php");
include ($config["rootPath"]."func/mysql.php");
include ($config["rootPath"]."func/func_shared.php");
include ($config["rootPath"]."func/security.php");

if (!securityCheckRoleAccess(Array("spravce","helpdesk"))){
    Header("Location:index.php");
    die();
}

$id         = IsSet($_GET["id"])        ? intval($_GET["id"]) : false;

if (!$id){
    Header("Location:index.php");
    die(); 
}

$revize         = RevizeGetRecord($id);

if (!securityCheckRoleAccessForSubject(Array("spravce","helpdesk"),Array($revize["subject_id"]))){
    die("access denied");
}

if($revize["renewID"]==""){
    $blockRevize = 8;
    $blockObnova = 4;
}else{
    $blockRevize = 6;
    $blockObnova = 6;
}

// Zakazeme upravy pro ukoncenou revizi
$allowEdit =false;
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

    
   
    <!-- prvni radek -->
    <div class="row">

        <div class="cell-<?php echo $blockRevize;?>">
        <!-- header -->
            <div class="row mr-2 bg-<?php echo $revize["typeColor"]?>  border-radius-10 bd-gray border">
                <div class="cell-5 m-0">
                    <h1 class="text-light fg-white mb-0 ml-10 m-1 "> <span class="mif-<?php echo $revize["typeIcon"]?>"></span> <?php echo $revize["typeName"];?></h1>
                </div>
                <div class="cell-7 text  mt-1 border-radius-10  yBlue">
                    <?php if (securityCheckRoleAccess(Array()) && $revize["active"]==1){?>
                        <input type="hidden" id="form_action" name="action" value="revize_stop_processing"/>
                        <span class="place-right "><h2 class="m-0 p-0"><span class='mif-cancel fg-red bg-light  border-radius-5' style='cursor:pointer' title='Zrušit revizi' onClick="revizeStopProcessing('<?php echo $_GET["id"]?>')"></span></h2></span>
                    <?php } ?>
                     <?php if (securityCheckRoleAccess(Array()) && $revize["active"]==0){?>
                        <input type="hidden" id="form_action" name="action" value="revize_start_processing"/>
                        <span class="place-right "><h2 class="m-0 p-0"><span class='mif-checkmark fg-emerald bg-light  border-radius-5' style='cursor:pointer' title='Obnovit revizi' onClick="revizeStartProcessing('<?php echo $_GET["id"]?>')"></span></h2></span>
                    <?php } ?>

                    <h4 class="text-normal fg-white m-2 mt-0 text-bold"><?php echo $revize["subject_address_street"]=="" ? $revize["subjectName"] : $revize["subject_address_street"]?></h4>
                    <h4 class=" mt-0 p-0 mb-0 text-bold fg-white"> 
                  	<?php echo revizeGetRevizeFullName($revize) ?> </h4>
                    
                </div>
            </div>

            <div class="row">
                <div class="cell-6 " id="revize_content_supplier">
                    <?php 
                        $source = "revize";
                        require_once("view/partial/revize_detail_supplier.php");
                    ?>
                </div>
                <div class="cell-6 " id="revize_content_state">
                    <?php require_once("view/partial/revize_detail_revize.php");?>
                </div>
            </div> 
            <div class="row">
                <div class="cell-5 " id="revize_content_document">
                    <?php 
                        $documentSource ="revize"; // parametr pro upload form (co/jak zpracovat)
                        $documentListID = "revize_content_document_list"; // ID seznamu dokumentu
                        require_once("view/partial/revize_detail_document.php");
                    ?>
                </div>
                <div class="cell-7" id="revize_content_zavada">
                    <?php 
                        $failureSource  = "revize";
                        $failureListID   = "revize_content_zavada_list";
                        require_once("view/partial/revize_detail_zavada.php");
                    ?>
                </div>
            </div>
            <!-- treti radek -->
            <div class="row">
                <!-- historie -->
                <div class="cell" id="revize_content_note">
                    <?php 
                    
                        $noteSource = "revize";
                        require_once("view/partial/revize_detail_note.php");
                    ?>
                </div>
            </div><!--konec treti raadek -->
        </div>


        <div class="cell-<?php echo $blockObnova;?> border-left bd-orange border-size-2" id="revize_renew_box">
            <?php 
                require_once("view/partial/revize_detail_renew.php");
            ?>
        </div>
    </div>
</div>
    

</div>

