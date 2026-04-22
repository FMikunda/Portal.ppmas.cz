<?php
session_start();
include ("config.php");

include ($podatelnaSvj["basePath"]."func/func.php");
include ($podatelnaSvj["basePath"]."func/func_podatelna.php");
include ($podatelnaSvj["rootPath"]."func/mysql_connect.php");
include ($podatelnaSvj["rootPath"]."func/mysql.php");
include ($podatelnaSvj["rootPath"]."func/security.php");

if (!securityCheckRoleAccess(Array("spravce","ucetni","podatelna"))){
    Header("Location:index.php");
    die();
  }



if(IsSet($_GET["invoice_id"])){
    $invoice_id = $_GET["invoice_id"];
    $invoice        = PodatelnaSvjGetInvoiceFullById($_GET["invoice_id"]);
    if ($invoice){

        $attachments    = PodatelnaSvjGetInvoiceAttachments($_GET["invoice_id"]);
        $polozky        = PodatelnaSvjGetInvoiceRozpocet($invoice);
        $timeline       = PodatelnaSvjInvoiceTimeline($invoice["id"]);
        $approvers      = PodatelnaSvjGetInvoiceApprovalProcess($_GET["invoice_id"]);
    }else{
        die();
    }
}else{
    die();
}

if ($invoice["faktura_id"]==""){
    $headerText = "Návrh faktury ".$invoice["draftId"];
    $headerColor = "fg-red";
}else{
    $headerText = "Faktura ".$invoice["faktura_id"];
    $headerColor = "fg-dark";
 
}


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
        <div class="cell-4 m-0">
            <h1 class="text- mb-0 ml-10 m-2 text-bold"> <?php echo $invoice["address_street"] ?></h1>
        </div>
        <div class="cell-5 text  mt-5 border-radius-10  yBlue">
            <h4 class="text-normal fg-darkGrayBlue mt-0 p-0 mb-0 ml-10 text-bold <?php echo $headerColor;?>"><?php echo $headerText;?>  </h4>
        </div>
        <div class="cell-3 text-center border-radius-10 bg-<?php echo $invoice["stavColor"]?> border">
            <h4 class="text-normal mb-0 ml-10 mt-4 fg-white"><span class=" mif-<?php echo $invoice["stavIcon"]?>"></span> <?php  echo $invoice["stavName"]?> </h4>
            <?php 
                    if ($invoice["stornoReason"]!=""){
                        echo "<div class='cell fg-white'>".$invoice["stornoReason"]."</div>";
                    }        
                ?>
        </div>
    </div>
    <div class="row mt-2 mb-2" style="opacity:0.7">
        <div class="cell-2 p-0 m-0 text-center  bg-darkMagenta fg-white">
            <span class="mif-mail place-left mif-3x m-2"></span>
            <span class="mif-chevron-thin-right fg-white place-right mif-3x mt-4"></span>
            <h6 class="mt-1 p-0"><strong>Email doručen </strong></br>  <small class="fg-white"><?php echo @$timeline["emlReceivedDateTime"]?></small></h6>
        </div>
        <div class="cell-2 p-0 m-0 text-center  bg-magenta fg-white">
            <span class="mif-mail-read place-left mif-4x m-2"></span>
            <span class="mif-chevron-thin-right fg-white place-right mif-3x mt-4"></span>
            <h6 class="m-0 mt-1 p-0"><strong>Email zpracován</strong> </h6>
            <div class="fg-white"><?php echo @$timeline["emlProcessedBy"]?></div>
            <div class="fg-white text-small  m-0 p-0"><?php echo @$timeline["emlProcessedDateTime"]?></div>
        </div>
        <div class="cell-2 p-0 m-0 text-center  bg-lightMagenta fg-white">
            <span class="mif-bubble place-left mif-4x m-2"></span>
            <span class="mif-chevron-thin-right fg-white place-right mif-3x mt-4"></span>
            <h6 class="m-0 mt-1 p-0"><strong>Faktura zpracována</strong></h6>
            <div class="fg-white"><?php echo @$timeline["attProcessedBy"]?></div>
            <div class="fg-white text-small  m-0 p-0"><?php echo @$timeline["attProcessedDateTime"]?></div>
        </div>

        <?php $timelineSpravceColor = @$timeline["draftProcessedDateTime"]== "" ? "bg-gray" : "bg-green";?>
        <div class="cell-2 p-0 m-0 text-center   <?php echo @$timelineSpravceColor?> fg-white">
            <span class="mif-checkmark place-left mif-4x m-2"></span>
            <span class="mif-chevron-thin-right fg-white place-right mif-3x mt-4"></span>
            <h6 class="m-0 mt-1 p-0"><strong>Schválení správcem</strong></h6>
            <div class="fg-white"><?php echo @$timeline["draftProcessedBy"]?></div>
            <div class="fg-white text-small  m-0 p-0"><?php echo @$timeline["draftProcessedDateTime"]?></div>
        </div>

        <?php $timelineVyborColor = @$timeline["vyborApprovedDateTime"]== "" ? "bg-darkGray" : "bg-emerald";?>
        <div class="cell-2 p-0 m-0 text-center <?php echo @$timelineVyborColor?> fg-white">
            <span class="mif-organization place-left mif-4x m-2"></span>
            <span class="mif-chevron-thin-right fg-white place-right mif-3x mt-4"></span>
            <h6 class="m-0 mt-1 p-0"><strong>Schválení výborem</strong></h6>
            <div class="fg-white text-small  m-0 p-0"><?php echo @$timeline["vyborApprovedDateTime"]?></div>
        </div>
        <?php 
            $timelineVyborColor = @$timeline["accountingProcessedDateTime"]== "" ? "bg-dark" : "bg-darkEmerald";
        ?>
        <div class="cell-2 p-0 m-0 text-center <?php echo @$timelineVyborColor?> fg-white">
            <span class="mif-book-reference place-left mif-4x m-2"></span>
            <span class="mif-chevron-thin-right fg-white place-right mif-3x mt-4"></span>
            <h6 class="m-0 mt-1 p-0"><strong>Odesláno do účetnictví</strong></h6>
            <div class="fg-white text-small  m-0 p-0"><?php echo @$timeline["accountingProcessedDateTime"]?></div>
        </div>
    </div>
   

    <!-- prvni radek -->
    <div class="row">
        <!-- Zakladni info -->
        <div class="cell-5" id="invoice_content_head">
        <?php require_once("view/partial/invoice_head.php");?>
        </div>

        <!-- Rozuctovani faktury -->
        <div class="cell-4" id="invoice_content_finance">
        <?php require_once("view/partial/invoice_finance.php");?>
        </div>
        <!--Dokumenty -->
        <div class="cell-3">
            <div class="border bd-darkBlue m-3 bg-white">
              <div class="bg-darkBlue pt-1 pb-1">
                    <h2 class="text-light m-2 fg-white">Dokumenty
                        <?php
                            if (securityCheckRoleAccess(Array("spravce","podatelna"))){
                        ?>
                        <small class="mif-plus m-1 fg-white place-right" style='cursor:pointer' onClick="Fancybox.show([{src: 'ajax.php?action=podatelnasvj_uploadAttachment&remove=1&id=<?php echo $invoice["id"]?>&source=invoiceDetail',type: 'ajax',preloader: 'true',cache: false,}]);"></small>
                        <?php
                            }
                        ?>
                    </h2>
                </div>
                
                <div class="grid" style="height:20rem">
                    <div class="row"  style="height:19rem; overflow:auto">
                        <div class="cell" id="invoiceDocuments">
                            <?php
                            $remove = 1;
                                require_once("view/partial/invoice_documents.php");
                            ?>
                        </div>
                    </div>
                </div>

                </div>
        </div>
     
    </div> <!-- end prvni radek -->


    <!-- druhy radek -->
    <div class="row">
    

        <!-- historie -->
        <div class="cell-8" id="invoice_content_notes">
            <?php require_once("view/partial/invoice_notes.php");?>
        </div>

        <!-- Schvalovaci proces -->
        <div class="cell-4">
            <div class="border bd-<?php echo $invoice["stavColor"]?> m-3 bg-white">
                <div class="bg-<?php echo $invoice["stavColor"]?> pt-1 pb-1">
                    <h2 class="text-light m-2 fg-white">Schvalovací proces</h2>
                </div>
                <div class="grid">
                     <div class="row m-0 bg-gray">
                        <div class="cell-6 text-center border-bottom bd-darkGray  bg-white bg-light">
                            <h6 class="text-light m-0 p-0"><small class="fg-darkGray">Počet hlasů ke schválení: </small> <?php echo ($invoice["approve_limit"]+0)?></h6>
                        </div>
                        <div class="cell-6 text-center pr-5 border-bottom bd-darkGray  bg-white bg-light">
                            <h6 class="m-0 p-0"> <small class="fg-darkGray">Počet schvalovatelů: </small> <?php echo count($approvers);?></h6>
                        </div>
                    </div>

                    <div class="row" style="height:12rem; overflow:auto;" >
                        <div class="cell m-1">
                        <?php
                        if ($invoice["draftProcessedDateTime"]!=""){
                            if ($approvers){
                                echo "<table class='table striped hovered comp' style='cursor:default !important'>";
                                foreach($approvers as $k=>$v){
                                    $status = $v["result"]=="" ? ($v["sentEmail"]== "" ? Array("icon"=>"mail","color"=>"orange","title"=>"Čeká na odeslání") : Array("icon"=>"hour-glass","color"=>"cyan","title"=>"Čeká na hlasování")) : ( ($v["result"]==1) ? Array("icon"=>"thumbs-up","color"=>"lime","title"=>"Schváleno") : ( ($v["result"]==2) ? Array("icon"=>"cancel","color"=>"darkGray","title"=>"Přeskočeno") : Array("icon"=>"thumbs-down","color"=>"red","title"=>"Neschváleno")  )  );
                                    echo "<tr class='fg-".$status["color"]."'>";
                                    echo "<td><div class=\"text m-0 p-0\">".$v["name"]."</div></td>";
                                    echo "<td width='180px'><span class=\"  mif-".$status["icon"]." fg-".$status["color"]."  mif-2x border-radius-10  m-0\" title=\"".$status["title"]."\"></span><small>&nbsp; ". ($v["fresultDateTime"]=="" ? $v["fsentEmail"]: $v["fresultDateTime"]) ."</small></td>";
                                    echo "</tr>";
                                }
                                echo "</table>";
                            }else{
                                echo "<h3 class='text-light text-center p-10 fg-gray'>Nevyžaduje se schválení výborem SVJ</h3>";
                            }
                        }else{
                            echo "<h3 class='text-light text-center p-10 fg-gray'>Faktura čeká na schválení správcem</h3>";
                        }

                        ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div><!--konec druhy radek -->

</div>

