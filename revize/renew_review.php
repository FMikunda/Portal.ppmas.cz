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


$revize         = RevizeGetRecord($id);
$documents      = RevizeGetDocuments($id,"P");


if (!$revize){
    die("data mismatch");
}

// Povol upravy pro navrh revize
$allowEdit =false;
?>


<!DOCTYPE html>
<html lang="en">
  <head>
  <?php require_once("header.php"); ?>
 </head>

<div class="container-fluid">

    <!-- header -->
    <div class="row  bg-grayWhite  border-radius-10 bd-gray border">
        <div class="cell-5 m-0">
        <h1 class="text- mb-0 ml-10 m-2 text-normal"> <span class="mif-loop2"></span> Ukončení Procesu obnovy</h1>

        </div>
        <div class="cell-5 text  mt-1 border-radius-10  yBlue">
            <h4 class="text- m-2 mt-0 text-bold"><?php echo $revize["subject_address_street"]?></h4>
            <h4 class="fg-darkGrayBlue mt-0 p-0 mb-0 text-bold fg-darkCyan"> 
                  	<?php echo $config["sklonovani"][$revize["type"]][0] ." : ". revizeGetRevizeFullName($revize) ?> </h4>
        </div>
        <?php 
        
        
        ?>
        <div class="cell-2 text-center border-radius-10 pt-4">
            <button class="button large success" onclick='revizeRenewSubmit("revize_renew_confirm"); return false;'><span class='mif-loop2'></span> &nbsp;Obnovit <?php echo $config["sklonovani"][$revize["type"]][3]?></button>
        </div>
    </div>
    <div class="row bg-lightGray p-1 border-top bd-darkGray border-size-1">
        <div class="cell-5">
            <h6 class='fg-emerald ml-5 mb-0 pt-2' id='attachmentName'><?php echo $documents[0]["displayName"]?></h6>
        </div>
        <div class="cell-7">
            <?php
                if ($documents){
                    foreach($documents as $k=>$v){
                        $txt    = strlen($v["displayName"]>30) ? substr($v["displayName"],0,20)." ..." : $v["displayName"];
                        $type   = "info";
                        $color  = "cyan";
                        $title  = "";
                        echo "<button class='button ".$type." mr-2' title='".$title." - ".$v["displayName"]."' onClick=\"reloadRevizeDocument('".$v["revize_document_id"]."','".$color."','".$txt."')\" title=\"".$v["displayName"]."\">".$txt."</button>";
                    }
                }
            ?>
        </div>
    </div>
    <div class="row">
        <div class="cell-5  border-top border-right bd-darkGray border-size-2" style="height:800px !important"  id="attachmentPreview">
            <embed src="getfile.php?action=revize_get_document&id=<?php echo $documents[0]["revize_document_id"];?>"  width="100%" height="100%"/>
        </div>
        <div class="cell-7 p-5 border-top bd-darkGray border-size-2 " id="dataToDisplay">
            <form name="invoiceHeader" action="savedata.php" id="revize_renew_confirm" method="POST">
                <input type="hidden" autocomplete='off' name="action" id="form_action" value="revize_renew_confirm"/>
                <input type="hidden" autocomplete='off' name="id" id="form_item_id" value="<?php echo @$revize["id"];?>"/>
                <input type="hidden" autocomplete='off' name="interval" id="form_interval" value="<?php echo $revize["repeat_interval"]?>"/>
                <input type="hidden" autocomplete='off' name="unit" id="form_unit" value="<?php echo $revize["repeat_unit"]?>"/>
                <div class="row">
                    <div class="cell-6" id="revize_content_renew_supplier">
                        <?php require_once("view/partial/revize_detail_supplier.php");?>
                    </div>
                    <div class="cell-6" id="revize_content_renew_supplier">
                        <?php require_once("form/revize_form_renew_date.php");?>
                    </div>
                </div>
                <div class="row">
                    <div class="cell" id="revize_content_review_zavada">
                    <?php 
                        $failureSource =$source = "review";
                        $failureListID = "revize_content_review_zavada_list"; // ID seznamu zavad
                        $showCOnfirmationButton = true;
                        require_once("view/partial/revize_detail_zavada.php");
                    ?>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


